@php
    $amenitySections = [
        [
            'key' => 'items',
            'title' => 'Items',
            'addLabel' => '+ Add Item',
            'emptyText' => 'There are no items here. Add one now.',
            'records' => $amenities->filter(fn ($a) => ($a->category ?? 'items') === 'items'),
        ],
        [
            'key' => 'breakfast',
            'title' => 'Breakfast',
            'addLabel' => '+ Add Breakfast',
            'emptyText' => 'There is no breakfast here. Add one now.',
            'records' => $amenities->where('category', 'breakfast'),
        ],
        [
            'key' => 'drinks',
            'title' => 'Drinks',
            'addLabel' => '+ Add Drink',
            'emptyText' => 'There are no drinks here. Add one now.',
            'records' => $amenities->where('category', 'drinks'),
        ],
    ];
@endphp

<link rel="stylesheet" href="{{ asset('css/Administrator/amenity.css') }}">

<div class="card border rounded p-3 p-sm-4 shadow-sm d-flex flex-column" style="background-color: #FAF8F5;">

    <!-- Top Header Area -->
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 mb-sm-4">
        <h4 class="fw-bold m-0 fs-5 fs-sm-4 text-dark">Available Amenities</h4>
    </div>

    <!-- Mobile Selection Notice Banner -->
    <div id="mobileSelectionNotice" class="alert alert-warning alert-dismissible fade show py-2 px-3 small mb-3 d-none d-md-none shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-info-circle flex-shrink-0" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
            </svg>
            <span id="mobileSelectionNoticeText" class="fw-semibold">Please select an amenity by clicking its table row to proceed.</span>
        </div>
        <button type="button" class="btn-close btn-close-sm p-2" id="closeMobileNoticeBtn" aria-label="Close"></button>
    </div>

    <!-- Single Container Holding All Three Separate Tables (Items, Breakfast, Drinks) -->
    <div class="amenities-sections-container flex-grow-1">
        @foreach($amenitySections as $section)
            <div class="amenity-category-section" data-category="{{ $section['key'] }}">
                <!-- Section Header with Mobile Edit/Delete and Add Button at Top-Right Corner -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <h5 class="fw-bold m-0 text-dark">{{ $section['title'] }}</h5>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <!-- Mobile-only Edit & Delete Buttons for this Table -->
                        <div class="d-flex d-md-none align-items-center gap-2">
                            <button type="button"
                                    class="btn btn-outline-dark btn-sm py-2 px-2 fw-semibold d-inline-flex align-items-center justify-content-center btn-mobile-table-edit"
                                    data-category="{{ $section['key'] }}"
                                    data-title="{{ $section['title'] }}"
                                    title="Edit {{ strtolower($section['title']) }}"
                                    aria-label="Edit {{ strtolower($section['title']) }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/></svg>
                            </button>
                            <button type="button"
                                    class="btn btn-danger btn-sm py-2 px-2 fw-semibold d-inline-flex align-items-center justify-content-center btn-mobile-table-delete"
                                    data-category="{{ $section['key'] }}"
                                    data-title="{{ $section['title'] }}"
                                    title="Delete {{ strtolower($section['title']) }}"
                                    aria-label="Delete {{ strtolower($section['title']) }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/><path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/></svg>
                            </button>
                        </div>
                        <button type="button"
                                class="btn btn-dark fw-bold btn-sm py-2 px-2.5 px-sm-3 btn-open-add-amenity"
                                data-category="{{ $section['key'] }}">
                            {{ $section['addLabel'] }}
                        </button>
                    </div>
                </div>

                <!-- Table Box -->
                <div class="border rounded overflow-hidden amenities-table-wrapper" style="background-color: #FAF8F5;">
                    <div class="table-responsive w-100" style="background-color: #FAF8F5;">
                        <table class="table table-hover mb-0 align-middle amenities-table" data-category="{{ $section['key'] }}">
                            <colgroup>
                                <col class="col-amenity">
                                <col class="col-price">
                                <col class="col-charged">
                                <col class="col-offered">
                                <col class="col-actions">
                            </colgroup>
                            <thead class="border-bottom" style="background-color: #443627; color: #ffffff;">
                                <tr>
                                    <th class="py-2.5 py-sm-3 px-2 px-sm-3 px-md-4 text-center align-middle text-white" style="background-color: #443627; color: #ffffff;">Amenity</th>
                                    <th class="py-2.5 py-sm-3 px-2 px-sm-3 px-md-4 text-center align-middle text-white" style="background-color: #443627; color: #ffffff;">Price</th>
                                    <th class="py-2.5 py-sm-3 px-2 px-sm-3 px-md-4 text-center align-middle text-white" style="background-color: #443627; color: #ffffff;">Description</th>
                                    <th class="py-2.5 py-sm-3 px-2 px-sm-3 px-md-4 text-center align-middle text-white" style="background-color: #443627; color: #ffffff;">Status</th>
                                    <!-- Desktop Actions Header (hidden on mobile, visible on desktop) -->
                                    <th style="background-color: #443627; color: #ffffff;" class="py-2.5 py-sm-3 px-2 px-sm-3 px-md-4 text-center align-middle text-white d-none d-md-table-cell">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($section['records'] as $amenity)
                                    <tr class="amenity-row"
                                        data-id="{{ $amenity->id }}"
                                        data-category="{{ $section['key'] }}"
                                        data-name="{{ $amenity->name }}"
                                        data-price="{{ $amenity->price }}"
                                        data-charged="{{ $amenity->charged }}"
                                        data-image-url="{{ $amenity->image_url }}"
                                        data-has-image="{{ ! empty($amenity->image) ? '1' : '0' }}"
                                        style="background-color: #FAF8F5;">
                                        <td class="py-2.5 py-sm-3 px-2 px-sm-3 px-md-4 text-center align-middle" style="background-color: #FAF8F5;">
                                            <div class="d-inline-flex align-items-center justify-content-center" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $amenity->name }}">
                                                <img src="{{ $amenity->image_url }}" alt="{{ $amenity->name }}" class="amenity-cube-thumb" loading="lazy">
                                            </div>
                                        </td>
                                        <td class="py-2.5 py-sm-3 px-2 px-sm-3 px-md-4 text-center align-middle text-nowrap" style="background-color: #FAF8F5;">
                                            <span class="amenity-price fw-semibold" style="color: #6A4435;">₱{{ number_format($amenity->price, 2) }}</span>
                                        </td>
                                        <td class="py-2.5 py-sm-3 px-2 px-sm-3 px-md-4 text-center align-middle" style="background-color: #FAF8F5;">
                                            <span class="amenity-charged text-secondary">{{ $amenity->charged }}</span>
                                        </td>
                                        <td class="py-2.5 py-sm-3 px-2 px-sm-3 px-md-4 text-center align-middle text-nowrap" style="background-color: #FAF8F5;">
                                            <div class="d-flex justify-content-center align-items-center">
                                                <div class="form-check form-switch mb-0 d-inline-block">
                                                    <input class="form-check-input amenity-toggle-switch" type="checkbox" role="switch" data-id="{{ $amenity->id }}" {{ $amenity->offered ? 'checked' : '' }} style="cursor: pointer;" title="{{ $amenity->offered ? 'Offered' : 'Not Offered' }}" aria-label="Toggle {{ $amenity->name }} status">
                                                </div>
                                            </div>
                                        </td>
                                        <!-- Desktop Actions Column (hidden on mobile, visible on desktop) -->
                                        <td class="py-2.5 py-sm-3 px-2 px-sm-3 px-md-4 text-center align-middle text-nowrap d-none d-md-table-cell" style="background-color: #FAF8F5;">
                                            <div class="d-inline-flex align-items-center justify-content-center gap-1 gap-sm-2">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-dark btn-open-edit-amenity"
                                                        title="Edit"
                                                        data-id="{{ $amenity->id }}"
                                                        data-category="{{ $section['key'] }}"
                                                        data-name="{{ $amenity->name }}"
                                                        data-price="{{ $amenity->price }}"
                                                        data-charged="{{ $amenity->charged }}"
                                                        data-image-url="{{ $amenity->image_url }}"
                                                        data-has-image="{{ ! empty($amenity->image) ? '1' : '0' }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/></svg>
                                                </button>

                                                <form method="POST" action="/amenities/{{ $amenity->id }}/delete" id="deleteForm{{ $amenity->id }}" class="d-inline mb-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-danger" title="Delete" onclick="openAdminDeleteConfirmModal('deleteForm{{ $amenity->id }}', 'Are you sure you want to delete this {{ strtolower($section['title'] === 'Items' ? 'item' : ($section['title'] === 'Drinks' ? 'drink' : 'breakfast')) }}?')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/><path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr style="background-color: #FAF8F5;">
                                        <td colspan="5" class="text-center py-4 text-muted" style="background-color: #FAF8F5;">
                                            {{ $section['emptyText'] }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

@include('Administrator.modals.addamenity')
@include('Administrator.modals.editamenity')

<script>
window.previewEditAmenityImage = function(event) {
    const input = event.target;
    const preview = document.getElementById('editAmenityPreview');
    const removeBtn = document.getElementById('removeEditAmenityImageBtn');
    const removeFlagInput = document.getElementById('editAmenityRemoveImage');
    if (input.files && input.files[0] && preview) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
        if (removeFlagInput) {
            removeFlagInput.value = '0';
        }
        if (removeBtn) {
            removeBtn.classList.remove('d-none');
        }
    } else {
        const isRemoved = removeFlagInput && removeFlagInput.value === '1';
        const fallbackSrc = isRemoved
            ? (preview ? (preview.dataset.defaultSrc || '') : '')
            : (preview ? (preview.dataset.originalSrc || preview.dataset.defaultSrc || '') : '');
        if (preview) {
            preview.src = fallbackSrc;
        }
        if (removeBtn) {
            const hasCustomOriginal = !isRemoved && preview && preview.dataset.hasImage === '1';
            removeBtn.classList.toggle('d-none', !hasCustomOriginal);
        }
    }
};

window.removeEditAmenityImage = function() {
    const input = document.getElementById('editAmenityImage');
    const preview = document.getElementById('editAmenityPreview');
    const removeBtn = document.getElementById('removeEditAmenityImageBtn');
    const removeFlagInput = document.getElementById('editAmenityRemoveImage');
    if (input) {
        input.value = '';
    }
    if (preview) {
        preview.src = preview.dataset.defaultSrc || '';
    }
    if (removeFlagInput) {
        removeFlagInput.value = '1';
    }
    if (removeBtn) {
        removeBtn.classList.add('d-none');
    }
};

(function() {
    const CATEGORY_CONFIG = {
        items: {
            singular: 'Item',
            namePlaceholder: 'e.g. Extra Bed, Extra Pillows',
            chargedPlaceholder: 'e.g. per item, per hour, per stay'
        },
        breakfast: {
            singular: 'Breakfast',
            namePlaceholder: 'e.g. Continental Breakfast, Filipino Breakfast',
            chargedPlaceholder: 'e.g. per serving, per person, with coffee'
        },
        drinks: {
            singular: 'Drink',
            namePlaceholder: 'e.g. Bottled Water, Iced Coffee',
            chargedPlaceholder: 'e.g. per bottle, per glass, 500ml'
        }
    };

    function showModal(modalEl) {
        if (!modalEl) {
            return;
        }
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        } else if (window.$) {
            $(modalEl).modal('show');
        }
    }

    function openAddModal(category) {
        const key = CATEGORY_CONFIG[category] ? category : 'items';
        const cfg = CATEGORY_CONFIG[key];

        const modalEl = document.getElementById('addAmenityModal');
        const labelEl = document.getElementById('addAmenityModalLabel');
        const categoryInput = document.getElementById('addAmenityCategory');
        const imageLabel = document.getElementById('addAmenityImageLabel');
        const imageInput = document.getElementById('addAmenityImage');
        const imagePreview = document.getElementById('addAmenityPreview');
        const removeImageBtn = document.getElementById('removeAddAmenityImageBtn');
        const imageHelp = document.getElementById('addAmenityImageHelp');
        const nameLabel = document.getElementById('addAmenityNameLabel');
        const nameInput = document.getElementById('addAmenityName');
        const priceLabel = document.getElementById('addAmenityPriceLabel');
        const priceInput = document.getElementById('addAmenityPrice');
        const chargedInput = document.getElementById('addAmenityCharged');
        const submitBtn = document.getElementById('addAmenitySubmitBtn');

        if (categoryInput) {
            categoryInput.value = key;
        }
        if (labelEl) {
            labelEl.textContent = 'Add ' + cfg.singular;
        }
        if (imageLabel) {
            imageLabel.textContent = cfg.singular + ' Image';
        }
        if (imageHelp) {
            imageHelp.textContent = 'Select an image for the ' + cfg.singular.toLowerCase() + ' cube (PNG, JPG, SVG, WebP up to 2MB). Optional.';
        }
        if (nameLabel) {
            nameLabel.textContent = cfg.singular + ' Name';
        }
        if (priceLabel) {
            priceLabel.textContent = cfg.singular + ' Price';
        }
        if (nameInput) {
            nameInput.value = '';
            nameInput.placeholder = cfg.namePlaceholder;
        }
        if (priceInput) {
            priceInput.value = '';
        }
        if (chargedInput) {
            chargedInput.value = '';
            chargedInput.placeholder = cfg.chargedPlaceholder;
        }
        if (submitBtn) {
            submitBtn.textContent = 'Save ' + cfg.singular;
        }
        if (imageInput) {
            imageInput.value = '';
        }
        if (imagePreview) {
            imagePreview.src = imagePreview.dataset.defaultSrc || '';
        }
        if (removeImageBtn) {
            removeImageBtn.classList.add('d-none');
        }

        showModal(modalEl);
    }

    function openEditModal(options) {
        const key = CATEGORY_CONFIG[options.category] ? options.category : 'items';
        const cfg = CATEGORY_CONFIG[key];

        const modalEl = document.getElementById('editAmenityModal');
        const formEl = document.getElementById('editAmenityForm');
        const labelEl = document.getElementById('editAmenityModalLabel');
        const categoryInput = document.getElementById('editAmenityCategory');
        const imageLabel = document.getElementById('editAmenityImageLabel');
        const imageInput = document.getElementById('editAmenityImage');
        const imagePreview = document.getElementById('editAmenityPreview');
        const removeImageBtn = document.getElementById('removeEditAmenityImageBtn');
        const removeFlagInput = document.getElementById('editAmenityRemoveImage');
        const nameLabel = document.getElementById('editAmenityNameLabel');
        const nameInput = document.getElementById('editAmenityName');
        const priceLabel = document.getElementById('editAmenityPriceLabel');
        const priceInput = document.getElementById('editAmenityPrice');
        const chargedInput = document.getElementById('editAmenityCharged');
        const submitBtn = document.getElementById('editAmenitySubmitBtn');

        if (formEl) {
            formEl.action = '/amenities/' + options.id + '/update';
        }
        if (categoryInput) {
            categoryInput.value = key;
        }
        if (labelEl) {
            labelEl.textContent = 'Edit ' + cfg.singular;
        }
        if (imageLabel) {
            imageLabel.textContent = cfg.singular + ' Image';
        }
        if (nameLabel) {
            nameLabel.textContent = cfg.singular + ' Name';
        }
        if (priceLabel) {
            priceLabel.textContent = cfg.singular + ' Price';
        }
        if (nameInput) {
            nameInput.value = options.name || '';
            nameInput.placeholder = cfg.namePlaceholder;
        }
        if (priceInput) {
            priceInput.value = options.price !== undefined ? options.price : '';
        }
        if (chargedInput) {
            chargedInput.value = options.charged || '';
            chargedInput.placeholder = cfg.chargedPlaceholder;
        }
        if (submitBtn) {
            submitBtn.textContent = 'Update ' + cfg.singular;
        }
        if (imageInput) {
            imageInput.value = '';
        }
        if (removeFlagInput) {
            removeFlagInput.value = '0';
        }
        const hasExistingImage = options.hasImage === '1' || (Boolean(options.imageUrl) && !String(options.imageUrl).includes('default-amenity'));
        if (imagePreview) {
            const currentSrc = options.imageUrl || imagePreview.dataset.defaultSrc || '';
            imagePreview.src = currentSrc;
            imagePreview.dataset.originalSrc = currentSrc;
            imagePreview.dataset.hasImage = hasExistingImage ? '1' : '0';
        }
        if (removeImageBtn) {
            removeImageBtn.classList.toggle('d-none', !hasExistingImage);
        }

        showModal(modalEl);
    }

    // Add button clicks (Items, Breakfast, Drinks)
    document.querySelectorAll('.btn-open-add-amenity').forEach(function(btn) {
        btn.addEventListener('click', function() {
            openAddModal(this.getAttribute('data-category') || 'items');
        });
    });

    // Desktop Edit button clicks
    document.querySelectorAll('.btn-open-edit-amenity').forEach(function(btn) {
        btn.addEventListener('click', function() {
            openEditModal({
                category: this.getAttribute('data-category') || 'items',
                id: this.getAttribute('data-id'),
                name: this.getAttribute('data-name') || '',
                price: this.getAttribute('data-price') || '',
                charged: this.getAttribute('data-charged') || '',
                imageUrl: this.getAttribute('data-image-url') || '',
                hasImage: this.getAttribute('data-has-image') || '0'
            });
        });
    });

    // Initialize tooltips for amenity cube images
    try {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            if (window.bootstrap && bootstrap.Tooltip) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            }
        });
    } catch (e) {}

    function broadcastAmenitiesSync() {
        if (typeof BroadcastChannel !== 'undefined') {
            try {
                const bc = new BroadcastChannel('hotel_amenities_sync');
                bc.postMessage({ action: 'amenities_updated', timestamp: Date.now() });
                bc.close();
            } catch (e) {}
        }
        try {
            localStorage.setItem('hotel_amenities_updated_at', Date.now());
        } catch (e) {}
    }

    // Broadcast if an admin action just redirected back with success
    @if(session('success'))
        broadcastAmenitiesSync();
    @endif

    // Table-Specific Mobile Actions Logic (Edit and Delete scoped to a single table)
    let activeMobileMode = null; // null | 'edit' | 'delete'
    let activeMobileCategory = null; // null | 'items' | 'breakfast' | 'drinks'

    const mobileTableEditBtns = document.querySelectorAll('.btn-mobile-table-edit');
    const mobileTableDeleteBtns = document.querySelectorAll('.btn-mobile-table-delete');
    const noticeBox = document.getElementById('mobileSelectionNotice');
    const noticeText = document.getElementById('mobileSelectionNoticeText');
    const closeNoticeBtn = document.getElementById('closeMobileNoticeBtn');
    const amenitiesTables = document.querySelectorAll('.amenities-table');
    const amenitiesTableWrappers = document.querySelectorAll('.amenity-category-section .amenities-table-wrapper');

    function getCategoryTitle(category) {
        const sectionBtn = document.querySelector('.btn-mobile-table-edit[data-category="' + category + '"]');
        if (sectionBtn && sectionBtn.getAttribute('data-title')) {
            return sectionBtn.getAttribute('data-title');
        }
        return category ? (category.charAt(0).toUpperCase() + category.slice(1)) : '';
    }

    function flashTableBorder(category, mode) {
        amenitiesTableWrappers.forEach(function(wrapper) {
            wrapper.classList.remove('flash-edit', 'flash-delete');
        });

        if (!category) {
            return;
        }

        const sectionEl = document.querySelector('.amenity-category-section[data-category="' + category + '"]');
        const targetWrapper = sectionEl ? sectionEl.querySelector('.amenities-table-wrapper') : null;
        if (!targetWrapper) {
            return;
        }

        void targetWrapper.offsetWidth;
        const flashClass = mode === 'delete' ? 'flash-delete' : 'flash-edit';
        targetWrapper.classList.add(flashClass);
        targetWrapper.addEventListener('animationend', function handleFlashEnd() {
            targetWrapper.classList.remove(flashClass);
            targetWrapper.removeEventListener('animationend', handleFlashEnd);
        });
    }

    function setMobileMode(mode, category) {
        const targetCategory = category || null;

        if (activeMobileMode === mode && activeMobileCategory === targetCategory) {
            clearMobileMode();
            return;
        }

        activeMobileMode = mode;
        activeMobileCategory = targetCategory;

        amenitiesTables.forEach(function(table) {
            table.classList.remove('mode-edit', 'mode-delete');
            const tableCategory = table.getAttribute('data-category');
            if (mode && tableCategory === targetCategory) {
                table.classList.add('mode-' + mode);
            }
        });

        mobileTableEditBtns.forEach(function(btn) {
            const btnCategory = btn.getAttribute('data-category');
            if (mode === 'edit' && btnCategory === targetCategory) {
                btn.classList.add('btn-dark', 'active');
                btn.classList.remove('btn-outline-dark');
            } else {
                btn.classList.remove('btn-dark', 'active');
                btn.classList.add('btn-outline-dark');
            }
        });

        mobileTableDeleteBtns.forEach(function(btn) {
            const btnCategory = btn.getAttribute('data-category');
            if (mode === 'delete' && btnCategory === targetCategory) {
                btn.classList.add('active', 'border-2', 'border-dark');
            } else {
                btn.classList.remove('active', 'border-2', 'border-dark');
            }
        });

        if (targetCategory) {
            flashTableBorder(targetCategory, mode);
        } else {
            amenitiesTableWrappers.forEach(function(wrapper) {
                wrapper.classList.remove('flash-edit', 'flash-delete');
            });
        }

        const sectionTitle = getCategoryTitle(targetCategory);

        if (noticeBox) {
            noticeBox.classList.add('d-none');
        }

        if (mode === 'edit' || mode === 'delete') {
            const noticeMessage = mode === 'edit'
                ? 'Please select a row in ' + sectionTitle + ' to edit.'
                : 'Please select a row in ' + sectionTitle + ' to delete.';
            if (typeof window.showAdminNotification === 'function') {
                window.showAdminNotification(noticeMessage, mode === 'edit' ? 'info' : 'danger');
            }
        }
    }

    function clearMobileMode() {
        activeMobileMode = null;
        activeMobileCategory = null;
        amenitiesTables.forEach(function(table) {
            table.classList.remove('mode-edit', 'mode-delete');
        });
        mobileTableEditBtns.forEach(function(btn) {
            btn.classList.remove('btn-dark', 'active');
            btn.classList.add('btn-outline-dark');
        });
        mobileTableDeleteBtns.forEach(function(btn) {
            btn.classList.remove('active', 'border-2', 'border-dark');
        });
        if (noticeBox) {
            noticeBox.classList.add('d-none');
        }
    }

    if (closeNoticeBtn) {
        closeNoticeBtn.addEventListener('click', clearMobileMode);
    }

    function executeDelete(id, name) {
        openAdminDeleteConfirmModal('deleteForm' + id, 'Are you sure you want to delete "' + name + '"?');
    }

    // Interactive Status Toggle Switch
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '{{ csrf_token() }}';

    document.querySelectorAll('.amenity-toggle-switch').forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            const checkbox = this;
            const id = checkbox.getAttribute('data-id');
            const previousState = !checkbox.checked;

            checkbox.disabled = true;

            fetch('/amenities/' + id + '/toggle', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function(res) {
                if (!res.ok) {
                    throw new Error('Failed to toggle amenity status');
                }
                return res.json();
            })
            .then(function(data) {
                const isOffered = Boolean(data.offered);
                checkbox.checked = isOffered;
                checkbox.title = isOffered ? 'Offered' : 'Not Offered';
                broadcastAmenitiesSync();
            })
            .catch(function() {
                checkbox.checked = previousState;
            })
            .finally(function() {
                checkbox.disabled = false;
            });
        });
    });

    // Row click handler on mobile: requires clicking a table row
    document.querySelectorAll('.amenity-row').forEach(function(row) {
        row.addEventListener('click', function(e) {
            if (e.target.closest('button') || e.target.closest('form') || e.target.closest('.form-switch')) {
                return;
            }

            if (!activeMobileMode) {
                return;
            }

            const rowCategory = this.getAttribute('data-category') || 'items';
            if (activeMobileCategory !== null && rowCategory !== activeMobileCategory) {
                return;
            }

            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name') || '';

            if (activeMobileMode === 'edit') {
                clearMobileMode();
                openEditModal({
                    category: rowCategory,
                    id: id,
                    name: name,
                    price: this.getAttribute('data-price') || '',
                    charged: this.getAttribute('data-charged') || '',
                    imageUrl: this.getAttribute('data-image-url') || '',
                    hasImage: this.getAttribute('data-has-image') || '0'
                });
            } else if (activeMobileMode === 'delete') {
                clearMobileMode();
                executeDelete(id, name);
            }
        });
    });

    mobileTableEditBtns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            setMobileMode('edit', this.getAttribute('data-category') || 'items');
        });
    });

    mobileTableDeleteBtns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            setMobileMode('delete', this.getAttribute('data-category') || 'items');
        });
    });
})();
</script>
