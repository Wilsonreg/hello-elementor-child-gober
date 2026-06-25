/**
 * Header institucional — interacciones
 *
 * Toggle del menú hamburguesa en móvil (<900px):
 *   - Click en el botón abre/cierra el panel overlay
 *   - Escape cierra
 *   - Click fuera cierra
 *   - Al pasar a desktop con el menú abierto, se cierra
 *   - Bloquea scroll del body mientras está abierto
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var nav    = document.querySelector('.institutional-header__nav');
		var toggle = document.querySelector('.institutional-header__menu-toggle');
		var panel  = document.querySelector('.institutional-header__menu-panel');

		if (!nav || !toggle || !panel) {
			return;
		}

		var mqDesktop = window.matchMedia('(min-width: 901px)');

		function setOpen(open) {
			nav.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			document.body.classList.toggle('menu-open', open);

			if (!open && document.activeElement && panel.contains(document.activeElement)) {
				toggle.focus();
			}
		}

		toggle.addEventListener('click', function (e) {
			e.stopPropagation();
			setOpen(!nav.classList.contains('is-open'));
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav.classList.contains('is-open')) {
				setOpen(false);
			}
		});

		document.addEventListener('click', function (e) {
			if (nav.classList.contains('is-open') && !nav.contains(e.target)) {
				setOpen(false);
			}
		});

		function onMq(e) {
			if (e.matches && nav.classList.contains('is-open')) {
				setOpen(false);
			}
		}

		if (mqDesktop.addEventListener) {
			mqDesktop.addEventListener('change', onMq);
		} else if (mqDesktop.addListener) {
			mqDesktop.addListener(onMq);
		}
	});
})();
