/* hardware.ua: меню, підменю «Рубрики» і пошук. Без залежностей. */
(function () {
	'use strict';

	document.documentElement.classList.add('js');

	var toggles = Array.prototype.slice.call(document.querySelectorAll('[data-toggle], .submenu-toggle'));
	if (!toggles.length) {
		return;
	}

	function panelOf(button) {
		return document.getElementById(button.getAttribute('aria-controls'));
	}

	function isSub(button) {
		return button.classList.contains('submenu-toggle');
	}

	function close(button, returnFocus) {
		var panel = panelOf(button);
		if (!panel || button.getAttribute('aria-expanded') !== 'true') {
			return;
		}
		button.setAttribute('aria-expanded', 'false');
		panel.classList.remove('is-open');
		if (button.parentElement && isSub(button)) {
			button.parentElement.classList.remove('is-open');
		}
		if (returnFocus) {
			button.focus();
		}
	}

	function open(button) {
		var panel = panelOf(button);
		if (!panel) {
			return;
		}
		toggles.forEach(function (other) {
			// Підменю живе всередині панелі меню: відкриваючи його, панель не закриваємо.
			if (other === button || (isSub(button) && other.getAttribute('aria-controls') === 'site-nav')) {
				return;
			}
			close(other, false);
		});
		button.setAttribute('aria-expanded', 'true');
		panel.classList.add('is-open');
		if (isSub(button) && button.parentElement) {
			button.parentElement.classList.add('is-open');
		}
		var field = panel.querySelector('input[type="search"]');
		if (field) {
			field.focus();
		}
	}

	toggles.forEach(function (button) {
		button.addEventListener('click', function () {
			if (button.getAttribute('aria-expanded') === 'true') {
				close(button, false);
			} else {
				open(button);
			}
		});
	});

	document.addEventListener('keydown', function (event) {
		if (event.key !== 'Escape') {
			return;
		}
		// Спершу закривається найглибше відкрите: підменю, потім панель.
		var openSub = toggles.filter(function (b) { return isSub(b) && b.getAttribute('aria-expanded') === 'true'; });
		var targets = openSub.length ? openSub : toggles.filter(function (b) { return b.getAttribute('aria-expanded') === 'true'; });
		targets.forEach(function (button) {
			close(button, true);
		});
	});

	document.addEventListener('click', function (event) {
		toggles.forEach(function (button) {
			var panel = panelOf(button);
			if (button.getAttribute('aria-expanded') !== 'true' || !panel) {
				return;
			}
			var holder = isSub(button) ? button.parentElement : panel;
			if (!holder.contains(event.target) && !button.contains(event.target)) {
				close(button, false);
			}
		});
	});

	// Фокус пішов за межі відкритого підменю (Tab далі) — підменю закривається.
	toggles.filter(isSub).forEach(function (button) {
		button.parentElement.addEventListener('focusout', function (event) {
			if (event.relatedTarget && !button.parentElement.contains(event.relatedTarget)) {
				close(button, false);
			}
		});
	});

	// На ширині десктопа меню знову видно цілком: скидаємо стан кнопки «Меню».
	var desktop = window.matchMedia('(min-width: 881px)');
	var onChange = function (mq) {
		if (!mq.matches) {
			return;
		}
		toggles.forEach(function (button) {
			if (button.getAttribute('aria-controls') === 'site-nav') {
				close(button, false);
			}
		});
	};
	if (desktop.addEventListener) {
		desktop.addEventListener('change', onChange);
	}
}());
