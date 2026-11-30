document.querySelectorAll('[data-modal-open]').forEach(button => {
	button.addEventListener('click', () => {
		document.getElementById(button.dataset.modalOpen).showModal();
	});
});
document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
	input.addEventListener('change', () => {
		const file = input.files[0];
		if (!file) return;
		const reader = new FileReader();
		reader.onload = e => {
			document.getElementById(input.dataset.preview).src = e.target.result;
		};
		reader.readAsDataURL(file);
	});
});
document.querySelectorAll('dialog').forEach(dialog => {
	dialog.addEventListener('click', e => {
		if (e.target === dialog) dialog.close();
	});
	if (dialog.hasAttribute('data-open')) dialog.showModal();
});
