@extends('layouts.guest')

@section('title', $code . ' - ' . $titre)

@section('content')
<div class="card card-qcm login-card text-center">
    <div class="error-code">{{ $code }}</div>
    <h4 class="mb-2">{{ $titre }}</h4>
    <p class="text-muted mb-4">{{ $message }}</p>
    <a href="/login" class="btn btn-primary">Retour à l'accueil</a>
</div>
@endsection
