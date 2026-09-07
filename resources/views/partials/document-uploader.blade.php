@php
    $routeParams = [$owner->id];
    $categories = $categories ?? [
        'appointment' => 'Appointment / Contract',
        'resume' => 'Resume / CV',
        'certificate' => 'Qualification certificate',
        'id_proof' => 'ID proof',
        'other' => 'Other',
    ];
    $allowedFiles = 'pdf,doc,docx,jpg,jpeg,png,webp';
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <div class="border rounded-3 p-3 bg-body-tertiary h-100">
            <h6 class="fw-bold"><i class="bi bi-cloud-arrow-up me-1 text-primary"></i>Upload document</h6>
            <form method="POST" action="{{ route($uploadRoute, $routeParams) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-2">
                    <select name="category" class="form-select" required>
                        <option value="">Document type…</option>
                        @foreach($categories as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <input type="text" name="title" class="form-control" placeholder="Short title (optional)">
                </div>
                <div class="mb-2">
                    <input type="file" name="file" class="form-control" accept=".{{ str_replace(',', ',.', $allowedFiles) }}" required>
                    <div class="form-text">PDF, DOC, JPG, PNG · max 5 MB</div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-upload me-1"></i>Upload</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        @if($owner->documents->count())
            <div class="table-responsive">
                <table class="table sf-table">
                    <thead><tr><th>Document</th><th>Category</th><th>Size</th><th>Uploaded</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @foreach($owner->documents->sortByDesc('created_at') as $doc)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="stat-tile-1 stat-icon" style="width:34px;height:34px;font-size:.95rem;margin:0">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </span>
                                        <div>
                                            <div class="fw-semibold text-dark" style="font-size:.85rem">{{ $doc->title ?: $doc->original_name }}</div>
                                            <div class="text-soft fs-8">{{ $doc->original_name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge text-bg-light border">{{ ucwords(str_replace('_', ' ', $doc->category)) }}</span></td>
                                <td>{{ $doc->size_label }}</td>
                                <td class="text-soft fs-8">{{ $doc->created_at->format('d M Y') }}</td>
                                <td class="text-end">
                                    <div class="toolbar justify-content-end">
                                        <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-download"></i></a>
                                        <form method="POST" action="{{ route($destroyRoute, [$owner->id, $doc->id]) }}" data-confirm="Delete this document permanently?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state py-5"><i class="bi bi-folder2-open"></i><div class="es-title">No documents uploaded yet</div>Uploaded documents are stored privately and only accessible to administrators.</div>
        @endif
    </div>
</div>
