@extends('layouts.neon-guest')

@section('title', $code . ' - ' . $titre)

@section('content')
<div class="g-card">
    <img class="g-logo" src="{{ asset('images/logo-full.png') }}" alt="EasyQCM">
    <div class="g-code">{{ $code }}</div>
    <h4>{{ $titre }}</h4>
    <p>{{ $message }}</p>
    <a href="/login" class="g-btn">Retour à l'accueil</a>
</div>
@endsection