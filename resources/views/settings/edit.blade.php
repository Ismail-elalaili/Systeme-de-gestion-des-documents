@extends('layouts.app')

@section('title', 'Parametres')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Mon profil</h1>
        <p class="page-subtitle">Modifiez vos informations de connexion.</p>
    </div>
</div>

<div class="panel profile-panel">
    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <input type="text" class="form-control" value="{{ auth()->user()->role === 'admin' ? 'Administrateur' : 'Employe' }}" disabled>
        </div>

        <div class="mb-4">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" placeholder="Laissez vide pour ne pas changer">
        </div>

        <button class="btn btn-primary">Modifier le profil</button>
    </form>
</div>
@endsection
