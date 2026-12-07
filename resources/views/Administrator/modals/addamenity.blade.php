<!-- Add Amenity Modal -->
<div class="modal fade" id="addAmenityModal" tabindex="-1" aria-labelledby="addAmenityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow overflow-hidden">
            <div class="modal-header border-0 text-white" style="background-color: #443627;">
                <h5 class="modal-title fw-bold text-white" id="addAmenityModalLabel">Add Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addAmenityForm" method="POST" action="/amenities/store" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="category" id="addAmenityCategory" value="items">
                <div class="modal-body p-4" style="background-color: #FAF8F5;">
                    <!-- Image Upload with Cube Preview -->
                    <div class="mb-3">
                        <label for="addAmenityImage" id="addAmenityImageLabel" class="form-label fw-bold small mb-1" style="color: #443627;">Item Image</label>
                        <div class="d-flex align-items-center gap-3">
                            <div class="amenity-preview-wrapper position-relative flex-shrink-0">
                                <div class="amenity-cube-preview border rounded bg-light d-flex align-items-center justify-content-center overflow-hidden">
                                    <img id="addAmenityPreview" src="{{ asset('images/amenities/default-amenity.svg') }}" data-default-src="{{ asset('images/amenities/default-amenity.svg') }}" alt="Amenity Preview" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                                <button type="button" id="removeAddAmenityImageBtn" class="amenity-preview-remove-btn d-none" title="Remove selected image" aria-label="Remove selected image">&times;</button>
                            </div>
                            <div class="flex-grow-1">
                                <input type="file" name="image" id="addAmenityImage" class="form-control" accept="image/*">
                                <div id="addAmenityImageHelp" class="form-text text-muted small">Select an image for the item cube (PNG, JPG, SVG, WebP up to 2MB). Optional.</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="addAmenityName" id="addAmenityNameLabel" class="form-label fw-bold small mb-1" style="color: #443627;">Item Name</label>
                        <input type="text" name="name" id="addAmenityName" class="form-control" placeholder="e.g. Extra Bed" required>
                    </div>
                    <div class="mb-3">
                        <label for="addAmenityPrice" id="addAmenityPriceLabel" class="form-label fw-bold small mb-1" style="color: #443627;">Item Price</label>
                        <input type="number" name="price" id="addAmenityPrice" step="0.01" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="mb-3">
                        <label for="addAmenityCharged" id="addAmenityDescriptionLabel" class="form-label fw-bold small mb-1" style="color: #443627;">Description</label>
                        <input type="text" name="charged" id="addAmenityCharged" class="form-control" placeholder="e.g. per item, per hour, per person" required>
                    </div>
                </div>
                <div class="modal-footer border-0" style="background-color: #443627;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="addAmenitySubmitBtn" class="btn fw-bold" style="background-color: #FAF8F5; color: #443627;">Save Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addImgInput = document.getElementById('addAmenityImage');
    const addImgPreview = document.getElementById('addAmenityPreview');
    const removeAddImgBtn = document.getElementById('removeAddAmenityImageBtn');
    const defaultImgSrc = "{{ asset('images/amenities/default-amenity.svg') }}";

    if (addImgInput && addImgPreview) {
        addImgInput.addEventListener('change', function(e) {
            const file = e.target.files && e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    addImgPreview.src = evt.target.result;
                };
                reader.readAsDataURL(file);
                if (removeAddImgBtn) {
                    removeAddImgBtn.classList.remove('d-none');
                }
            } else {
                addImgPreview.src = defaultImgSrc;
                if (removeAddImgBtn) {
                    removeAddImgBtn.classList.add('d-none');
                }
            }
        });
    }

    if (removeAddImgBtn && addImgInput && addImgPreview) {
        removeAddImgBtn.addEventListener('click', function() {
            addImgInput.value = '';
            addImgPreview.src = defaultImgSrc;
            removeAddImgBtn.classList.add('d-none');
        });
    }
});
</script>
