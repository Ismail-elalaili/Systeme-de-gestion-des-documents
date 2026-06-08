@extends('layouts.app')

@section('title', 'Rechercher')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Rechercher</h1>
        <p class="page-subtitle">Retrouvez rapidement un document archive.</p>
    </div>
</div>

<div class="table-card mb-4">
    <form method="GET" action="{{ route('search') }}" class="row g-3">
        <div class="col-lg-5">
            <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="Nom, description, fichier...">
        </div>
        <div class="col-lg-3">
            <select name="category_id" class="form-select">
                <option value="">Toutes categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2">
            <input type="date" name="date" class="form-control" value="{{ request('date') }}">
        </div>
        <div class="col-lg-2">
            <button class="btn btn-primary w-100">Rechercher</button>
        </div>
    </form>
</div>

<div class="table-card">
    @include('documents.partials.table', ['documents' => $documents])
    {{ $documents->links() }}
</div>
@endsection
