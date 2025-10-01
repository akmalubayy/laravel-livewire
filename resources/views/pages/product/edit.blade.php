@extends('layouts.master')

@section('title')
    Edit Page - Product
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mt-4">
        <div class="col-12 col-xl-12">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">Edit Product</h2>
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name">Name</label>
                            <input class="form-control @error('name') is-invalid @enderror" name="name" id="first_name" type="text" placeholder="Enter your name" required value="{{ $product->name ?? '-' }}" required>
                            @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="address">Type</label>
                            <input class="form-control @error('address') is-invalid @enderror" name="type" id="type" type="text" placeholder="Enter your type" value="{{ $product->type ?? '-' }}" required>
                            @error('type')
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

