<div class="table-responsive">
    <table class="table align-middle">
        <thead>
        <tr>
            <th>Nom</th>
            <th>Categorie</th>
            <th>Ajoute le</th>
            <th>Taille</th>
            <th class="text-end">Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($documents as $document)
            <tr>
                <td>
                    <a class="file-link" href="{{ route('documents.download', $document) }}">
                        <i class="bi bi-file-earmark-pdf"></i>
                        <span>{{ $document->original_name ?: $document->title }}</span>
                    </a>
                    @empty($compact)
                        <div class="text-muted small mt-1">{{ $document->title }}</div>
                    @endempty
                </td>
                <td><span class="category-pill">{{ $document->category->name }}</span></td>
                <td>{{ $document->created_at->format('d/m/Y') }}</td>
                <td>{{ $document->file_size >= 1048576 ? number_format($document->file_size / 1048576, 1) . ' MB' : number_format($document->file_size / 1024, 0) . ' KB' }}</td>
                <td class="text-end">
                    <div class="icon-actions">
                        <a href="{{ route('documents.download', $document) }}" class="icon-btn" title="Telecharger">
                            <i class="bi bi-download"></i>
                        </a>
                        @empty($compact)
                            <a href="{{ route('documents.edit', $document) }}" class="icon-btn" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('Supprimer ce document ?')">
                                @csrf
                                @method('DELETE')
                                <button class="icon-btn danger" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endempty
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">Aucun document trouve.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
