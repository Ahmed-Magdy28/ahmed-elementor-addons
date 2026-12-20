document.addEventListener('click', (event) => {
	const trigger = event.target.closest('.aea-acc-trigger');
	if (!trigger) return;

	const panelId = trigger.getAttribute('aria-controls');
	const panel = panelId ? document.getElementById(panelId) : null;
	if (!panel) return;

	const expanded = trigger.getAttribute('aria-expanded') === 'true';
	trigger.setAttribute('aria-expanded', String(!expanded));
	panel.hidden = expanded;

	const icon = trigger.querySelector('.aea-acc-icon');
	if (icon) {
		icon.textContent = expanded ? '+' : '−';
	}
});