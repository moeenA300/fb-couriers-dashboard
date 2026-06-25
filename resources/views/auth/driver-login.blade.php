<div class="row">
    <div class="col-md-6">
        <h5 class="mb-3">Driver Login</h5>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->has('email'))
            <div class="alert alert-danger">{{ $errors->first('email') }}</div>
        @endif

        <form method="POST" action="{{ route('driver.login') }}">
            @csrf

            <div class="mb-3">
                <label for="driver-login-email" class="form-label">Email</label>
                <input id="driver-login-email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="driver-login-password" class="form-label">Password</label>
                <input id="driver-login-password" type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="driverRemember">
                <label class="form-check-label" for="driverRemember">Remember me</label>
            </div>

            <button class="btn btn-primary">Login</button>
        </form>
    </div>

    <div class="col-md-6 border-start ps-4">
        <p class="text-muted">Don't have an account? Click <strong>Driver Register</strong> tab to signup. After registering, wait for admin approval.</p>
    </div>
</div>
