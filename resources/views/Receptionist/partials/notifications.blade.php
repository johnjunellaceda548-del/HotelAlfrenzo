<style>
    .receptionist-notification-overlay {
        position: fixed;
        top: 1.25rem;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1090;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.625rem;
        width: max-content;
        max-width: calc(100vw - 2rem);
        pointer-events: none;
    }

    .receptionist-notification-item {
        pointer-events: auto;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        width: auto;
        max-width: calc(100vw - 2rem);
        margin: 0 !important;
        padding: 0.75rem 1rem !important;
        white-space: nowrap;
        box-shadow: 0 0.5rem 1.25rem rgba(0, 0, 0, 0.16);
        opacity: 0;
        transform: translateY(-12px);
        transition: opacity 0.35s ease, transform 0.35s ease;
    }

    .receptionist-notification-text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .receptionist-notification-item.alert-dismissible .btn-close {
        position: static;
        padding: 0.25rem;
        flex-shrink: 0;
    }

    .receptionist-notification-item.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .receptionist-notification-item.is-hiding {
        opacity: 0;
        transform: translateY(-12px);
    }

    @media (prefers-reduced-motion: reduce) {
        .receptionist-notification-item {
            transition: opacity 0.15s ease;
            transform: none;
        }

        .receptionist-notification-item.is-visible,
        .receptionist-notification-item.is-hiding {
            transform: none;
        }
    }
</style>

<div id="receptionistNotificationOverlay"
     class="receptionist-notification-overlay"
     aria-live="polite"
     aria-atomic="false">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible receptionist-notification-item" role="alert">
            <div class="receptionist-notification-text">{{ session('success') }}</div>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible receptionist-notification-item" role="alert">
            <div class="receptionist-notification-text">{{ session('error') }}</div>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible receptionist-notification-item" role="alert">
            <div class="receptionist-notification-text">{{ session('warning') }}</div>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible receptionist-notification-item" role="alert">
            <div class="receptionist-notification-text">{{ session('info') }}</div>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible receptionist-notification-item" role="alert">
            <div class="receptionist-notification-text">{{ implode(' • ', $errors->all()) }}</div>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
    @endif
</div>

<script>
    (function () {
        var AUTO_DISMISS_MS = 5000;
        var FADE_OUT_FALLBACK_MS = 400;

        function dismissNotification(el) {
            if (!el || el.dataset.dismissing === 'true') {
                return;
            }
            el.dataset.dismissing = 'true';

            if (el._dismissTimer) {
                clearTimeout(el._dismissTimer);
                el._dismissTimer = null;
            }

            el.classList.remove('is-visible');
            el.classList.add('is-hiding');

            var removed = false;
            function removeEl() {
                if (removed) {
                    return;
                }
                removed = true;
                if (el.parentNode) {
                    el.parentNode.removeChild(el);
                }
            }

            el.addEventListener('transitionend', function handler(event) {
                if (event.target === el && event.propertyName === 'opacity') {
                    el.removeEventListener('transitionend', handler);
                    removeEl();
                }
            });

            setTimeout(removeEl, FADE_OUT_FALLBACK_MS);
        }

        function initNotificationItem(el) {
            if (!el || el.dataset.initialized === 'true') {
                return;
            }
            el.dataset.initialized = 'true';

            var closeBtn = el.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    dismissNotification(el);
                });
            }

            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    el.classList.add('is-visible');
                });
            });

            el._dismissTimer = setTimeout(function () {
                dismissNotification(el);
            }, AUTO_DISMISS_MS);
        }

        window.showReceptionistNotification = function (message, type) {
            if (!message) {
                return;
            }

            var container = document.getElementById('receptionistNotificationOverlay');
            if (!container) {
                return;
            }

            var alertType = type || 'success';
            if (alertType === 'error') {
                alertType = 'danger';
            }

            var el = document.createElement('div');
            el.className = 'alert alert-' + alertType + ' alert-dismissible receptionist-notification-item';
            el.setAttribute('role', 'alert');

            var body = document.createElement('div');
            body.className = 'receptionist-notification-text';
            body.textContent = message;

            var closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'btn-close';
            closeBtn.setAttribute('aria-label', 'Close');

            el.appendChild(body);
            el.appendChild(closeBtn);
            container.appendChild(el);

            initNotificationItem(el);
        };

        document.addEventListener('DOMContentLoaded', function () {
            var items = document.querySelectorAll('#receptionistNotificationOverlay .receptionist-notification-item');
            items.forEach(initNotificationItem);
        });
    })();
</script>
