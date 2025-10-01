@extends('layouts.master')

@section('title')
    Profile Page - {{ config('app.name') }}
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mt-4">
        <div class="col-12 col-xl-4">
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card shadow border-0 text-center p-0">
                        <div class="profile-cover rounded-top" data-background="../assets/img/profile-cover.jpg"></div>
                        <div class="card-body pb-3">
                            <img src="https://ui-avatars.com/api/?name={{ $user->name ?? '-' }}" class="avatar-xl rounded-circle mx-auto mt-n7 mb-4 img-preview" alt="{{ $user->client->name ?? '-' }}" id="avatarUpload">
                            <h4 class="h3"> {{ $user->client->name ?? $user->name }} </h4>
                            <h5 class="fw-normal"> {{ $user->client->organization->name ?? '-' }} </h5>
                            <p class="text-gray mb-4">{{ $user->client->organization->address ?? '-' }}</p>
                            <span class="badge bg-info" href="#">{{ $user->email ?? '-' }}</span>
                            <input type="file" name="photo_url" id="updateProfile" class="form-control @error('photo_url') is-invalid @enderror" onchange="previewImage()" style="display: none;">
                            <br/>
                            <button type="submit" id="btnUpload" style="display: none;" class="btn btn-sm btn-primary mt-4">Upload Profile</button>
                            <div id="fieldContainer"></div>
                        </div>
                     </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-8">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">Update Password</h2>
                <form action="{{ route('profile.update', $user->id) }}" method="POST" enctype="multipart/form-data" id="updatePassword">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="name">Password</label>
                                <span class="input-group" id="showPassword">
                                    <input class="form-control @error('password') is-invalid @enderror" name="password" id="password" type="password" placeholder="Enter your password" required>
                                    <span class="input-group-text input-sm" id="basic-addon2 password-eye">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="email">Confirm Password</label>
                                <span class="input-group" id="passwordConfirmation">
                                    <input class="form-control" name="password_confirmation" id="password-confirm" type="password" placeholder="confirm password" required>
                                    <span class="input-group-text" id="basic-addon2 password-eye">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mt-3">
                            <button class="btn btn-gray-800 mt-2 animate-up-2" type="submit">Update</button>
                        </div>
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

@push('addon-script')
<script>
    $(document).ready(function() {
        $('.img-preview').click(function() {
            $('#updateProfile').click();
            $('input:file').change(function(){
                if ($(this).val()) {
                    $('input:submit').attr('disabled',false);
                    // or, as has been pointed out elsewhere:
                    // $('input:submit').removeAttr('disabled');
                    }
                $('#btnUpload').show()
            });
        })
    })

   function previewImage() {
        const image = document.querySelector('#updateProfile');
        const imgPreview = document.querySelector('.img-preview');

        imgPreview.style.display = 'block';

        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);

        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
   }

   $(document).ready(function () {
        $('#showPassword span').on('click', function(e) {
            e.preventDefault()
            if($('#showPassword input').attr("type") == "text") {
                $('#showPassword input').attr('type', 'password');
                $('#showPassword i').addClass( "fa-eye" );
                $('#showPassword i').removeClass( "fa-eye-slash" );
            }else if($('#showPassword input').attr("type") == "password") {
                $('#showPassword input').attr('type', 'text');
                $('#showPassword i').removeClass( "fa-eye" );
                $('#showPassword i').addClass( "fa-eye-slash" );
            }
        })
   });

   $(document).ready(function () {
        $('#passwordConfirmation span').on('click', function(e) {
            e.preventDefault()
            if($('#passwordConfirmation input').attr("type") == "text") {
                $('#passwordConfirmation input').attr('type', 'password');
                $('#passwordConfirmation i').addClass( "fa-eye" );
                $('#passwordConfirmation i').removeClass( "fa-eye-slash" );
            }else if($('#passwordConfirmation input').attr("type") == "password") {
                $('#passwordConfirmation input').attr('type', 'text');
                $('#passwordConfirmation i').removeClass( "fa-eye" );
                $('#passwordConfirmation i').addClass( "fa-eye-slash" );
            }
        })
   });

</script>
@endpush
