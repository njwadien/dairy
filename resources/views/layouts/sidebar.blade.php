<div class="sidebar sidebar-style-2" data-background-color="white">
    <div class="sidebar-logo">
        <x-logo-header />
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-primary">

                {{-- DASHBOARD --}}
                <li class="nav-item">
                    <x-sidebar-link href="{{ route('dashboard.index') }}" :active="request()->routeIs('dashboard.*')">
                        <i class="ti ti-layout-dashboard"></i>
                        <p>Dashboard</p>
                    </x-sidebar-link>
                </li>

                {{-- PRODUKSI --}}
                <li
                    class="nav-item {{ request()->routeIs(
                        'parameterfilling.*',
                        'batch.*',
                        'preheating.*',
                        'paper.*',
                        'strip.*',
                        'runhour.*',
                        'parameter-standards.*',
                        'fg.*',
                        'at.*',
                        'uht.*',
                        'tl.*',
                        'operator.*',
                        'area.*',
                        'user.*',
                        'role.*',
                        'production.*',
                        'endprod.*',
                        'historicals.*',
                    )
                        ? 'active-parent'
                        : '' }}">

                    <a data-bs-toggle="collapse" href="#menu-produksi">
                        <i class="ti ti-settings"></i>
                        <p>Produksi</p>
                        <span class="caret arrow-animate"></span>
                    </a>

                    <div class="collapse show" id="menu-produksi">
                        <ul class="nav nav-collapse sidebar-child">

                            {{-- mIXING --}}
                            <li class="menu-group">
                                <a data-bs-toggle="collapse" href="#group-fg">
                                    <i class="ti ti-box"></i>
                                    <span class="sub-item">Form Mixing</span>
                                    <span class="caret arrow-animate"></span>
                                </a>
                                <div class="collapse {{ request()->routeIs('mixing.*') ? 'show' : '' }}" id="group-fg">
                                    <ul class="nav nav-collapse sidebar-child">
                                        <li><x-sidebar-link href="{{ route('mixing.dashboard') }}"
                                                :active="request()->routeIs('mixing.dashboard')"><span
                                                    class="sub-item">Dashboard</span></x-sidebar-link></li>
                                        {{-- <li><x-sidebar-link href="{{ route('historicals.index') }}"
                                                :active="request()->routeIs('historicals.index')"><span class="sub-item">Data
                                                    Historicals</span></x-sidebar-link></li> --}}
                                    </ul>
                                </div>
                            </li>

                            {{-- COMPACT FLEX --}}
                            <li class="menu-group">
                                <a data-bs-toggle="collapse" href="#group-compact-flex">
                                    <i class="ti ti-clipboard-text"></i>
                                    <span class="sub-item">Form Compact Flex</span>
                                    <span class="caret arrow-animate"></span>
                                </a>

                                <div class="collapse show" id="group-compact-flex">
                                    <ul class="nav nav-collapse sidebar-child">
                                        <li><x-sidebar-link href="{{ route('parameterfilling.dashboard') }}"
                                                :active="request()->routeIs('parameterfilling.dashboard')"><span
                                                    class="sub-item">Dashboard</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('parameterfilling.index') }}"
                                                :active="request()->routeIs('parameterfilling.index')"><span class="sub-item">Parameter
                                                    Filling</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('batch.index') }}" :active="request()->routeIs('batch.*')"><span
                                                    class="sub-item">Batch</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('preheating.index') }}"
                                                :active="request()->routeIs('preheating.*')"><span
                                                    class="sub-item">Preheating</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('paper.index') }}" :active="request()->routeIs('paper.*')"><span
                                                    class="sub-item">Paper Splice</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('strip.index') }}" :active="request()->routeIs('strip.*')"><span
                                                    class="sub-item">Strip Splice</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('runhour.index') }}" :active="request()->routeIs('runhour.*')"><span
                                                    class="sub-item">Running Hour</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('parameter-standards.index') }}"
                                                :active="request()->routeIs('parameter-standards.*')"><span class="sub-item">Parameter
                                                    Standar</span></x-sidebar-link></li>
                                    </ul>
                                </div>
                            </li>

                            {{-- HISTORICAL --}}
                            <li class="menu-group">
                                <a data-bs-toggle="collapse" href="#group-fg">
                                    <i class="ti ti-box"></i>
                                    <span class="sub-item">Form Historical Problem</span>
                                    <span class="caret arrow-animate"></span>
                                </a>
                                <div class="collapse {{ request()->routeIs('historicals.*') ? 'show' : '' }}"
                                    id="group-fg">
                                    <ul class="nav nav-collapse sidebar-child">
                                        {{-- <li><x-sidebar-link href="{{ route('historicals.dashboard') }}" :active="request()->routeIs('historicals.dashboard')"><span
                                                    class="sub-item">Dashboard</span></x-sidebar-link></li> --}}
                                        <li><x-sidebar-link href="{{ route('historicals.index') }}"
                                                :active="request()->routeIs('historicals.index')"><span class="sub-item">Data
                                                    Historicals</span></x-sidebar-link></li>
                                    </ul>
                                </div>
                            </li>


                            {{-- AT --}}
                            <li class="menu-group">
                                <a data-bs-toggle="collapse" href="#group-at">
                                    <i class="ti ti-clipboard-check"></i>
                                    <span class="sub-item">Form AT</span>
                                    <span class="caret arrow-animate"></span>
                                </a>
                                <div class="collapse {{ request()->routeIs('at.*') ? 'show' : '' }}" id="group-at">
                                    <ul class="nav nav-collapse sidebar-child">
                                        <li><x-sidebar-link href="{{ route('at.dashboard') }}" :active="request()->routeIs('at.dashboard')"><span
                                                    class="sub-item">Dashboard</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('at.index') }}" :active="request()->routeIs('at.index')"><span
                                                    class="sub-item">Data AT</span></x-sidebar-link></li>
                                        <li>
                                            <x-sidebar-link href="{{ route('prep-check.index') }}" :active="request()->routeIs('prep-check.*')">
                                                <span class="sub-item">
                                                    Preparation Check
                                                </span>
                                            </x-sidebar-link>
                                        </li>
                                        <li>
                                            <x-sidebar-link href="{{ route('production.index') }}" :active="request()->routeIs('production.*')">
                                                <span class="sub-item">
                                                    Production
                                                </span>
                                            </x-sidebar-link>
                                        </li>
                                        <li>
                                            <x-sidebar-link href="{{ route('endprod.index') }}" :active="request()->routeIs('endprod.*')">
                                                <span class="sub-item">
                                                    End Production
                                                </span>
                                            </x-sidebar-link>
                                        </li>
                                        <li>
                                            <x-sidebar-link href="{{ route('notes-at.index') }}" :active="request()->routeIs('notes-at.*')">
                                                <span class="sub-item">
                                                    Notes
                                                </span>
                                            </x-sidebar-link>
                                        </li>

                                    </ul>
                                </div>
                            </li>

                            {{-- UHT --}}
                            <li class="menu-group">
                                <a data-bs-toggle="collapse" href="#group-uht">
                                    <i class="ti ti-thermometer"></i>
                                    <span class="sub-item">Form UHT</span>
                                    <span class="caret arrow-animate"></span>
                                </a>
                                <div class="collapse {{ request()->routeIs('uht.*') ? 'show' : '' }}" id="group-uht">
                                    <ul class="nav nav-collapse sidebar-child">
                                        <li><x-sidebar-link href="{{ route('uht.dashboard') }}"
                                                :active="request()->routeIs('uht.dashboard')"><span
                                                    class="sub-item">Dashboard</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('uht.index') }}" :active="request()->routeIs('uht.index')"><span
                                                    class="sub-item">Data UHT</span></x-sidebar-link></li>
                                        <li>
                                            <x-sidebar-link href="{{ route('prep-check-uht.index') }}"
                                                :active="request()->routeIs('prep-check-uht.*')">
                                                <span class="sub-item">
                                                    Preparation Check
                                                </span>
                                            </x-sidebar-link>
                                        </li>
                                        <li>
                                            <x-sidebar-link href="{{ route('prod-uht.index') }}" :active="request()->routeIs('prod-uht.*')">
                                                <span class="sub-item">
                                                    Production
                                                </span>
                                            </x-sidebar-link>
                                        </li>
                                        <li>
                                            <x-sidebar-link href="{{ route('endproduht.index') }}" :active="request()->routeIs('endproduht.*')">
                                                <span class="sub-item">
                                                    End Production
                                                </span>
                                            </x-sidebar-link>
                                        </li>
                                    </ul>
                                </div>
                            </li>


                            {{-- FINISH GOOD --}}
                            <li class="menu-group">
                                <a data-bs-toggle="collapse" href="#group-fg">
                                    <i class="ti ti-box"></i>
                                    <span class="sub-item">Form Finish Good</span>
                                    <span class="caret arrow-animate"></span>
                                </a>
                                <div class="collapse {{ request()->routeIs('fg.*') ? 'show' : '' }}" id="group-fg">
                                    <ul class="nav nav-collapse sidebar-child">
                                        <li><x-sidebar-link href="{{ route('fg.dashboard') }}"
                                                :active="request()->routeIs('fg.dashboard')"><span
                                                    class="sub-item">Dashboard</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('fg.index') }}" :active="request()->routeIs('fg.index')"><span
                                                    class="sub-item">Data FG</span></x-sidebar-link></li>
                                    </ul>
                                </div>
                            </li>


                            {{-- SERAH TERIMA AIMED AND SAMPLE FINISH GOOD --}}
                            <li class="menu-group">
                                <a data-bs-toggle="collapse" href="#group-fg">
                                    <i class="ti ti-box"></i>
                                    <span class="sub-item">Form Serah Terima Aimed Sample Finish Good</span>
                                    <span class="caret arrow-animate"></span>
                                </a>
                                <div class="collapse {{ request()->routeIs('aimed.*') ? 'show' : '' }}"
                                    id="group-fg">
                                    <ul class="nav nav-collapse sidebar-child">
                                        <li><x-sidebar-link href="{{ route('aimed.dashboard') }}"
                                                :active="request()->routeIs('aimed.dashboard')"><span
                                                    class="sub-item">Dashboard</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('aimed.index') }}" :active="request()->routeIs('aimed.index')"><span
                                                    class="sub-item">Data Aimed</span></x-sidebar-link></li>
                                    </ul>
                                </div>
                            </li>



                            {{-- DATA KARYAWAN --}}
                            <li class="menu-group">
                                <a data-bs-toggle="collapse" href="#group-karyawan">
                                    <i class="ti ti-users"></i>
                                    <span class="sub-item">Data Karyawan</span>
                                    <span class="caret arrow-animate"></span>
                                </a>
                                <div class="collapse {{ request()->routeIs('tl.*', 'operator.*', 'area.*') ? 'show' : '' }}"
                                    id="group-karyawan">
                                    <ul class="nav nav-collapse sidebar-child">
                                        <li><x-sidebar-link href="{{ route('tl.index') }}" :active="request()->routeIs('tl.*')"><span
                                                    class="sub-item">Data TL</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('operator.index') }}"
                                                :active="request()->routeIs('operator.*')"><span class="sub-item">Data
                                                    Operator</span></x-sidebar-link></li>
                                        <li><x-sidebar-link href="{{ route('area.index') }}" :active="request()->routeIs('area.*')"><span
                                                    class="sub-item">Data Area</span></x-sidebar-link></li>
                                    </ul>
                                </div>
                            </li>

                            {{-- USER MANAGEMENT --}}
                            @auth
                                @if (auth()->user()->role == 15)
                                    <li class="menu-group">
                                        <a data-bs-toggle="collapse" href="#group-user-management">
                                            <i class="ti ti-shield-lock"></i>
                                            <span class="sub-item">User Management</span>
                                            <span class="caret arrow-animate"></span>
                                        </a>
                                        <div class="collapse {{ request()->routeIs('user.*', 'role.*') ? 'show' : '' }}"
                                            id="group-user-management">
                                            <ul class="nav nav-collapse sidebar-child">
                                                <li><x-sidebar-link href="{{ route('role.role') }}"
                                                        :active="request()->routeIs('role.*')"><span class="sub-item">Kelola
                                                            Role</span></x-sidebar-link></li>
                                                <li><x-sidebar-link href="{{ route('user.index') }}"
                                                        :active="request()->routeIs('user.*')"><span class="sub-item">Kelola
                                                            User</span></x-sidebar-link></li>
                                            </ul>
                                        </div>
                                    </li>
                                @endif
                            @endauth
                        </ul>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</div>
