@extends('layouts.master')

@section('title')
    Dashboard - SSL Indonesia
@endsection

@section('content')

<div class="container-fluid">
    @if ($orderExpired->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-danger" role="alert">
                <a href="{{ route('orders.index') }}">
                    {{ $orderExpired->count() }} {{ __('Domain anda akan expired') }}
                </a>
            </div>
        </div>
    </div>
    @endif
    <div class="row mt-4 mb-7">
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
          <div class="card border-0 shadow">
            <div class="card-body">
              <div class="row d-block d-xl-flex align-items-center">
                <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                  <div class="icon-shape icon-shape-primary rounded me-4 me-sm-0">
                    <i class="far fa-credit-card fa-lg"></i>
                  </div>
                </div>
                <div class="col-12 col-xl-7 px-xl-0">
                  <div class="d-none d-sm-block">
                    <h2 class="h5">Orders</h2>
                    <h3 class="fw-extrabold mb-1">{{ $orders->count() }}</h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @can(['add_clients','add_users'])
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
          <div class="card border-0 shadow">
            <div class="card-body">
              <div class="row d-block d-xl-flex align-items-center">
                <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                  <div class="icon-shape icon-shape-secondary rounded me-4 me-sm-0">
                    <i class="fas fa-sitemap fa-lg"></i>
                  </div>
                </div>
                <div class="col-12 col-xl-7 px-xl-0">
                  <div class="d-none d-sm-block">
                    <h2 class="h5">Clients</h2>
                    <h3 class="fw-extrabold mb-1">{{ $clients->count() }}</h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
          <div class="card border-0 shadow">
            <div class="card-body">
              <div class="row d-block d-xl-flex align-items-center">
                <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                  <div class="icon-shape icon-shape-tertiary rounded me-4 me-sm-0">
                    <i class="fas fa-users fa-lg"></i>
                  </div>
                </div>
                <div class="col-12 col-xl-7 px-xl-0">
                  <div class="d-none d-sm-block">
                    <h2 class="h5">Users</h2>
                    <h3 class="fw-extrabold mb-1">{{ $users->count() }}</h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endcan
      </div>
</div>

@endsection

@section('footer')
d-none
@endsection
