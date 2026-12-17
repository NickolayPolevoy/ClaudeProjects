/* Sonnet Mythology: search panel and phone menu. No dependencies. */
(function () {
	'use strict';

	var toggles = Array.prototype.slice.call(document.querySelectorAll('[data-toggle]'));
	if (!toggles.length) {
		return;
	}

	function panelOf(button) {
		return document.getElementById(button.getAttribute('aria-controls'));
	}

	function isOpen(button) {
		return button.getAttribute('aria-expanded') === 'true';
	}

	function setOpen(button, open) {
		var panel = panelOf(button);
		if (!panel) {
			return;
		}
		button.setAttribute('aria-expanded', open ? 'true' : 'false');
		panel.classList.toggle('is-open', open);
	}

	toggles.forEach(function (button) {
		button.addEventListener('click', function () {
			var open = !isOpen(button);
			toggles.forEach(function (other) {
				setOpen(other, false);
			});
			setOpen(button, open);
			var field = open && panelOf(button).querySelector('input[type="search"]');
			if (field) {
				field.focus();
			}
		});
	});

	document.addEventListener('keydown', function (event) {
		if (event.key !== 'Escape') {
			return;
		}
		toggles.filter(isOpen).forEach(function (button) {
			setOpen(button, false);
			button.focus();
		});
	});

	document.addEventListener('click', function (event) {
		toggles.filter(isOpen).forEach(function (button) {
			if (!button.contains(event.target) && !panelOf(button).contains(event.target)) {
				setOpen(button, false);
			}
		});
	});

	// Back on a wide screen the menu is always visible, so the button state is reset.
	var wide = window.matchMedia('(min-width: 961px)');
	if (wide.addEventListener) {
		wide.addEventListener('change', function (mq) {
			if (mq.matches) {
				toggles.forEach(function (button) {
					if (button.getAttribute('aria-controls') === 'site-nav') {
						setOpen(button, false);
					}
				});
			}
		});
	}
}());
