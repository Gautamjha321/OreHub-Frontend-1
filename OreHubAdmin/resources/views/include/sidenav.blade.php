<div class="navbar-vertical navbar nav-dashboard">
    <div class="h-100" data-simplebar>
        <!-- Brand logo -->
        <a class="navbar-brand" href="{{ url('/') }}/dashboard">
            <img src="{{ url('/') }}/images/logos/ore_hub_admin.png"
                alt="dash ui - bootstrap 5 admin dashboard template" />
        </a>
        <ul class="navbar-nav flex-column" id="sideNavbar">

            <!-- Static Dashboard Nav Item -->
            <li class="nav-item">
                <a class="nav-link has-arrow " href="javascript:void(0)" data-bs-toggle="collapse"
                    data-bs-target="#navDashboard" aria-expanded="false" aria-controls="navDashboard">
                    <i data-feather="home" class="nav-icon me-2 icon-xxs"></i>
                    Dashboard
                </a>

                <div id="navDashboard" class="collapse show" data-bs-parent="#sideNavbar">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link rb" href="">
                                <i data-feather="globe" class="nav-icon me-2 icon-xxs"></i>
                                Visit Site
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            @php
                $user_id = Auth::id();
                $user_menu_permission = DB::table('user_menu_permissions')
                    ->where('user_id', $user_id)
                    ->where('can_view', 1)
                    ->pluck('menu_id')
                    ->toArray();
            @endphp

            <!-- Dynamic Menu Items -->
            @foreach ($menusByParent[0] as $menu)
                {{-- Restrict menu ID 14 to superadmin only --}}
                @if ($menu->id == 14 && $role != 'superadmin')
                    @continue
                @endif

                @if (in_array($menu->id, $user_menu_permission))
                    @php
                        $submenus = $menusByParent[$menu->id] ?? collect();
                        $filteredSubmenus = $submenus->filter(
                            fn($submenu) => in_array($submenu->id, $user_menu_permission),
                        );

                        $submenuRoutes = $filteredSubmenus->pluck('route_name')->toArray();
                        $isActive = collect($submenuRoutes)->contains(function ($route) {
                            return Request::is(trim($route, '/')) || Request::is(trim($route, '/') . '/*');
                        });
                    @endphp

                    <li class="nav-item">
                        <a class="nav-link has-arrow {{ $isActive ? '' : 'collapsed' }}" href="javascript:void(0)"
                            data-bs-toggle="collapse" data-bs-target="#nav{{ $menu->name }}"
                            aria-expanded="{{ $isActive ? 'true' : 'false' }}" aria-controls="nav{{ $menu->name }}">
                            {!! $menu->icon !!}
                            {{ $menu->name }}
                        </a>

                        @if ($filteredSubmenus->isNotEmpty())
                            <div id="nav{{ $menu->name }}" class="collapse {{ $isActive ? 'show' : '' }}"
                                data-bs-parent="#sideNavbar">
                                <ul class="nav flex-column">
                                    @foreach ($filteredSubmenus->sortBy('order_id') as $submenu)
                                        <li class="nav-item">
                                            <a class="nav-link has-arrow {{ Request::is(trim($submenu->route_name, '/')) ? 'active' : '' }}"
                                                href="{{ url($submenu->route_name) }}">
                                                {{ $submenu->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </li>
                @endif
            @endforeach

        </ul>
    </div>
</div>
