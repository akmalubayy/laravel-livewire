<div>
    {{-- Be like water. --}}
    <div class="col-12 col-xl-12">
        @include('components.notification.alert-success')
        <div class="card card-body border-0 shadow mb-4">
            <div class="accordion" id="accordionPricing">
                <div class="accordion-item">
                  <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        Client Input
                    </button>
                  </h2>
                  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionPricing">
                    <div class="accordion-body">
                        <form wire:submit.prevent="storeOrder">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="client">Client</label>
                                    <select name="client_id" class="form-control @error('client_id') is-invalid @enderror" id="clientId" wire:model="client_id" required>
                                    <option value="" selected>-- Pilih Client --</option>
                                    @forelse ($clients as $key => $client)
                                        <option value="{{ $client->id }}">{{ $client->user->name ?? '-' }}&nbsp;-&nbsp;{{ $client->organization->name ?? '-' }}</option>
                                    @empty
                                        <option value="" selected disabled>-- Tidak ada data --</option>
                                    @endforelse
                                    </select>
                                    @error('client_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="product">Product</label>
                                    <select name="product_id" class="form-control @error('product_id') is-invalid @enderror" id="productId" wire:model="product_id" required>
                                    <option value="" selected>-- Pilih Product --</option>
                                    @forelse ($products as $key => $product)
                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    @empty
                                        <option value="" selected disabled>-- Tidak ada data --</option>
                                    @endforelse
                                    </select>
                                    @error('product_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="domain">Domain</label>
                                    <input type="text" name="domain" id="domain" wire:model="domain" class="form-control @error('domain') is-invalid @enderror" required value="{{ old('domain') }}" placeholder="Input Domain">
                                    {{-- <span class="input-group">
                                        <span class="input-group-text">
                                            www
                                        </span>
                                        <input type="text" name="domain" id="domain" wire:model="domain" class="form-control @error('domain') is-invalid @enderror" required value="{{ old('domain') }}" placeholder="Input Domain" style="width: 60% !important;">
                                        <select name="lastname" id="lastName" class="form-control input-group-addon" style="width: 10% !important;">
                                            <option value=".co.id">co.id</option>
                                            <option value=".com">com</option>
                                            <option value=".org">org</option>
                                            <option value=".id">id</option>
                                            <option value=".co">co</option>
                                        </select>
                                    </span> --}}
                                    @error('domain')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="applicationDate">Application Date</label>
                                    <input class="form-control @error('application_date') is-invalid @enderror" wire:model="application_date" id="application_date" type="date" required value="{{ $application_date }}">
                                    @error('application_date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="dateIssued">Date Issued</label>
                                    <input class="form-control @error('date_issued') is-invalid @enderror" wire:model="date_issued" id="date_issued" type="date" required>
                                    @error('date_issued')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="expiredDate">Expired Date</label>
                                    <input class="form-control @error('expired_date') is-invalid @enderror" wire:model="expired_date" id="expired_date" type="date" required>
                                    @error('expired_date')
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
            </div>
            {{-- <h2 class="h5 mb-4">Client</h2> --}}
        </div>
    </div>
</div>
