const $ = (s, c = document) => c.querySelector(s);
const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
const setCookie = (name, value) => {
	document.cookie = `${name}=${value}; path=/; max-age=31536000; SameSite=Lax`;
};
const overlay = $('#loginOverlay'),
	loginModal = $('.login-modal'),
	registerModal = $('#registerModal'),
	settingsModal = $('#settingsModal'),
	profileBtn = $('#profileBtn'),
	loginSubmitInSettings = $('.settings-modal .login-submit'),
	registerBtns = $$('.register-btn'),
	backLogin = $('.back-login'),
	forgotPassword = $('.forgot-password'),
	forgotPasswordModal = $('#forgotPasswordModal'),
	codeModal = $('#codeModal'),
	resetPasswordModal = $('#resetPasswordModal'),
	themeBtns = $$('.settings-modal .theme-btn'),
	tempBtns = $$('.settings-modal .temp-btn'),
	settingsNotLogged = $('#settingsNotLogged'),
	settingsLogged = $('#settingsLogged'),
	logoutBtnInSettings = $('#settingsLogged .logout-btn');
let isLogged = document.body.dataset.auth === '1',
	isCelsius = true;
const closeAllModals = () => { 
	if (loginModal) loginModal.style.display = 'none'; 
	if (registerModal) registerModal.style.display = 'none'; 
	if (settingsModal) settingsModal.style.display = 'none';
	if (forgotPasswordModal) forgotPasswordModal.style.display = 'none';
	if (codeModal) codeModal.style.display = 'none';
	if (resetPasswordModal) resetPasswordModal.style.display = 'none';
};
const closeBtns = $$('.modal-close');
closeBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        if (btn.closest('#loginOverlay')) {
            closeAllModals();
            overlay.style.display = 'none';
        }
        if (btn.closest('#uploadOverlay')) {
            uploadOverlay.classList.remove('active');
        }
        if (btn.closest('.imageModal')) {
            modal.style.display = 'none';
        }
    });
});
forgotPassword.addEventListener('click', () => {
	closeAllModals();
	forgotPasswordModal.style.display = 'flex';
});
const updateSettingsView = () => {
	if (isLogged) {
		if (settingsNotLogged) settingsNotLogged.style.display = 'none';
		if (settingsLogged) settingsLogged.style.display = 'flex';
	} else {
		if (settingsNotLogged) settingsNotLogged.style.display = 'flex';
		if (settingsLogged) settingsLogged.style.display = 'none';
	}
};
if (profileBtn) {
	profileBtn.addEventListener('click', () => {
		if (overlay) overlay.style.display = 'flex';
		closeAllModals();
		if (settingsModal) settingsModal.style.display = 'flex';
		updateSettingsView();
	});
}
if (overlay) {
	overlay.addEventListener('click', e => {
		if (e.target === overlay) {
			overlay.style.display = 'none';
			closeAllModals();
		}
	});
}
if (loginSubmitInSettings) {
	loginSubmitInSettings.addEventListener('click', () => {
		closeAllModals();
		if (loginModal) loginModal.style.display = 'flex';
	});
}
registerBtns.forEach(btn => {
	btn.addEventListener('click', () => {
		closeAllModals();
		if (registerModal) registerModal.style.display = 'flex';
	});
});
if (backLogin) {
	backLogin.addEventListener('click', () => {
		closeAllModals();
		if (loginModal) loginModal.style.display = 'flex';
	});
}
if (logoutBtnInSettings) {
	logoutBtnInSettings.addEventListener('click', () => {
		$('#logoutForm').submit();
	});
}
themeBtns.forEach(btn => {
	btn.addEventListener('click', () => {
		themeBtns.forEach(b => b.classList.remove('active'));
		btn.classList.add('active');
	});
});
tempBtns.forEach(btn => {
	btn.addEventListener('click', () => {
		if (btn.classList.contains('active')) return;
		tempBtns.forEach(b => b.classList.remove('active'));
		btn.classList.add('active');
		isCelsius = btn.textContent === '°C';
		setCookie('temp_unit', isCelsius ? 'C' : 'F');
		convertTemps(!isCelsius);
	});
});
function convertTemps(toF) {
	$$('.temp').forEach(el => {
		if (el.dataset.c === undefined) el.dataset.c = el.innerHTML;
		if (!toF) {
			el.innerHTML = el.dataset.c;
			return;
		}
		el.innerHTML = el.dataset.c.replace(/[+-]?\d+/g, num => {
			const f = Math.round(parseInt(num) * 9 / 5 + 32);
			return (f > 0 ? '+' : '') + f;
		}).replaceAll('°', ' F');
	});
}
if (document.body.dataset.temp === 'F') {
	isCelsius = false;
	convertTemps(true);
}
const favBtn = $('.fav-btn'),
	favDropdown = $('#favoritesDropdown'),
	favNotLogin = $('#favNotLogin'),
	favLogged = $('#favLogged'),
	favLoginBtn = $('.fav-login-btn'),
	favIcon = $('.fav-icon');
if (favBtn) {
	favBtn.addEventListener('click', () => {
		if (!favDropdown) return;
		const isOpen = favDropdown.style.display === 'flex';
		favDropdown.style.display = isOpen ? 'none' : 'flex';
		if (favIcon) favIcon.src = isOpen ? '/img/svg/star.svg' : '/img/svg/arrow-down.svg';
		if (!isOpen) {
			if (isLogged && favLogged) {
				favLogged.style.display = 'block';
				if (favNotLogin) favNotLogin.style.display = 'none';
			} else if (favNotLogin) {
				favNotLogin.style.display = 'block';
				if (favLogged) favLogged.style.display = 'none';
			}
		}
	});
}
if (favLoginBtn) {
	favLoginBtn.addEventListener('click', () => {
		if (overlay) overlay.style.display = 'flex';
		closeAllModals();
		if (loginModal) loginModal.style.display = 'flex';
		if (favDropdown) favDropdown.style.display = 'none';
	});
}
const track = $('.galleryTrack'),
	slides = $$('.gallerySlide'),
	btnPrev = $('.galleryPrevBtn'),
	btnNext = $('.galleryNextBtn'),
	modal = $('.imageModal'),
	modalImg = modal?.querySelector('img');
function updateGalleryClasses() {
	slides.forEach(s => s.classList.remove('left', 'center', 'right'));
	if (slides[1]) slides[1].classList.add('left');
	if (slides[2]) slides[2].classList.add('center');
	if (slides[3]) slides[3].classList.add('right');
}
function rotateGallery(dir) {
	if (dir === 'next') {
		slides.push(slides.shift());
	} else {
		slides.unshift(slides.pop());
	}
	if (track) {
		slides.forEach(s => track.appendChild(s));
	}
	updateGalleryClasses();
}
if (btnNext) btnNext.addEventListener('click', () => rotateGallery('next'));
if (btnPrev) btnPrev.addEventListener('click', () => rotateGallery('prev'));
if (track && slides.length >= 3) {
	updateGalleryClasses();
	slides.forEach(img => {
		img.addEventListener('click', () => {
			if (modal && modalImg) {
				modal.style.display = 'flex';
				modalImg.src = img.src;
			}
		});
	});
	if (modal) {
		modal.addEventListener('click', e => {
			if (e.target === modal) modal.style.display = 'none';
		});
	}
}
const uploadPhotoBtn = $('#uploadPhotoBtn'),
	uploadOverlay = $('#uploadOverlay'),
	newsImageInput = $('#newsImage'),
	preview = $('#preview');
if (uploadPhotoBtn) {
	uploadPhotoBtn.addEventListener('click', () => {
		if (uploadOverlay) uploadOverlay.classList.add('active');
	});
}
if (uploadOverlay) {
	uploadOverlay.addEventListener('click', e => {
		if (e.target === uploadOverlay) {
			uploadOverlay.classList.remove('active');
			window.location.href = '/';
		}
	});
}
if (newsImageInput && preview) {
	newsImageInput.addEventListener('change', e => {
		const file = e.target.files[0];
		if (file) {
			const reader = new FileReader();
			reader.onload = e => {
				preview.src = e.target.result;
			};
			reader.readAsDataURL(file);
		}
	});
	preview.addEventListener('click', () => {
		newsImageInput.click();
	});
}
function setLoggedIn(isLogged) {
	if (!profileBtn) return;
	const img = profileBtn.querySelector('img');
	const text = profileBtn.querySelector('.profile-text');
	if (!img || !text) return;
	if (window.innerWidth <= 768) {
		img.style.display = 'block';
		text.style.display = 'none';
	} else {
		img.style.display = isLogged ? 'block' : 'none';
		text.style.display = isLogged ? 'none' : 'block';
	}
}
setLoggedIn(isLogged);
window.addEventListener('resize', () => setLoggedIn(isLogged));
const burgerBtn = $('.burger-btn'),
	leftMenu = $('.left-menu');
if (burgerBtn && leftMenu) {
	burgerBtn.addEventListener('click', () => {
		leftMenu.classList.toggle('active');
		document.body.classList.toggle('menu-open');
	});
	$$('.left-menu a').forEach(link => {
		link.addEventListener('click', () => {
			leftMenu.classList.remove('active');
			document.body.classList.remove('menu-open');
		});
	});
	document.addEventListener('click', (e) => {
		if (leftMenu.classList.contains('active') && 
			!leftMenu.contains(e.target) && 
			!burgerBtn.contains(e.target)) {
			leftMenu.classList.remove('active');
			document.body.classList.remove('menu-open');
		}
	});
}
const root = document.documentElement,
	lightBtn = document.querySelector('.profile-options .theme-btn:nth-child(1)'),
	darkBtn = document.querySelector('.profile-options .theme-btn:nth-child(2)');
lightBtn.addEventListener('click', ()=>{
	root.classList.remove('dark-theme');
	setCookie('theme', 'light');
	lightBtn.classList.add('active');
	darkBtn.classList.remove('active');
});
darkBtn.addEventListener('click', ()=>{
	root.classList.add('dark-theme');
	setCookie('theme', 'dark');
	darkBtn.classList.add('active');
	lightBtn.classList.remove('active');
});
const news = document.querySelector('.news'),
	footer = document.querySelector('.footer');
function updateNewsPosition() {
	if (!news || !footer) return;
	const footerTop = footer.getBoundingClientRect().top;
	const newsHeight = news.offsetHeight;
	const normalTop = window.innerWidth * 0.087;
	const gap = window.innerWidth * 0.02;
	const maxTop = footerTop - newsHeight - gap;
	if (maxTop < normalTop) {
		news.style.top = `${maxTop}px`;
	} else {
		news.style.top = `${normalTop}px`;
	}
}
window.addEventListener('scroll', updateNewsPosition);
window.addEventListener('resize', updateNewsPosition);
updateNewsPosition();
