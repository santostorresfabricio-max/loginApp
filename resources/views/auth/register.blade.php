@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow p-4" style="border-radius: 20px;">
                <div class="card-body">
                    <h3 class="text-center fw-bold mb-3">Crea tu cuenta</h3>
                    <p class="text-center text-muted mb-4 small">Únete al sistema de matrícula y asegura tu cupo en pocos pasos.</p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">NOMBRE COMPLETO</label>
                            <input id="name" type="text" class="form-control form-control-lg bg-light @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autofocus placeholder="Tu nombre" style="font-size: 0.9rem; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">CORREO ELECTRÓNICO</label>
                            <input id="email" type="email" class="form-control form-control-lg bg-light @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="nombre@ejemplo.com" style="font-size: 0.9rem; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">CONTRASEÑA</label>
                            <input id="password" type="password" class="form-control form-control-lg bg-light @error('password') is-invalid @enderror" name="password" required placeholder="••••••••" style="font-size: 0.9rem; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">CONFIRMAR CONTRASEÑA</label>
                            <input id="password-confirm" type="password" class="form-control form-control-lg bg-light" name="password_confirmation" required placeholder="••••••••" style="font-size: 0.9rem; border-radius: 10px;">
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary-custom btn-lg shadow-sm fw-bold">
                                Registrarme ahora
                            </button>
                        </div>
                    </form>

                    <div class="text-center my-4">
                        <span class="text-muted small text-uppercase">o regístrate con</span>
                    </div>

                    <div class="d-grid">
                        <a href="{{ url('/login/google') }}" class="btn btn-outline-dark btn-lg d-flex align-items-center justify-content-center shadow-sm" style="border-radius: 12px; font-size: 0.9rem; border: 1px solid #e2e8f0;">
                            <img src="https://www.gstatic.com/images/branding/product/1x/gsa_512dp.png" width="20" class="me-2">
                            Cuenta de Google
                        </a>
                    </div>
                    <div class="d-grid mt-3">
                        <a href="{{ url('/login/facebook') }}" class="btn btn-outline-primary btn-lg d-flex align-items-center justify-content-center shadow-sm" style="border-radius: 12px; font-size: 0.9rem; border: 1px solid #e2e8f0;">
                            <img src="https://www.facebook.com/images/fb_icon_325x325.png" width="20" class="me-2">
                            Cuenta de Facebook
                        </a>
                    </div>
                    <div class="d-grid mt-3">
                        <a href="{{ url('/login/github') }}" class="btn btn-outline-secondary btn-lg d-flex align-items-center justify-content-center shadow-sm" style="border-radius: 12px; font-size: 0.9rem; border: 1px solid #e2e8f0;">
                            <img src="https://github.githubassets.com/images/modules/logos_page/GitHub-Mark.png" width="20" class="me-2">
                            Cuenta de Github
                        </a>
                    </div>
            </div>
            <div class="text-center mt-4">
                <p class="text-muted">¿Ya tienes una cuenta? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #4f46e5;">Inicia sesión</a></p>
            </div>
        </div>
    </div>
</div>
@endsection