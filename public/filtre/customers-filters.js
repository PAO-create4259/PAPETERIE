// MODIFICATION ÉTAPE 3 : gestion AJAX des clients.

document.addEventListener('DOMContentLoaded', () => {

	const form = document.querySelector('[data-customers-filters]');

	if (!form) return;

	let timer;
	let controller;

	const loadResults = async (url) => {

		if (controller) controller.abort();

		controller = new AbortController();

		try {

			const response = await fetch(url, {
				headers: {
					'X-Requested-With': 'XMLHttpRequest'
				},
				signal: controller.signal
			});

			const html = await response.text();

			const doc = new DOMParser().parseFromString(html, 'text/html');

			const newResults = doc.querySelector('#customers-results');
			const oldResults = document.querySelector('#customers-results');

			if (!newResults || !oldResults) return;

			oldResults.replaceWith(newResults);

			history.pushState({}, '', url);

			document.querySelector('[data-customers-live]').textContent =
				'Résultats actualisés.';

		} catch (error) {

			if (error.name !== 'AbortError') {
				console.error(error);
			}
		}
	};

	const getUrl = () => {

		const url = new URL(form.action, window.location.origin);

		url.search = new URLSearchParams(new FormData(form));

		return url;
	};

	form.addEventListener('submit', (event) => {

		event.preventDefault();

		clearTimeout(timer);

		loadResults(getUrl());

	});

	form.querySelector('[name="q"]').addEventListener('input', () => {

		clearTimeout(timer);

		timer = setTimeout(() => {
			loadResults(getUrl());
		}, 350);

	});

	form.querySelectorAll('select, input[type="date"]').forEach(input => {

		input.addEventListener('change', () => {
			loadResults(getUrl());
		});

	});

	window.addEventListener('popstate', () => {
		window.location.reload();
	});

});