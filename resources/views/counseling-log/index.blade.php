{{--
 =====================================================================
  Guidance Management System (GMS) for CHMSU
  Counseling Log — F.05-OGS-CHMSU
 =====================================================================
--}}
@php
    $th = 'text-left text-xs font-semibold uppercase tracking-wide text-gray-500 px-3 py-2';
    $td = 'px-3 py-2 text-sm text-gray-800 border-t border-gray-100 align-top';
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🗒️ Counseling Log (F.05)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">

            {{-- Filters --}}
            <form method="GET" action="{{ route('counseling-log.index') }}" class="bg-white rounded-xl ring-1 ring-gray-200 shadow-sm p-5">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1">From</label>
                        <input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="w-full p-2.5 border border-gray-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1">To</label>
                        <input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="w-full p-2.5 border border-gray-300 rounded-lg text-sm">
                    </div>
                    @if($counselors->count())
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1">Counselor</label>
                        <select name="counselor_id" class="w-full p-2.5 border border-gray-300 rounded-lg text-sm">
                            <option value="">All Counselors</option>
                            @foreach($counselors as $c)
                                <option value="{{ $c->id }}" @selected($counselorId == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="flex gap-2">
                        <button class="px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">Apply</button>
                    </div>
                    <div class="md:text-right">
                        <a href="{{ route('counseling-log.print', request()->query()) }}" class="inline-block px-4 py-2.5 rounded-lg bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900">🖨 Print F.05</a>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-3">Showing {{ $from->format('M j, Y') }} – {{ $to->format('M j, Y') }}.</p>
            </form>

            {{-- I. Individual Counseling --}}
            <div class="bg-white rounded-xl ring-1 ring-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">I. Individual Counseling</h3>
                    <span class="text-xs text-gray-400">{{ $individual->count() }} record(s)</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50"><tr>
                            <th class="{{ $th }}">Date</th><th class="{{ $th }}">Name of Counselee</th><th class="{{ $th }}">Course/Yr/Sec</th>
                            <th class="{{ $th }}">Sex</th><th class="{{ $th }}">Type</th><th class="{{ $th }}">Referred By</th>
                            <th class="{{ $th }}">Problem Category</th><th class="{{ $th }}">Status</th>
                        </tr></thead>
                        <tbody>
                        @forelse($individual as $r)
                            <tr>
                                <td class="{{ $td }} whitespace-nowrap">{{ $r->date->format('M j, Y') }}</td>
                                <td class="{{ $td }}">{{ $r->name }}</td><td class="{{ $td }}">{{ $r->course }}</td>
                                <td class="{{ $td }}">{{ $r->sex ?: '—' }}</td><td class="{{ $td }}">{{ $r->type }}</td>
                                <td class="{{ $td }}">{{ $r->referred_by ?: '—' }}</td>
                                <td class="{{ $td }}">{{ $r->problem }}</td><td class="{{ $td }}">{{ $r->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-3 py-6 text-center text-sm text-gray-400">No individual counseling records for this period.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- II. Group Counseling --}}
            <div class="bg-white rounded-xl ring-1 ring-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">II. Group Counseling</h3>
                    <span class="text-xs text-gray-400">{{ $group->count() }} record(s)</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50"><tr>
                            <th class="{{ $th }}">Date</th><th class="{{ $th }}">Name of Counselee</th><th class="{{ $th }}">Course/Yr/Sec</th>
                            <th class="{{ $th }}">Sex</th><th class="{{ $th }}">Session</th><th class="{{ $th }}">Problem Category</th><th class="{{ $th }}">Status</th>
                        </tr></thead>
                        <tbody>
                        @forelse($group as $r)
                            <tr>
                                <td class="{{ $td }} whitespace-nowrap">{{ $r->date->format('M j, Y') }}</td>
                                <td class="{{ $td }}">{{ $r->name }}</td><td class="{{ $td }}">{{ $r->course }}</td>
                                <td class="{{ $td }}">{{ $r->sex ?: '—' }}</td><td class="{{ $td }}">{{ $r->title }}</td>
                                <td class="{{ $td }}">{{ $r->problem }}</td><td class="{{ $td }}">{{ $r->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-3 py-6 text-center text-sm text-gray-400">No group counseling records for this period.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
