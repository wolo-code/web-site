(function() {
	function updateToggleAll(gallery) {
		const hasOpenCard = gallery.querySelector('.label-disclosure[open]');
		const button = gallery.querySelector('.label-toggle-all');
		button.title = hasOpenCard ? 'Collapse All' : 'Expand All';
		button.setAttribute('aria-label', button.title);
		button.querySelector('path').setAttribute('d', hasOpenCard
			? 'M6 4l6 5 6-5M6 20l6-5 6 5'
			: 'M6 9l6-5 6 5M6 15l6 5 6-5');
	}

	document.addEventListener('toggle', function(event) {
		if (event.target.matches('.label-disclosure')) {
			updateToggleAll(event.target.closest('.labels-gallery'));
		}
	}, true);

	document.addEventListener('click', async function(event) {
		const button = event.target.closest('.label-toggle-all, .label-copy');
		if (!button) return;

		if (button.matches('.label-toggle-all')) {
			const gallery = button.closest('.labels-gallery');
			const expand = !gallery.querySelector('.label-disclosure[open]');
			gallery.querySelectorAll('.label-disclosure').forEach(function(card) {
				card.open = expand;
			});
			updateToggleAll(gallery);
			return;
		}

		const card = button.closest('.label-card');
		const rows = Array.from(card.querySelectorAll('.label-meta dt'), function(term) {
			return term.textContent + ': ' + term.nextElementSibling.textContent;
		});
		const links = Array.from(card.querySelectorAll('.label-links a:not(.label-permalink)'), function(link) {
			return link.textContent + ': ' + link.href;
		});
		const title = card.querySelector('.label-header h2').textContent;
		const status = card.querySelector('.label-copy-status');
		try {
			await navigator.clipboard.writeText([title, ...rows, ...links].join('\n'));
			status.textContent = 'Copied';
		} catch {
			status.textContent = 'Could not copy';
		}
	});
})();
