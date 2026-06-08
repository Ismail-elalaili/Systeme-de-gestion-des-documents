@extends('layouts.app')

@section('title', 'Modifier document')

@section('content')
<div class="page-head">
    <div>
        <a class="text-muted small fw-semibold" href="{{ route('documents.index') }}">
            <i class="bi bi-arrow-left me-1"></i> Documents
        </a>
        <h1 class="page-title mt-2">Modifier un document</h1>
    </div>
</div>

<div class="panel">
    <form method="POST" action="{{ route('documents.update', $document) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('documents.form', ['button' => 'Modifier'])
    </form>
</div>
@endsection
