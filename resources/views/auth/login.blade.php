@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-3">Masuk Akun ShuttleGo</h3>

                <!-- Form login mengirim email dan password ke AuthController@login -->
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>

                <hr>
                <p class="small text-muted mb-1">Akun uji coba (dari seeder):</p>
                <p class="small mb-1"><strong>Admin:</strong> admin@shuttle.test / <code>password123</code></p>
                <p class="small mb-3"><strong>Penumpang:</strong> penumpang@shuttle.test / <code>password123</code></p>

                <div class="text-center small">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection