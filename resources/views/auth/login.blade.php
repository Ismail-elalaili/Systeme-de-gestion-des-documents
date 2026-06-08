@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="auth-card p-5">
    <div class="auth-logo">
        <div class="auth-logo-mark"><i class="bi bi-file-earmark-text"></i></div>
        <strong>GestDoc</strong>
        <span>Gestion des Documents</span>
    </div>

    <div class="auth-title">Connexion a votre compte</div>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="mb-3">
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email" required autofocus>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
        </div>
        {{-- <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Se souvenir de moi</label>
            </div>
            <a class="small fw-semibold" href="#">Mot de passe oublie ?</a>
        </div> --}}
        <button class="btn btn-primary w-100">Se connecter</button>
    </form>

    <div class="text-center text-muted small mt-5">(c) 2026 GestDoc. Tous droits reserves.</div>
</div>
@endsection
