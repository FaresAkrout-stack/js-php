// =============================================
// ServicePro - main.js
// =============================================

document.addEventListener('DOMContentLoaded', () => {

    // ---- Burger Menu ----
    const burger = document.getElementById('burger');
    const navLinks = document.querySelector('.nav-links');
    if (burger && navLinks) {
        burger.addEventListener('click', () => {
            navLinks.classList.toggle('open');
            burger.classList.toggle('active');
        });
    }

    // ---- Flash auto-dismiss ----
    const flash = document.getElementById('flash-msg');
    if (flash) {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transition = 'opacity 0.5s';
            setTimeout(() => flash.remove(), 500);
        }, 4000);
    }

    // ---- Confirm delete ----
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', e => {
            if (!confirm(el.dataset.confirm || 'Confirmer cette action ?')) {
                e.preventDefault();
            }
        });
    });

    // ---- Password show/hide toggle ----
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.querySelector(btn.dataset.target);
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
                btn.textContent = input.type === 'password' ? '👁' : '🙈';
            }
        });
    });

    // ---- Live form validation ----
    const emailInput = document.querySelector('input[type="email"]');
    if (emailInput) {
        emailInput.addEventListener('blur', () => {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const valid = re.test(emailInput.value);
            emailInput.style.borderColor = valid ? 'var(--green)' : emailInput.value ? 'var(--red)' : '';
        });
    }

    // ---- Stats counter animation ----
    document.querySelectorAll('.stat-value[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count, 10);
        let current = 0;
        const step = Math.ceil(target / 40);
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current;
            if (current >= target) clearInterval(timer);
        }, 30);
    });

    // ---- Scroll reveal ----
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.card, .stat-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });

    // Visible class triggers
    const style = document.createElement('style');
    style.textContent = '.visible { opacity: 1 !important; transform: translateY(0) !important; }';
    document.head.appendChild(style);

    // ---- AJAX: Réserver un service ----
    document.querySelectorAll('.btn-reserve').forEach(btn => {
        btn.addEventListener('click', async () => {
            const serviceId = btn.dataset.serviceId;
            const modal = document.getElementById('reservation-modal');
            if (modal) {
                modal.querySelector('input[name="service_id"]').value = serviceId;
                modal.style.display = 'flex';
            }
        });
    });

    // ---- Modal close ----
    document.querySelectorAll('.modal-close, .modal-overlay').forEach(el => {
        el.addEventListener('click', e => {
            if (e.target === el) {
                document.querySelectorAll('.modal').forEach(m => m.style.display = 'none');
            }
        });
    });

    // ---- Async reservation form ----
    const reservForm = document.getElementById('reservation-form');
    if (reservForm) {
        reservForm.addEventListener('submit', async e => {
            e.preventDefault();
            const btn = reservForm.querySelector('[type="submit"]');
            btn.disabled = true; btn.textContent = 'Envoi...';
            const data = new FormData(reservForm);
            try {
                const res = await fetch(reservForm.action, { method: 'POST', body: data });
                const json = await res.json();
                if (json.success) {
                    showToast(json.message || 'Réservation effectuée !', 'success');
                    reservForm.reset();
                    document.querySelectorAll('.modal').forEach(m => m.style.display = 'none');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(json.message || 'Erreur', 'error');
                }
            } catch { showToast('Erreur réseau', 'error'); }
            finally { btn.disabled = false; btn.textContent = 'Confirmer'; }
        });
    }

    // ---- Toast notification ----
    function showToast(msg, type = 'info') {
        const t = document.createElement('div');
        t.className = `flash flash-${type === 'success' ? 'success' : type === 'error' ? 'error' : 'info'}`;
        t.style.cssText = 'position:fixed;bottom:2rem;right:2rem;z-index:9999;max-width:360px;';
        t.innerHTML = msg;
        document.body.appendChild(t);
        setTimeout(() => { t.style.opacity='0'; t.style.transition='opacity 0.4s'; setTimeout(()=>t.remove(),400); }, 3500);
    }

    window.showToast = showToast;
});
