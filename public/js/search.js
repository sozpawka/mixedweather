const searchInput = document.querySelector('.header-search input');
const searchBtn = document.querySelector('.search-btn');
const searchDropdown = document.getElementById('searchDropdown');
let searchTimer;
let searchRequestId = 0;
const hideDropdown = () => {
	searchDropdown.classList.remove('active');
	searchDropdown.innerHTML = '';
};
const showMessage = text => {
	searchDropdown.innerHTML = '';
	const message = document.createElement('div');
	message.className = 'search-message';
	message.textContent = text;
	searchDropdown.appendChild(message);
	searchDropdown.classList.add('active');
};
const formatTemp = celsius => {
	const button = document.querySelector('.temp-btn.active');
	const fahrenheit = button && button.textContent === '°F';
	const value = Math.round(fahrenheit ? celsius * 9 / 5 + 32 : celsius);
	return (value > 0 ? '+' : '') + value + (fahrenheit ? '°F' : '°');
};
const selectCity = city => {
	const params = new URLSearchParams({
		name: city.name,
		lat: city.lat,
		lon: city.lon
	});
	if (city.state) params.set('state', city.state);
	if (city.country) params.set('country', city.country);
	window.location.href = '/?' + params.toString();
};
const createItem = city => {
	const item = document.createElement('button');
	item.type = 'button';
	item.className = 'search-item';
	const title = document.createElement('strong');
	title.textContent = city.name;
	item.appendChild(title);
	const place = [city.state, city.country].filter(Boolean).join(', ');
	if (place) {
		const placeText = document.createElement('span');
		placeText.className = 'search-item-place';
		placeText.textContent = ', ' + place;
		item.appendChild(placeText);
	}
	const weather = city.weather;
	if (weather) {
		const wind = weather.wind_dir ? weather.wind_dir + ' ' : '';
		const meta = document.createElement('span');
		meta.textContent = ' — ' + [
			weather.description.toLowerCase(),
			'сейчас ' + formatTemp(weather.temp),
			'влажность ' + weather.humidity + '%',
			wind + weather.wind_ms + ' м/с'
		].join(', ');
		item.appendChild(meta);
	}
	item.addEventListener('click', () => selectCity(city));
	return item;
};
const renderCities = cities => {
	if (!cities.length) {
		showMessage('Ничего не найдено');
		return;
	}
	searchDropdown.innerHTML = '';
	cities.forEach(city => searchDropdown.appendChild(createItem(city)));
	searchDropdown.classList.add('active');
};
const searchCities = async query => {
	const requestId = ++searchRequestId;
	try {
		const response = await fetch('/cities/search?q=' + encodeURIComponent(query), {
			headers: { Accept: 'application/json' }
		});
		if (requestId !== searchRequestId) return;
		if (response.status === 429) {
			showMessage('Слишком много запросов. Подождите минуту.');
			return;
		}
		if (!response.ok) {
			showMessage('Не удалось выполнить поиск. Попробуйте позже.');
			return;
		}
		renderCities(await response.json());
	} catch (error) {
		if (requestId === searchRequestId) showMessage('Нет соединения. Попробуйте позже.');
	}
};
const runSearch = () => {
	clearTimeout(searchTimer);
	const query = searchInput.value.trim();
	if (query.length < 2) {
		searchRequestId++;
		hideDropdown();
		return;
	}
	searchCities(query);
};
searchInput.addEventListener('input', () => {
	clearTimeout(searchTimer);
	searchTimer = setTimeout(runSearch, 600);
});
searchInput.addEventListener('keydown', e => {
	if (e.key === 'Enter') runSearch();
});
searchBtn.addEventListener('click', runSearch);
document.addEventListener('click', e => {
	if (!e.target.closest('.header-search')) hideDropdown();
});
