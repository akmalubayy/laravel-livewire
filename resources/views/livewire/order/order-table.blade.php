<div>
    {{-- The Master doesn't talk, he acts. --}}
    <div class="col-12 col-xl-12">
        @include('components.notification.alert-success')
        <div class="d-flex justify-content-between w-100 mb-4" id="navbarSupportedContent">
            <div class="d-flex align-items-center">
                <div class="input-group input-group-merge search-bar">
                  <span class="input-group-text" id="topbar-addon">
                    <svg class="icon icon-xs" x-description="Heroicon name: solid/search" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                    </svg>
                  </span>
                  {{-- <input type="text" class="form-control" id="topbarInputIconLeft" placeholder="Search" aria-label="Search" aria-describedby="topbar-addon" wire:model="searchTerm"> --}}
                  <input type="text" class="form-control" placeholder="Search" style="width: 250px;" wire:model="searchTerm" >
                </div>
            </div>
        </div>

        <div class="card card-body border-0 shadow mb-4">
            <div class="table-responsive">
                <table class="table table-centered table-nowrap mb-0 rounded" id="productTable">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 rounded-start">#</th>
                            <th class="border-0 sort" wire:click="">Client</th>
                            <th class="border-0 sort" wire:click="">Organization</th>
                            <th class="border-0 sort" wire:click="">Domain</th>
                            <th class="border-0 sort" wire:click="">Product</th>
                            <th class="border-0 sort" wire:click="">Application Date</th>
                            <th class="border-0 sort" wire:click="">Date Issued</th>
                            <th class="border-0 sort" wire:click="">Expired Date</th>
                            <th class="border-0 sort" wire:click="">Status</th>
                            @can(['add_orders','edit_orders','delete_orders'])
                            <th class="border-0">Action</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Item -->
                        @if ($orders->count())
                            @foreach ($orders as $index => $order)
                                <tr>
                                <td>{{ $index +1 }}</td>
                                <td>{{ $order->client->user->name ?? '-' }}</td>
                                <td>{{ $order->client->organization->name ?? '-' }}</td>
                                <td>{{ $order->domain ?? '-' }}</td>
                                <td>{{ $order->product->name ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($order->application_date)->format('d M Y') ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($order->date_issued)->format('d M Y') ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($order->expired_date)->format('d M Y') ?? '-' }}</td>
                                <td>{{ $order->searchStatus() }}</td>
                                @can(['add_orders','edit_orders','delete_orders'])
                                <td>
                                    <div class="dropdown me-1">
                                        <button type="button" class="btn btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" data-bs-offset="10,20">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu py-0" aria-labelledby="dropdownMenuOffset" style="">
                                            <li><a class="dropdown-item rounded-top" href="{{ route('orders.edit', $order->id) }}">Edit</a></li>
                                            <li><button wire:click="delete({{ $order->id }})" onclick="confirm('Are you sure you want to remove the user from this group?') || event.stopImmediatePropagation()" class="btn dropdown-item">Delete</button></li>
                                        </ul>
                                    </div>
                                </td>
                                @endcan
                                </tr>
                            @endforeach
                        @else
                        <tr>
                            <td colspan="10" class="text-center">No record found</td>
                       </tr>
                        @endif
                        <!-- End of Item -->
                    </tbody>
                </table>

                <div class="mt-4">
                    {{-- Pagination --}}
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
