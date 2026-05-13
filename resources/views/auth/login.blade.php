@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow p-4" style="border-radius: 15px;">
                <div class="card-body">
                    <h3 class="text-center fw-bold mb-4">¡Hola de nuevo!</h3>
                    <p class="text-center text-muted mb-4">Ingresa tus datos para gestionar tu matrícula.</p>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">CORREO ELECTRÓNICO</label>
                            <input type="email" class="form-control form-control-lg bg-light border @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="nombre@ejemplo.com" style="font-size: 0.9rem; border-radius: 8px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">CONTRASEÑA</label>
                            <input type="password" class="form-control form-control-lg bg-light border @error('password') is-invalid @enderror" name="password" required placeholder="••••••••" style="font-size: 0.9rem; border-radius: 8px;">
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary-custom btn-lg fw-bold text-white">
                            Iniciar Sesión
                        </button>
                    </form>

                    <div class="text-center my-4">
                        <span class="text-muted small">o también puedes</span>
                    </div>

                    <div class="d-grid">
                        <a href="{{ url('/login/google') }}" class="btn btn-outline-dark btn-lg d-flex align-items-center justify-content-center shadow-sm" style="border-radius: 10px; font-size: 0.9rem; border: 1px solid #e2e8f0;">
                            <img src="https://www.gstatic.com/images/branding/product/1x/gsa_512dp.png" width="20" class="me-2">
                            Continuar con Google
                        </a>
                    </div>
                    <div class="d-grid mt-3">
                        <a href="{{ url('/login/facebook') }}" class="btn btn-outline-primary btn-lg d-flex align-items-center justify-content-center shadow-sm" style="border-radius: 10px; font-size: 0.9rem; border: 1px solid #e2e8f0;">
                            <img src="https://www.facebook.com/images/fb_icon_325x325.png" width="20" class="me-2">
                            Continuar con Facebook
                        </a>
                </div>
                    <div class="d-grid mt-3">
                        <a href="{{ url('/login/github') }}" class="btn btn-outline-secondary btn-lg d-flex align-items-center justify-content-center shadow-sm" style="border-radius: 10px; font-size: 0.9rem; border: 1px solid #e2e8f0;">
                            <img src="https://github.githubassets.com/images/modules/logos_page/GitHub-Mark.png" width="20" class="me-2">
                            Continuar con GitHub
                        </a>
            </div>
            <div class="text-center mt-4">
                <p class="text-muted">¿No tienes cuenta? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #4f46e5;">Regístrate aquí</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
