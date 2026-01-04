@extends('layouts.app')

@section('title', 'Modifier un Patient')

@section('content')
    <!-- Composant Vue.js pour la modification d'un patient -->
    <patient-form :patient-id="{{ $patientId }}"></patient-form>
@endsection

