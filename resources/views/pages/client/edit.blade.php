@extends('layouts.master')

@section('title')
    Edit Page - Organization
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mt-4">
        <div class="col-12 col-xl-12">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">Edit Client</h2>
                <form action="{{ route('clients.update', $client->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name">Name</label>
                            <input class="form-control @error('name') is-invalid @enderror" name="name" id="first_name" type="text" placeholder="Enter your name" required value="{{ $client->user->name ?? '-' }}" readonly>
                            @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email">Email</label>
                            <input class="form-control @error('email') is-invalid @enderror" name="email" id="last_name" type="text" placeholder="Enter your email" value="{{ $client->user->email ?? '-' }}" readonly>
                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="first_name">Organization</label>
                            <select name="organization_id" class="form-control @error('organization_id') is-invalid @enderror" id="organizationId" required>
                            @foreach ($organizations as $key => $organization)
                                <option value="{{ $organization->id }}" {{ ($organization->id == $client->organization_id ? 'selected' : '') }}>{{ $organization->name }}</option>
                            @endforeach
                            </select>
                            @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone">Phone</label>
                            <input class="form-control @error('phone') is-invalid @enderror" name="phone" id="phone" type="text" placeholder="Enter your phone number" value="{{ $client->phone ?? '-' }}">
                            @error('phone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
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

