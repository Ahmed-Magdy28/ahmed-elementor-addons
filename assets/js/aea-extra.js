(function () {
	'use strict';

	const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* 1. Animated Counter */
	function animateCounter(el) {
		const start = parseFloat(el.dataset.start || '0');
		const end = parseFloat(el.dataset.end || '0');
		const duration = Math.max(300, parseInt(el.dataset.duration || '1500', 10));
		if (reducedMotion || start === end) {
			el.textContent = String(end);
			return;
		}
		const decimals = (String(end).split('.')[1] || '').length;
		const startTime = performance.now();

		function step(now) {
			const progress = Math.min(1, (now - startTime) / duration);
			const eased = 1 - Math.pow(1 - progress, 3);
			const val = start + (end - start) * eased;
			el.textContent = decimals > 0 ? val.toFixed(decimals) : String(Math.round(val));
			if (progress < 1) requestAnimationFrame(step);
		}
		requestAnimationFrame(step);
	}

	function initCounters() {
		const counters = document.querySelectorAll('.aea-counter-num');
		if (!counters.length) return;
		if (!('IntersectionObserver' in window)) {
			counters.forEach(animateCounter);
			return;
		}
		const obs = new IntersectionObserver((entries, observer) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					animateCounter(entry.target);
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.25 });
		counters.forEach((el) => obs.observe(el));
	}

	/* 2. Gallery Native Lightbox */
	let lightbox = null;
	let lastGalleryBtn = null;

	function ensureLightbox() {
		if (lightbox) return lightbox;
		lightbox = document.createElement('div');
		lightbox.className = 'aea-lightbox';
		lightbox.setAttribute('role', 'dialog');
		lightbox.setAttribute('aria-modal', 'true');
		lightbox.hidden = true;

		const close = document.createElement('button');
		close.type = 'button';
		close.className = 'aea-lightbox-close';
		close.setAttribute('aria-label', 'Close image');
		close.textContent = '×';

		const img = document.createElement('img');
		img.alt = '';

		lightbox.appendChild(close);
		lightbox.appendChild(img);
		document.body.appendChild(lightbox);

		close.addEventListener('click', closeLightbox);
		lightbox.addEventListener('click', (e) => {
			if (e.target === lightbox) closeLightbox();
		});
		return lightbox;
	}

	function closeLightbox() {
		if (!lightbox || lightbox.hidden) return;
		lightbox.hidden = true;
		if (lastGalleryBtn) {
			lastGalleryBtn.focus();
			lastGalleryBtn = null;
		}
	}

	document.addEventListener('click', (e) => {
		const item = e.target.closest('.aea-gallery-item');
		if (item) {
			const lb = ensureLightbox();
			const img = lb.querySelector('img');
			img.src = item.dataset.lightboxSrc || '';
			img.alt = item.dataset.lightboxAlt || '';
			lastGalleryBtn = item;
			lb.hidden = false;
			lb.querySelector('.aea-lightbox-close').focus();
			return;
		}

		/* 3. Alert Dismiss */
		const alertClose = e.target.closest('.aea-alert-close');
		if (alertClose) {
			const alert = alertClose.closest('.aea-alert');
			if (alert) alert.remove();
			return;
		}

		/* 4. Tabs Click */
		const tabBtn = e.target.closest('.aea-tab-btn');
		if (tabBtn) {
			const wrap = tabBtn.closest('.aea-tabs');
			if (!wrap) return;
			const buttons = wrap.querySelectorAll('.aea-tab-btn');
			const panels = wrap.querySelectorAll('.aea-tab-panel');
			buttons.forEach((btn) => {
				const active = btn === tabBtn;
				btn.classList.toggle('is-active', active);
				btn.setAttribute('aria-selected', String(active));
				btn.setAttribute('tabindex', active ? '0' : '-1');
			});
			const targetId = tabBtn.getAttribute('aria-controls');
			panels.forEach((panel) => {
				panel.hidden = panel.id !== targetId;
			});
			return;
		}

		/* 5. Back to Top Click */
		if (e.target.closest('.aea-btt')) {
			window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
		}
	});

	/* Tabs Keyboard & Lightbox Escape */
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') {
			closeLightbox();
			return;
		}
		const tab = e.target.closest('.aea-tab-btn');
		if (!tab || (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft')) return;
		const wrap = tab.closest('.aea-tabs');
		const list = Array.from(wrap.querySelectorAll('.aea-tab-btn'));
		const idx = list.indexOf(tab);
		const dir = document.documentElement.dir === 'rtl' ? -1 : 1;
		const step = e.key === 'ArrowRight' ? dir : -dir;
		const next = list[(idx + step + list.length) % list.length];
		next.focus();
		next.click();
	});

	/* 6. Back to Top Visibility & Scroll Progress Bar */
	function initScrollTools() {
		const btt = document.querySelector('.aea-btt');
		const bar = document.querySelector('.aea-scroll-progress span');
		if (!btt && !bar) return;

		const threshold = btt ? parseInt(btt.dataset.threshold || '250', 10) : 250;
		const onScroll = () => {
			const top = window.scrollY || document.documentElement.scrollTop;
			if (btt) btt.hidden = top < threshold;
			if (bar) {
				const max = document.documentElement.scrollHeight - window.innerHeight;
				const pct = max > 0 ? Math.min(100, (top / max) * 100) : 0;
				bar.style.width = `${pct}%`;
			}
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	function initAll() {
		initCounters();
		initScrollTools();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}
})();
