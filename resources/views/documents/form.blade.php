@csrf
<div class="row g-4">
    <div class="col-12">
        <label class="form-label">Nom du document</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $document->title ?? '') }}" placeholder="Entrez le nom du document" required>
    </div>
    <div class="col-12">
        <label class="form-label">Categorie</label>
        <select name="category_id" class="form-select" required>
            <option value="">Selectionnez une categorie</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $document->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4" placeholder="Description du document">{{ old('description', $document->description ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Fichier</label>
        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif,.txt,.xls,.xlsx,.kml,.kmz" @isset($create) required @endisset>
        <div class="form-text">Formats acceptes : PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, PNG (max 10MB)</div>
        @isset($document)
            <div class="form-text">Fichier actuel : {{ $document->original_name }}</div>
        @endisset
    </div>
</div>
<div class="mt-4 d-flex justify-content-end gap-2">
    <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">Annuler</a>
    <button class="btn btn-primary">{{ $button }}</button>
</div>
