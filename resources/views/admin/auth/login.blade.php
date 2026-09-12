<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login Admin — Karir ICBS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="min-h-screen bg-[#F8FAFC]">

    <main class="flex min-h-screen items-center justify-center px-6 py-12">

        <div class="w-full max-w-md">

            {{-- Logo --}}
            <div class="mb-8 text-center">

                <img
                    src="{{ asset('pictures/sdm.png') }}"
                    alt="Logo SDM ICBS"
                    class="mx-auto h-20 w-auto object-contain"
                >

                <h1 class="mt-5 text-2xl font-bold text-[#17365D]">
                    Admin Karir ICBS
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Silakan masuk untuk mengakses panel admin.
                </p>

            </div>


            {{-- Login Card --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">

                <form
                    method="POST"
                    action="{{ route('admin.login.submit') }}"
                    class="space-y-5"
                >

                    @csrf


                    {{-- User ID --}}
                    <div>

                        <label
                            for="user_id"
                            class="block text-sm font-medium text-[#17365D]"
                        >
                            User ID
                        </label>

                        <input
                            id="user_id"
                            name="user_id"
                            type="text"
                            value="{{ old('user_id') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="mt-2 block w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10"
                            placeholder="Masukkan User ID"
                        >

                        @error('user_id')

                            <p class="mt-2 text-xs text-red-500">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- Password --}}
                    <div>

                        <label
                            for="password"
                            class="block text-sm font-medium text-[#17365D]"
                        >
                            Password
                        </label>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="mt-2 block w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10"
                            placeholder="Masukkan Password"
                        >

                        @error('password')

                            <p class="mt-2 text-xs text-red-500">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#17365D] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#122D4D]"
                    >
                        Masuk ke Admin
                    </button>

                </form>

            </div>


            {{-- Back --}}
            <div class="mt-6 text-center">

                <a
                    href="/"
                    class="text-sm font-medium text-slate-500 transition hover:text-[#17365D]"
                >
                    ← Kembali ke Website
                </a>

            </div>

        </div>

    </main>

</body>

</html>