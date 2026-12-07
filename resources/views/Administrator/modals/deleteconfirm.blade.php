<!-- Admin Delete Confirmation Modal (Staff & Amenities) -->
<div class="modal fade" id="adminDeleteConfirmModal" tabindex="-1" aria-labelledby="adminDeleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow overflow-hidden">
            <div class="modal-header border-0 pb-2 text-white" style="background-color: #443627;">
                <h6 class="modal-title fw-bold text-white" id="adminDeleteConfirmModalLabel">Confirm Delete</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4" style="background-color: #FAF8F5;">
                <p class="mb-0 fw-semibold" id="adminDeleteConfirmMessage" style="color: #443627;">Are you sure you want to delete this item?</p>
            </div>
            <div class="modal-footer border-0 pt-2 pb-2 justify-content-center gap-3" style="background-color: #443627;">
                <button type="button" class="btn btn-link text-decoration-none p-0 fw-semibold" style="color: #FAF8F5;" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-danger px-3 fw-semibold" id="adminConfirmDeleteBtn">Confirm</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var pendingDeleteForm = null;

        window.openAdminDeleteConfirmModal = function (formOrId, message, title) {
            var formEl = typeof formOrId === 'string'
                ? document.getElementById(formOrId)
                : formOrId;

            if (!formEl) {
                return;
            }

            pendingDeleteForm = formEl;

            var modalEl = document.getElementById('adminDeleteConfirmModal');
            var titleEl = document.getElementById('adminDeleteConfirmModalLabel');
            var msgEl = document.getElementById('adminDeleteConfirmMessage');

            if (titleEl) {
                titleEl.textContent = title || 'Confirm Delete';
            }

            if (msgEl) {
                msgEl.textContent = message || 'Are you sure you want to delete this item?';
            }

            if (modalEl) {
                if (window.bootstrap && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                } else if (window.$) {
                    $(modalEl).modal('show');
                }
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            var confirmBtn = document.getElementById('adminConfirmDeleteBtn');
            var modalEl = document.getElementById('adminDeleteConfirmModal');

            if (confirmBtn) {
                confirmBtn.addEventListener('click', function () {
                    var formToSubmit = pendingDeleteForm;
                    pendingDeleteForm = null;

                    if (modalEl && window.bootstrap && bootstrap.Modal) {
                        var instance = bootstrap.Modal.getInstance(modalEl);
                        if (instance) {
                            instance.hide();
                        }
                    }

                    if (formToSubmit) {
                        formToSubmit.submit();
                    }
                });
            }

            if (modalEl) {
                modalEl.addEventListener('hidden.bs.modal', function () {
                    pendingDeleteForm = null;
                });
            }
        });
    })();
</script>

