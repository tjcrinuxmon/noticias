// Menú en celular
const cabeza = document.querySelector('.cabeza');
const abrir = cabeza?.querySelector('.abrir');
abrir?.addEventListener('click', () => {
	const abierta = cabeza.classList.toggle('abierta');
	abrir.setAttribute('aria-expanded', abierta);
	abrir.textContent = abierta ? 'Cerrar' : 'Menú';
});

// Carrusel: avanza solo cuando el lector lo pide
for (const carrusel of document.querySelectorAll('.carrusel')) {
	const pista = carrusel.querySelector('ul');
	const mandos = carrusel.querySelector('.mandos');
	if (!mandos) continue;
	const total = pista.children.length;
	const actual = () => Math.round(pista.scrollLeft / pista.clientWidth);
	mandos.hidden = false;
	mandos.addEventListener('click', (e) => {
		const boton = e.target.closest('button');
		if (!boton) return;
		const siguiente = (actual() + Number(boton.dataset.paso) + total) % total;
		pista.scrollTo({ left: siguiente * pista.clientWidth });
	});
	pista.addEventListener('scroll', () => {
		const texto = `${actual() + 1} de ${total}`;
		const contador = mandos.querySelector('span');
		if (contador.textContent !== texto) contador.textContent = texto;
	}, { passive: true });
}

// Copiar enlace
for (const boton of document.querySelectorAll('[data-copiar]')) {
	if (!navigator.clipboard) continue;
	boton.hidden = false;
	boton.addEventListener('click', async () => {
		try {
			await navigator.clipboard.writeText(boton.dataset.copiar);
			boton.textContent = 'Enlace copiado';
		} catch {
			boton.textContent = 'No se pudo copiar';
		}
		setTimeout(() => { boton.textContent = 'Copiar enlace'; }, 2500);
	});
}

// Al tocar el minuto de una cita, el audio se coloca en ese punto
const audio = document.querySelector('.estreno audio');
if (audio) {
	const colocar = () => {
		const minuto = document.getElementById(location.hash.slice(1))?.dataset.minuto;
		if (minuto) audio.currentTime = minuto.split(':').reduce((t, n) => t * 60 + Number(n), 0);
	};
	addEventListener('hashchange', colocar);
	audio.addEventListener('loadedmetadata', colocar, { once: true });
}
