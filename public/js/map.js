const timeButtons = document.querySelectorAll('.time-btn');
const modeButtons = document.querySelectorAll('.mode-btn');
const legend = document.getElementById('mapLegend');
const message = document.getElementById('mapMessage');
const LABELED = ['Москва', 'Санкт-Петербург', 'Мурманск', 'Архангельск', 'Казань', 'Самара', 'Ростов-на-Дону', 'Сочи', 'Екатеринбург', 'Омск', 'Новосибирск', 'Томск', 'Красноярск', 'Иркутск', 'Якутск', 'Хабаровск', 'Владивосток', 'Магадан', 'Петропавловск-Камчатский'];
const MODES = {
	temp: {
		stops: [[-40, 75, 42, 155, 0.8], [-30, 74, 87, 214, 0.8], [-20, 61, 125, 240, 0.8], [-10, 70, 183, 242, 0.8], [0, 139, 224, 245, 0.75], [5, 142, 232, 123, 0.75], [10, 200, 240, 70, 0.75], [20, 255, 225, 74, 0.8], [30, 255, 154, 46, 0.8], [40, 232, 36, 42, 0.85]],
		legend: [40, 30, 20, 10, 0, -10, -20, -30, -40],
		title: () => (isFahrenheit() ? '°F' : '°C'),
		format: value => showTemp(value),
		label: value => showTemp(value)
	},
	rain: {
		stops: [[0, 159, 211, 255, 0], [0.1, 159, 211, 255, 0.45], [0.5, 90, 166, 248, 0.65], [1, 59, 111, 216, 0.75], [2.5, 46, 63, 168, 0.8], [5, 106, 27, 154, 0.85]],
		legend: [5, 2.5, 1, 0.5, 0.1, 0],
		title: () => 'мм/ч',
		format: value => value.toFixed(1) + ' мм/ч',
		label: value => String(value)
	},
	wind: {
		stops: [[0, 207, 232, 255, 0], [3, 207, 232, 255, 0.4], [6, 143, 211, 168, 0.6], [10, 244, 224, 77, 0.7], [15, 245, 154, 58, 0.75], [20, 232, 64, 42, 0.8], [25, 139, 26, 139, 0.85]],
		legend: [25, 20, 15, 10, 6, 3, 0],
		title: () => 'м/с',
		format: value => value.toFixed(1) + ' м/с',
		label: value => String(value)
	},
	humidity: {
		stops: [[20, 232, 199, 106, 0.6], [40, 207, 226, 122, 0.6], [60, 127, 207, 138, 0.65], [80, 90, 166, 248, 0.7], [100, 46, 79, 216, 0.75]],
		legend: [100, 80, 60, 40, 20],
		title: () => '%',
		format: value => Math.round(value) + '%',
		label: value => String(value)
	}
};
const isFahrenheit = () => {
	const active = document.querySelector('.temp-btn.active');
	return Boolean(active) && active.textContent === '°F';
};
const showTemp = celsius => {
	const value = Math.round(isFahrenheit() ? celsius * 9 / 5 + 32 : celsius);
	return (value > 0 ? '+' : '') + value + '°';
};
const colorAt = (stops, value) => {
	if (value <= stops[0][0]) return stops[0].slice(1);
	const last = stops[stops.length - 1];
	if (value >= last[0]) return last.slice(1);
	let index = 1;
	while (value > stops[index][0]) index++;
	const a = stops[index - 1];
	const b = stops[index];
	const t = (value - a[0]) / (b[0] - a[0]);
	return [1, 2, 3, 4].map(k => a[k] + (b[k] - a[k]) * t);
};
const sample = (values, grid, lat, lon) => {
	const y = Math.max(0, Math.min(grid.rows - 1.0001, (lat - grid.lat0) / grid.latStep));
	const x = Math.max(0, Math.min(grid.cols - 1.0001, (lon - grid.lon0) / grid.lonStep));
	const i = Math.floor(y);
	const j = Math.floor(x);
	const fy = y - i;
	const fx = x - j;
	const at = (r, c) => values[r * grid.cols + c];
	return (at(i, j) * (1 - fx) + at(i, j + 1) * fx) * (1 - fy) + (at(i + 1, j) * (1 - fx) + at(i + 1, j + 1) * fx) * fy;
};
const mercatorY = lat => Math.log(Math.tan(Math.PI / 4 + lat * Math.PI / 360));
const heading = document.getElementById('mapDate');
const dateText = new Date().toLocaleDateString('ru-RU', { weekday: 'long', day: 'numeric', month: 'long' });
heading.textContent = dateText.charAt(0).toUpperCase() + dateText.slice(1);
const map = L.map('map', { minZoom: 2, zoomSnap: 0.5, scrollWheelZoom: false }).setView([62, 92], 3);
map.attributionControl.setPrefix(false);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
	maxZoom: 19,
	attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
}).addTo(map);
const cityLayer = L.layerGroup().addTo(map);
let fieldLayer = null;
let payload = null;
let mode = 'temp';
let hour = Math.min(24, Math.max(3, Math.round(new Date().getHours() / 3) * 3));
const renderLegend = config => {
	legend.innerHTML = '';
	const title = document.createElement('div');
	title.className = 'temp-title';
	title.textContent = config.title();
	legend.appendChild(title);
	config.legend.forEach(value => {
		const color = colorAt(config.stops, value);
		const row = document.createElement('div');
		row.className = 'temp-item';
		row.textContent = config.label(value);
		row.style.background = 'rgb(' + color.slice(0, 3).map(Math.round).join(',') + ')';
		row.style.color = (color[0] * 0.3 + color[1] * 0.59 + color[2] * 0.11) > 150 ? '#000' : '#FFF';
		legend.appendChild(row);
	});
};
const drawField = (values, grid, stops) => {
	const lat1 = grid.lat0 + (grid.rows - 1) * grid.latStep;
	const lon1 = grid.lon0 + (grid.cols - 1) * grid.lonStep;
	const yTop = mercatorY(lat1);
	const yBottom = mercatorY(grid.lat0);
	const width = 900;
	const height = Math.round(width * (yTop - yBottom) / ((lon1 - grid.lon0) * Math.PI / 180));
	const canvas = document.createElement('canvas');
	canvas.width = width;
	canvas.height = height;
	const context = canvas.getContext('2d');
	const image = context.createImageData(width, height);
	for (let py = 0; py < height; py++) {
		const y = yTop - (py / (height - 1)) * (yTop - yBottom);
		const lat = (2 * Math.atan(Math.exp(y)) - Math.PI / 2) * 180 / Math.PI;
		for (let px = 0; px < width; px++) {
			const lon = grid.lon0 + (px / (width - 1)) * (lon1 - grid.lon0);
			const color = colorAt(stops, sample(values, grid, lat, lon));
			const k = (py * width + px) * 4;
			image.data[k] = color[0];
			image.data[k + 1] = color[1];
			image.data[k + 2] = color[2];
			image.data[k + 3] = Math.round(color[3] * 255);
		}
	}
	context.putImageData(image, 0, 0);
	return { url: canvas.toDataURL(), bounds: [[grid.lat0, grid.lon0], [lat1, lon1]] };
};
const render = () => {
	const config = MODES[mode];
	renderLegend(config);
	if (!payload) return;
	const values = payload.data[mode][hour];
	const field = drawField(values, payload.grid, config.stops);
	if (fieldLayer) map.removeLayer(fieldLayer);
	fieldLayer = L.imageOverlay(field.url, field.bounds, { interactive: false }).addTo(map);
	fieldLayer.bringToBack();
	cityLayer.clearLayers();
	payload.cities.filter(city => LABELED.includes(city[0])).forEach(city => {
		const marker = L.circleMarker([city[1], city[2]], { radius: 3, color: '#222', weight: 1, fillColor: '#FFF', fillOpacity: 1 });
		marker.bindTooltip(city[0], { permanent: true, direction: 'right', offset: [4, 0], className: 'map-city' });
		marker.bindPopup(() => city[0] + ': ' + config.format(sample(values, payload.grid, city[1], city[2])));
		marker.addTo(cityLayer);
	});
};
timeButtons.forEach(btn => {
	btn.classList.toggle('active', Number(btn.dataset.hour) === hour);
	btn.addEventListener('click', () => {
		timeButtons.forEach(b => b.classList.remove('active'));
		btn.classList.add('active');
		hour = Number(btn.dataset.hour);
		render();
	});
});
modeButtons.forEach(btn => {
	btn.addEventListener('click', () => {
		modeButtons.forEach(b => b.classList.remove('active'));
		btn.classList.add('active');
		mode = btn.dataset.mode;
		render();
	});
});
document.querySelectorAll('.temp-btn').forEach(btn => {
	btn.addEventListener('click', () => setTimeout(render, 0));
});
renderLegend(MODES.temp);
const timezone = Math.round(-new Date().getTimezoneOffset() / 60);
fetch('/map/data?tz=' + timezone, { headers: { Accept: 'application/json' } })
	.then(response => {
		if (!response.ok) throw new Error('map');
		return response.json();
	})
	.then(data => {
		payload = data;
		render();
	})
	.catch(() => {
		message.textContent = 'Не удалось загрузить данные карты. Попробуйте позже.';
		message.style.display = 'block';
	});
