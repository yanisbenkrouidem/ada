@extends('layouts.app')

@section('title', 'Plan du site - ADA Location')

@section('content')
<div class="bg-gray-50 pt-32 pb-16 lg:pt-40 lg:pb-20 border-b border-gray-100">
    <div class="container mx-auto px-6 max-w-4xl">
        <span class="text-xs font-bold uppercase tracking-[0.3em] text-emerald-600 mb-4 block">
            Navigation
        </span>
        <h1 class="text-4xl lg:text-6xl font-bold text-gray-900 mb-6 tracking-tight">
            Plan du site
        </h1>
    </div>
</div>
<div class="container mx-auto px-6 py-16 max-w-4xl">
    <div class="prose prose-gray max-w-none text-gray-600">
        <ul>
            <li><a href="{{ route('home') }}" class="text-emerald-600 font-bold hover:underline">Accueil</a></li>
            <li><a href="{{ route('contact') }}" class="text-emerald-600 font-bold hover:underline">Contact</a></li>
            <li>
                <strong>Informations Légales</strong>
                <ul>
                    <li><a href="{{ route('conditions-generales') }}" class="text-emerald-600 hover:underline">Conditions générales</a></li>
                    <li><a href="{{ route('mentions-legales') }}" class="text-emerald-600 hover:underline">Mentions légales</a></li>
                    <li><a href="{{ route('politique-confidentialite') }}" class="text-emerald-600 hover:underline">Politique de confidentialité</a></li>
                    <li><a href="{{ route('accessibilite') }}" class="text-emerald-600 hover:underline">Accessibilité</a></li>
                </ul>
            </li>
        </ul>
    </div>
</div>
@endsection
