@extends('layouts.app')

@section('title', 'Documents')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Documents</h1>
        <p class="page-subtitle">Classez, recherchez et gerez les fichiers archives.</p>
    </div>
</div>

<div class="table-card">
    <form method="GET" action="{{ route('documents.index') }}" class="toolbar">
        <input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Rechercher un document...">
        <select name="category_id" class="form-select">
            <option value="">Toutes categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary" title="Rechercher">
                <i class="bi bi-search"></i>
            </button>
            <a href="{{ route('documents.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Ajouter un document
            </a>
        </div>
    </form>

    @include('documents.partials.table', ['documents' => $documents])
    {{ $documents->links() }}
</div>
@endsection
