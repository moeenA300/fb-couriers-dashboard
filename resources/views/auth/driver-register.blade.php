<div class="row">
    <div class="col-md-8">
        <h5 class="mb-3">Driver Registration</h5>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('driver.register') }}">
            @csrf

            <div class="mb-3">
                <label for="d-name" class="form-label">Full Name</label>
                <input id="d-name" name="name" type="text" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label for="d-email" class="form-label">Email</label>
                <input id="d-email" name="email" type="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="d-phone" class="form-label">Phone</label>
                <input id="d-phone" name="phone" type="text" class="form-control" value="{{ old('phone') }}" required>
            </div>

            <div class="mb-3">
                <label for="d-password" class="form-label">Password</label>
                <input id="d-password" name="password" type="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="d-password-confirm" class="form-label">Confirm Password</label>
                <input id="d-password-confirm" name="password_confirmation" type="password" class="form-control" required>
            </div>

            <button class="btn btn-success">Register</button>
        </form>
    </div>

    <div class="col-md-4 border-start ps-4">
        <p class="text-muted small">After registering, admin will review and accept your account. Once accepted you can login via the Driver Login tab.</p>
    </div>
</div>
