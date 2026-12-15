/* musicworld.ua: панели меню и поиска. Без зависимостей. */
(function () {
	'use strict';

	document.documentElement.classList.add('js');

	var toggles = Array.prototype.slice.call(document.querySelectorAll('[data-toggle]'));
	if (!toggles.length) {
		return;
	}

	function panelOf(button) {
		return document.getElementById(button.getAttribute('aria-controls'));
	}

	function close(button, returnFocus) {
		var panel = panelOf(button);
		if (!panel) {
			return;
		}
		button.setAttribute('aria-expanded', 'false');
		panel.classList.remove('is-open');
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
			if (other !== button) {
				close(other, false);
			}
		});
		button.setAttribute('aria-expanded', 'true');
		panel.classList.add('is-open');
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
		toggles.forEach(function (button) {
			if (button.getAttribute('aria-expanded') === 'true') {
				close(button, true);
			}
		});
	});

	document.addEventListener('click', function (event) {
		toggles.forEach(function (button) {
			var panel = panelOf(button);
			if (button.getAttribute('aria-expanded') !== 'true' || !panel) {
				return;
			}
			if (!panel.contains(event.target) && !button.contains(event.target)) {
				close(button, false);
			}
		});
	});

	// При переходе на ширину десктопа меню снова видно целиком: сбрасываем состояние кнопки.
	var desktop = window.matchMedia('(min-width: 961px)');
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
