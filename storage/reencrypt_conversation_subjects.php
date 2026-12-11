<?php
/**
 * One-shot data migration: re-encrypt existing plaintext conversation subjects
 * so they match the new `subject => encrypted` cast on App\Models\Conversation.
 *
 * Mirrors Laravel's Illuminate\Encryption\Encrypter::encrypt() format
 * (AES-256-CBC + HMAC-SHA256, payload is base64(json(iv,value,mac,tag))).
 *
 * Idempotent: skips rows whose subject already decodes as a Laravel payload.
 *
 * Run from project root with PHP 8.0+:
 *   php storage/reencrypt_conversation_subjects.php
 *
 * Safe to delete this file after a successful run.
 */

$envPath = __DIR__ . '/../.env';
if (!is_file($envPath)) {
    fwrite(STDERR, "Cannot find .env at {$envPath}\n");
    exit(1);
}

// ── Load APP_KEY, DB_* from .env ────────────────────────────────────────────
$env = [];
foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    if ($line === '' || $line[0] === '#') continue;
    if (!str_contains($line, '=')) continue;
    [$k, $v] = explode('=', $line, 2);
    $v = trim($v);
    if (strlen($v) >= 2 && $v[0] === '"' && substr($v, -1) === '"') {
        $v = substr($v, 1, -1);
    }
    $env[trim($k)] = $v;
}

$appKey = $env['APP_KEY'] ?? '';
if (str_starts_with($appKey, 'base64:')) {
    $appKey = base64_decode(substr($appKey, 7), true);
}
if ($appKey === false || strlen($appKey) !== 32) {
    fwrite(STDERR, "APP_KEY must be 32 bytes (base64-decoded). Got " . strlen($appKey) . ".\n");
    exit(1);
}

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $env['DB_HOST']     ?? '127.0.0.1',
    $env['DB_PORT']     ?? '3306',
    $env['DB_DATABASE'] ?? 'gms_chmsu',
);
$pdo = new PDO($dsn, $env['DB_USERNAME'] ?? 'root', $env['DB_PASSWORD'] ?? '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

// ── Helpers ─────────────────────────────────────────────────────────────────
function laravel_encrypt(string $plaintext, string $key): string
{
    $iv         = random_bytes(16);
    $serialized = serialize($plaintext);
    $value      = openssl_encrypt($serialized, 'AES-256-CBC', $key, 0, $iv);
    if ($value === false) {
        throw new RuntimeException('openssl_encrypt failed');
    }
    $ivB64    = base64_encode($iv);
    $mac      = hash_hmac('sha256', $ivB64 . $value, $key);
    $payload  = json_encode(compact('iv', 'value', 'mac') + ['tag' => '']);
    // The 'iv' inside JSON should be base64-encoded — fix that:
    $payload  = json_encode(['iv' => $ivB64, 'value' => $value, 'mac' => $mac, 'tag' => '']);
    return base64_encode($payload);
}

function looks_like_laravel_payload(string $value, string $key): bool
{
    $decoded = base64_decode($value, true);
    if ($decoded === false) return false;
    $json = json_decode($decoded, true);
    if (!is_array($json)) return false;
    if (!isset($json['iv'], $json['value'], $json['mac'])) return false;
    // Verify MAC so we don't mistake a random base64 string for a payload.
    $expected = hash_hmac('sha256', $json['iv'] . $json['value'], $key);
    return hash_equals($expected, $json['mac']);
}

// ── Re-encrypt loop ─────────────────────────────────────────────────────────
$rows = $pdo->query('SELECT id, subject FROM conversations WHERE subject IS NOT NULL')->fetchAll(PDO::FETCH_ASSOC);

$updated = 0;
$skipped = 0;
foreach ($rows as $row) {
    $id      = (int) $row['id'];
    $subject = (string) $row['subject'];

    if (looks_like_laravel_payload($subject, $appKey)) {
        echo "  [skip]  conversation #{$id} — already encrypted\n";
        $skipped++;
        continue;
    }

    $encrypted = laravel_encrypt($subject, $appKey);
    $stmt      = $pdo->prepare('UPDATE conversations SET subject = ? WHERE id = ?');
    $stmt->execute([$encrypted, $id]);
    echo "  [ok]    conversation #{$id} — re-encrypted (" . strlen($encrypted) . " bytes)\n";
    $updated++;
}

echo "\nDone. updated={$updated} skipped={$skipped} total=" . count($rows) . "\n";
