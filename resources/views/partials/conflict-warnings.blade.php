@if(session('conflicts'))
    @php $conflicts = session('conflicts'); @endphp
    @if(!empty($conflicts['critical']) || !empty($conflicts['warnings']))
        <div class="alert alert-warning border-warning mb-4">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-2">⚠️ Conflict Detected</h6>
                    @foreach($conflicts['critical'] as $c)
                        <div class="d-flex align-items-start gap-2 mb-1">
                            <span class="badge text-bg-danger mt-1">Critical</span>
                            <div>
                                <strong>{{ $c['title'] }}</strong> — {{ $c['message'] }}
                            </div>
                        </div>
                    @endforeach
                    @foreach($conflicts['warnings'] as $w)
                        <div class="d-flex align-items-start gap-2 mb-1">
                            <span class="badge text-bg-warning mt-1">Warning</span>
                            <div>
                                <strong>{{ $w['title'] }}</strong> — {{ $w['message'] }}
                            </div>
                        </div>
                    @endforeach
                    @if(!empty($conflicts['critical']))
                        <div class="mt-2">
                            <label class="form-check d-inline-flex align-items-center gap-1 fs-8">
                                <input type="checkbox" name="force_save" value="1" class="form-check-input" id="forceSaveCheck">
                                <span>I understand the conflicts and want to save anyway</span>
                            </label>
                        </div>
                        <div class="mt-2">
                            <button type="submit" class="btn btn-sm btn-warning" id="forceSubmitBtn" disabled>
                                <i class="bi bi-exclamation-triangle"></i> Save with Conflicts
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @push('scripts')
        <script>
        const cb = document.getElementById('forceSaveCheck');
        const btn = document.getElementById('forceSubmitBtn');
        if (cb && btn) {
            cb.addEventListener('change', function() { btn.disabled = !this.checked; });
        }
        </script>
        @endpush
    @endif
@endif
