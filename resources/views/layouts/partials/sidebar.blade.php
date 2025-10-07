<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo">
                
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">HRIS Payroll</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item">
            <a href="index.html" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>
        {{-- pembatas --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">HR</span>
        </li>
        {{-- pembatas --}}
        {{-- menu Hr Start --}}
        <li class="menu-item {{ (Request::RouteIs('wiraniaga.*')) ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div>Wiraniaga</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <li class="menu-item {{ (Request::RouteIs('wiraniaga.index')) ? 'active' : '' }}">
                        <a href="{{ route('wiraniaga.index') }}" class="menu-link">
                            <div>Master Data Wiraniaga</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('wiraniaga.gaji') }}" class="menu-link">
                            <div>Gaji dan Tunjangan</div>
                        </a>
                    </li>
                </li>
            </ul>
        </li>
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div>Unit</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="layouts-without-menu.html" class="menu-link">
                        <div>Data Unit</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="layouts-without-menu.html" class="menu-link">
                        <div>Insentif Penjualan</div>
                    </a>
                </li>
            </ul>
        </li>
        {{-- menu Hr End --}}
        {{-- pembatas --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Wiraniaga</span>
        </li>
        {{-- pembatas --}}
        {{-- menu Wiraniaga Start --}}
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-layout"></i>
                <div>Payroll Sales</div>
            </a>
        
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="layouts-without-menu.html" class="menu-link">
                        <div>Juli 2025</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="layouts-without-navbar.html" class="menu-link">
                        <div>Agustus 2025</div>
                    </a>
                </li>
            </ul>
        </li>
        {{-- menu Wiraniaga End --}}
    </ul>
</aside>