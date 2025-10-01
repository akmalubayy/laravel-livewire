@extends('layouts.master')

@section('title')
    User Page - SSL INDONESIA
@endsection

@push('addon-style')

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">

@endpush

@section('content')

<div class="container-fluid">
    <div class="row mt-4">
        <div class="col-12">
            <button class="btn btn-gray-800 d-inline-flex align-items-center me-2 dropdown-toggle" data-bs-toggle="modal" data-bs-target="#modalSignIn">
                <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Add New
            </button>
        </div>
        <div class="col-12 mt-4">
            <div class="card border-0 shadow mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap mb-0 rounded" id="userTable">
                            <thead class="thead-light">
                                <tr>
                                    <th class="border-0 rounded-start">#</th>
                                    <th class="border-0">Name</th>
                                    <th class="border-0">Email</th>
                                    <th class="border-0">Role</th>
                                    <th class="border-0 rounded-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('components.modal.user.create')

@endsection

@section('footer')
    d-none
@endsection

@push('addon-script')
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

<script>
    $(document).ready(function () {
        var UserData = $('#userTable').DataTable({
            processing: true,
            serverside: true,
            autoWidth: false,
            scrollX: false,
            aaSorting: [],
            ajax: {
                url: "{!! url()->current() !!}"
            },
                columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', width: '4%'},
                {data: 'name', name: 'name', width: '35%'},
                {data: 'email', name: 'email', width: '30%'},
                {data: 'role', name: 'role', width: '25%'},
                {data: 'action', name: 'action'},
            ],
            columnDefs: [
                {
                    targets: 4,
                    orderable: false,
                    serachable: false,
                    width: '6%',
                    className: 'text-center'
                },
            ]
        })
    });
</script>
<script>
    $(document).ready(function() {
            var token = $('#token').val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })

        $('body').on('click', '.delete', function() {
            var id = $(this).attr('data-id');
            var name = $(this).attr('data-name');
            var route = "{{ route('users.destroy', ':id') }}";
            route = route.replace(':id', id);

            swal({
                title: 'Yakin?',
                text: "Apakah "+name+" mau dihapus?",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if(willDelete) {
                    $.ajax({
                        type: 'DELETE',
                        url: route,
                        data:  { _token :token },
                        success: function() {
                            // console.log('sukses hapus data');
                        }
                    });
                    swal({
                        title: 'Success!',
                        icon: 'success',
                        text: ""+name+" Berhasil Dihapus",
                        button: false,
                        timer: '2000',
                    }).then(function() {
                        window.setTimeout(function() {}, 2000);
                        location.reload()
                    })
                }
            })
        })
    })
</script>
@endpush
