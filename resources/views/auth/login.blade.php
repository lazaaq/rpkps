@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if (config('app.demo_password'))
                <div class="card mt-3 border-info">
                    <div class="card-header bg-info bg-opacity-10">
                        <strong>Akun Demo</strong>
                        <small class="text-muted d-block">Klik salah satu peran untuk mengisi form login otomatis.</small>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th class="ps-3">Peran</th>
                                    <th>Email</th>
                                    <th>Password</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (['Kaprodi' => 'kaprodi', 'Akademik' => 'akademik', 'Dosen' => 'dosen', 'Mahasiswa' => 'mahasiswa'] as $roleLabel => $roleKey)
                                    <tr>
                                        <td class="ps-3">{{ $roleLabel }}</td>
                                        <td><code>{{ $roleKey }}@rpkps.demo</code></td>
                                        <td><code>{{ config('app.demo_password') }}</code></td>
                                        <td class="text-end pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-primary demo-fill"
                                                data-email="{{ $roleKey }}@rpkps.demo"
                                                data-password="{{ config('app.demo_password') }}">
                                                Gunakan
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer small text-muted">
                        Data pada aplikasi ini adalah data contoh untuk keperluan demo portfolio.
                    </div>
                </div>

                <script>
                    document.querySelectorAll('.demo-fill').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            document.getElementById('email').value = btn.dataset.email;
                            document.getElementById('password').value = btn.dataset.password;
                            document.getElementById('password').focus();
                        });
                    });
                </script>
            @endif
        </div>
    </div>
</div>
@endsection
