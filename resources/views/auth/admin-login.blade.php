<div class="row">
    <div class="col-md-6">
        <h5 class="mb-3">Admin Login</h5>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="mb-3">
                <label for="admin-email" class="form-label">Email</label>
                <input id="admin-email" name="email" type="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="admin-password" class="form-label">Password</label>
                <input id="admin-password" name="password" type="password" class="form-control" required>
            </div>

            <button class="btn btn-warning">Admin Login</button>
        </form>
    </div>

    <div class="col-md-6 border-start ps-4">
        <p class="text-muted">This login is for the administrator only. Admin can accept drivers, manage rides and change rates.</p>
    </div>
</div>
