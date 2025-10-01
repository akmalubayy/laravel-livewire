@extends('layouts.master')

@section('title')
    Role and Permission Page - {{ config('app.name') }}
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

<div class="container-fluid py-4">
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <!-- Card header -->
                <div class="card-header border-bottom p-3">
                    <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <h6 class="mb-0">List of Role</h6>
                    </div>
                    <div class="col-6 text-end">
                        <button type="button" class="btn bg-gradient-primary btn-primary btn-xs mb-0" data-bs-toggle="modal" data-bs-target="#addRole">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="col-12">
                        <div class="accordion" id="accordionRental">
                            @forelse ($roles as $role)
                            <form action="{{ route('roles.update', $role->id) }}" method="POST" enctype="multipart/form-data">
                                @method('PUT')
                                @csrf

                                    @if ($role->name == 'Admin')
                                        @include('pages.role.permission', ['roleName' => $role->name . ' Permissions', 'options' => ['disabled'], 'showButton' => true])
                                    @else
                                        @include('pages.role.permission', ['roleName' => $role->name . ' Permissions', 'model' => $role, 'showButton' => true])
                                    @endif

                            </form>
                            @empty
                                 <p>Tidak ada role!</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addRole" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Add Role</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="{{ route('roles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" required value="{{ old('name') }}">
                    @error('name')
                        <span class="invalid-feedback text-danger text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn bg-gradient-primary">Add Data</button>
            </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('footer')
    d-none
@endsection

@push('addon-script')

@livewireScripts

@endpush
