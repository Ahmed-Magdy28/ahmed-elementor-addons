(function () {
	'use strict';

	const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (reducedMotion) return;

	const finePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;
	const nodes = Array.from(document.querySelectorAll('[data-aea-motion]'));
	if (!nodes.length) return;

	const items = [];
	const activeSet = new Set();

	nodes.forEach((el) => {
		let cfg = null;
		try {
			cfg = JSON.parse(el.getAttribute('data-aea-motion') || '');
		} catch (_) {
			return;
		}
		if (!cfg || typeof cfg !== 'object') return;
		const item = { el, cfg, tx: 0, ty: 0, sc: 1, rx: 0, ry: 0, op: 1 };
		items.push(item);
		if (!('IntersectionObserver' in window)) {
			activeSet.add(item);
		}
	});

	if (!items.length) return;

	function apply(item) {
		const { el, tx, ty, sc, rx, ry, op } = item;
		const parts = [];
		if (tx !== 0 || ty !== 0) parts.push(`translate3d(${tx.toFixed(1)}px, ${ty.toFixed(1)}px, 0)`);
		if (sc !== 1) parts.push(`scale(${sc.toFixed(3)})`);
		if (rx !== 0 || ry !== 0) parts.push(`perspective(800px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`);
		el.style.transform = parts.length ? parts.join(' ') : '';
		el.style.opacity = op !== 1 ? op.toFixed(3) : '';
	}

	let ticking = false;

	function updateScroll() {
		ticking = false;
		const vh = window.innerHeight || 1;
		activeSet.forEach((item) => {
			const rect = item.el.getBoundingClientRect();
			// Progress from 0 (entering bottom) to 1 (leaving top).
			const progress = Math.max(0, Math.min(1, (vh - rect.top) / (vh + rect.height)));
			const centered = progress - 0.5;
			const c = item.cfg;

			let ty = 0;
			let tx = 0;
			let sc = 1;
			let op = 1;

			if (c.vScroll) {
				const amp = c.vScroll.speed * 18;
				ty = (c.vScroll.dir === 'up' ? -1 : 1) * centered * amp;
			}
			if (c.hScroll) {
				const amp = c.hScroll.speed * 18;
				tx = (c.hScroll.dir === 'left' ? -1 : 1) * centered * amp;
			}
			if (c.scale) {
				const delta = c.scale.speed * 0.035;
				sc = c.scale.dir === 'up' ? 1 - delta + progress * delta * 2 : 1 + delta - progress * delta * 2;
			}
			if (c.fade) {
				const strength = Math.min(1, c.fade.speed * 0.14);
				op = c.fade.dir === 'in' ? Math.min(1, (1 - strength) + progress * strength * 1.4) : Math.max(0.05, 1 - progress * strength);
			}

			item.scrollTx = tx;
			item.scrollTy = ty;
			item.sc = sc;
			item.op = op;
			item.tx = tx + (item.mouseTx || 0);
			item.ty = ty + (item.mouseTy || 0);
			apply(item);
		});
	}

	function scheduleScroll() {
		if (!ticking) {
			ticking = true;
			requestAnimationFrame(updateScroll);
		}
	}

	if ('IntersectionObserver' in window) {
		const obs = new IntersectionObserver((entries) => {
			entries.forEach((entry) => {
				const item = items.find((i) => i.el === entry.target);
				if (!item) return;
				if (entry.isIntersecting) {
					activeSet.add(item);
				} else {
					activeSet.delete(item);
				}
			});
			scheduleScroll();
		}, { rootMargin: '120px 0px' });
		items.forEach((item) => obs.observe(item.el));
	}

	window.addEventListener('scroll', scheduleScroll, { passive: true });
	window.addEventListener('resize', scheduleScroll, { passive: true });
	updateScroll();

	/* Pointer-driven Mouse Track & 3D Tilt (disabled on touch-only devices) */
	if (finePointer) {
		const pointerItems = items.filter((i) => i.cfg.track || i.cfg.tilt);
		if (pointerItems.length) {
			let mx = 0;
			let my = 0;
			let mTick = false;

			const updateMouse = () => {
				mTick = false;
				pointerItems.forEach((item) => {
					if (!activeSet.has(item)) return;
					const c = item.cfg;
					if (c.track) {
						const mult = (c.track.dir === 'opposite' ? -1 : 1) * c.track.speed * 6;
						item.mouseTx = mx * mult;
						item.mouseTy = my * mult;
						item.tx = (item.scrollTx || 0) + item.mouseTx;
						item.ty = (item.scrollTy || 0) + item.mouseTy;
					}
					if (c.tilt) {
						const sign = c.tilt.dir === 'opposite' ? -1 : 1;
						const deg = c.tilt.speed * 2.2;
						item.rx = -my * deg * sign;
						item.ry = mx * deg * sign;
					}
					apply(item);
				});
			};

			window.addEventListener('mousemove', (e) => {
				mx = (e.clientX / (window.innerWidth || 1) - 0.5) * 2;
				my = (e.clientY / (window.innerHeight || 1) - 0.5) * 2;
				if (!mTick) {
					mTick = true;
					requestAnimationFrame(updateMouse);
				}
			}, { passive: true });
		}
	}
})();
