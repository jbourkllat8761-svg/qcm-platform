@extends('layouts.guest')

@section('title', 'Connexion')

@section('content')
<div class="card card-qcm login-card">
    <div class="login-logo">EasyQCM</div>
    <h5 class="text-center mb-4">Connectez-vous à votre compte</h5>

    <form method="POST" action="#">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email académique</label>
            <input type="email" id="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
    </form>
</div>
@endsection