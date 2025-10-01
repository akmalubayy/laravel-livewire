<div class="accordion-item mb-3">
    <h5 class="accordion-header" id="headingOne">
    <button class="accordion-button border-bottom font-weight-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ isset($roleName) ? Str::slug($roleName) : '' }}" aria-expanded="false" aria-controls="collapseOne">
    {{ $roleName }}
    {{-- <i class="collapse-close fa fa-plus text-xs pt-1 position-absolute end-0 me-3" aria-hidden="true"></i>
    <i class="collapse-open fa fa-minus text-xs pt-1 position-absolute end-0 me-3" aria-hidden="true"></i> --}}
    </button>
    </h5>
        <div id="collapse-{{ isset($roleName) ? Str::slug($roleName) : '' }}" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionRental" style="">
            <div class="accordion-body text-sm opacity-8">
               <div class="row">
                @foreach ($permissions as $item)
                @php
                    $per_found = null;
                    if( isset($role) ) {
                        $per_found = $role->hasPermissionTo($item->name);
                    }
                    if( isset($user)) {
                        $per_found = $user->hasDirectPermission($item->name);
                    }
                @endphp
                <div class="col-md-3 col-3">
                    <div class="checkbox">
                        <label>
                            {!! Form::checkbox("permissions[]", $item->name, $per_found, isset($options) ? $options : []) !!}
                            <span class="lbl text-{{ Str::contains($item->name, 'delete') ? 'danger' : 'primary' }}"> {{  str_replace('_', ' ', $item->name) }}</span>
                        </label>
                    </div>
                </div>
                @endforeach
               </div>
            </div>
            <div class="clearfix form-actions {{ $role->name == 'Admin' ? 'd-none' : '' }} p-4">
                <div class="col-md-12 text-end">
                     {!! Form::submit('Save', ['class' => 'btn btn-primary btn-sm']) !!}
                     <label for="delete" class="pull-right inline">
                        <a href="{{ route('roles.delete', $role->id) }}" class="btn btn-danger btn-sm {{ $role->name == 'Admin' ? 'hidden' : '' }}" onclick="return confirm('Yakin mau dihapus?')">
                            <i class="fa fa-trash"></i> Delete
                        </a>
                     </label>
                </div>
            </div>
        </div>
    </div>
