@extends('layouts.app')

@section('title', 'HospiCare - Accueil')

@section('content')
<div class="min-h-screen bg-light-bg flex items-center justify-center px-6 py-20">
    <div class="max-w-5xl w-full">
        <!-- Hero Section -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-primary-600 rounded-3xl mb-8 shadow-2xl">
                <span class="text-5xl">🏥</span>
            </div>
            <h1 class="text-5xl md:text-6xl font-bold text-text-primary mb-6">
                Bienvenue sur <span class="text-primary-500">HospiCare</span>
            </h1>
            <p class="text-text-secondary text-xl max-w-2xl mx-auto leading-relaxed">
                Système de gestion hospitalière moderne et intuitif pour gérer efficacement vos patients
            </p>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
            <div class="bg-light-1 border border-light-border rounded-2xl p-8 hover:shadow-lg transition-all duration-300 group">
                <div class="w-14 h-14 bg-primary-600/10 rounded-xl flex items-center justify-center text-3xl mb-5 group-hover:scale-110 transition-transform">
                    👥
                </div>
                <h3 class="text-text-primary text-lg font-bold mb-3">Gestion des Patients</h3>
                <p class="text-text-secondary text-sm leading-relaxed">
                    Gérez facilement tous vos dossiers patients en un seul endroit
                </p>
            </div>

            <div class="bg-light-1 border border-light-border rounded-2xl p-8 hover:shadow-lg transition-all duration-300 group">
                <div class="w-14 h-14 bg-secondary-500/10 rounded-xl flex items-center justify-center text-3xl mb-5 group-hover:scale-110 transition-transform">
                    📊
                </div>
                <h3 class="text-text-primary text-lg font-bold mb-3">Suivi en Temps Réel</h3>
                <p class="text-text-secondary text-sm leading-relaxed">
                    Accédez instantanément aux informations de vos patients
                </p>
            </div>

            <div class="bg-light-1 border border-light-border rounded-2xl p-8 hover:shadow-lg transition-all duration-300 group">
                <div class="w-14 h-14 bg-secondary-500/10 rounded-xl flex items-center justify-center text-3xl mb-5 group-hover:scale-110 transition-transform">
                    🔒
                </div>
                <h3 class="text-text-primary text-lg font-bold mb-3">Sécurisé & Fiable</h3>
                <p class="text-text-secondary text-sm leading-relaxed">
                    Données protégées avec validation complète et sécurité maximale
                </p>
            </div>
        </div>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="/patients/liste" class="px-8 py-4 bg-primary-600 hover:bg-primary-500 text-light-1 font-bold rounded-xl transition-all duration-300 transform hover:scale-105 shadow-xl hover:shadow-primary-600/50 flex items-center gap-3">
                <span class="text-xl">👥</span>
                <span>Voir les Patients</span>
            </a>
            <a href="/patients/create" class="px-8 py-4 bg-light-1 hover:bg-light-hover border-2 border-light-border hover:border-primary-500 text-text-primary font-bold rounded-xl transition-all duration-300 transform hover:scale-105 flex items-center gap-3">
                <span class="text-xl">+</span>
                <span>Ajouter un Patient</span>
            </a>
        </div>

        <!-- Stats -->
        <div class="mt-20 pt-12 border-t border-light-border">
            <div class="grid grid-cols-3 gap-8 text-center">
                <div>
                    <p class="text-4xl font-bold text-primary-500 mb-2">20+</p>
                    <p class="text-text-secondary text-sm">Patients</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-secondary-500 mb-2">100%</p>
                    <p class="text-text-secondary text-sm">Sécurisé</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-secondary-500 mb-2">24/7</p>
                    <p class="text-text-secondary text-sm">Disponible</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
