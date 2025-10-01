@extends('layouts.master')

@section('title')
    Edit Page - User
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mt-4">
        <div class="col-12 col-xl-12">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">General information</h2>
                <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name">Name</label>
                            <input class="form-control @error('name') is-invalid @enderror" name="name" id="first_name" type="text" placeholder="Enter your name" required value="{{ $user->name ?? '-' }}">
                            @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name">Email</label>
                            <input class="form-control @error('email') is-invalid @enderror" name="email" id="last_name" type="email" placeholder="Enter your email" value="{{ $user->email ?? '-' }}" required>
                            @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3">
                            <label for="last_name">Password</label>
                            <input class="form-control @error('password') is-invalid @enderror" name="password" id="password" type="text" placeholder="Enter your password">
                            @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gender">Role</label>
                            <select class="form-select mb-0" name="roles" id="roles" aria-label="Role select">
                                <option value="" selected disabled>--  Pilih Role --</option>
                                @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ $user->roles->implode('id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-gray-800 mt-2 animate-up-2" type="submit">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer')
    d-none
@endsection

