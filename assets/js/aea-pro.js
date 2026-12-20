(function () {
	'use strict';

	/* 1. Progress Tracker */
	function initProgressTrackers() {
		const trackers = document.querySelectorAll('.aea-pt');
		if (!trackers.length) return;
		const update = () => {
			const top = window.scrollY || document.documentElement.scrollTop;
			const max = document.documentElement.scrollHeight - window.innerHeight;
			const pct = max > 0 ? Math.min(100, Math.round((top / max) * 100)) : 0;
			trackers.forEach((el) => {
				const bar = el.querySelector('.aea-pt-bar');
				const label = el.querySelector('.aea-pt-pct');
				if (bar) bar.style.width = `${pct}%`;
				if (label) label.textContent = `${pct}%`;
				el.setAttribute('aria-valuenow', String(pct));
			});
		};
		window.addEventListener('scroll', update, { passive: true });
		update();
	}

	/* 2. Table of Contents */
	function initTOC() {
		document.querySelectorAll('.aea-toc').forEach((toc) => {
			const list = toc.querySelector('.aea-toc-list');
			if (!list) return;
			const selector = toc.dataset.container || 'body';
			const headingSel = toc.dataset.headings || 'h2,h3';
			let root = null;
			try { root = document.querySelector(selector); } catch (_) { root = document.body; }
			if (!root) root = document.body;

			const headings = Array.from(root.querySelectorAll(headingSel)).filter((h) => !toc.contains(h));
			list.innerHTML = '';
			if (!headings.length) {
				const empty = toc.dataset.empty || '';
				if (empty) {
					const li = document.createElement('li');
					li.textContent = empty;
					list.appendChild(li);
				}
				return;
			}

			headings.forEach((h, idx) => {
				if (!h.id) {
					const slug = (h.textContent || `section-${idx}`).trim().toLowerCase().replace(/[^\p{L}\p{N}]+/gu, '-').replace(/^-|-$/g, '');
					h.id = slug ? `aea-${slug}-${idx}` : `aea-sec-${idx}`;
				}
				const li = document.createElement('li');
				li.className = `aea-toc-item-${h.tagName.toLowerCase()}`;
				const a = document.createElement('a');
				a.href = `#${h.id}`;
				a.textContent = (h.textContent || '').trim();
				li.appendChild(a);
				list.appendChild(li);
			});
		});
	}

	/* 3. Off-Canvas Drawer */
	let lastOcTrigger = null;

	function closeOffCanvas(oc) {
		if (!oc || oc.hidden) return;
		oc.hidden = true;
		if (lastOcTrigger) {
			lastOcTrigger.setAttribute('aria-expanded', 'false');
			lastOcTrigger.focus();
			lastOcTrigger = null;
		}
	}

	document.addEventListener('click', (e) => {
		const ocTrigger = e.target.closest('.aea-oc-trigger');
		if (ocTrigger) {
			const oc = document.getElementById(ocTrigger.getAttribute('aria-controls') || '');
			if (!oc) return;
			lastOcTrigger = ocTrigger;
			oc.hidden = false;
			ocTrigger.setAttribute('aria-expanded', 'true');
			const panel = oc.querySelector('.aea-oc-panel');
			if (panel) panel.focus();
			return;
		}
		const ocClose = e.target.closest('[data-aea-oc-close]');
		if (ocClose) {
			closeOffCanvas(ocClose.closest('.aea-oc'));
			return;
		}

		/* 4. Share Copy Link */
		const shareCopy = e.target.closest('.aea-share-copy');
		if (shareCopy && navigator.clipboard) {
			const orig = shareCopy.textContent;
			navigator.clipboard.writeText(shareCopy.dataset.copyUrl || window.location.href).then(() => {
				shareCopy.textContent = shareCopy.dataset.copied || 'Copied!';
				setTimeout(() => { shareCopy.textContent = orig; }, 1800);
			});
			return;
		}

		/* 5. Code Highlight Copy */
		const codeCopy = e.target.closest('.aea-code-copy');
		if (codeCopy && navigator.clipboard) {
			const code = codeCopy.closest('.aea-code-wrap')?.querySelector('code');
			if (!code) return;
			const orig = codeCopy.textContent;
			navigator.clipboard.writeText(code.textContent || '').then(() => {
				codeCopy.textContent = codeCopy.dataset.copied || 'Copied!';
				setTimeout(() => { codeCopy.textContent = orig; }, 1800);
			});
			return;
		}

		/* 6. Video Playlist Switcher */
		const vpItem = e.target.closest('.aea-vp-item');
		if (vpItem) {
			const wrap = vpItem.closest('.aea-vp');
			const iframe = wrap ? wrap.querySelector('iframe') : null;
			if (!iframe) return;
			wrap.querySelectorAll('.aea-vp-item').forEach((b) => b.classList.toggle('is-active', b === vpItem));
			iframe.src = vpItem.dataset.embed || '';
			iframe.title = vpItem.dataset.title || '';
		}
	});

	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') {
			const open = document.querySelector('.aea-oc:not([hidden])');
			if (open) closeOffCanvas(open);
		}
	});

	/* 7. Lazy Lottie Loader */
	function loadLottie(el) {
		const src = el.dataset.lottieSrc;
		if (!src) return;
		const mount = () => {
			const player = document.createElement('lottie-player');
			player.setAttribute('src', src);
			player.setAttribute('background', 'transparent');
			if (el.dataset.lottieLoop === '1') player.setAttribute('loop', '');
			if (el.dataset.lottieAutoplay === '1') player.setAttribute('autoplay', '');
			el.appendChild(player);
		};
		if (customElements && customElements.get('lottie-player')) {
			mount();
			return;
		}
		if (!document.getElementById('aea-lottie-cdn')) {
			const s = document.createElement('script');
			s.id = 'aea-lottie-cdn';
			s.src = 'https://unpkg.com/@lottiefiles/lottie-player@2.0.8/dist/lottie-player.js';
			s.async = true;
			s.onload = mount;
			document.head.appendChild(s);
		} else {
			document.getElementById('aea-lottie-cdn').addEventListener('load', mount, { once: true });
		}
	}

	/* 8. Lazy Facebook SDK Loader */
	function loadFacebookSDK() {
		if (document.getElementById('facebook-jssdk')) return;
		const s = document.createElement('script');
		s.id = 'facebook-jssdk';
		s.src = 'https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v19.0';
		s.async = true;
		s.defer = true;
		s.crossOrigin = 'anonymous';
		document.head.appendChild(s);
	}

	function observeLazy(selector, callback) {
		const els = document.querySelectorAll(selector);
		if (!els.length) return;
		if (!('IntersectionObserver' in window)) {
			els.forEach(callback);
			return;
		}
		const obs = new IntersectionObserver((entries, observer) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					callback(entry.target);
					observer.unobserve(entry.target);
				}
			});
		}, { rootMargin: '200px' });
		els.forEach((el) => obs.observe(el));
	}

	function initAll() {
		initProgressTrackers();
		initTOC();
		observeLazy('.aea-lottie', loadLottie);
		observeLazy('.aea-fb-lazy', () => loadFacebookSDK());
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}
})();
