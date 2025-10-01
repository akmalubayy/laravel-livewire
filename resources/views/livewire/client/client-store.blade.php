<div>
    {{-- Be like water. --}}
    <div class="col-12 col-xl-12">
        @include('components.notification.alert-success')
        <div class="card card-body border-0 shadow mb-4">
            <h2 class="h5 mb-4">Client</h2>
            <form wire:submit.prevent="storeClient">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="name">Name</label>
                        @if ($is_create_user == true)
                        <input class="form-control @error('name') is-invalid @enderror" wire:model="name" id="name" type="text" placeholder="Enter your name">
                        @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                        @else
                            <select name="user_assigned_id" id="userAssigned" wire:model="user_assigned_id" class="form-control">
                                <option value="" selected>-- Select User --</option>
                                @foreach ($users as $key => $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="organization">Organization</label>
                        <select name="organization_id" class="form-control @error('organization_id') is-invalid @enderror" id="organizationID" wire:model="organization_id">
                        <option value="" selected>-- Pilih Organization --</option>
                        @forelse ($organizations as $key => $organization)
                            <option value="{{ $organization->id }}">{{ $organization->name }}</option>
                        @empty
                            <option value="" selected disabled>-- Tidak ada data --</option>
                        @endforelse
                        </select>
                        @error('organization_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="email">Email</label>
                        <input class="form-control @error('email') is-invalid @enderror" wire:model="email" id="email" type="text" placeholder="Enter your email">
                        @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="phone">Phone</label>
                        <input class="form-control @error('phone') is-invalid @enderror" wire:model="phone" id="phone" type="number" placeholder="Enter your phone">
                        @error('phone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <input type="checkbox" class="input-sm" name="isCreateUser" id="isCreateUser" wire:model="is_create_user">
                        <label class="form-check-label" for="defaultCheck10">
                            <small>Create User?</small>
                        </label>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-gray-800 mt-2 animate-up-2" type="submit">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>
