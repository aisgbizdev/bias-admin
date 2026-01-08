@php
    use Illuminate\Support\Str;
    use App\Models\KnowledgeSuggestion;

    $suggestionCount = KnowledgeSuggestion::count();

    $navSections = [
        [
            'label' => 'Dashboard',
            'icon' => 'fa-regular fa-house',
            'route' => 'dashboard',
            'active' => 'dashboard',
        ],
        [
            'label' => 'Knowledge',
            'icon' => 'fa-solid fa-book',
            'route' => 'knowledge.index',
            'active' => 'knowledge.*',
            'children' => [
                [
                    'label' => 'Knowledge List',
                    'route' => 'knowledge.index',
                    'active' => 'knowledge.index',
                ],
                [
                    'label' => 'Suggestions',
                    'route' => 'knowledge.suggestions.index',
                    'active' => 'knowledge.suggestions.*',
                    'badge' => $suggestionCount,
                ],
            ],
        ],
        [
            'label' => 'Log',
            'icon' => 'fa-solid fa-terminal text-white',
            'route' => 'logs.index',
            'active' => 'logs.*',
        ],
        [
            'label' => 'API Key',
            'icon' => 'fa-solid fa-key',
            'route' => 'api.index',
            'active' => 'api.*',
        ],
        [
            'label' => 'User',
            'icon' => 'fa-regular fa-user',
            'route' => 'users.index',
            'active' => 'users.*',
        ],
    ];
@endphp

@section('sidebar')
    <div class="relative md:w-64">
        <div id="mobile-overlay"
            class="fixed inset-0 z-30 bg-black/60 opacity-0 pointer-events-none transition-opacity duration-200 md:hidden"
            aria-hidden="true"></div>
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-40 flex h-full w-[80vw] max-w-[16rem] -translate-x-full flex-col border-r border-slate-800/70 bg-[#0e0f12] transition-transform duration-200 sm:w-64 md:sticky md:top-0 md:h-screen md:translate-x-0 md:border-r md:border-slate-800/70">
            <div class="flex items-center gap-3 px-4 border-b border-slate-800/70 min-h-17 bg-[#101216]">
                <span
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-slate-800 text-white text-sm font-semibold">BP</span>
                <div class="leading-tight">
                    <h2 class="text-lg font-semibold text-slate-50">BiAS23</h2>
                    <p class="text-[11px] uppercase text-slate-300/70">Backpanel</p>
                </div>
            </div>

            <div class="mt-3 overflow-y-auto">
                <nav class="space-y-1 px-3 pb-4">
                    @foreach ($navSections as $item)
                        @php
                            $itemPattern = $item['active'] ?? ($item['route'] ?? '');
                            $isActive = $itemPattern ? request()->routeIs($itemPattern) : false;
                            $hasChildren = !empty($item['children']);
                            $childActive = $hasChildren
                                ? collect($item['children'])->contains(function ($c) {
                                    $pattern = $c['active'] ?? $c['route'];
                                    $matchesRoute = request()->routeIs($pattern);
                                    if (!empty($c['query']['key'])) {
                                        return $matchesRoute &&
                                            request()->query($c['query']['key']) == ($c['query']['value'] ?? null);
                                    }
                                    return $matchesRoute;
                                })
                                : false;
                            $isOpen = $isActive || $childActive;
                            $collapseId = $hasChildren ? 'collapse-' . Str::slug($item['label']) : null;
                        @endphp
                        <div class="space-y-1 rounded-lg px-1 py-1">
                            <div class="flex items-center justify-between gap-2">
                                @if ($hasChildren)
                                    <div data-collapse-toggle="{{ $collapseId }}"
                                        class="group flex flex-1 items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium cursor-pointer transition hover:bg-slate-800/70 hover:text-white {{ $isOpen ? 'bg-slate-800 text-white border border-slate-700' : 'text-slate-200/80 border border-transparent' }}"
                                        aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                                        aria-controls="{{ $collapseId }}">
                                        <span
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900/80 text-slate-200 text-xs font-semibold">
                                            <i class="{{ $item['icon'] }}"></i>
                                        </span>
                                        <span class="flex-1 text-left">{{ $item['label'] }}</span>
                                        <i
                                            class="fa-solid fa-chevron-{{ $isOpen ? 'up' : 'down' }} text-[11px] text-slate-300/80 group-hover:text-white chevron-icon"></i>
                                    </div>
                                @else
                                    <a href="{{ route($item['route']) }}"
                                        class="group flex flex-1 items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-slate-800/70 hover:text-white {{ $isActive ? 'bg-slate-800 text-white border border-slate-700 active' : 'text-slate-200/80 border border-transparent' }}">
                                        <span
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900/80 text-slate-200 text-xs font-semibold transition group-hover:bg-slate-800 group-hover:text-white">
                                            <i class="{{ $item['icon'] }}"></i>
                                        </span>
                                        <span class="flex-1">{{ $item['label'] }}</span>
                                    </a>
                                @endif
                            </div>
                            @if ($hasChildren)
                                <div id="{{ $collapseId }}"
                                    class="{{ $isOpen ? 'block' : 'hidden' }} ml-3 space-y-1 border-l border-slate-800/70 pl-3"
                                    data-collapse-panel>
                                    @foreach ($item['children'] as $child)
                                        @php
                                            $childPattern = $child['active'] ?? $child['route'];
                                            $childActive = request()->routeIs($childPattern);
                                        @endphp
                                        @php
                                            $query = $child['query'] ?? null;
                                            $url = $query
                                                ? route($child['route'], [$query['key'] => $query['value']])
                                                : route($child['route']);
                                        @endphp
                                        <a href="{{ $url }}"
                                            class="block rounded-lg px-3 py-2 text-[13px] font-medium transition hover:bg-slate-800/70 hover:text-white {{ $childActive ? 'bg-slate-800 text-white border border-slate-700 active' : 'text-slate-300/80 border border-transparent' }}">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ $child['label'] }}</span>
                                                @if (!empty($child['badge']))
                                                    <span
                                                        class="inline-flex h-5 w-5 max-w-5 max-h-5 items-center justify-center rounded-full border border-red-500  text-[10px] font-semibold text-red-100 {{ $childActive ? 'bg-red-500' : '' }}">
                                                        {{ $child['badge'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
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

    <header class="sticky top-0 z-10 border-b border-slate-800/60 bg-[#101216] backdrop-blur">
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

            // collapse submenu
            document.querySelectorAll('[data-collapse-toggle]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-collapse-toggle');
                    const panel = targetId ? document.getElementById(targetId) : null;
                    if (!panel) return;
                    const isOpen = !panel.classList.contains('hidden');
                    panel.classList.toggle('hidden', isOpen);
                    btn.setAttribute('aria-expanded', String(!isOpen));
                    const icon = btn.querySelector('.chevron-icon');
                    if (icon) {
                        icon.classList.toggle('fa-chevron-up', !isOpen);
                        icon.classList.toggle('fa-chevron-down', isOpen);
                    }
                });
            });
        });
    </script>
@endpush
