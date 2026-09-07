@if(session('success'))
    <div class="alert alert-success alert-auto d-flex align-items-center gap-2 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-auto d-flex align-items-center gap-2 shadow-sm" role="alert">
        <i class="bi bi-x-circle-fill"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif
@if(session('warning'))
    <div class="alert alert-warning alert-auto d-flex align-items-center gap-2 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>{{ session('warning') }}</div>
    </div>
@endif
@if(session('status'))
    <div class="alert alert-success alert-auto d-flex align-items-center gap-2 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <div>{{ session('status') }}</div>
    </div>
@endif
