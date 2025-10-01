<div>
    {{-- Be like water. --}}
    <div class="col-12 col-xl-12">
        @include('components.notification.alert-success')
        <div class="card card-body border-0 shadow mb-4">
            <h2 class="h5 mb-4">Product</h2>
            <form wire:submit.prevent="storeProduct">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="first_name">Name</label>
                        <input class="form-control @error('name') is-invalid @enderror" wire:model="name" id="name" type="text" placeholder="Enter your name" value="">
                        @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="type">Type</label>
                        <input class="form-control @error('type') is-invalid @enderror" wire:model="type" id="type" type="text" placeholder="Enter your type" value="">
                        @error('type')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-gray-800 mt-2 animate-up-2" type="submit">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>
