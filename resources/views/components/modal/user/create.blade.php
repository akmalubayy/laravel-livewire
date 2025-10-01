<!-- Modal Content -->
<div class="modal fade" id="modalSignIn" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-md-5">
                <h2 class="h4 text-center">Add User</h2>
                <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Form -->
                    <div class="form-group mb-4">
                        <label for="name">Name</label>
                        <div class="input-group">
                            <input type="name" name="name" class="form-control border-gray-300 @error('name') is-invalid @enderror" placeholder="example@company.com" id="name" value="{{ old('name') }}" required>
                            @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <label for="email">Email</label>
                        <div class="input-group">
                            <input type="email" name="email" class="form-control border-gray-300 @error('email') is-invalid @enderror" placeholder="example@company.com" id="email" value="{{ old('email') }}" required>
                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <label for="role">Role</label>
                        <select name="roles" id="roles" class="form-control">
                            <option value="" selected disabled>-- Pilih Role --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- End of Form -->
                    <div class="form-group">
                        <!-- Form -->
                        <div class="form-group mb-4">
                            <label for="password">Your Password</label>
                            <div class="input-group">
                                <input type="password" name="password" placeholder="Password" class="form-control border-gray-300 @error('password') is-invalid @enderror" id="password" required>
                                @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    <div class="form-group">
                        <!-- Form -->
                        <div class="form-group mb-4">
                            <label for="password">Confirmation Password</label>
                            <div class="input-group">
                                <input type="password" placeholder="Password" name="password_confirmation" class="form-control border-gray-300" id="password-confirm" required autocomplete="new-password">
                            </div>
                        </div>
                        <!-- End of Form -->
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
                </form>
                <div class="text-center mt-3 mb-4">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End of Modal Content -->
