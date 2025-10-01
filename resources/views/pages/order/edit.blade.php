@extends('layouts.master')

@section('title')
    Edit Page - Organization
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mt-4">
        <div class="col-12 col-xl-12">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">Edit Order - {{ $order->domain ?? '-' }} ({{ $order->client->user->name ?? '-' }})</h2>
                <form action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name">Product</label>
                            <select name="product_id" id="productId" class="form-control @error('product_id') is-invalid @enderror" required>
                            <option value="" disabled selected>-- Produk --</option>
                            @forelse ($products as $product)
                                <option value="{{ $product->id }}" {{ ($order->product->id == $product->id ? 'selected' : '') }}>{{ $product->name ?? '-' }}</option>
                            @empty
                                <option value="" selected disabled>Tidak ada produk</option>
                            @endforelse
                            </select>
                            @error('product_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="domain">Domain</label>
                            <input type="text" name="domain" id="domain" class="form-control @error('domain') is-invalid @enderror" value="{{ $order->domain ?? '-' }}" required>
                            @error('domain')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="application_date">Application Date</label>
                            <input class="form-control @error('application_date') is-invalid @enderror" name="application_date" id="applicationDate" type="date" value="{{ $order->application_date ?? '-' }}" required>
                            @error('application_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="date_issued">Date Issued</label>
                            <input class="form-control @error('date_issued') is-invalid @enderror" name="date_issued" id="dateIssued" type="date" value="{{ $order->date_issued ?? '-' }}" required>
                            @error('date_issued')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="expired_date">Expired Date</label>
                            <input class="form-control @error('expired_date') is-invalid @enderror" name="expired_date" id="dateIssued" type="date" value="{{ $order->expired_date ?? '-' }}" required>
                            @error('expired_date')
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

