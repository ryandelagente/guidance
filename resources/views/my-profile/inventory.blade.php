{{--
 =====================================================================
  Guidance Management System (GMS) for CHMSU
  ---------------------------------------------------------------------
  Copyright (c) 2026 Ryan Jison de la Gente. All Rights Reserved.
  Developed by Ryan Jison de la Gente.

  Student's Individual Inventory — F.11-OGS-CHMSU (Rev. 1)
 =====================================================================
--}}
@php
    $edu = $profile->educationalBackgrounds->keyBy('level');
    $levels = [
        'college'      => 'College',
        'vocational'   => 'Vocational',
        'senior_high'  => 'Senior High School',
        'junior_high'  => 'Junior High School',
        'elementary'   => 'Elementary',
    ];
    $sibs = $profile->siblings->values();
    $o = fn($k, $d = null) => old($k, data_get($profile, $k, $d));
    $lbl = 'block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1';
    $inp = 'w-full p-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500';
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📋 Student's Individual Inventory</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-5">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                    Please review the form — some required fields are missing.
                </div>
            @endif

            <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-4 text-sm text-indigo-900 flex items-center justify-between">
                <div>
                    <span class="font-semibold">Form F.11-OGS-CHMSU (Rev. 1)</span> — please answer all items clearly and honestly.
                    Write N/A if an item does not apply. All information is confidential and used only for guidance and
                    counseling purposes, per the Data Privacy Act of 2012.
                </div>
                @if($profile->inventory_submitted_at)
                    <span class="shrink-0 ml-4 text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold">
                        Submitted {{ $profile->inventory_submitted_at->format('M j, Y') }}
                    </span>
                @endif
            </div>

            <form method="POST" action="{{ route('my-profile.inventory.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- I. PERSONAL INFORMATION --}}
                <section class="bg-white shadow-sm rounded-xl ring-1 ring-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">I. Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div><label class="{{ $lbl }}">Date of Birth</label><input type="date" name="date_of_birth" value="{{ $o('date_of_birth') ? \Illuminate\Support\Carbon::parse($o('date_of_birth'))->format('Y-m-d') : '' }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Place of Birth</label><input name="place_of_birth" value="{{ $o('place_of_birth') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Civil Status</label><input name="civil_status" value="{{ $o('civil_status') }}" class="{{ $inp }}"></div>
                        <div>
                            <label class="{{ $lbl }}">Sex</label>
                            <select name="sex" class="{{ $inp }}">
                                <option value="">—</option>
                                <option value="male"   @selected($o('sex')==='male')>Male</option>
                                <option value="female" @selected($o('sex')==='female')>Female</option>
                            </select>
                        </div>
                        <div>
                            <label class="{{ $lbl }}">Sexual Orientation</label>
                            <select name="sexual_orientation" class="{{ $inp }}">
                                @foreach([''=>'—','straight'=>'Heterosexual/Straight','lesbian'=>'Lesbian','gay'=>'Gay','bisexual'=>'Bisexual','transgender'=>'Transgender','rather_not_say'=>'Rather not say','others'=>'Others'] as $k=>$v)
                                    <option value="{{ $k==="'" ? '' : $k }}" @selected($o('sexual_orientation')===$k)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div><label class="{{ $lbl }}">If others, specify</label><input name="sexual_orientation_other" value="{{ $o('sexual_orientation_other') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Height (cm)</label><input type="number" step="0.1" name="height_cm" value="{{ $o('height_cm') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Weight (kg)</label><input type="number" step="0.1" name="weight_kg" value="{{ $o('weight_kg') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Nationality</label><input name="nationality" value="{{ $o('nationality','Filipino') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Religion</label><input name="religion" value="{{ $o('religion') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Contact No.</label><input name="contact_number" value="{{ $o('contact_number') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">E-mail Address</label><input type="email" name="email_address" value="{{ $o('email_address') }}" class="{{ $inp }}"></div>
                        <div class="md:col-span-3"><label class="{{ $lbl }}">Home Address</label><input name="home_address" value="{{ $o('home_address') }}" class="{{ $inp }}"></div>
                        <div class="md:col-span-3"><label class="{{ $lbl }}">Current Address</label><input name="current_address" value="{{ $o('current_address') }}" class="{{ $inp }}"></div>
                        <div>
                            <label class="{{ $lbl }}">Type of Student</label>
                            <select name="enrollment_type" class="{{ $inp }}">
                                @foreach([''=>'—','freshman'=>'Freshman','shiftee'=>'Shiftee','transferee'=>'Transferee','returnee'=>'Returnee'] as $k=>$v)
                                    <option value="{{ $k==="'" ? '' : $k }}" @selected($o('enrollment_type')===$k)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div><label class="{{ $lbl }}">Last School Attended</label><input name="last_school_attended" value="{{ $o('last_school_attended') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">General Average (HS/SHS/College)</label><input name="general_average" value="{{ $o('general_average') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Strand / Course</label><input name="strand_course" value="{{ $o('strand_course') }}" class="{{ $inp }}"></div>
                        <div class="md:col-span-2"><label class="{{ $lbl }}">Existing scholarship (if any)</label><input name="scholarship" value="{{ $o('scholarship') }}" class="{{ $inp }}"></div>
                    </div>
                </section>

                {{-- II. EDUCATIONAL BACKGROUND --}}
                <section class="bg-white shadow-sm rounded-xl ring-1 ring-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">II. Educational Background</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead>
                                <tr class="text-left text-xs uppercase tracking-wide text-gray-500 border-b">
                                    <th class="py-2 pr-3">Level</th><th class="py-2 px-2">School</th>
                                    <th class="py-2 px-2 w-32">Year Covered</th><th class="py-2 px-2 w-32">Public/Private</th>
                                    <th class="py-2 pl-2 w-40">Honor Received</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($levels as $key => $name)
                                    @php $r = $edu->get($key); @endphp
                                    <tr class="border-b last:border-0">
                                        <td class="py-2 pr-3 font-medium text-gray-700 whitespace-nowrap">{{ $name }}</td>
                                        <td class="py-2 px-2"><input name="education[{{ $key }}][school]" value="{{ old("education.$key.school", $r?->school) }}" class="{{ $inp }}"></td>
                                        <td class="py-2 px-2"><input name="education[{{ $key }}][year_covered]" value="{{ old("education.$key.year_covered", $r?->year_covered) }}" class="{{ $inp }}"></td>
                                        <td class="py-2 px-2">
                                            <select name="education[{{ $key }}][school_ownership]" class="{{ $inp }}">
                                                @php $own = old("education.$key.school_ownership", $r?->school_ownership); @endphp
                                                <option value="">—</option>
                                                <option value="Public"  @selected($own==='Public')>Public</option>
                                                <option value="Private" @selected($own==='Private')>Private</option>
                                            </select>
                                        </td>
                                        <td class="py-2 pl-2"><input name="education[{{ $key }}][honor_received]" value="{{ old("education.$key.honor_received", $r?->honor_received) }}" class="{{ $inp }}"></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- III. HOME & FAMILY BACKGROUND --}}
                <section class="bg-white shadow-sm rounded-xl ring-1 ring-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">III. Home &amp; Family Background</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach(['father'=>'Father','mother'=>'Mother'] as $p => $plabel)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="font-semibold text-gray-700 mb-3">{{ $plabel }}</p>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="col-span-2"><label class="{{ $lbl }}">Name</label><input name="{{ $p }}_name" value="{{ $o($p.'_name') }}" class="{{ $inp }}"></div>
                                <div><label class="{{ $lbl }}">Age</label><input type="number" name="{{ $p }}_age" value="{{ $o($p.'_age') }}" class="{{ $inp }}"></div>
                                <div><label class="{{ $lbl }}">Contact No.</label><input name="{{ $p }}_contact" value="{{ $o($p.'_contact') }}" class="{{ $inp }}"></div>
                                <div><label class="{{ $lbl }}">Birthplace</label><input name="{{ $p }}_birthplace" value="{{ $o($p.'_birthplace') }}" class="{{ $inp }}"></div>
                                <div><label class="{{ $lbl }}">Nationality</label><input name="{{ $p }}_nationality" value="{{ $o($p.'_nationality') }}" class="{{ $inp }}"></div>
                                <div><label class="{{ $lbl }}">Religion</label><input name="{{ $p }}_religion" value="{{ $o($p.'_religion') }}" class="{{ $inp }}"></div>
                                <div><label class="{{ $lbl }}">Educational Attainment</label><input name="{{ $p }}_educational_attainment" value="{{ $o($p.'_educational_attainment') }}" class="{{ $inp }}"></div>
                                <div class="col-span-2"><label class="{{ $lbl }}">Occupation</label><input name="{{ $p }}_occupation" value="{{ $o($p.'_occupation') }}" class="{{ $inp }}"></div>
                                <div class="col-span-2 flex items-center gap-2 pt-1">
                                    <input type="checkbox" name="{{ $p }}_is_deceased" value="1" @checked($o($p.'_is_deceased')) class="rounded border-gray-300 text-indigo-600">
                                    <span class="text-sm text-gray-600">Deceased</span>
                                </div>
                                <div><label class="{{ $lbl }}">Cause of Death</label><input name="{{ $p }}_cause_of_death" value="{{ $o($p.'_cause_of_death') }}" class="{{ $inp }}"></div>
                                <div><label class="{{ $lbl }}">Year of Death</label><input name="{{ $p }}_year_of_death" value="{{ $o($p.'_year_of_death') }}" class="{{ $inp }}"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Siblings --}}
                    <div class="mt-5">
                        <p class="font-semibold text-gray-700 mb-2">Siblings <span class="text-xs text-gray-400">(eldest to youngest)</span></p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @for($i = 0; $i < 6; $i++)
                                @php $s = $sibs->get($i); @endphp
                                <div class="flex gap-2">
                                    <input name="siblings[{{ $i }}][name]" value="{{ old("siblings.$i.name", $s?->name) }}" placeholder="Name of sibling #{{ $i+1 }}" class="{{ $inp }} flex-1">
                                    <select name="siblings[{{ $i }}][sex]" class="{{ $inp }} w-28">
                                        <option value="">Sex</option>
                                        <option value="male"   @selected(old("siblings.$i.sex", $s?->sex)==='male')>Male</option>
                                        <option value="female" @selected(old("siblings.$i.sex", $s?->sex)==='female')>Female</option>
                                    </select>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">
                        <div>
                            <label class="{{ $lbl }}">Parents' Marital Relationship</label>
                            <select name="parents_marital_relationship" class="{{ $inp }}">
                                @foreach([''=>'—','married_living_together'=>'Married & living together','married_separated'=>'Married but separated','annulled'=>'Annulled','single_parent'=>'Single parent','not_married_living_together'=>'Not married but living together','others'=>'Others'] as $k=>$v)
                                    <option value="{{ $k==="'" ? '' : $k }}" @selected($o('parents_marital_relationship')===$k)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div><label class="{{ $lbl }}">If others, specify</label><input name="parents_marital_other" value="{{ $o('parents_marital_other') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Birth Order (e.g. 2nd child)</label><input name="birth_order" value="{{ $o('birth_order') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">No. of siblings gainfully employed</label><input type="number" name="siblings_employed_count" value="{{ $o('siblings_employed_count') }}" class="{{ $inp }}"></div>
                        <div>
                            <label class="{{ $lbl }}">Who finances your schooling?</label>
                            <select name="who_finances_schooling" class="{{ $inp }}">
                                @foreach([''=>'—','parents'=>'Parents','spouse'=>'Spouse','sibling'=>'Sibling(s)','relative'=>'Relative','others'=>'Others'] as $k=>$v)
                                    <option value="{{ $k==="'" ? '' : $k }}" @selected($o('who_finances_schooling')===$k)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div><label class="{{ $lbl }}">If others, specify</label><input name="who_finances_other" value="{{ $o('who_finances_other') }}" class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Weekly Allowance (Php)</label><input name="weekly_allowance" value="{{ $o('weekly_allowance') }}" class="{{ $inp }}"></div>
                        <div class="md:col-span-2">
                            <label class="{{ $lbl }}">Monthly Household/Family Income</label>
                            <select name="monthly_family_income" class="{{ $inp }}">
                                @php $inc = $o('monthly_family_income'); @endphp
                                <option value="">—</option>
                                @foreach(['Less than Php 13,873 – 36,400','Php 36,401 to 63,700','Php 63,701 to 109,200','Php 109,201 to 182,000','Above Php 182,001'] as $band)
                                    <option value="{{ $band }}" @selected($inc===$band)>{{ $band }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="{{ $lbl }}">Nature of residence while studying</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                            @foreach(['family_home'=>'Family home','rented_apartment'=>'Rented apartment','boarding_house'=>'Boarding house','dorm'=>'Dorm','rented_room'=>'Rented room','married_sibling_house'=>'House of married sibling','relatives_house'=>"Relative's house",'others'=>'Others'] as $k=>$v)
                                <label class="flex items-center gap-2 text-sm text-gray-600">
                                    <input type="radio" name="residence_type" value="{{ $k }}" @checked($o('residence_type')===$k) class="text-indigo-600 border-gray-300">{{ $v }}
                                </label>
                            @endforeach
                        </div>
                        <input name="residence_other" value="{{ $o('residence_other') }}" placeholder="If others, specify" class="{{ $inp }} mt-2">
                    </div>
                </section>

                {{-- IV. EQUITY TARGET GROUP --}}
                <section class="bg-white shadow-sm rounded-xl ring-1 ring-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-1">IV. Equity Target Group Affiliation</h3>
                    <p class="text-xs text-gray-500 mb-4">Check all that apply. Submit supporting proof (ID, certification, etc.) at the Guidance Office.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        @php
                            $flags = [
                                'is_pwd'=>'Person with Disability (PWD)','is_ip'=>'Indigenous People (IP)','is_4ps'=>'4Ps Beneficiary',
                                'is_solo_parent'=>'Solo Parent Student','is_child_of_solo_parent'=>'Child of a Solo Parent',
                                'is_orphan'=>'Orphan','is_first_generation'=>'First Generation (first in family in college)',
                                'is_child_of_rebel_returnee'=>'Child of rebel returnee','is_child_of_farmer_fisherfolk'=>'Child of subsistence farmer/fisherfolk',
                                'is_gida'=>'Residing in a GIDA','income_below_10k'=>'Family income below Php 10,000/month',
                            ];
                        @endphp
                        @foreach($flags as $f => $label)
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" name="{{ $f }}" value="1" @checked($o($f)) class="rounded border-gray-300 text-indigo-600">{{ $label }}
                            </label>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="{{ $lbl }}">Child of Solo Parent — living with</label>
                            <select name="solo_parent_living_with" class="{{ $inp }}">
                                <option value="">—</option>
                                <option value="mother" @selected($o('solo_parent_living_with')==='mother')>Mother</option>
                                <option value="father" @selected($o('solo_parent_living_with')==='father')>Father</option>
                            </select>
                        </div>
                        <div><label class="{{ $lbl }}">PWD details (if applicable)</label><input name="pwd_details" value="{{ $o('pwd_details') }}" class="{{ $inp }}"></div>
                        <div class="md:col-span-2"><label class="{{ $lbl }}">Notes on proof/documents</label><input name="equity_proof_notes" value="{{ $o('equity_proof_notes') }}" class="{{ $inp }}"></div>
                    </div>
                </section>

                {{-- VI. CONCERNS --}}
                <section class="bg-white shadow-sm rounded-xl ring-1 ring-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">V. Concerns</h3>
                    @php
                        $yn = function($name, $q) use ($o, $profile) {
                            $val = old($name, $profile->$name);
                            return [$name, $q, $val];
                        };
                    @endphp
                    <div class="space-y-3 text-sm text-gray-700">
                        @foreach([
                            ['willing_to_discuss_concerns','Would you be willing to discuss personal/academic/other concerns with your Guidance Counselor?'],
                            ['has_current_concern','Are you currently experiencing any personal, academic, family, financial, health, or other concern you want the Guidance Office to know about?'],
                            ['consulted_professional','Have you consulted a Medical Doctor / Psychologist / Psychiatrist?'],
                        ] as [$name, $q])
                            @php
                                $val = old($name, $profile->$name);
                                $isYes = ($val === 1 || $val === '1' || $val === true);
                                $isNo  = ($val !== null && $val !== '' && ! $isYes);
                            @endphp
                            <div class="flex items-start justify-between gap-4 border-b border-gray-100 pb-3">
                                <span class="flex-1">{{ $q }}</span>
                                <div class="flex gap-4 shrink-0">
                                    <label class="flex items-center gap-1"><input type="radio" name="{{ $name }}" value="1" @checked($isYes) class="text-indigo-600">Yes</label>
                                    <label class="flex items-center gap-1"><input type="radio" name="{{ $name }}" value="0" @checked($isNo) class="text-indigo-600">No</label>
                                </div>
                            </div>
                        @endforeach
                        <div>
                            <label class="{{ $lbl }}">If you consulted a professional, for what concern?</label>
                            <input name="consulted_professional_details" value="{{ $o('consulted_professional_details') }}" class="{{ $inp }}">
                        </div>
                    </div>
                </section>

                {{-- CERTIFICATION / CONSENT --}}
                <section class="bg-white shadow-sm rounded-xl ring-1 ring-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-3">Data Privacy &amp; Certification</h3>
                    <p class="text-sm text-gray-600 mb-4">
                        I hereby certify that the information provided above is true and correct to the best of my knowledge.
                        I authorize the University Guidance Office and duly authorized personnel to collect, process, use, and
                        maintain my information for legitimate educational, guidance, counseling, and other related University
                        purposes, in accordance with the University Data Privacy Policy and applicable data privacy laws.
                    </p>
                    <label class="flex items-start gap-2 text-sm text-gray-700 mb-4">
                        <input type="checkbox" name="data_privacy_consent" value="1" @checked($o('data_privacy_consent')) required class="mt-0.5 rounded border-gray-300 text-indigo-600">
                        <span>I have read, understood, and agree to the statements above. <span class="text-red-500">*</span></span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div><label class="{{ $lbl }}">Signature over Printed Name <span class="text-red-500">*</span></label><input name="inventory_signature_name" value="{{ $o('inventory_signature_name', $profile->full_name) }}" required class="{{ $inp }}"></div>
                        <div><label class="{{ $lbl }}">Date <span class="text-red-500">*</span></label><input type="date" name="inventory_signed_date" value="{{ $o('inventory_signed_date') ? \Illuminate\Support\Carbon::parse($o('inventory_signed_date'))->format('Y-m-d') : now()->format('Y-m-d') }}" required class="{{ $inp }}"></div>
                    </div>
                </section>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('my-profile.edit') }}" class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm">Submit Inventory</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
