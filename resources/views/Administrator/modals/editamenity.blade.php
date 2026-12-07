<!-- Edit Amenity Modal -->
<div class="modal fade" id="editAmenityModal" tabindex="-1" aria-labelledby="editAmenityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-start border-0 shadow overflow-hidden">
            <div class="modal-header border-0 text-white" style="background-color: #443627;">
                <h5 class="modal-title fw-bold text-white" id="editAmenityModalLabel">Edit Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editAmenityForm" method="POST" action="/amenities/0/update" enctype="multipart/form-data">
                @csrf
                <!-- Laravel method spoofing for PUT request -->
                @method('PUT')
                <input type="hidden" name="category" id="editAmenityCategory" value="items">
                <input type="hidden" name="remove_image" id="editAmenityRemoveImage" value="0">

                <div class="modal-body p-4" style="background-color: #FAF8F5;">
                    <!-- Current & Replacement Amenity Image Upload -->
                    <div class="mb-3">
                        <label for="editAmenityImage" id="editAmenityImageLabel" class="form-label fw-bold small mb-1" style="color: #443627;">Item Image</label>
                        <div class="d-flex align-items-center gap-3">
                            <div class="amenity-preview-wrapper position-relative flex-shrink-0">
                                <div class="amenity-cube-preview border rounded bg-light d-flex align-items-center justify-content-center overflow-hidden">
                                    <img id="editAmenityPreview" src="{{ asset('images/amenities/default-amenity.svg') }}" data-original-src="{{ asset('images/amenities/default-amenity.svg') }}" data-default-src="{{ asset('images/amenities/default-amenity.svg') }}" alt="Amenity Preview" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                                <button type="button" id="removeEditAmenityImageBtn" class="amenity-preview-remove-btn d-none" onclick="removeEditAmenityImage()" title="Remove selected image" aria-label="Remove selected image">&times;</button>
                            </div>
                            <div class="flex-grow-1">
                                <input type="file" name="image" id="editAmenityImage" class="form-control" accept="image/*" onchange="previewEditAmenityImage(event)">
                                <div id="editAmenityImageHelp" class="form-text text-muted small">Upload replacement cube image. Leave blank to keep current image.</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="editAmenityName" id="editAmenityNameLabel" class="form-label fw-bold small mb-1" style="color: #443627;">Item Name</label>
                        <input type="text" name="name" id="editAmenityName" class="form-control" value="" required>
                    </div>
                    <div class="mb-3">
                        <label for="editAmenityPrice" id="editAmenityPriceLabel" class="form-label fw-bold small mb-1" style="color: #443627;">Item Price</label>
                        <input type="number" name="price" id="editAmenityPrice" step="0.01" class="form-control" value="" required>
                    </div>
                    <div class="mb-3">
                        <label for="editAmenityCharged" id="editAmenityDescriptionLabel" class="form-label fw-bold small mb-1" style="color: #443627;">Description</label>
                        <input type="text" name="charged" id="editAmenityCharged" class="form-control" value="" required>
                    </div>
                </div>
                <div class="modal-footer border-0" style="background-color: #443627;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="editAmenitySubmitBtn" class="btn fw-bold" style="background-color: #FAF8F5; color: #443627;">Update Item</button>
                </div>
            </form>
        </div>
    </div>
</div>
