{{-- Mobile Nav Menu Hamburger --}}
<nav class="navbar navbar-dark navbar-theme-primary px-4 col-12 d-lg-none">
    <a class="navbar-brand me-lg-5" href="#">
        <img class="navbar-brand-dark" src="{{ asset('assets/img/brand/logo.png') }}" alt="SSL Logo" />
        {{-- <img class="navbar-brand-light" src="{{ asset('assets/img/brand/logo.png') }}" height="5" width="5" alt="SSL Logo" /> --}}
    </a>
    <div class="d-flex align-items-center">
        <button class="navbar-toggler d-lg-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>
{{-- End Mobile Nav Menu Hamburger --}}

    <nav id="sidebarMenu" class="sidebar d-lg-block bg-success text-white collapse" data-simplebar>
      <div class="sidebar-inner px-4 pt-3">

        @include('includes.partials.mobile_nav')

        <ul class="nav flex-column pt-3 pt-md-0">
          <li class="nav-item">
            <a href="#" class="nav-link d-flex align-items-center">
              <span class="sidebar-icon">
                <div class="box">
                    <img src="{{ asset('assets/img/brand/logo.png') }}" alt="SSL Logo" class="logo-sidebar">
                </div>
              </span>
            </a>
          </li>
          <li class="nav-item {{ isLinkActive('main.dashboard') }}">
            <a href="{{ route('main.dashboard') }}" class="nav-link">
              <span class="sidebar-icon">
                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path><path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path></svg>
              </span>
              <span class="sidebar-text">Dashboard</span>
            </a>
          </li>
          <li class="nav-item {{ isLinkActive('orders*') }} ">
            <a href="{{ route('orders.index') }}" class="nav-link">
              <span class="sidebar-icon">
                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path><path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"></path></svg>
              </span>
              <span class="sidebar-text">Orders</span>
            </a>
          </li>
          @can(['view_products','view_organizations','view_roles','view_clients'])
          <li class="nav-item {{ isLinkActive('products*') }}">
            <a href="{{ route('products.index') }}" class="nav-link">
              <span class="sidebar-icon">
                <i class="fas fa-list icon-xs me-2"></i>
              </span>
              <span class="sidebar-text">Products</span>
            </a>
          </li>
          <li class="nav-item {{ isLinkActive('users*') }}">
            <a href="{{ route('users.index') }}" class="nav-link">
              <span class="sidebar-icon">
                <i class="fas fa-users icon-xs me-2"></i>
              </span>
              <span class="sidebar-text">Users</span>
            </a>
          </li>
          <li class="nav-item">
            <span
              class="nav-link  collapsed  d-flex justify-content-between align-items-center"
              data-bs-toggle="collapse" data-bs-target="#submenu-components" aria-expanded="{{ (request()->routeIs('organizations*') ? 'true' : (request()->routeIs('clients*') ? 'true' : (request()->routeIs('roles*') ? 'true' : 'false' ))) }}">
              <span>
                <span class="sidebar-icon">
                  <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"></path><path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
                </span>
                <span class="sidebar-text">Components</span>
              </span>
              <span class="link-arrow">
                <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
              </span>
            </span>
            <div class="multi-level collapse {{ (request()->routeIs('organizations*') ? 'show' : (request()->routeIs('clients*') ? 'show' : (request()->routeIs('roles*') ? 'show' : '' ))) }}" role="list"
              id="submenu-components" aria-expanded="false">
              <ul class="flex-column nav">
                <li class="nav-item {{ isLinkActive('organizations*') }}">
                  <a class="nav-link"
                    href="{{ route('organizations.index') }}">
                    <span class="sidebar-text">Organizations</span>
                  </a>
                </li>
                <li class="nav-item {{ isLinkActive('clients*') }} ">
                  <a class="nav-link" href="{{ route('clients.index') }}">
                    <span class="sidebar-text">Clients</span>
                  </a>
                </li>
                <li class="nav-item {{ isLinkActive('roles*') }}">
                  <a class="nav-link" href="{{ route('roles.index') }}">
                    <span class="sidebar-text">Roles & Permissions</span>
                  </a>
                </li>
              </ul>
            </div>
          </li>
          @endcan
          {{-- <li role="separator" class="dropdown-divider mt-4 mb-3 border-gray-700"></li> --}}
        </ul>
      </div>
    </nav>
