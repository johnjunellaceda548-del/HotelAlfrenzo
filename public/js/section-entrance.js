/**
 * Staggered Entrance (Cascade) Controller for Receptionist & Administrator
 * Animates only the direct content blocks inside <main> when switching
 * between sidebar sections, leaving the sidebar and topbar unaffected.
 */
(function () {
    'use strict';

    var STAGGER_STEP_MS = 150;
    var ANIMATION_DURATION_MS = 150;
    var IGNORED_TAGS = { STYLE: true, LINK: true, SCRIPT: true, TEMPLATE: true, NOSCRIPT: true };

    function detectContext() {
        var path = window.location.pathname || '';
        if (path.indexOf('/admindashboard') === 0 || document.getElementById('adminSidebarNavList')) {
            var params = new URLSearchParams(window.location.search || '');
            return {
                role: 'admin',
                section: 'admin:' + (params.get('section') || 'overview')
            };
        }
        return {
            role: 'receptionist',
            section: 'receptionist:' + path
        };
    }

    function isVisualBlock(el) {
        if (!el || el.nodeType !== 1) {
            return false;
        }
        if (IGNORED_TAGS[el.tagName]) {
            return false;
        }
        if (el.classList.contains('modal') || el.classList.contains('d-none')) {
            return false;
        }
        return true;
    }

    function isLayoutWrapper(el) {
        if (!el || el.tagName !== 'DIV') {
            return false;
        }
        // Never unwrap actual UI components (cards, panels, alerts, tables, forms)
        if (
            el.classList.contains('card') ||
            el.classList.contains('kpi-card') ||
            el.classList.contains('notifications-panel') ||
            el.classList.contains('alert') ||
            el.classList.contains('table-responsive') ||
            el.classList.contains('sales-reports-filter-bar')
        ) {
            return false;
        }
        // Unwrap Bootstrap grid/layout containers so each child component animates 1-by-1
        if (
            el.classList.contains('admin-content-container') ||
            el.classList.contains('container-fluid') ||
            el.classList.contains('container') ||
            el.classList.contains('row') ||
            /\bcol(-[a-z]+)?(-\d+)?\b/.test(el.className)
        ) {
            return Array.prototype.some.call(el.children, isVisualBlock);
        }
        return false;
    }

    function collectTargetBlocks(mainEl) {
        if (!mainEl) {
            return [];
        }

        var rootChildren = Array.prototype.filter.call(mainEl.children, isVisualBlock);

        // Unwrap .admin-content-container first, then unwrap a single outer .card shell
        // (e.g. Activity Logs, Room Management, Amenities) so internal sections & cards animate 1-by-1.
        var entryNode = mainEl;
        if (
            rootChildren.length === 1 &&
            rootChildren[0].classList.contains('admin-content-container')
        ) {
            entryNode = rootChildren[0];
            rootChildren = Array.prototype.filter.call(entryNode.children, isVisualBlock);
        }

        if (
            rootChildren.length === 1 &&
            rootChildren[0].tagName === 'DIV' &&
            rootChildren[0].classList.contains('card')
        ) {
            var cardChildren = Array.prototype.filter.call(rootChildren[0].children, isVisualBlock);
            if (cardChildren.length > 1) {
                entryNode = rootChildren[0];
            }
        }

        var targets = [];
        function walk(container) {
            var children = Array.prototype.filter.call(container.children, isVisualBlock);
            children.forEach(function (child) {
                if (isLayoutWrapper(child)) {
                    walk(child);
                } else {
                    targets.push(child);
                }
            });
        }

        walk(entryNode);
        return targets;
    }

    function bindSidebarLinks(role) {
        var navLists = document.querySelectorAll('#receptionistSidebarNavList, #adminSidebarNavList');
        navLists.forEach(function (navList) {
            if (navList.dataset.entranceBound === 'true') {
                return;
            }
            navList.dataset.entranceBound = 'true';

            var links = navList.querySelectorAll('.sidebar-nav-link, .nav-link');
            links.forEach(function (link) {
                link.addEventListener('click', function () {
                    if (
                        this.getAttribute('data-bs-toggle') === 'modal' ||
                        this.closest('[data-bs-toggle="modal"]')
                    ) {
                        return;
                    }
                    try {
                        sessionStorage.setItem('hotel_section_entrance_pending_' + role, '1');
                    } catch (e) {}
                });
            });
        });
    }

    function runEntranceAnimation(ctx) {
        var mainEl = document.querySelector('.receptionist-main-content, .admin-main-content');
        var blocks = collectTargetBlocks(mainEl);

        function notifyEntranceComplete() {
            if (window.__hotelSectionEntranceCompleted) {
                return;
            }
            window.__hotelSectionEntranceCompleted = true;
            window.dispatchEvent(new CustomEvent('hotel:section-entrance-complete', { detail: ctx }));
        }

        if (!blocks.length) {
            document.documentElement.classList.remove('stagger-entrance-pending');
            notifyEntranceComplete();
            return;
        }

        var reducedMotion =
            typeof window.matchMedia === 'function' &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (reducedMotion) {
            document.documentElement.classList.remove('stagger-entrance-pending');
            notifyEntranceComplete();
            return;
        }

        blocks.forEach(function (el, idx) {
            var delay = idx * STAGGER_STEP_MS;
            el.classList.add('stagger-entrance-item');
            el.style.setProperty('--stagger-delay', delay + 'ms');
        });

        var remaining = blocks.length;
        function markBlockDone() {
            remaining--;
            if (remaining <= 0) {
                notifyEntranceComplete();
            }
        }

        // Reveal container and start 1-by-1 sequence on next frame to avoid any flicker
        requestAnimationFrame(function () {
            document.documentElement.classList.remove('stagger-entrance-pending');

            blocks.forEach(function (el, idx) {
                var delay = idx * STAGGER_STEP_MS;
                el.classList.add('stagger-entrance-active');

                var cleaned = false;
                function cleanup() {
                    if (cleaned) {
                        return;
                    }
                    cleaned = true;
                    el.classList.remove('stagger-entrance-item', 'stagger-entrance-active');
                    el.style.removeProperty('--stagger-delay');
                    markBlockDone();
                }

                el.addEventListener('animationend', function handler(event) {
                    if (event.target === el) {
                        el.removeEventListener('animationend', handler);
                        cleanup();
                    }
                });

                // Fallback cleanup in case animationend is skipped
                setTimeout(cleanup, ANIMATION_DURATION_MS + delay + 120);
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var ctx = window.__hotelSectionEntrance || detectContext();
        bindSidebarLinks(ctx.role);

        var shouldAnimate = Boolean(window.__hotelSectionEntrance && window.__hotelSectionEntrance.shouldAnimate);
        if (!shouldAnimate) {
            document.documentElement.classList.remove('stagger-entrance-pending');
            window.__hotelSectionEntranceCompleted = true;
            window.dispatchEvent(new CustomEvent('hotel:section-entrance-complete', { detail: ctx }));
            return;
        }

        try {
            sessionStorage.removeItem('hotel_section_entrance_pending_' + ctx.role);
            sessionStorage.setItem('hotel_section_last_' + ctx.role, ctx.section);
        } catch (e) {}

        runEntranceAnimation(ctx);
    });
})();
