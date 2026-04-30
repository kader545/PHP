/**
 * FONCIER+ — JavaScript principal
 * Gestion des interactions, AJAX, validation côté client
 */

'use strict';

// ── Configuration ────────────────────────────────────────────
const FONCIER = {
    API_BASE: window.location.origin,
    NUS_PATTERN: /^NUS-\d{4}-\d{5}$/,
    GPS_LAT_RANGE: { min: -90,  max: 90  },
    GPS_LON_RANGE: { min: -180, max: 180 },
};

// ── Utilitaires ──────────────────────────────────────────────
function getToken() {
    return document.cookie.split(';')
        .find(c => c.trim().startsWith('foncier_token='))
        ?.split('=')[1] ?? '';
}

function showAlert(container, message, type = 'error') {
    const div = document.createElement('div');
    div.className = `alert alert-${type}`;
    div.innerHTML = `<strong>${type === 'error' ? 'Erreur' : 'Succès'} :</strong> ${message}`;
    container.prepend(div);
    setTimeout(() => div.remove(), 8000);
}

function showLoader(btn, loading = true) {
    if (loading) {
        btn._originalText = btn.textContent;
        btn.textContent = '⏳ Traitement...';
        btn.disabled = true;
    } else {
        btn.textContent = btn._originalText || 'Enregistrer';
        btn.disabled = false;
    }
}

// ── AJAX POST générique ──────────────────────────────────────
async function apiPost(endpoint, data) {
    const resp = await fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'Authorization': 'Bearer ' + getToken(),
        },
        body: JSON.stringify(data),
    });
    const json = await resp.json();
    if (!resp.ok) {
        const err = json.error || json.detail ||
            (json.errors ? json.errors.join('\n') : `Erreur ${resp.status}`);
        throw new Error(err);
    }
    return json;
}

// ── Vérification CCFM publique ───────────────────────────────
async function verifierCcfm(nus) {
    if (!FONCIER.NUS_PATTERN.test(nus)) {
        throw new Error('Format NUS invalide. Attendu: NUS-AAAA-NNNNN');
    }
    const resp = await fetch(`/api/v3/ccfm/verifier?nus=${encodeURIComponent(nus)}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });
    return await resp.json();
}

// ── Formulaire CCFM ─────────────────────────────────────────
function initCcfmForm() {
    const form = document.getElementById('ccfm-form');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        showLoader(btn, true);

        try {
            const data = Object.fromEntries(new FormData(form));
            // Convertir superficie en number
            if (data.superficie_m2) data.superficie_m2 = parseFloat(data.superficie_m2);

            const result = await apiPost('/ccfm/demandes', data);
            window.location.href = '/ccfm/demandes/' + result.ccfm_id;
        } catch (err) {
            showAlert(form, err.message, 'error');
        } finally {
            showLoader(btn, false);
        }
    });
}

// ── Fiche de constat (topographe) ───────────────────────────
function initFicheConstat() {
    const decisionSelect = document.getElementById('decision');
    const motifDiv       = document.getElementById('motif-refus');
    if (!decisionSelect || !motifDiv) return;

    decisionSelect.addEventListener('change', () => {
        const isRefus = decisionSelect.value === 'REFUS';
        motifDiv.style.display = isRefus ? 'block' : 'none';
        const ta = motifDiv.querySelector('textarea');
        if (ta) ta.required = isRefus;
    });

    // Bouton géolocalisation GPS
    const btnGps = document.getElementById('btn-gps');
    if (btnGps && navigator.geolocation) {
        btnGps.addEventListener('click', () => {
            btnGps.textContent = '📡 Localisation...';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const lat = document.getElementById('gps_mesure_latitude');
                    const lon = document.getElementById('gps_mesure_longitude');
                    if (lat) lat.value = pos.coords.latitude.toFixed(6);
                    if (lon) lon.value = pos.coords.longitude.toFixed(6);
                    btnGps.textContent = '✓ GPS capturé';
                    btnGps.style.background = '#065F46';
                    btnGps.style.color = '#fff';
                },
                (err) => {
                    btnGps.textContent = '⚠ GPS non disponible';
                    console.warn('GPS error:', err);
                },
                { enableHighAccuracy: true, timeout: 15000 }
            );
        });
    }
}

// ── Portail de vérification publique ─────────────────────────
function initVerificationPortal() {
    const form   = document.getElementById('verify-form');
    const result = document.getElementById('verify-result');
    if (!form || !result) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const nus = document.getElementById('nus-input')?.value?.trim();
        if (!nus) return;

        result.innerHTML = '<p>🔍 Vérification en cours...</p>';

        try {
            const data = await verifierCcfm(nus);
            if (data.valide) {
                result.innerHTML = `
                    <div class="alert alert-success">
                        <strong>✓ CCFM Valide</strong><br>
                        NUS : <strong>${data.nus ?? nus}</strong><br>
                        Titulaire : ${data.nom_prenom ?? '—'}<br>
                        Expire le : ${data.expire_le ? new Date(data.expire_le).toLocaleDateString('fr-FR') : '—'}<br>
                        Superficie : ${data.superficie_m2 ?? '—'} m²
                    </div>`;
            } else {
                result.innerHTML = `
                    <div class="alert alert-error">
                        <strong>✗ CCFM Invalide ou inexistant</strong><br>
                        ${data.motif ?? 'Ce NUS ne correspond à aucun certificat valide.'}
                    </div>`;
            }
        } catch (err) {
            result.innerHTML = `<div class="alert alert-error">Erreur: ${err.message}</div>`;
        }
    });
}

// ── Flash messages auto-dismiss ──────────────────────────────
function initFlashMessages() {
    document.querySelectorAll('.flash-auto-dismiss').forEach(el => {
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transition = 'opacity .5s';
            setTimeout(() => el.remove(), 500);
        }, 5000);
    });
}

// ── Navigation active ────────────────────────────────────────
function markActiveNav() {
    const path = window.location.pathname;
    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href') ?? '';
        if (href !== '/' && path.startsWith(href)) {
            link.classList.add('active');
        } else if (href === '/' && path === '/') {
            link.classList.add('active');
        }
    });
}

// ── Confirmation suppression ─────────────────────────────────
function initDeleteConfirm() {
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', (e) => {
            if (!confirm(el.dataset.confirm || 'Confirmer cette action ?')) {
                e.preventDefault();
            }
        });
    });
}

// ── Init ─────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    initCcfmForm();
    initFicheConstat();
    initVerificationPortal();
    initFlashMessages();
    markActiveNav();
    initDeleteConfirm();
});
