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
                <table class="table table-centered table-nowrap mb-0 rounded" id="organizationTable">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 rounded-start">#</th>
                            <th class="border-0 sort" wire:click="sortOrder('name')">Name {!! $sortLink !!}</th>
                            <th class="border-0 sort" wire:click="sortOrder('address')">Address {!! $sortLink !!}</th>
                            <th class="border-0 sort" wire:click="sortOrder('category')">Category {!! $sortLink !!}</th>
                            <th class="border-0">Action</th>
                            {{-- <th class="border-0">Traffic Share</th>
                            <th class="border-0 rounded-end">Change</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Item -->
                        @if ($organizations->count())
                            @foreach ($organizations as $index => $organization)
                                <tr>
                                <td>{{ $index +1 }}</td>
                                <td>{{ $organization->name ?? '-' }}</td>
                                <td>{{ $organization->address ?? '-' }}</td>
                                <td>{{ $organization->category ?? '-' }}</td>
                                <td>
                                    <div class="dropdown me-1">
                                        <button type="button" class="btn btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" data-bs-offset="10,20">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu py-0" aria-labelledby="dropdownMenuOffset" style="">
                                            <li><a class="dropdown-item rounded-top" href="{{ route('organizations.edit', $organization->slug) }}">Edit</a></li>
                                            <li><button wire:click="delete({{ $organization->id }})" class="btn dropdown-item">Delete</button></li>
                                        </ul>
                                    </div>
                                </td>
                                </tr>
                            @endforeach
                        @else
                        <tr>
                            <td colspan="5" class="text-center">No record found</td>
                       </tr>
                        @endif
                        <!-- End of Item -->
                    </tbody>
                </table>

                <div class="mt-4">
                    {{-- Pagination --}}
                    {{ $organizations->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
