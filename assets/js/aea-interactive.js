(function () {
	'use strict';

	const cfg = window.aeaConfig || {};
	const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* 1. Hero Slides / Carousel */
	function initSlider(slider) {
		const slides = Array.from(slider.querySelectorAll('.aea-slide'));
		const dots = Array.from(slider.querySelectorAll('.aea-slider-dot'));
		const prevBtn = slider.querySelector('.aea-slider-prev');
		const nextBtn = slider.querySelector('.aea-slider-next');
		if (slides.length <= 1) return;

		let current = 0;
		let timer = null;
		const autoplay = slider.dataset.autoplay === 'true' && !reducedMotion;
		const speed = Math.max(2000, parseInt(slider.dataset.speed || '5000', 10));

		function goTo(index) {
			current = (index + slides.length) % slides.length;
			slides.forEach((slide, i) => {
				const active = i === current;
				slide.classList.toggle('is-active', active);
				slide.setAttribute('aria-hidden', String(!active));
			});
			dots.forEach((dot, i) => {
				const active = i === current;
				dot.classList.toggle('is-active', active);
				dot.setAttribute('aria-current', String(active));
			});
		}

		function stop() {
			if (timer) {
				clearInterval(timer);
				timer = null;
			}
		}

		function start() {
			if (!autoplay) return;
			stop();
			timer = setInterval(() => goTo(current + 1), speed);
		}

		if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); start(); });
		if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); start(); });

		dots.forEach((dot) => {
			dot.addEventListener('click', () => {
				const idx = parseInt(dot.dataset.slide || '0', 10);
				goTo(idx);
				start();
			});
		});

		slider.addEventListener('keydown', (e) => {
			const isRtl = document.documentElement.dir === 'rtl';
			if (e.key === 'ArrowRight') {
				goTo(isRtl ? current - 1 : current + 1);
				start();
			} else if (e.key === 'ArrowLeft') {
				goTo(isRtl ? current + 1 : current - 1);
				start();
			}
		});

		slider.addEventListener('mouseenter', stop);
		slider.addEventListener('mouseleave', start);
		slider.addEventListener('focusin', stop);
		slider.addEventListener('focusout', start);

		start();
	}

	/* 2. Before / After Slider */
	document.addEventListener('input', (e) => {
		const range = e.target.closest('.aea-ba-range');
		if (!range) return;
		const wrap = range.closest('.aea-ba');
		if (wrap) {
			wrap.style.setProperty('--aea-ba-pos', `${range.value}%`);
		}
	});

	/* 3. Countdown Timer */
	function initCountdown(el) {
		const dueStr = el.dataset.due;
		if (!dueStr) return;
		const target = Date.parse(dueStr);
		if (Number.isNaN(target)) return;

		const expiredEl = el.querySelector('.aea-cd-expired');
		const boxes = el.querySelectorAll('.aea-cd-box');
		const els = {
			days: el.querySelector('[data-unit="days"]'),
			hours: el.querySelector('[data-unit="hours"]'),
			minutes: el.querySelector('[data-unit="minutes"]'),
			seconds: el.querySelector('[data-unit="seconds"]'),
		};

		let timer = null;
		const pad = (n) => String(n).padStart(2, '0');

		function tick() {
			const diff = target - Date.now();
			if (diff <= 0) {
				if (timer) clearInterval(timer);
				boxes.forEach((b) => { b.hidden = true; });
				if (expiredEl) expiredEl.hidden = false;
				return;
			}
			const totalSec = Math.floor(diff / 1000);
			const days = Math.floor(totalSec / 86400);
			const hours = Math.floor((totalSec % 86400) / 3600);
			const minutes = Math.floor((totalSec % 3600) / 60);
			const seconds = totalSec % 60;

			if (els.days) els.days.textContent = pad(days);
			if (els.hours) els.hours.textContent = pad(hours);
			if (els.minutes) els.minutes.textContent = pad(minutes);
			if (els.seconds) els.seconds.textContent = pad(seconds);
		}

		tick();
		timer = setInterval(tick, 1000);
	}

	/* 4. Contact Form */
	document.addEventListener('submit', async (e) => {
		const form = e.target.closest('.aea-contact-form');
		if (!form) return;
		e.preventDefault();

		const status = form.querySelector('.aea-cf-status');
		const submitBtn = form.querySelector('.aea-cf-submit');
		if (!cfg.ajaxUrl) return;

		const data = new FormData(form);
		data.append('action', 'aea_contact_submit');
		data.append('nonce', cfg.contactNonce || '');

		if (status) {
			status.hidden = false;
			status.className = 'aea-cf-status';
			status.textContent = cfg.sending || 'Sending...';
		}
		if (submitBtn) submitBtn.disabled = true;

		try {
			const res = await fetch(cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: data,
			});
			const json = await res.json();
			if (status) {
				if (json && json.success) {
					status.className = 'aea-cf-status is-success';
					status.textContent = form.dataset.success || (json.data && json.data.message) || 'Sent!';
					form.reset();
				} else {
					status.className = 'aea-cf-status is-error';
					status.textContent = (json && json.data && json.data.message) || form.dataset.error || 'Error.';
				}
			}
		} catch (_) {
			if (status) {
				status.className = 'aea-cf-status is-error';
				status.textContent = form.dataset.error || 'Network error. Please try again.';
			}
		} finally {
			if (submitBtn) submitBtn.disabled = false;
		}
	});

	/* 5. Popup Modal */
	let lastTrigger = null;

	function closeModal(modal) {
		if (!modal || modal.hidden) return;
		modal.hidden = true;
		document.body.classList.remove('aea-modal-open');
		if (lastTrigger) {
			lastTrigger.setAttribute('aria-expanded', 'false');
			lastTrigger.focus();
			lastTrigger = null;
		}
	}

	document.addEventListener('click', (e) => {
		const trigger = e.target.closest('.aea-modal-trigger');
		if (trigger) {
			const modalId = trigger.getAttribute('aria-controls');
			const modal = modalId ? document.getElementById(modalId) : null;
			if (!modal) return;
			lastTrigger = trigger;
			modal.hidden = false;
			trigger.setAttribute('aria-expanded', 'true');
			document.body.classList.add('aea-modal-open');
			const dialog = modal.querySelector('.aea-modal-dialog');
			if (dialog) dialog.focus();
			return;
		}

		const closer = e.target.closest('[data-aea-modal-close]');
		if (closer) {
			closeModal(closer.closest('.aea-modal'));
		}
	});

	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') {
			const openModal = document.querySelector('.aea-modal:not([hidden])');
			if (openModal) closeModal(openModal);

			document.querySelectorAll('.aea-ls-results:not([hidden])').forEach((box) => {
				box.hidden = true;
				const wrap = box.closest('.aea-live-search');
				const input = wrap ? wrap.querySelector('.aea-ls-input') : null;
				if (input) input.setAttribute('aria-expanded', 'false');
			});
		}
	});

	/* 6. AJAX Live Search */
	function initLiveSearch(wrap) {
		const input = wrap.querySelector('.aea-ls-input');
		const results = wrap.querySelector('.aea-ls-results');
		if (!input || !results || !cfg.ajaxUrl) return;

		let debounceTimer = null;
		let controller = null;

		function renderMessage(text) {
			results.innerHTML = '';
			const div = document.createElement('div');
			div.className = 'aea-ls-message';
			div.textContent = text;
			results.appendChild(div);
			results.hidden = false;
			input.setAttribute('aria-expanded', 'true');
		}

		function renderItems(items) {
			results.innerHTML = '';
			if (!items.length) {
				renderMessage(wrap.dataset.empty || 'No results found.');
				return;
			}
			items.forEach((item) => {
				const a = document.createElement('a');
				a.className = 'aea-ls-item';
				a.setAttribute('role', 'option');
				a.href = item.url;

				const title = document.createElement('span');
				title.textContent = item.title;
				a.appendChild(title);

				if (item.type) {
					const badge = document.createElement('span');
					badge.className = 'aea-ls-type';
					badge.textContent = item.type;
					a.appendChild(badge);
				}

				results.appendChild(a);
			});
			results.hidden = false;
			input.setAttribute('aria-expanded', 'true');
		}

		input.addEventListener('input', () => {
			clearTimeout(debounceTimer);
			const q = input.value.trim();
			if (q.length < 2) {
				if (controller) controller.abort();
				results.hidden = true;
				results.innerHTML = '';
				input.setAttribute('aria-expanded', 'false');
				return;
			}

			debounceTimer = setTimeout(async () => {
				if (controller) controller.abort();
				controller = new AbortController();
				renderMessage(cfg.searching || 'Searching...');

				const data = new FormData();
				data.append('action', 'aea_live_search');
				data.append('nonce', cfg.searchNonce || '');
				data.append('query', q);
				data.append('post_type', wrap.dataset.postType || 'any');
				data.append('limit', wrap.dataset.limit || '5');

				try {
					const res = await fetch(cfg.ajaxUrl, {
						method: 'POST',
						credentials: 'same-origin',
						body: data,
						signal: controller.signal,
					});
					const json = await res.json();
					if (json && json.success && json.data && Array.isArray(json.data.items)) {
						renderItems(json.data.items);
					} else {
						renderMessage(wrap.dataset.empty || 'No results found.');
					}
				} catch (err) {
					if (err && err.name === 'AbortError') return;
					renderMessage(wrap.dataset.empty || 'No results found.');
				}
			}, 300);
		});

		document.addEventListener('click', (e) => {
			if (!wrap.contains(e.target)) {
				results.hidden = true;
				input.setAttribute('aria-expanded', 'false');
			}
		});
	}

	function initAll() {
		document.querySelectorAll('.aea-slider').forEach(initSlider);
		document.querySelectorAll('.aea-countdown').forEach(initCountdown);
		document.querySelectorAll('.aea-live-search').forEach(initLiveSearch);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}
})();
