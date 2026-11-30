document.addEventListener('DOMContentLoaded', () => {
	const closeModal = modal => {
		modal.classList.remove('active');
		document.body.style.overflow = '';
	};
	$$('[data-modal]').forEach(trigger => {
		trigger.addEventListener('click', () => {
			$('#' + trigger.dataset.modal).classList.add('active');
			document.body.style.overflow = 'hidden';
		});
	});
	$$('.modal-overlay').forEach(modal => {
		const closeBtn = modal.querySelector('.modal-close');
		if (closeBtn) closeBtn.addEventListener('click', () => closeModal(modal));
		modal.addEventListener('click', e => {
			if (e.target === modal) closeModal(modal);
		});
	});
});
