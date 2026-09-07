@extends('layouts.app')
@section('title', 'Grading Rules')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Grading Rules</h1>
        <p class="page-sub">Configure grade letters, points and percentage ranges</p>
    </div>
    <div class="toolbar">
        <a href="{{ route('settings.index') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Settings</a>
        <a href="{{ route('grading-rules.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Rule</a>
    </div>
</div>

@if($rules->isEmpty())
    <div class="sf-card"><div class="card-body"><div class="empty-state"><i class="bi bi-award"></i><div class="es-title">No grading rules yet</div><p class="fs-8 text-soft">Create a grading rule to define how marks are converted to grades.</p></div></div></div>
@else
    @foreach($rules as $rule)
        <div class="sf-card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-award me-2"></i>{{ $rule->name }}
                    @if($rule->is_default)<span class="badge text-bg-success ms-2">Default</span>@endif
                    @if($rule->academicYear)<span class="badge text-bg-light ms-1">{{ $rule->academicYear->name }}</span>@endif
                </span>
                <div class="toolbar">
                    <a href="{{ route('grading-rules.edit', $rule) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('grading-rules.destroy', $rule) }}" class="d-inline" data-confirm="Delete this grading rule?">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button></form>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table sf-table mb-0">
                        <thead><tr><th>Grade</th><th>Min %</th><th>Max %</th><th>GPA</th><th>Description</th></tr></thead>
                        <tbody>
                            @foreach($rule->items->sortByDesc('min_pct') as $item)
                                <tr>
                                    <td><span class="badge text-bg-primary">{{ $item->grade_letter }}</span></td>
                                    <td>{{ $item->min_pct }}%</td>
                                    <td>{{ $item->max_pct }}%</td>
                                    <td class="fw-bold">{{ $item->grade_point }}</td>
                                    <td>{{ $item->description }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
@endif
@endsection
