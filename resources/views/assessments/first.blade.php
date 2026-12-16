@extends('layouts.app')

@section('title', 'Asesmen Pegawai - ICBS Payakumbuh')

@section('content')

<main class="relative min-h-screen overflow-hidden bg-[#F4F7FA] py-8 sm:py-12 lg:py-20">

    {{-- Background Doodles --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <svg class="absolute -left-16 top-10 h-64 w-64 text-[#17365D]/15" viewBox="0 0 200 200" fill="none">
            <path d="M40 120C65 95 75 55 115 45C145 38 165 55 155 80C145 105 105 110 85 135C70 154 50 155 40 140C35 133 35 126 40 120Z" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
            <path d="M65 130C90 115 110 90 125 65" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <circle cx="145" cy="48" r="6" stroke="currentColor" stroke-width="3"/>
        </svg>

        <svg class="absolute -right-10 top-28 h-72 w-72 text-[#F15A24]/15" viewBox="0 0 240 240" fill="none">
            <path d="M50 145C70 125 85 115 105 118C125 121 130 145 150 145C170 145 175 115 195 105" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
            <path d="M70 85C85 70 105 72 115 88C125 104 145 105 158 88" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
            <circle cx="60" cy="75" r="8" stroke="currentColor" stroke-width="3"/>
            <path d="M175 55L182 68L197 70L186 80L189 95L175 88L161 95L164 80L153 70L168 68L175 55Z" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/>
        </svg>

        <svg class="absolute -left-16 top-[48%] h-60 w-60 text-[#F15A24]/15" viewBox="0 0 240 240" fill="none">
            <circle cx="115" cy="115" r="55" stroke="currentColor" stroke-width="4"/>
            <path d="M115 75V115L140 130" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M75 165C90 180 110 185 130 182" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>

        <svg class="absolute -right-12 top-[52%] h-64 w-64 text-[#17365D]/15" viewBox="0 0 240 240" fill="none">
            <path d="M55 150C75 130 95 120 115 125C135 130 145 150 165 145C180 141 185 125 195 110" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
            <path d="M70 85L85 70L100 85L115 70L130 85" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="165" cy="75" r="10" stroke="currentColor" stroke-width="3"/>
        </svg>

        <svg class="absolute -left-12 bottom-10 h-72 w-72 text-[#F15A24]/15" viewBox="0 0 240 240" fill="none">
            <rect x="50" y="65" width="115" height="90" rx="12" stroke="currentColor" stroke-width="4"/>
            <path d="M65 95H150M65 120H125" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
            <path d="M90 155V180M125 155V180" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
            <circle cx="178" cy="65" r="12" stroke="currentColor" stroke-width="3"/>
        </svg>

        <svg class="absolute -right-14 bottom-0 h-72 w-72 text-[#17365D]/15" viewBox="0 0 260 260" fill="none">
            <path d="M65 180C90 150 105 135 130 135C155 135 165 155 190 155" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
            <path d="M85 105L105 85L125 105L145 85L165 105" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="65" cy="180" r="7" fill="currentColor"/>
            <circle cx="190" cy="155" r="7" fill="currentColor"/>
        </svg>
    </div>

    {{-- Main Content --}}
    <div class="relative mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <header class="mb-8 text-center">

                {{-- Logo SDM: Berdiri Sendiri --}}
                <div class="mb-3 flex justify-center">
                    <img
                        src="{{ asset('pictures/sdm.png') }}"
                        alt="Logo SDM ICBS"
                        class="h-16 w-auto object-contain"
                    >
                </div>

                {{-- Badge ICBS Payakumbuh --}}
                <div class="mb-5 inline-flex items-center rounded-full border border-[#17365D]/10 bg-white px-6 py-3 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#17365D]">
                        ICBS Payakumbuh
                    </span>
                </div>

                <h1 class="text-3xl font-extrabold tracking-tight text-[#17365D] sm:text-4xl">
                    Asesmen Pegawai
                </h1>
            </header>

        {{-- NOTIFIKASI SUKSES --}}
        @if (session('success'))
            <div id="successMessage" class="mb-6 rounded-xl border border-green-200 bg-green-50 p-5 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12l5 5L20 7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-green-800">Berhasil!</p>
                        <p class="mt-1 text-sm leading-relaxed text-green-700">
                            {{ session('success') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- NOTIFIKASI VALIDASI --}}
        @if ($errors->any())
            <div id="errorMessage" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 8v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-red-800">Formulir belum berhasil dikirim</p>
                        <p class="mt-1 text-sm text-red-700">
                            Mohon periksa kembali bagian berikut:
                        </p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Form Card --}}
        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-[0_12px_45px_rgba(23,54,93,0.07)]">

            <div class="h-1.5 bg-gradient-to-r from-[#17365D] via-[#17365D] to-[#F15A24]"></div>

            <div class="p-6 sm:p-9">

                <p class="border-b border-gray-100 pb-6 text-xs font-bold uppercase tracking-wider leading-relaxed text-[#F15A24]">
                    Silakan lengkapi formulir asesmen sesuai dengan kondisi dan data diri Asatidz/Zah.
                </p>

                <form action="{{ route('assessments.first.store') }}"
                      method="POST"
                      id="assessmentForm"
                      class="mt-7 space-y-8">

                    @csrf

                    {{-- IDENTITAS PEGAWAI --}}
                    <div class="space-y-5">

                        <div class="relative">
                            <label for="employeeSearch" class="mb-2 block text-sm font-semibold text-gray-700">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="employeeSearch"
                                autocomplete="off"
                                placeholder="Cari nama pegawai..."
                                value=""
                                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10"
                            >

                            <input
                                type="hidden"
                                name="employee_id"
                                id="employee_id"
                                value="{{ old('employee_id') }}"
                            >

                            <div id="employeeDropdown"
                                 class="absolute z-20 mt-2 hidden max-h-60 w-full overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-xl">
                            </div>

                            @error('employee_id')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            @if ($employees->isEmpty())
                                <p class="mt-2 text-xs text-red-600">
                                    Data pegawai belum tersedia. Silakan hubungi administrator.
                                </p>
                            @endif
                        </div>

                        {{-- IDENTITAS OTOMATIS --}}
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-700">Jenis Kelamin</label>
                                <input type="text" id="employeeGender" readonly placeholder="Jenis Kelamin"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600 outline-none">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-700">Kelompok Jabatan</label>
                                <input type="text" id="employeeJobGroup" readonly placeholder="Kelompok Jabatan"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600 outline-none">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-700">Kompleks Penugasan</label>
                                <input type="text" id="employeeComplex" readonly placeholder="Kompleks Penugasan"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600 outline-none">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-700">NIPic</label>
                                <input type="text" id="employeeNipic" readonly placeholder="NIPic"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-600 outline-none">
                            </div>
                        </div>
                    </div>

                    {{-- PERTANYAAN 1 --}}
                    <div>
                        <p class="mb-3 text-sm font-semibold leading-relaxed text-gray-800">
                            Apakah Saudara/i akan melanjutkan masa kerja pada Semester Genap (Januari - Juni) TP 2026/2027 mendatang?
                            <span class="text-red-500">*</span>
                        </p>

                        <div class="flex flex-wrap gap-3">
                            @foreach (['YA', 'TIDAK'] as $option)
                                <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:border-[#17365D] has-[:checked]:border-[#17365D] has-[:checked]:bg-[#17365D]/5">
                                    <input type="radio" name="will_continue_working" value="{{ $option }}" required
                                        class="accent-[#17365D]"
                                        {{ old('will_continue_working') === $option ? 'checked' : '' }}>
                                    {{ $option }}
                                </label>
                            @endforeach
                        </div>

                        @error('will_continue_working')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PERTANYAAN 2 --}}
                    <div id="reasonContainer" class="hidden">
                        <label for="reason_not_continuing" class="mb-2 block text-sm font-semibold text-gray-800">
                            Sebutkan alasannya. <span class="text-red-500">*</span>
                        </label>

                        <textarea name="reason_not_continuing" id="reason_not_continuing" rows="3"
                            placeholder="Tuliskan alasan Saudara/i..."
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10">{{ old('reason_not_continuing') }}</textarea>

                        @error('reason_not_continuing')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PERTANYAAN 3 --}}
                    <div>
                        <p class="mb-3 text-sm font-semibold leading-relaxed text-gray-800">
                            Apakah Saudara/i saat ini sedang atau akan (pada semester depan) melanjutkan studi di Perguruan Tinggi?
                            <span class="text-red-500">*</span>
                        </p>

                        <div class="flex flex-wrap gap-3">
                            @foreach (['YA', 'TIDAK'] as $option)
                                <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:border-[#17365D] has-[:checked]:border-[#17365D] has-[:checked]:bg-[#17365D]/5">
                                    <input type="radio" name="will_continue_study" value="{{ $option }}" required
                                        class="accent-[#17365D]"
                                        {{ old('will_continue_study') === $option ? 'checked' : '' }}>
                                    {{ $option }}
                                </label>
                            @endforeach
                        </div>

                        @error('will_continue_study')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PERTANYAAN 4 --}}
                    <div id="studyContainer" class="hidden">
                        <label for="study_details" class="mb-2 block text-sm font-semibold text-gray-800">
                            Jenjang pendidikan dan nama perguruan tinggi
                            <span class="text-red-500">*</span>
                        </label>

                        <textarea name="study_details" id="study_details" rows="3"
                            placeholder="Contoh: S2 - Universitas Andalas"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10">{{ old('study_details') }}</textarea>

                        @error('study_details')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PERTANYAAN 5 --}}
                    <div>
                        <p class="mb-3 text-sm font-semibold leading-relaxed text-gray-800">
                            Apakah Saudara/i sedang atau akan mengikuti tes seleksi CPNS, PPPK, BUMN, atau lowongan kerja pada instansi/lembaga lain dalam 1 tahun ke depan?
                            <span class="text-red-500">*</span>
                        </p>

                        <div class="flex flex-wrap gap-3">
                            @foreach (['YA', 'TIDAK'] as $option)
                                <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:border-[#17365D] has-[:checked]:border-[#17365D] has-[:checked]:bg-[#17365D]/5">
                                    <input type="radio" name="will_apply_elsewhere" value="{{ $option }}" required
                                        class="accent-[#17365D]"
                                        {{ old('will_apply_elsewhere') === $option ? 'checked' : '' }}>
                                    {{ $option }}
                                </label>
                            @endforeach
                        </div>

                        @error('will_apply_elsewhere')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PERTANYAAN 6 --}}
                    <div id="applicationContainer" class="hidden">
                        <label for="application_details" class="mb-2 block text-sm font-semibold text-gray-800">
                            Instansi dan Formasi yang Ustadz/zah ambil
                            <span class="text-red-500">*</span>
                        </label>

                        <textarea name="application_details" id="application_details" rows="3"
                            placeholder="Tuliskan nama instansi dan formasi yang dituju..."
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10">{{ old('application_details') }}</textarea>

                        @error('application_details')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PERNYATAAN --}}
                    <div class="space-y-4 border-t border-gray-100 pt-7">

                        <label class="flex cursor-pointer gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-[#17365D]/40">
                            <input type="checkbox" name="data_confirmed" value="1" required
                                class="mt-1 h-4 w-4 shrink-0 accent-[#17365D]"
                                {{ old('data_confirmed') ? 'checked' : '' }}>

                            <span class="text-sm leading-relaxed text-gray-700">
                                Saya telah membaca kembali setiap jawaban untuk memastikan kebenaran isiannya sesuai dengan pertanyaan dan kondisi saya saat ini.
                                <span class="text-red-500">*</span>
                            </span>
                        </label>

                        @error('data_confirmed')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <label class="flex cursor-pointer gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-[#17365D]/40">
                            <input type="checkbox" name="data_declaration_agreed" value="1" required
                                class="mt-1 h-4 w-4 shrink-0 accent-[#17365D]"
                                {{ old('data_declaration_agreed') ? 'checked' : '' }}>

                            <span class="text-sm leading-relaxed text-gray-700">
                                Bismillah. Dengan ini saya menyatakan bahwa data yang saya isi benar adanya, dan jika ternyata di kemudian hari ditemukan kesalahan pada data ini baik yang disengaja ataupun tidak disengaja maka saya bersedia menerima sanksi dan risiko yang ditimbulkan karenanya.
                                <span class="text-red-500">*</span>
                            </span>
                        </label>

                        @error('data_declaration_agreed')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- SUBMIT --}}
                    <div class="border-t border-gray-100 pt-6">
                        <button type="submit" id="submitButton"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#17365D] px-6 py-4 text-sm font-bold text-white shadow-lg shadow-[#17365D]/15 transition hover:bg-[#102945] focus:outline-none focus:ring-4 focus:ring-[#17365D]/20 disabled:cursor-not-allowed disabled:opacity-60">

                            <span id="submitButtonText">Kirim Formulir Asesmen</span>

                            <svg id="submitButtonIcon" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        <p class="mt-3 text-center text-xs text-gray-400">
                            Pastikan seluruh jawaban telah diisi dengan benar sebelum mengirim formulir.
                        </p>
                    </div>

                </form>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="mt-7 text-center">
            <p class="text-xs text-gray-400">
                ICBS Payakumbuh &copy; {{ date('Y') }}
            </p>
        </footer>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // DATA PEGAWAI DARI DATABASE
    const employees = @json($employees);

    const searchInput = document.getElementById('employeeSearch');
    const employeeIdInput = document.getElementById('employee_id');
    const dropdown = document.getElementById('employeeDropdown');

    const genderInput = document.getElementById('employeeGender');
    const jobGroupInput = document.getElementById('employeeJobGroup');
    const complexInput = document.getElementById('employeeComplex');
    const nipicInput = document.getElementById('employeeNipic');

    const form = document.getElementById('assessmentForm');
    const submitButton = document.getElementById('submitButton');
    const submitButtonText = document.getElementById('submitButtonText');

    // PENCARIAN PEGAWAI
    function renderEmployees(keyword = '') {
        const query = keyword.toLowerCase().trim();

        const filtered = employees.filter(employee =>
            (employee.name || '').toLowerCase().includes(query) ||
            (employee.nipic || '').toLowerCase().includes(query)
        );

        dropdown.innerHTML = '';

        if (filtered.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'px-4 py-3 text-sm text-gray-400';
            empty.textContent = employees.length === 0
                ? 'Data pegawai belum tersedia.'
                : 'Pegawai tidak ditemukan.';

            dropdown.appendChild(empty);
        } else {
            filtered.forEach(employee => {
                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'block w-full border-b border-gray-100 px-4 py-3 text-left hover:bg-[#F4F7FA]';

                const name = document.createElement('span');
                name.className = 'block text-sm font-semibold text-[#17365D]';
                name.textContent = employee.name || '-';

                const detail = document.createElement('span');
                detail.className = 'mt-1 block text-xs text-gray-400';
                detail.textContent = `${employee.nipic || '-'} • ${employee.assigned_complex || '-'}`;

                button.append(name, detail);

                button.addEventListener('click', function () {
                    selectEmployee(employee);
                });

                dropdown.appendChild(button);
            });
        }

        dropdown.classList.remove('hidden');
    }

    // PILIH PEGAWAI
    function selectEmployee(employee) {
        searchInput.value = employee.name || '';
        employeeIdInput.value = employee.id;

        genderInput.value = employee.gender || '';
        jobGroupInput.value = employee.job_group || '';
        complexInput.value = employee.assigned_complex || '';
        nipicInput.value = employee.nipic || '';

        dropdown.classList.add('hidden');
        searchInput.classList.remove('border-red-500');
    }

    // HAPUS IDENTITAS JIKA NAMA DIUBAH
    function clearEmployee() {
        employeeIdInput.value = '';

        genderInput.value = '';
        jobGroupInput.value = '';
        complexInput.value = '';
        nipicInput.value = '';
    }

    searchInput.addEventListener('focus', function () {
        renderEmployees(this.value);
    });

    searchInput.addEventListener('input', function () {
        clearEmployee();
        renderEmployees(this.value);
    });

    document.addEventListener('click', function (event) {
        if (
            !searchInput.contains(event.target) &&
            !dropdown.contains(event.target)
        ) {
            dropdown.classList.add('hidden');
        }
    });

    // PULIHKAN PEGAWAI SETELAH VALIDASI GAGAL
    const oldEmployeeId = employeeIdInput.value;

    if (oldEmployeeId) {
        const oldEmployee = employees.find(employee =>
            String(employee.id) === String(oldEmployeeId)
        );

        if (oldEmployee) {
            selectEmployee(oldEmployee);
        }
    }

    // PERTANYAAN LANJUTAN
    function toggleField(radioName, containerId, textareaId, expectedValue) {
        const selected = document.querySelector(
            `input[name="${radioName}"]:checked`
        );

        const container = document.getElementById(containerId);
        const textarea = document.getElementById(textareaId);

        const visible = selected && selected.value === expectedValue;

        container.classList.toggle('hidden', !visible);
        textarea.required = Boolean(visible);
    }

    function updateConditionalFields() {
        toggleField(
            'will_continue_working',
            'reasonContainer',
            'reason_not_continuing',
            'TIDAK'
        );

        toggleField(
            'will_continue_study',
            'studyContainer',
            'study_details',
            'YA'
        );

        toggleField(
            'will_apply_elsewhere',
            'applicationContainer',
            'application_details',
            'YA'
        );
    }

    document.querySelectorAll(
        'input[name="will_continue_working"], input[name="will_continue_study"], input[name="will_apply_elsewhere"]'
    ).forEach(input => {
        input.addEventListener('change', updateConditionalFields);
    });

    updateConditionalFields();

    // VALIDASI DAN STATUS PENGIRIMAN
    form.addEventListener('submit', function (event) {

        if (!employeeIdInput.value) {
            event.preventDefault();

            searchInput.focus();
            searchInput.classList.add('border-red-500');

            alert('Silakan pilih nama pegawai dari daftar pencarian terlebih dahulu.');

            return;
        }

        // Cegah pengiriman berulang
        submitButton.disabled = true;
        submitButtonText.textContent = 'Mengirim formulir...';
    });

    // ARAHKAN KE NOTIFIKASI JIKA ADA PESAN
    const errorMessage = document.getElementById('errorMessage');
    const successMessage = document.getElementById('successMessage');

    if (errorMessage || successMessage) {
        const message = errorMessage || successMessage;

        setTimeout(() => {
            message.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }, 200);
    }

});
</script>

@endsection