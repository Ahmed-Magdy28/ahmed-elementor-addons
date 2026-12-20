document.addEventListener('click', (event) => {
	const toggle = event.target.closest('.aea-nav-toggle');
	if (!toggle) return;

	const wrapper = toggle.closest('.aea-nav-wrapper');
	if (!wrapper) return;

	const isOpen = wrapper.classList.toggle('is-open');
	toggle.setAttribute('aria-expanded', String(isOpen));
});