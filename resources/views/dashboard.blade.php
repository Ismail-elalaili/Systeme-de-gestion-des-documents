@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
@php
    $storage = $storageSize >= 1048576
        ? number_format($storageSize / 1048576, 1) . ' MB'
        : number_format($storageSize / 1024, 1) . ' KB';
@endphp

<div class="page-head">
    <div>
        <h1 class="page-title">Tableau de bord</h1>
        <p class="page-subtitle">Vue generale de votre espace documentaire</p>
    </div>
    <a href="{{ route('documents.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Ajouter un document
    </a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Documents</div>
            <div class="stat-value">{{ $documentsCount }}</div>
            <a class="stat-more" href="{{ route('documents.index') }}">Voir plus</a>
        </div>
        <div class="stat-icon red"><i class="bi bi-file-earmark-text"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Categories</div>
            <div class="stat-value">{{ $categoriesCount }}</div>
            <a class="stat-more" href="{{ route('categories.index') }}">Voir plus</a>
        </div>
        <div class="stat-icon green"><i class="bi bi-folder2-open"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Utilisateurs</div>
            <div class="stat-value">{{ $usersCount }}</div>
            @if(auth()->user()->isAdmin())
                <a class="stat-more" href="{{ route('users.index') }}">Voir plus</a>
            @else
                <span class="stat-more">Actifs</span>
            @endif
        </div>
        <div class="stat-icon blue"><i class="bi bi-people"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Espace utilise</div>
            <div class="stat-value">{{ $storage }}</div>
            <a class="stat-more" href="{{ route('documents.index') }}">Voir plus</a>
        </div>
        <div class="stat-icon indigo"><i class="bi bi-hdd"></i></div>
    </div>
</div>

<div class="table-card">
    <h2 class="section-title">Documents recents</h2>
    @include('documents.partials.table', ['documents' => $latestDocuments, 'compact' => true])
</div>
@endsection
