@php 
$menus = [
    (object)[ "title" => "Dashboard", "route" => "gudang.dashboard", "icon" => "fa-solid fa-gauge" ],
    (object)[ "title" => "Product", "route" => "gudang.products", "icon" => "nav-icon fas fa-th" ],
    (object)[ "title" => "Stock", "route" => "gudang.transactions", "icon" => "fas fa-search" ],
    (object)[ "title" => "Supplier", "route" => "gudang.suppliers", "icon" => "fa-solid fa-user-shield" ],
    (object)[ 
        "title" => "Laporan",
        "route" => null,
        "icon" => "fa-solid fa-file-lines",
        "submenu" => [
            (object)[ "title" => "Laporan Stok", "path" => "gudang/stock" ],
            (object)[ "title" => "Laporan Transaksi", "path" => "gudang/transaksi" ],
        ]
    ],
];
@endphp

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="template/index3.html" class="brand-link">
      <img src="templates/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Stockify</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Welcome, {{ Auth::user()->name }} !</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
      @foreach ($menus as $menu)
        <li class="nav-item {{ isset($menu->submenu) ? 'has-treeview' : '' }}">
          <a href="{{ isset($menu->submenu) ? '#' : route($menu->route) }}" 
             class="nav-link {{ request()->routeIs($menu->route . '*') ? 'active' : '' }}">
            <i class="nav-icon {{ $menu->icon }}"></i>
            <p>
              {{ $menu->title }}
              @if(isset($menu->submenu))
                <i class="right fas fa-angle-left"></i>
              @endif
            </p>
          </a>

          @if(isset($menu->submenu))
            <ul class="nav nav-treeview">
              @foreach ($menu->submenu as $sub)
                <li class="nav-item">
                  <a href="{{ url($sub->path) }}" class="nav-link {{ request()->is($sub->path . '*') ? 'active' : '' }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>{{ $sub->title }}</p>
                  </a>
                </li>
              @endforeach
            </ul>
          @endif
        </li>
      @endforeach
    </ul>
  </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
