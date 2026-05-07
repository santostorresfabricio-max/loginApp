@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6 text-center text-lg-start">
            <span class="badge rounded-pill bg-soft-primary text-primary px-3 py-2 mb-3" style="background-color: #e0e7ff;">Sistema de Matrícula 2026</span>
            <h1 class="display-3 fw-bold lh-1 mb-3" style="color: #1e293b;">Inscríbete hoy y asegura tu <span style="color: #4f46e5;">futuro académico.</span></h1>
            <p class="lead text-muted mb-4">Gestiona tu proceso de matrícula de forma rápida, segura y 100% digital desde cualquier lugar.</p>
            <div class="d-grid gap-3 d-md-flex justify-content-md-start">
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 me-md-2 fw-bold shadow" style="background: #4f46e5; border: none; border-radius: 12px;">Empezar registro</a>
                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4 border-2" style="border-radius: 12px;">Saber más</a>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="p-2 bg-white shadow border-0" style="border-radius: 30px;">
                <img src="{{ asset('img/students.jpg') }}" alt="Logo Matrícula" class="img-fluid" style="border-radius: 22px;">
            </div>
        </div>
    </div>
</div>
@endsection