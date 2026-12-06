/**
 * Count-Up Number Animation Controller
 * Animates only the numerical values inside specified statistic cards
 * once per login session, after the Staggered Entrance sequence finishes.
 */
(function () {
    'use strict';

    var DURATION_MS = 800;

    var GROUPS = {
        'receptionist:overview': {
            ids: ['kpi-available', 'kpi-occupied', 'kpi-reserved', 'kpi-maintenance'],
            asyncLoad: false
        },
        'admin:overview': {
            ids: ['admin-occupancy-count', 'admin-revenue-today', 'admin-checkins-today', 'admin-checkouts-today'],
            asyncLoad: false
        },
        'admin:salerep': {
            ids: ['salesTotalRevenueValue', 'salesAdrValue', 'salesTotalBookingsValue', 'monthlyTargetValue'],
            asyncLoad: true
        },
        'admin:rooms': {
            ids: ['admin-kpi-available', 'admin-kpi-occupied', 'admin-kpi-reserved', 'admin-kpi-maintenance'],
            asyncLoad: false
        }
    };

    function getStorageKey(role) {
        return 'hotel_countup_done_' + role;
    }

    function getDoneMap(role) {
        try {
            var raw = sessionStorage.getItem(getStorageKey(role));
            return raw ? JSON.parse(raw) : {};
        } catch (e) {
            return {};
        }
    }

    function isGroupDone(role, groupKey) {
        var map = getDoneMap(role);
        return Boolean(map[groupKey]);
    }

    function markGroupDone(role, groupKey) {
        try {
            var map = getDoneMap(role);
            map[groupKey] = true;
            sessionStorage.setItem(getStorageKey(role), JSON.stringify(map));
        } catch (e) {}
    }

    function parseNumberSpec(text) {
        var raw = String(text || '').trim();
        var prefixMatch = raw.match(/^([^\d\-]*)/);
        var prefix = prefixMatch ? prefixMatch[1] : '';
        var suffixMatch = raw.match(/([^\d.,]*)$/);
        var suffix = suffixMatch ? suffixMatch[1] : '';
        var numericStr = raw.replace(/[^0-9.\-]/g, '');
        var value = parseFloat(numericStr);
        if (isNaN(value)) {
            value = 0;
        }
        var decimalPart = numericStr.split('.')[1];
        var decimals = decimalPart ? decimalPart.length : 0;

        var spec = {
            raw: raw,
            prefix: prefix,
            suffix: suffix,
            value: value,
            decimals: decimals
        };
        if (!spec.raw) {
            spec.raw = formatValue(0, spec);
        }
        return spec;
    }

    function formatValue(val, spec) {
        var formatted = Number(val).toLocaleString('en-US', {
            minimumFractionDigits: spec.decimals,
            maximumFractionDigits: spec.decimals
        });
        return spec.prefix + formatted + spec.suffix;
    }

    function animateElement(el, spec) {
        if (!el) {
            return;
        }

        var reducedMotion =
            typeof window.matchMedia === 'function' &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (reducedMotion || spec.value <= 0) {
            el.textContent = spec.value <= 0 ? formatValue(0, spec) : spec.raw;
            if (el.id) {
                delete heldSpecs[el.id];
            }
            return;
        }

        var startTime = null;
        var target = spec.value;
        var id = el.id;

        function step(timestamp) {
            if (startTime === null) {
                startTime = timestamp;
            }
            // Read latest spec in case live poll updated target while holding
            var activeSpec = (id && heldSpecs[id]) ? heldSpecs[id] : spec;
            target = activeSpec.value;

            var elapsed = timestamp - startTime;
            var progress = Math.min(elapsed / DURATION_MS, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            var current = target * eased;

            if (activeSpec.decimals === 0) {
                current = Math.round(current);
            }

            if (progress < 1) {
                el.textContent = formatValue(current, activeSpec);
                requestAnimationFrame(step);
            } else {
                el.textContent = activeSpec.raw;
                if (id) {
                    delete heldSpecs[id];
                }
            }
        }

        requestAnimationFrame(step);
    }

    function detectGroupKey() {
        var path = window.location.pathname || '';
        if (path.indexOf('/admindashboard') === 0 || document.getElementById('adminSidebarNavList')) {
            var params = new URLSearchParams(window.location.search || '');
            var section = params.get('section') || 'overview';
            if (section === 'overview' || section === 'salerep' || section === 'rooms') {
                return { role: 'admin', groupKey: 'admin:' + section };
            }
            return { role: 'admin', groupKey: null };
        }

        if (document.getElementById('kpi-available')) {
            return { role: 'receptionist', groupKey: 'receptionist:overview' };
        }
        return { role: 'receptionist', groupKey: null };
    }

    var pendingSpecs = null;
    var heldSpecs = {};
    var salesDataReady = false;
    var entranceReady = Boolean(window.__hotelSectionEntranceCompleted);
    var started = false;
    var prepared = false;

    window.HotelCountUp = {
        isHolding: function (id) {
            return Boolean(id && heldSpecs[id]);
        },
        updateTarget: function (id, newText) {
            if (!id || !heldSpecs[id]) {
                return;
            }
            heldSpecs[id] = parseNumberSpec(newText);
            if (pendingSpecs) {
                pendingSpecs.forEach(function (item) {
                    if (item.el && item.el.id === id) {
                        item.spec = heldSpecs[id];
                    }
                });
            }
        }
    };

    function prepareInitialZeros() {
        if (prepared) {
            return;
        }
        prepared = true;

        var ctx = detectGroupKey();
        if (!ctx.groupKey || !GROUPS[ctx.groupKey] || isGroupDone(ctx.role, ctx.groupKey)) {
            document.documentElement.classList.remove('countup-pending');
            return;
        }

        var group = GROUPS[ctx.groupKey];

        if (group.asyncLoad) {
            // Reset placeholder/initial values to 0 / ₱0.00 until API data + entrance finish
            var revEl = document.getElementById('salesTotalRevenueValue');
            var adrEl = document.getElementById('salesAdrValue');
            var bookEl = document.getElementById('salesTotalBookingsValue');
            var targetEl = document.getElementById('monthlyTargetValue');
            if (revEl) revEl.textContent = '₱0.00';
            if (adrEl) adrEl.textContent = '₱0.00';
            if (bookEl) bookEl.textContent = '0';
            if (targetEl) targetEl.textContent = '₱0.00';
            document.documentElement.classList.remove('countup-pending');
            return;
        }

        pendingSpecs = [];
        group.ids.forEach(function (id) {
            var el = document.getElementById(id);
            if (!el) {
                return;
            }
            var spec = parseNumberSpec(el.textContent);
            el.textContent = formatValue(0, spec);
            if (spec.value > 0) {
                heldSpecs[id] = spec;
                pendingSpecs.push({ el: el, spec: spec });
            }
        });

        document.documentElement.classList.remove('countup-pending');
    }

    function captureSalesSpecs() {
        var ctx = detectGroupKey();
        if (ctx.groupKey !== 'admin:salerep' || isGroupDone(ctx.role, ctx.groupKey)) {
            return;
        }

        pendingSpecs = [];
        GROUPS['admin:salerep'].ids.forEach(function (id) {
            var el = document.getElementById(id);
            if (!el) {
                return;
            }
            var spec = parseNumberSpec(el.textContent);
            heldSpecs[id] = spec;
            pendingSpecs.push({ el: el, spec: spec });
            // Keep at 0 until entrance animation completes
            if (!entranceReady) {
                el.textContent = formatValue(0, spec);
            }
        });
    }

    function tryRunCountUp() {
        if (started || !entranceReady) {
            return;
        }

        var ctx = detectGroupKey();
        if (!ctx.groupKey || !GROUPS[ctx.groupKey] || isGroupDone(ctx.role, ctx.groupKey)) {
            return;
        }

        var group = GROUPS[ctx.groupKey];
        if (group.asyncLoad && !salesDataReady) {
            return;
        }

        started = true;
        markGroupDone(ctx.role, ctx.groupKey);
        if (!pendingSpecs || !pendingSpecs.length) {
            return;
        }

        pendingSpecs.forEach(function (item) {
            item.el.textContent = formatValue(0, item.spec);
            animateElement(item.el, item.spec);
        });
    }

    window.addEventListener('hotel:section-entrance-complete', function () {
        entranceReady = true;
        tryRunCountUp();
    });

    window.addEventListener('hotel:sales-cards-loaded', function () {
        if (salesDataReady) {
            return;
        }
        salesDataReady = true;
        captureSalesSpecs();
        tryRunCountUp();
    });

    // Run synchronously right away (script is at bottom of <body>) so 0 is set before first paint
    prepareInitialZeros();
    if (window.__hotelSectionEntranceCompleted) {
        entranceReady = true;
        tryRunCountUp();
    }
})();
