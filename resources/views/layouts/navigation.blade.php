@php
    $navSections = [
        ['label' => 'Dashboard', 'icon' => 'fa-regular fa-house', 'route' => 'dashboard'],
        ['label' => 'Knowledge', 'icon' => 'fa-regular fa-house', 'route' => null],
        ['label' => 'Setting', 'icon' => 'fa-regular fa-house', 'route' => null],
        ['label' => 'User', 'icon' => 'fa-regular fa-user', 'route' => 'users.index'],
    ];
@endphp

@section('sidebar')
    <div class="relative md:w-64">
        <div id="mobile-overlay"
            class="fixed inset-0 z-30 bg-black/60 opacity-0 pointer-events-none transition-opacity duration-200 md:hidden"
            aria-hidden="true"></div>
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-64 h-full -translate-x-full flex-col border-r border-slate-800/60 bg-gray-950/90 backdrop-blur transition-transform duration-200 md:sticky md:top-0 md:h-screen md:translate-x-0 md:bg-gray-950/80 md:border-r md:border-slate-800/60">
            <div class="flex items-center gap-3 px-4 py-3 border-b border-slate-800/60">
                <span
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-linear-to-br from-cyan-500 to-emerald-400 text-white font-semibold">BP</span>
                <div>
                    <p class="text-xs text-slate-200/80">Bias23</p>
                    <h2 class="text-lg font-semibold text-slate-50">Backpanel</h2>
                </div>
            </div>

            <div class="mt-3">
                <nav class="space-y-2 px-3">
                    @foreach ($navSections as $item)
                        @php
                            $isActive = $item['route'] ? request()->routeIs($item['route']) : false;
                            $href = $item['route'] ? route($item['route']) : '#';
                        @endphp
                        <a href="{{ $href }}"
                            class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-emerald-500/10 hover:text-white {{ $isActive ? 'bg-emerald-500/15 text-white border border-emerald-500/30' : 'text-slate-200/80 border border-transparent' }}">
                            <span
                                class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-slate-800/70 text-slate-100 text-xs font-semibold">
                                <i class="{{ $item['icon'] }}"></i>
                            </span>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </aside>
    </div>
@endsection

@section('topbar')
    @php
        $name = auth()->user()->name ?? 'BP';
        $parts = preg_split('/\s+/', trim($name));

        if (count($parts) >= 2) {
            $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
        } else {
            $initials = strtoupper(substr($parts[0], 0, 2));
        }
    @endphp

    <header class="sticky top-0 z-10 border-b border-slate-800/60 bg-gray-950/70 backdrop-blur">
        <div class="flex items-center justify-between px-4 py-3">
            <div>
                <div class="hidden md:block">
                    <p class="text-xs text-slate-200/80">Panel Admin</p>
                    <h1 class="text-lg font-semibold text-slate-50">@yield('page_title', 'Dashboard')</h1>
                </div>

                <button type="button" id="sidebar-toggle"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-700 bg-gray-950 text-slate-50 transition hover:border-emerald-400/70 hover:text-white md:hidden"
                    aria-label="Toggle sidebar">
                    <span class="sr-only">Toggle sidebar</span>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                    </svg>
                </button>
            </div>

            <div class="flex items-center gap-3">
                {{-- <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-rose-50">{{ auth()->user()->name ?? 'Pengguna' }}</p>
                    <p class="text-xs text-rose-200/80">{{ auth()->user()->email ?? '' }}</p>
                </div> --}}
                <div class="relative">
                    <button type="button" id="profile-menu-button" aria-haspopup="true" aria-expanded="false"
                        class="group inline-flex items-center gap-3 sm:pr-2 rounded-full border border-slate-700/70 bg-gray-900/70 text-slate-50 transition hover:border-emerald-400/70 hover:text-white">
                        <span
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-linear-to-br from-cyan-500 to-emerald-400 text-white font-semibold">
                            {{ $initials }}
                        </span>
                        <div class="hidden text-left sm:block">
                            <div class="flex items-center gap-3">
                                <div class="">
                                    <p class="text-sm font-semibold leading-tight text-slate-50">{{ $name }}</p>
                                    <p class="text-[11px] truncate max-w-30 text-slate-200/70">
                                        {{ auth()->user()->email ?? '' }}
                                    </p>
                                </div>
                                <i class="fa-solid fa-angle-down"></i>
                            </div>
                        </div>
                    </button>
                    <div id="profile-menu"
                        class="pointer-events-none absolute right-0 mt-3 w-64 origin-top-right scale-95 rounded-2xl border border-slate-800/60 bg-gray-950/90 p-3 shadow-2xl opacity-0 transition duration-200">
                        <div class="flex items-center gap-3 rounded-xl border border-slate-800/60 bg-gray-900/70 px-3 py-3">
                            <span
                                class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-linear-to-br from-cyan-500 to-emerald-400 text-white font-semibold">
                                {{ $initials }}
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-50">{{ $name }}</p>
                                <p class="text-xs text-slate-200/70">{{ auth()->user()->email ?? '' }}</p>
                            </div>
                        </div>
                        <div class="mt-3 space-y-2 text-sm">
                            <a href="{{ route('profile.show') }}"
                                class="flex items-center justify-between rounded-lg border border-slate-800/60 bg-gray-900/70 px-3 py-2 text-slate-50 transition hover:border-emerald-400/60 hover:text-white">
                                <span>Profil</span>
                                <i class="fa-regular fa-user text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex w-full items-center justify-between rounded-lg border border-rose-500/40 bg-rose-500/15 px-3 py-2 text-rose-100 transition hover:border-rose-400/70 hover:bg-rose-500/20">
                                    <span>Keluar</span>
                                    <i class="fa-regular fa-right-from-bracket text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-overlay');
            const toggle = document.getElementById('sidebar-toggle');
            const profileButton = document.getElementById('profile-menu-button');
            const profileMenu = document.getElementById('profile-menu');

            if (sidebar && overlay && toggle) {
                const openSidebar = () => {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('pointer-events-none');
                    overlay.classList.remove('opacity-0');
                    overlay.classList.add('opacity-100');
                };

                const closeSidebar = () => {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('pointer-events-none');
                    overlay.classList.remove('opacity-100');
                    overlay.classList.add('opacity-0');
                };

                toggle.addEventListener('click', () => {
                    if (sidebar.classList.contains('-translate-x-full')) {
                        openSidebar();
                    } else {
                        closeSidebar();
                    }
                });

                overlay.addEventListener('click', closeSidebar);

                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 768) {
                        sidebar.classList.remove('-translate-x-full');
                        overlay.classList.add('pointer-events-none');
                        overlay.classList.remove('opacity-100');
                        overlay.classList.add('opacity-0');
                    } else {
                        closeSidebar();
                    }
                });
            }

            const openProfileMenu = () => {
                if (!profileMenu) return;
                profileMenu.classList.remove('pointer-events-none', 'opacity-0', 'scale-95');
                profileMenu.classList.add('opacity-100', 'scale-100');
                profileButton?.setAttribute('aria-expanded', 'true');
            };

            const closeProfileMenu = () => {
                if (!profileMenu) return;
                profileMenu.classList.add('pointer-events-none', 'opacity-0', 'scale-95');
                profileMenu.classList.remove('opacity-100', 'scale-100');
                profileButton?.setAttribute('aria-expanded', 'false');
            };

            if (profileButton && profileMenu) {
                closeProfileMenu();

                profileButton.addEventListener('click', (event) => {
                    event.stopPropagation();
                    const isOpen = profileMenu.classList.contains('opacity-100');
                    if (isOpen) {
                        closeProfileMenu();
                    } else {
                        openProfileMenu();
                    }
                });

                document.addEventListener('click', (event) => {
                    if (!profileMenu.contains(event.target) && !profileButton.contains(event.target)) {
                        closeProfileMenu();
                    }
                });

                window.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeProfileMenu();
                    }
                });
            }
        });
    </script>
@endpush
