@php
    $editing = isset($candidate) && $candidate !== null;
    $isAdmin = $isAdmin ?? false;

    $educations = old('educations');
    if ($educations === null) {
        $educations = $editing
            ? $candidate->educations->map(fn ($edu) => [
                'qualification' => $edu->qualification,
                'field_of_study' => $edu->field_of_study,
                'institution' => $edu->institution,
                'start_year' => $edu->start_year,
                'end_year' => $edu->end_year,
                'is_highest' => $edu->is_highest,
            ])->all()
            : [['qualification' => '', 'field_of_study' => '', 'institution' => '', 'start_year' => '', 'end_year' => '', 'is_highest' => false]];
    }

    $experiences = old('experiences');
    if ($experiences === null) {
        $experiences = $editing
            ? $candidate->experiences->map(fn ($exp) => [
                'organization' => $exp->organization,
                'job_title' => $exp->job_title,
                'description' => $exp->description,
                'start_date' => $exp->start_date?->format('Y-m-d'),
                'end_date' => $exp->end_date?->format('Y-m-d'),
                'is_current' => $exp->is_current,
            ])->all()
            : [['organization' => '', 'job_title' => '', 'description' => '', 'start_date' => '', 'end_date' => '', 'is_current' => false]];
    }

    $selectedElectionId = old('election_id', $candidate->election_id ?? $defaultElectionId ?? '');
    $selectedPositionId = old('position_id', $candidate->position_id ?? '');
    $selectedPartyId = old('political_party_id', $candidate->political_party_id ?? '');
    $selectedRegionId = old('region_id', $candidate->region_id ?? '');
    $selectedProvinceId = old('province_id', $candidate->province_id ?? '');
    $selectedCityId = old('city_municipality_id', $candidate->city_municipality_id ?? '');
    $selectedBarangayId = old('barangay_id', $candidate->barangay_id ?? '');
@endphp

<form method="POST"
      action="{{ $action }}"
      enctype="multipart/form-data"
      data-geography-form
      data-provinces-url="{{ route('geography.provinces') }}"
      data-cities-url="{{ route('geography.cities') }}"
      data-barangays-url="{{ route('geography.barangays') }}"
      class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    {{-- 1. Election Information --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
        <div class="border-b border-slate-100 pb-3">
            <h2 class="text-base font-semibold text-civic-950">1. Election Information</h2>
            <p class="text-xs text-slate-500">Select the election event and elective position the candidate is contesting.</p>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="election_id" class="block text-sm font-medium text-slate-700 mb-1">Election <span class="text-rose-600">*</span></label>
                <select id="election_id" name="election_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                    <option value="">-- Select Election --</option>
                    @foreach ($elections as $election)
                        <option value="{{ $election->id }}" @selected((string) $selectedElectionId === (string) $election->id)>
                            {{ $election->name }} ({{ $election->status->label() }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="position_id" class="block text-sm font-medium text-slate-700 mb-1">Position <span class="text-rose-600">*</span></label>
                <select id="position_id" name="position_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                    <option value="">-- Select Position --</option>
                    @foreach ($positions as $position)
                        <option value="{{ $position->id }}" data-level="{{ $position->level->value }}" @selected((string) $selectedPositionId === (string) $position->id)>
                            {{ $position->name }} ({{ $position->level->label() }} Level)
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        @if ($isAdmin && $editing && isset($statuses))
            <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Candidate Status</label>
                    <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected(old('status', $candidate->status->value) === $statusOption->value)>
                                {{ $statusOption->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status_remarks" class="block text-sm font-medium text-slate-700 mb-1">Status Change Remarks (Optional)</label>
                    <input id="status_remarks" name="status_remarks" type="text" value="{{ old('status_remarks') }}" placeholder="Reason if changing status"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                </div>
            </div>
        @endif
    </section>

    {{-- 2. Candidate Personal Information --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
        <div class="border-b border-slate-100 pb-3">
            <h2 class="text-base font-semibold text-civic-950">2. Candidate Personal Information</h2>
            <p class="text-xs text-slate-500">Official legal name and contact information of the candidate.</p>
        </div>

        <div class="grid sm:grid-cols-4 gap-4">
            <div>
                <label for="first_name" class="block text-sm font-medium text-slate-700 mb-1">First Name <span class="text-rose-600">*</span></label>
                <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $candidate->first_name ?? '') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>
            <div>
                <label for="middle_name" class="block text-sm font-medium text-slate-700 mb-1">Middle Name</label>
                <input id="middle_name" name="middle_name" type="text" value="{{ old('middle_name', $candidate->middle_name ?? '') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>
            <div>
                <label for="last_name" class="block text-sm font-medium text-slate-700 mb-1">Last Name <span class="text-rose-600">*</span></label>
                <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $candidate->last_name ?? '') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>
            <div>
                <label for="suffix" class="block text-sm font-medium text-slate-700 mb-1">Suffix</label>
                <input id="suffix" name="suffix" type="text" value="{{ old('suffix', $candidate->suffix ?? '') }}" placeholder="Jr., III"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>
        </div>

        <div class="grid sm:grid-cols-4 gap-4">
            <div>
                <label for="birth_date" class="block text-sm font-medium text-slate-700 mb-1">Birth Date</label>
                <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', $editing ? $candidate->birth_date?->format('Y-m-d') : '') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>
            <div>
                <label for="occupation" class="block text-sm font-medium text-slate-700 mb-1">Occupation</label>
                <input id="occupation" name="occupation" type="text" value="{{ old('occupation', $candidate->occupation ?? '') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>
            <div>
                <label for="contact_number" class="block text-sm font-medium text-slate-700 mb-1">Contact Number</label>
                <input id="contact_number" name="contact_number" type="text" value="{{ old('contact_number', $candidate->contact_number ?? '') }}" placeholder="+639..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>
            <div>
                <label for="contact_email" class="block text-sm font-medium text-slate-700 mb-1">Contact Email</label>
                <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $candidate->contact_email ?? '') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
            </div>
        </div>

        <div>
            <label for="residential_address" class="block text-sm font-medium text-slate-700 mb-1">Residential Address</label>
            <input id="residential_address" name="residential_address" type="text" value="{{ old('residential_address', $candidate->residential_address ?? '') }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
        </div>
    </section>

    {{-- 3. Political Party --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
        <div class="border-b border-slate-100 pb-3">
            <h2 class="text-base font-semibold text-civic-950">3. Political Party</h2>
            <p class="text-xs text-slate-500">Leave blank to register as an Independent candidate.</p>
        </div>

        <div class="max-w-xl">
            <label for="political_party_id" class="block text-sm font-medium text-slate-700 mb-1">Political Party / Coalition</label>
            <select id="political_party_id" name="political_party_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                <option value="">Independent (No Political Party)</option>
                @foreach ($politicalParties as $party)
                    <option value="{{ $party->id }}" @selected((string) $selectedPartyId === (string) $party->id)>
                        {{ $party->name }}@if ($party->abbreviation) ({{ $party->abbreviation }})@endif
                    </option>
                @endforeach
            </select>
        </div>
    </section>

    {{-- 4. Geographical Information --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
        <div class="border-b border-slate-100 pb-3">
            <h2 class="text-base font-semibold text-civic-950">4. Geographical Information</h2>
            <p id="position-geography-hint" class="text-xs text-civic-800 bg-civic-50 border border-civic-100 rounded-lg px-3 py-2 mt-2">
                Select a position to see the required Philippine geographical scope.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="region_id" class="block text-sm font-medium text-slate-700 mb-1">Region <span class="text-rose-600">*</span></label>
                <select id="region_id" name="region_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                    <option value="">-- Select Region --</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region->id }}" @selected((string) $selectedRegionId === (string) $region->id)>
                            {{ $region->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="province_id" class="block text-sm font-medium text-slate-700 mb-1">Province</label>
                <select id="province_id" name="province_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                    <option value="">{{ ($selectedRegionId && $provinces->isEmpty()) ? 'No Province (Independent Cities / NCR)' : '-- Select Province --' }}</option>
                    @foreach ($provinces as $province)
                        <option value="{{ $province->id }}" @selected((string) $selectedProvinceId === (string) $province->id)>
                            {{ $province->name }}
                        </option>
                    @endforeach
                    @if ($hasIndependentCities && $provinces->isNotEmpty())
                        <option value="" @selected($selectedProvinceId === null || $selectedProvinceId === '')>Independent Cities (No Province)</option>
                    @endif
                </select>
            </div>

            <div>
                <label for="city_municipality_id" class="block text-sm font-medium text-slate-700 mb-1">City / Municipality</label>
                <select id="city_municipality_id" name="city_municipality_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                    <option value="">-- Select City / Municipality --</option>
                    @foreach ($citiesMunicipalities as $city)
                        <option value="{{ $city->id }}" @selected((string) $selectedCityId === (string) $city->id)>
                            {{ $city->name }} ({{ $city->type }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="barangay_id" class="block text-sm font-medium text-slate-700 mb-1">Barangay</label>
                <select id="barangay_id" name="barangay_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">
                    <option value="">-- Select Barangay --</option>
                    @foreach ($barangays as $barangay)
                        <option value="{{ $barangay->id }}" @selected((string) $selectedBarangayId === (string) $barangay->id)>
                            {{ $barangay->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </section>

    {{-- 5. Educational Background --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4" data-repeater data-next-index="{{ count($educations) }}">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-civic-950">5. Educational Background</h2>
                <p class="text-xs text-slate-500">Add one or more academic qualifications attained by the candidate.</p>
            </div>
            <button type="button" data-repeater-add class="px-3 py-1.5 rounded-lg bg-civic-50 text-civic-800 border border-civic-200 text-xs font-semibold hover:bg-civic-100 transition cursor-pointer">
                + Add Education
            </button>
        </div>

        <div data-repeater-list class="space-y-4">
            @foreach ($educations as $idx => $edu)
                <div data-repeater-item class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Qualification / Degree</label>
                            <input type="text" name="educations[{{ $idx }}][qualification]" value="{{ $edu['qualification'] ?? '' }}" placeholder="e.g., Bachelor of Laws"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Field of Study</label>
                            <input type="text" name="educations[{{ $idx }}][field_of_study]" value="{{ $edu['field_of_study'] ?? '' }}" placeholder="e.g., Political Science"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">School / Institution</label>
                            <input type="text" name="educations[{{ $idx }}][institution]" value="{{ $edu['institution'] ?? '' }}" placeholder="e.g., University of the Philippines"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Start Year</label>
                                <input type="number" name="educations[{{ $idx }}][start_year]" value="{{ $edu['start_year'] ?? '' }}" min="1940" max="2100"
                                       class="w-28 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">End Year</label>
                                <input type="number" name="educations[{{ $idx }}][end_year]" value="{{ $edu['end_year'] ?? '' }}" min="1940" max="2100"
                                       class="w-28 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 pt-5">
                                <input type="checkbox" name="educations[{{ $idx }}][is_highest]" value="1" @checked(! empty($edu['is_highest'])) class="rounded border-slate-300 text-civic-800">
                                <span>Highest Attainment</span>
                            </label>
                        </div>
                        <button type="button" data-repeater-remove class="text-xs font-medium text-rose-600 hover:text-rose-800 pt-4 cursor-pointer">
                            Remove
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <template data-repeater-template>
            <div data-repeater-item class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                <div class="grid sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Qualification / Degree</label>
                        <input type="text" name="educations[__INDEX__][qualification]" placeholder="e.g., Bachelor of Laws"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Field of Study</label>
                        <input type="text" name="educations[__INDEX__][field_of_study]" placeholder="e.g., Political Science"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">School / Institution</label>
                        <input type="text" name="educations[__INDEX__][institution]" placeholder="e.g., University of the Philippines"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Start Year</label>
                            <input type="number" name="educations[__INDEX__][start_year]" min="1940" max="2100"
                                   class="w-28 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">End Year</label>
                            <input type="number" name="educations[__INDEX__][end_year]" min="1940" max="2100"
                                   class="w-28 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 pt-5">
                            <input type="checkbox" name="educations[__INDEX__][is_highest]" value="1" class="rounded border-slate-300 text-civic-800">
                            <span>Highest Attainment</span>
                        </label>
                    </div>
                    <button type="button" data-repeater-remove class="text-xs font-medium text-rose-600 hover:text-rose-800 pt-4 cursor-pointer">
                        Remove
                    </button>
                </div>
            </div>
        </template>
    </section>

    {{-- 6. Employment History --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4" data-repeater data-next-index="{{ count($experiences) }}">
        <div class="border-b border-slate-100 pb-3 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-civic-950">6. Employment &amp; Public Service History</h2>
                <p class="text-xs text-slate-500">Record relevant government service or private sector employment.</p>
            </div>
            <button type="button" data-repeater-add class="px-3 py-1.5 rounded-lg bg-civic-50 text-civic-800 border border-civic-200 text-xs font-semibold hover:bg-civic-100 transition cursor-pointer">
                + Add Experience
            </button>
        </div>

        <div data-repeater-list class="space-y-4">
            @foreach ($experiences as $idx => $exp)
                <div data-repeater-item class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Organization / Agency</label>
                            <input type="text" name="experiences[{{ $idx }}][organization]" value="{{ $exp['organization'] ?? '' }}" placeholder="e.g., Office of the City Mayor"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Job Title / Role</label>
                            <input type="text" name="experiences[{{ $idx }}][job_title]" value="{{ $exp['job_title'] ?? '' }}" placeholder="e.g., City Councilor"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-3 items-end">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Start Date</label>
                            <input type="date" name="experiences[{{ $idx }}][start_date]" value="{{ $exp['start_date'] ?? '' }}"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">End Date</label>
                            <input type="date" name="experiences[{{ $idx }}][end_date]" value="{{ $exp['end_date'] ?? '' }}" data-end-date
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm disabled:bg-slate-200">
                        </div>
                        <div class="flex items-center justify-between pb-1.5">
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                                <input type="checkbox" name="experiences[{{ $idx }}][is_current]" value="1" data-is-current @checked(! empty($exp['is_current'])) class="rounded border-slate-300 text-civic-800">
                                <span>Currently Serving</span>
                            </label>
                            <button type="button" data-repeater-remove class="text-xs font-medium text-rose-600 hover:text-rose-800 cursor-pointer">
                                Remove
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Role Description</label>
                        <textarea name="experiences[{{ $idx }}][description]" rows="2" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">{{ $exp['description'] ?? '' }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>

        <template data-repeater-template>
            <div data-repeater-item class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Organization / Agency</label>
                        <input type="text" name="experiences[__INDEX__][organization]" placeholder="e.g., Office of the City Mayor"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Job Title / Role</label>
                        <input type="text" name="experiences[__INDEX__][job_title]" placeholder="e.g., City Councilor"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid sm:grid-cols-3 gap-3 items-end">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Start Date</label>
                        <input type="date" name="experiences[__INDEX__][start_date]"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">End Date</label>
                        <input type="date" name="experiences[__INDEX__][end_date]" data-end-date
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm disabled:bg-slate-200">
                    </div>
                    <div class="flex items-center justify-between pb-1.5">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                            <input type="checkbox" name="experiences[__INDEX__][is_current]" value="1" data-is-current class="rounded border-slate-300 text-civic-800">
                            <span>Currently Serving</span>
                        </label>
                        <button type="button" data-repeater-remove class="text-xs font-medium text-rose-600 hover:text-rose-800 cursor-pointer">
                            Remove
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Role Description</label>
                    <textarea name="experiences[__INDEX__][description]" rows="2" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"></textarea>
                </div>
            </div>
        </template>
    </section>

    {{-- 7. Candidate Photo & 8. Biography --}}
    <div class="grid lg:grid-cols-3 gap-6">
        <section class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-semibold text-civic-950">7. Candidate Photo</h2>
                <p class="text-xs text-slate-500">JPG, PNG, or WebP up to 2 MB. Stored securely outside public directory.</p>
            </div>

            <div class="flex flex-col items-center gap-4">
                <div class="w-36 h-36 rounded-xl border border-slate-200 bg-slate-100 overflow-hidden flex items-center justify-center">
                    <img data-photo-preview
                         src="{{ ($editing && $candidate->photo) ? route('candidates.photo', $candidate) : '' }}"
                         alt="Candidate photo preview"
                         class="w-full h-full object-cover {{ ($editing && $candidate->photo) ? '' : 'hidden' }}">
                    <span data-photo-placeholder class="text-xs text-slate-400 text-center px-3 {{ ($editing && $candidate->photo) ? 'hidden' : '' }}">
                        No Photo Selected
                    </span>
                </div>

                <button type="button" data-camera-open aria-controls="candidate-camera-container"
                        class="rounded-lg border border-civic-700 px-4 py-2 text-sm font-medium text-civic-700 hover:bg-civic-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-civic-700 focus-visible:ring-offset-2 transition cursor-pointer">
                    Open Camera
                </button>

                <div id="candidate-camera-container" data-camera-container class="hidden w-full space-y-3">
                    <video data-camera-video autoplay muted playsinline aria-label="Live candidate photo preview"
                           class="mx-auto aspect-square w-full max-w-sm rounded-lg bg-black object-cover"></video>
                    <div class="flex justify-center gap-3">
                        <button type="button" data-camera-capture disabled
                                class="rounded-lg bg-civic-800 px-4 py-2 text-sm font-semibold text-white hover:bg-civic-900 disabled:cursor-not-allowed disabled:opacity-50 transition cursor-pointer">
                            Capture Photo
                        </button>
                        <button type="button" data-camera-close
                                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                            Close Camera
                        </button>
                    </div>
                </div>

                <p data-camera-message role="status" aria-live="polite" class="hidden w-full text-center text-xs"></p>

                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" data-photo-input
                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-civic-50 file:text-civic-800 hover:file:bg-civic-100">

                @if ($editing && $candidate->photo)
                    <label class="inline-flex items-center gap-2 text-xs text-rose-700">
                        <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300 text-rose-600">
                        <span>Remove existing photo</span>
                    </label>
                @endif
            </div>
        </section>

        <section class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-semibold text-civic-950">8. Biography &amp; Platform Summary</h2>
                <p class="text-xs text-slate-500">Provide an overview of the candidate's background, advocacies, and legislative priorities.</p>
            </div>

            <div>
                <label for="biography" class="block text-sm font-medium text-slate-700 mb-1">Biography</label>
                <textarea id="biography" name="biography" rows="7"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-civic-700 focus:ring-2 focus:ring-civic-700/20 focus:outline-none">{{ old('biography', $candidate->biography ?? '') }}</textarea>
            </div>
        </section>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ $cancelUrl }}" class="px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
            Cancel
        </a>
        <button type="submit" class="px-6 py-2.5 rounded-lg bg-civic-900 text-white text-sm font-semibold hover:bg-civic-800 transition shadow-sm cursor-pointer">
            {{ $editing ? 'Save Changes' : 'Save Candidate Profile' }}
        </button>
    </div>
</form>
