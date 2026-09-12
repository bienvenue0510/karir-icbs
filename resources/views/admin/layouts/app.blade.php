<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'Admin Karir ICBS')
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="min-h-screen bg-[#F8FAFC] text-slate-700">

    {{-- Sidebar --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 hidden w-64 border-r border-slate-200 bg-[#021732] lg:block"
    >

        <div class="flex h-full flex-col">

            {{-- Brand --}}
            <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">

                <img
                    src="{{ asset('pictures/sdm.png') }}"
                    alt="Logo SDM ICBS"
                    class="h-10 w-auto object-contain"
                >

                <div class="leading-tight">

                    <p class="text-sm font-bold text-white">
                        ICBS Career
                    </p>

                    <p class="text-xs text-white/50">
                        Admin Panel
                    </p>

                </div>

            </div>


            {{-- Navigation --}}
            <nav class="flex-1 px-4 py-6">

                <p class="px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/30">
                    Menu
                </p>

                <div class="mt-4 space-y-1">

                    <a
                        href="/admin"
                        class="flex items-center rounded-xl bg-white/10 px-3 py-2.5 text-sm font-medium text-white"
                    >
                        Dashboard
                    </a>

                    <a
                        href="#"
                        class="flex items-center rounded-xl px-3 py-2.5 text-sm font-medium text-white/60 transition hover:bg-white/5 hover:text-white"
                    >
                        Pendaftar
                    </a>

                    <a
                        href="#"
                        class="flex items-center rounded-xl px-3 py-2.5 text-sm font-medium text-white/60 transition hover:bg-white/5 hover:text-white"
                    >
                        Lowongan
                    </a>

                    <a
                        href="#"
                        class="flex items-center rounded-xl px-3 py-2.5 text-sm font-medium text-white/60 transition hover:bg-white/5 hover:text-white"
                    >
                        Profil & Budaya Kerja
                    </a>

                </div>

            </nav>


            {{-- User --}}
            <div class="border-t border-white/10 p-4">

                <div class="mb-3 px-3">

                    <p class="text-xs text-white/40">
                        Login sebagai
                    </p>

                    <p class="mt-1 text-sm font-semibold text-white">
                        {{ auth()->user()->user_id }}
                    </p>

                </div>

                <form
                    method="POST"
                    action="{{ route('admin.logout') }}"
                >

                    @csrf

                    <button
                        type="submit"
                        class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-medium text-white/60 transition hover:bg-white/5 hover:text-white"
                    >
                        Keluar
                    </button>

                </form>

            </div>

        </div>

    </aside>


    {{-- Main Area --}}
    <div class="min-h-screen lg:pl-64">

        {{-- Topbar --}}
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">

            <div class="flex h-20 items-center justify-between px-6 lg:px-8">

                <div>

                    <p class="text-xs font-medium uppercase tracking-[0.15em] text-[#F15A24]">
                        Admin Panel
                    </p>

                    <h1 class="mt-1 text-lg font-bold text-[#17365D]">
                        @yield('heading', 'Dashboard')
                    </h1>

                </div>


                <div class="text-right">

                    <p class="text-sm font-semibold text-[#17365D]">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-slate-400">
                        {{ auth()->user()->user_id }}
                    </p>

                </div>

            </div>

        </header>


        {{-- Content --}}
        <main class="px-6 py-8 lg:px-8">

            @yield('content')

        </main>

    </div>

</body>

</html>