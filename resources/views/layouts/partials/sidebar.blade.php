
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="/" class="app-brand-link">
              <span class="app-brand-text demo menu-text fw-bolder ms-2">E-Commerce</span>
            </a>
            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
              <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
              </a>
            </li>

            <!-- Kategori -->
            <li class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
              <a href="{{ route('admin.categories.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-category"></i>
                <div data-i18n="Categories">Kategori</div>
              </a>
            </li>

            <!-- Produk -->
            <li class="menu-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
              <a href="{{ route('admin.products.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-package"></i>
                <div data-i18n="Products">Produk</div>
              </a>
            </li>

            <!-- Kupon Diskon -->
            <li class="menu-item {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
              <a href="{{ route('admin.coupons.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-gift"></i>
                <div data-i18n="Coupons">Kupon Diskon</div>
              </a>
            </li>

            <!-- Pesanan Masuk -->
            <li class="menu-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
              <a href="{{ route('admin.orders.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-receipt"></i>
                <div data-i18n="Orders">Pesanan Masuk</div>
              </a>
            </li>
          </ul>
        </aside>
