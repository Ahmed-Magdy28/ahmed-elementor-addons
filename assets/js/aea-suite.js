(function () {
	'use strict';

	const DARK_KEY = 'aea_reading_dark_mode';

	/* 1. Mini Carousels (Testimonial & Media) */
	function initMiniCarousel(wrap) {
		const slides = Array.from(wrap.querySelectorAll('.aea-mc-slide'));
		if (slides.length <= 1) return;
		let current = 0;

		const goTo = (index) => {
			current = (index + slides.length) % slides.length;
			slides.forEach((slide, i) => {
				const active = i === current;
				slide.classList.toggle('is-active', active);
				slide.setAttribute('aria-hidden', String(!active));
			});
		};

		const prev = wrap.querySelector('.aea-mc-prev');
		const next = wrap.querySelector('.aea-mc-next');
		if (prev) prev.addEventListener('click', () => goTo(current - 1));
		if (next) next.addEventListener('click', () => goTo(current + 1));
	}

	/* 2. Reading Mode Persistence */
	function syncReadingButtons(isDark) {
		document.querySelectorAll('.aea-reading-toggle').forEach((btn) => {
			btn.setAttribute('aria-pressed', String(isDark));
			btn.textContent = isDark ? (btn.dataset.dark || 'Light Mode') : (btn.dataset.light || 'Dark Mode');
		});
	}

	function initReadingMode() {
		let saved = false;
		try { saved = localStorage.getItem(DARK_KEY) === '1'; } catch (_) {}
		if (saved) document.body.classList.add('aea-dark-mode');
		syncReadingButtons(saved);
	}

	document.addEventListener('click', (e) => {
		/* 3. Content Toggle Switcher */
		const ctBtn = e.target.closest('.aea-ct-btn');
		if (ctBtn) {
			const wrap = ctBtn.closest('.aea-ct');
			if (!wrap) return;
			wrap.querySelectorAll('.aea-ct-btn').forEach((b) => {
				const active = b === ctBtn;
				b.classList.toggle('is-active', active);
				b.setAttribute('aria-selected', String(active));
			});
			const targetId = ctBtn.getAttribute('aria-controls');
			wrap.querySelectorAll('.aea-ct-panel').forEach((p) => {
				p.hidden = p.id !== targetId;
			});
			return;
		}

		/* 4. Copy Box */
		const copyBtn = e.target.closest('.aea-copy-btn');
		if (copyBtn && navigator.clipboard) {
			const orig = copyBtn.textContent;
			navigator.clipboard.writeText(copyBtn.dataset.copyText || '').then(() => {
				copyBtn.textContent = copyBtn.dataset.copied || 'Copied!';
				setTimeout(() => { copyBtn.textContent = orig; }, 1800);
			});
			return;
		}

		/* 5. Reading Mode Switch */
		if (e.target.closest('.aea-reading-toggle')) {
			const isDark = document.body.classList.toggle('aea-dark-mode');
			try { localStorage.setItem(DARK_KEY, isDark ? '1' : '0'); } catch (_) {}
			syncReadingButtons(isDark);
		}
	});

	function initAll() {
		document.querySelectorAll('.aea-mini-carousel').forEach(initMiniCarousel);
		initReadingMode();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}
})();
