<!DOCTYPE html>
<html lang="id">

<head>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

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

    {{-- Overlay --}}
    <div
        id="sidebar-overlay"
        class="fixed inset-0 z-40 hidden bg-slate-950/40 lg:hidden"
        onclick="closeSidebar()"
    ></div>


    {{-- Sidebar --}}
    <aside
        id="sidebar"
        class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full border-r border-slate-200 bg-[#021732] transition-transform duration-300 ease-in-out"
    >

        <div class="flex h-full flex-col">

            {{-- Sidebar Header --}}
            <div class="flex h-20 items-center justify-between border-b border-white/10 px-5">

                <div>

                    <p class="text-sm font-bold text-white">
                        ICBS Career
                    </p>

                    <p class="mt-1 text-xs text-white/40">
                        Admin Panel
                    </p>

                </div>

                <button
                    type="button"
                    onclick="closeSidebar()"
                    class="flex h-9 w-9 items-center justify-center rounded-lg text-xl text-white/60 transition hover:bg-white/10 hover:text-white"
                    aria-label="Tutup sidebar"
                >
                    ×
                </button>

            </div>


            {{-- Navigation --}}
            <nav class="flex-1 px-4 py-6">

                <p class="px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/30">
                    Menu
                </p>

                <div class="mt-4 space-y-1">

                    <a
                        href="/admin"
                        onclick="closeSidebarOnMobile()"
                        class="flex items-center rounded-xl px-3 py-2.5 text-sm font-medium transition
                        {{ request()->is('admin') ? 'bg-white/10 text-white' : 'text-white/60 hover:bg-white/5 hover:text-white' }}"
                    >
                        Dashboard
                    </a>


                    <a
                        href="{{ route('admin.applications.index') }}"
                        onclick="closeSidebarOnMobile()"
                        class="flex items-center rounded-xl px-3 py-2.5 text-sm font-medium transition
                        {{ request()->routeIs('admin.applications.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:bg-white/5 hover:text-white' }}"
                    >
                        Pendaftar
                    </a>

                    <a
                        href="{{ route('admin.employee-assessments.index') }}"
                        onclick="closeSidebarOnMobile()"
                        class="flex items-center rounded-xl px-3 py-2.5 text-sm font-medium transition
                        {{ request()->routeIs('admin.employee-assessments.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:bg-white/5 hover:text-white' }}"
                    >
                        Asesmen Pegawai
                    </a>

                    <a
                        href="{{ route('lowongan.index') }}"
                        onclick="closeSidebarOnMobile()"
                        class="flex items-center rounded-xl px-3 py-2.5 text-sm font-medium transition
                        {{ request()->routeIs('lowongan.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:bg-white/5 hover:text-white' }}"
                    >
                        Lowongan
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
    <div
        id="main-area"
        class="min-h-screen transition-all duration-300 ease-in-out"
    >

        {{-- Topbar --}}
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">

            <div class="flex h-20 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

                <div class="flex min-w-0 items-center gap-3">

                    {{-- Hamburger --}}
                    <button
                        type="button"
                        onclick="toggleSidebar()"
                        class="flex h-10 w-10 shrink-0 flex-col items-center justify-center gap-[5px] rounded-xl border border-slate-200 bg-white transition hover:bg-slate-50"
                        aria-label="Buka menu"
                        aria-expanded="false"
                    >

                        <span class="block h-[2px] w-5 rounded-full bg-[#17365D]"></span>

                        <span class="block h-[2px] w-5 rounded-full bg-[#17365D]"></span>

                        <span class="block h-[2px] w-5 rounded-full bg-[#17365D]"></span>

                    </button>


                    {{-- Heading --}}
                    <div class="min-w-0">

                        <p class="text-[10px] font-medium uppercase tracking-[0.15em] text-[#F15A24] sm:text-xs">
                            Admin Panel
                        </p>

                        <h1 class="mt-1 truncate text-base font-bold text-[#17365D] sm:text-lg">
                            @yield('heading', 'Dashboard')
                        </h1>

                    </div>

                </div>


                {{-- User --}}
                <div class="hidden shrink-0 text-right sm:block">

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
        <main class="px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

            @yield('content')

        </main>

    </div>


    {{-- Sidebar Script --}}
    <script>

        let desktopSidebarOpen = false;


        /* Toggle Sidebar */
        function toggleSidebar() {

            const sidebar =
                document.getElementById('sidebar');

            const overlay =
                document.getElementById('sidebar-overlay');

            const mainArea =
                document.getElementById('main-area');

            const button =
                document.querySelector(
                    '[aria-label="Buka menu"]'
                );

            const isDesktop =
                window.innerWidth >= 1024;


            if (isDesktop) {

                desktopSidebarOpen =
                    !desktopSidebarOpen;


                if (desktopSidebarOpen) {

                    sidebar.classList.remove(
                        '-translate-x-full'
                    );

                    mainArea.classList.add(
                        'lg:pl-64'
                    );

                    if (button) {

                        button.setAttribute(
                            'aria-expanded',
                            'true'
                        );

                    }

                } else {

                    sidebar.classList.add(
                        '-translate-x-full'
                    );

                    mainArea.classList.remove(
                        'lg:pl-64'
                    );

                    if (button) {

                        button.setAttribute(
                            'aria-expanded',
                            'false'
                        );

                    }

                }

                return;

            }


            const isOpen =
                !sidebar.classList.contains(
                    '-translate-x-full'
                );


            if (isOpen) {

                closeSidebar();

            } else {

                sidebar.classList.remove(
                    '-translate-x-full'
                );

                overlay.classList.remove(
                    'hidden'
                );

                document.body.classList.add(
                    'overflow-hidden'
                );

                if (button) {

                    button.setAttribute(
                        'aria-expanded',
                        'true'
                    );

                }

            }

        }


        /* Close Sidebar */
        function closeSidebar() {

            const sidebar =
                document.getElementById('sidebar');

            const overlay =
                document.getElementById('sidebar-overlay');

            const mainArea =
                document.getElementById('main-area');

            const button =
                document.querySelector(
                    '[aria-label="Buka menu"]'
                );


            sidebar.classList.add(
                '-translate-x-full'
            );

            mainArea.classList.remove(
                'lg:pl-64'
            );

            overlay.classList.add(
                'hidden'
            );

            document.body.classList.remove(
                'overflow-hidden'
            );


            if (button) {

                button.setAttribute(
                    'aria-expanded',
                    'false'
                );

            }


            if (window.innerWidth >= 1024) {

                desktopSidebarOpen = false;

            }

        }


        /* Close Sidebar On Mobile */
        function closeSidebarOnMobile() {

            if (window.innerWidth < 1024) {

                closeSidebar();

            }

        }


        /* Responsive Sidebar */
        window.addEventListener(
            'resize',
            function () {

                const sidebar =
                    document.getElementById('sidebar');

                const overlay =
                    document.getElementById('sidebar-overlay');

                const mainArea =
                    document.getElementById('main-area');

                const button =
                    document.querySelector(
                        '[aria-label="Buka menu"]'
                    );


                if (window.innerWidth >= 1024) {

                    overlay.classList.add(
                        'hidden'
                    );

                    document.body.classList.remove(
                        'overflow-hidden'
                    );


                    if (desktopSidebarOpen) {

                        sidebar.classList.remove(
                            '-translate-x-full'
                        );

                        mainArea.classList.add(
                            'lg:pl-64'
                        );

                        if (button) {

                            button.setAttribute(
                                'aria-expanded',
                                'true'
                            );

                        }

                    } else {

                        sidebar.classList.add(
                            '-translate-x-full'
                        );

                        mainArea.classList.remove(
                            'lg:pl-64'
                        );

                        if (button) {

                            button.setAttribute(
                                'aria-expanded',
                                'false'
                            );

                        }

                    }

                } else {

                    sidebar.classList.add(
                        '-translate-x-full'
                    );

                    mainArea.classList.remove(
                        'lg:pl-64'
                    );

                    overlay.classList.add(
                        'hidden'
                    );

                    document.body.classList.remove(
                        'overflow-hidden'
                    );

                    if (button) {

                        button.setAttribute(
                            'aria-expanded',
                            'false'
                        );

                    }

                }

            }
        );

    </script>

</body>

</html>