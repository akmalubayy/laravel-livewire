@extends('layouts.master')

@section('title')
    Order Page - {{ config('app.name') }}
@endsection

@push('addon-style')
@livewireStyles

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
<style type="text/css">
    .sorticon{
          visibility: hidden;
          color: darkgray;
    }
    .sort:hover .sorticon{
          visibility: visible;
    }
    .sort:hover{
          cursor: pointer;
    }
</style>
@endpush

@section('content')

<div class="container-fluid">

    @can(['add_orders','edit_orders','delete_orders'])
    <div class="row mt-4">
        @livewire('order.order-store')
    </div>
    @endcan

    <div class="row mt-2">
        {{-- table --}}
        @livewire('order.order-table')
    </div>

</div>

@endsection

@section('footer')
    d-none
@endsection

@push('addon-script')

@livewireScripts

@endpush
