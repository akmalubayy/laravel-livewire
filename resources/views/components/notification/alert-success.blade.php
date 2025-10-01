@if (session()->has('sukses'))
{{-- <div class="alert alert-success" role="alert">
    {{ session('sukses') }}
</div> --}}
<script>
    toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    }
    toastr.success("{{ session()->get('sukses') }}", "Sukses")
</script>
@endif

@if(session()->has('error'))
<script>
    toastr.options = {
      "closeButton": false,
      "debug": false,
      "newestOnTop": false,
      "progressBar": true,
      "positionClass": "toast-top-right",
      "preventDuplicates": false,
      "onclick": null,
      "showDuration": "300",
      "hideDuration": "1000",
      "timeOut": "5000",
      "extendedTimeOut": "1000",
      "showEasing": "swing",
      "hideEasing": "linear",
      "showMethod": "fadeIn",
      "hideMethod": "fadeOut"
    }
    toastr.error("{{ session()->get('error')}} ", "Kesalahan")
</script>
@endif
{{-- @if(session()->has('sukses'))
    <script>
        Swal.fire({
            position: 'top-center',
            icon: 'success',
            title: '{{session()->get('sukses')}}',
            showConfirmButton: false,
            timer: 2000
        })
    </script>
@endif
@php
    session()->forget('sukses')
@endphp

@if(session()->has('error'))
    <script>
        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: '{{session()->get('error')}}',
            showConfirmButton: false,
            timer: 2000
        })
    </script>
@endif --}}
