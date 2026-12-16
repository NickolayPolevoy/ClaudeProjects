/**
 * Search overlay and the mobile menu. No remote calls.
 */
(function () {
	var searchOpen = document.querySelector("[data-search-open]");
	var searchClose = document.querySelector("[data-search-close]");
	var overlay = document.querySelector("[data-search-overlay]");
	var searchInput = document.getElementById("site-search");
	var menuToggle = document.querySelector("[data-menu-toggle]");
	var mobileNav = document.querySelector("[data-mobile-nav]");

	function setSearch(open) {
		if (!overlay) {
			return;
		}
		overlay.classList.toggle("is-open", open);
		document.body.classList.toggle("is-search-open", open);
		if (open && searchInput) {
			searchInput.focus();
		}
	}

	if (searchOpen) {
		searchOpen.addEventListener("click", function () {
			setSearch(true);
		});
	}

	if (searchClose) {
		searchClose.addEventListener("click", function () {
			setSearch(false);
		});
	}

	if (overlay) {
		overlay.addEventListener("click", function (event) {
			if (event.target === overlay) {
				setSearch(false);
			}
		});
	}

	if (menuToggle && mobileNav) {
		menuToggle.addEventListener("click", function () {
			var open = !mobileNav.classList.contains("is-open");
			mobileNav.classList.toggle("is-open", open);
			menuToggle.setAttribute("aria-expanded", open ? "true" : "false");
		});
	}

	document.addEventListener("keydown", function (event) {
		if (event.key !== "Escape") {
			return;
		}
		setSearch(false);
		if (mobileNav && menuToggle) {
			mobileNav.classList.remove("is-open");
			menuToggle.setAttribute("aria-expanded", "false");
		}
	});
})();
