@extends('layouts.app')

@section('title', 'Ajouter document')

@section('content')
<div class="page-head">
    <div>
        <a class="text-muted small fw-semibold" href="{{ route('documents.index') }}">
            <i class="bi bi-arrow-left me-1"></i> Documents
        </a>
        <h1 class="page-title mt-2">Ajouter un document</h1>
    </div>
</div>

<div class="panel">
    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
        @include('documents.form', ['button' => 'Enregistrer', 'create' => true])
    </form>
</div>
@endsection
