/* =============================================
   L'Instant Désir — script.js
   ============================================= */

// ── Nav solid on scroll ────────────────────────
const nav = document.getElementById('nav');
const backTop = document.getElementById('backTop');

window.addEventListener('scroll', () => {
  const y = window.scrollY;
  nav.classList.toggle('solid', y > 60);
  backTop && backTop.classList.toggle('show', y > 400);
}, { passive: true });

// ── Retour en haut ─────────────────────────────
if (backTop) {
  backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// ── Burger / menu mobile ───────────────────────
const burger   = document.getElementById('burger');
const mobMenu  = document.getElementById('mobMenu');
const mobClose = document.getElementById('mobClose');

function openMob()  { burger.classList.add('open'); mobMenu.classList.add('open'); document.body.style.overflow='hidden'; }
function closeMob() { burger.classList.remove('open'); mobMenu.classList.remove('open'); document.body.style.overflow=''; }

burger && burger.addEventListener('click', () => {
  if (mobMenu.classList.contains('open')) {
    closeMob();
  } else {
    openMob();
  }
});
mobClose && mobClose.addEventListener('click', closeMob);
mobMenu && mobMenu.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMob));

// ── Hero zoom au chargement ────────────────────
document.addEventListener('DOMContentLoaded', () => {
  document.body.classList.add('loaded');
});

// ── Smooth scroll ──────────────────────────────
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    const id = this.getAttribute('href');
    if (id === '#') return;
    const target = document.querySelector(id);
    if (!target) return;
    e.preventDefault();
    closeMob();
    const offset = nav.offsetHeight + 10;
    window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset, behavior: 'smooth' });
  });
});

// ── Animations au scroll (slides + reveal) ─────
const THRESHOLD_SLIDE  = 0.15;
const THRESHOLD_REVEAL = 0.12;

// Slides plein écran — zoom image + texte
const slides = document.querySelectorAll('.slide');
const slideObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('in-view');
      slideObs.unobserve(e.target);
    }
  });
}, { threshold: THRESHOLD_SLIDE, rootMargin: '0px 0px -60px 0px' });
slides.forEach(s => slideObs.observe(s));

// Éléments .reveal (sections équipements, tarifs, packs…)
const revealEls = document.querySelectorAll('.reveal');
const revealObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('in-view');
      revealObs.unobserve(e.target);
    }
  });
}, { threshold: THRESHOLD_REVEAL, rootMargin: '0px 0px -40px 0px' });
revealEls.forEach(el => revealObs.observe(el));

// Observer auto pour les enfants des sections
// (eq-item, tarif-card, pack-card, contact-item)
const autoReveal = document.querySelectorAll(
  '.eq-item, .tarif-card, .pack-card, .contact-item, .section-head'
);
autoReveal.forEach((el, i) => {
  el.classList.add('reveal');
  el.style.setProperty('--d', `${Math.min(i % 8, 7) * 70}ms`);
  revealObs.observe(el);
});

// ── Parallaxe léger sur images de slides (desktop) ──
const isDesktop = () => window.innerWidth >= 1024;

function parallax() {
  if (!isDesktop()) return;
  const vh = window.innerHeight;
  document.querySelectorAll('.slide-bg, .hero-bg').forEach(bg => {
    const section = bg.closest('section, #hero');
    if (!section) return;
    const rect = section.getBoundingClientRect();
    const progress = 1 - (rect.bottom / (vh + rect.height));
    bg.style.transform = `translateY(${(progress - 0.5) * 50}px) scale(1.08)`;
  });
}
window.addEventListener('scroll', parallax, { passive: true });

// ── Gestion du formulaire de réservation (PHP) ──
const resaForm = document.getElementById('resaForm');
const formStatus = document.getElementById('formStatus');
const btnSubmitResa = document.getElementById('btnSubmitResa');

if (resaForm) {
  resaForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Changement du bouton en mode chargement
    const originalText = btnSubmitResa.innerText;
    btnSubmitResa.innerText = "Envoi en cours...";
    btnSubmitResa.disabled = true;
    formStatus.className = "form-status";
    formStatus.style.display = "none";

    // Récupération des données du formulaire
    const formData = new FormData(resaForm);

    try {
      // Envoi via fetch() au script PHP local (XAMPP ou OVH)
      const response = await fetch('send_mail.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.json();

      if (response.ok && result.status === 'success') {
          formStatus.textContent = "Demande envoyée avec succès ! Nous vous recontactons très vite.";
          formStatus.className = "form-status success";
          formStatus.style.display = "block";
          resaForm.reset();
      } else {
          throw new Error(result.message || "Erreur serveur.");
      }
    } catch (error) {
        formStatus.textContent = "Erreur lors de l'envoi. Merci de nous appeler directement.";
        formStatus.className = "form-status error";
        formStatus.style.display = "block";
        console.error("PHP Mailer Error:", error);
    } finally {
        btnSubmitResa.innerText = originalText;
        btnSubmitResa.disabled = false;
    }
  });
}

// Fin script.js
