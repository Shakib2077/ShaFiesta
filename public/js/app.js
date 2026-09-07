/* SHAFIESTA School ERP — global helpers */
window.SF = window.SF || {};

$(function () {
    // Sidebar toggle
    var $body = $('body');
    $('[data-sidebar-toggle]').on('click', function () {
        $body.toggleClass('sf-sidebar-open');
    });
    $(document).on('click', '.sf-backdrop', function () {
        $body.removeClass('sf-sidebar-open');
    });

    // Auto-hide mobile sidebar after submenu link click
    $(document).on('click', '.sf-sub .sf-link, .sf-link[href]:not(.sf-group)', function () {
        if (window.innerWidth < 992) { $body.removeClass('sf-sidebar-open'); }
    });

    // Auto-dismiss alerts
    window.setTimeout(function () {
        $('.alert-auto').fadeOut(400, function () { $(this).remove(); });
    }, 6000);

    // Confirm deletes (data-confirm)
    $(document).on('submit', 'form[data-confirm]', function (e) {
        var msg = $(this).data('confirm') || 'Are you sure you want to delete this record? This action cannot be undone.';
        if (!window.confirm(msg)) { e.preventDefault(); }
    });

    // Tooltips + popovers
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (el) { new bootstrap.Tooltip(el); });

    // Toast helper
    window.SF.toast = function (message, type) {
        type = type || 'success';
        var icons = { success: 'bi-check-circle-fill', danger: 'bi-x-circle-fill', warning: 'bi-exclamation-triangle-fill', info: 'bi-info-circle-fill' };
        var colors = { success: '#10b981', danger: '#ef4444', warning: '#f59e0b', info: '#0ea5e9' };
        var toast = $(
            '<div class="toast align-items-center border-0 text-white" role="alert" style="background:' + colors[type] + '">' +
            '<div class="d-flex"><div class="toast-body d-flex align-items-center gap-2"><i class="bi ' + (icons[type] || icons.info) + '"></i> ' + message + '</div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>'
        );
        if (!$('#sf-toast-wrap').length) {
            $('body').append('<div id="sf-toast-wrap" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1090"></div>');
        }
        $('#sf-toast-wrap').append(toast);
        var t = new bootstrap.Toast(toast[0], { delay: 3500 });
        t.show();
        toast.on('hidden.bs.toast', function () { toast.remove(); });
    };
});

/* Dependent dropdowns: when [data-depend] select changes, populate [data-target]
   via the URL stored in [data-source]. URL tokens like {value} are replaced. */
$(function () {
    $(document).on('change', 'select[data-depend]', function () {
        var $this = $(this);
        var $target = $('[data-target="' + $this.data('depend') + '"]');
        var url = $this.data('source');
        if (!url || !$target.length) return;
        url = url.replace('__VALUE__', $this.val());
        var $placeholder = $target.find('option:first').clone();
        $target.prop('disabled', true);
        $.getJSON(url, function (rows) {
            $target.find('option').not(':first').remove();
            rows.forEach(function (row) {
                $target.append($('<option>', { value: row.id, text: row.name }));
            });
            $target.prop('disabled', false);
        }).fail(function () {
            $target.prop('disabled', false);
        });
    });
});

/* Global search */
$(function () {
    var searchTimer;
    var $input = $('#globalSearchInput');
    var $results = $('#globalSearchResults');

    $input.on('input', function () {
        var q = $(this).val().trim();
        clearTimeout(searchTimer);
        if (q.length < 2) { $results.html('').removeClass('show'); return; }
        searchTimer = setTimeout(function () {
            $.getJSON('{{ route("global-search") }}', { q: q }, function (data) {
                if (!data.length) { $results.html('<div class="text-center text-soft py-3">No results</div>').addClass('show'); return; }
                var html = '';
                data.forEach(function (group) {
                    html += '<div class="px-3 pt-2 pb-1"><small class="fw-bold text-soft">' + group.label + '</small></div>';
                    group.items.forEach(function (item) {
                        html += '<a class="d-flex align-items-center gap-2 px-3 py-2 text-decoration-none" href="' + item.url + '"><i class="bi ' + item.icon + ' text-soft"></i><div><div class="fw-semibold fs-8" style="color:#1e293b">' + item.name + '</div><div class="fs-8 text-soft">' + (item.subtitle || '') + '</div></div></a>';
                    });
                });
                $results.html(html).addClass('show');
            });
        }, 300);
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('#globalSearch').length) $results.removeClass('show');
    });
});

/* Attendance marking helpers */
window.SF.Attendance = {
    statuses: { present: 'p', absent: 'a', late: 'l', leave: 'v' },
    set: function (studentId, status, chipEl) {
        var $chip = $(chipEl).closest('.attn-chip');
        $chip.removeClass('chip-p chip-a chip-l chip-v');
        $chip.find('input[name="attendance[' + studentId + ']"]').val(status);
        $chip.find('.btn-opt').removeClass('active-p active-a active-l active-v');
        $(chipEl).addClass('active-' + window.SF.Attendance.statuses[status]);
        $chip.addClass('chip-' + window.SF.Attendance.statuses[status]);
    }
};
