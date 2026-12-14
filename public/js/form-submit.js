document.querySelectorAll('form[data-disable-on-submit]').forEach((form) => {
	let submitting = false;

	form.addEventListener('submit', (event) => {
		if (submitting) {
			event.preventDefault();
			return;
		}

		submitting = true;
		if (event.submitter instanceof HTMLButtonElement) {
			event.submitter.disabled = true;
			event.submitter.setAttribute('aria-busy', 'true');
		}
	});
});
