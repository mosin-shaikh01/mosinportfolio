/**
 * MosinPortfolio main: full-screen menu, dropdowns, header hide/show, theme toggle.
 *
 * No dependencies, so navigation keeps working if the motion stack fails to load.
 * Talks to motion.js through DOM events:
 *   mosinportfolio:menu  { open: boolean }  fired when the full-screen menu opens or closes
 *   mosinportfolio:theme { light: boolean } fired when the visitor switches theme
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var header = document.getElementById('site-header');
	var menu = document.getElementById('site-menu');
	var toggle = document.querySelector('[data-menu-toggle]');
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	window.mosinportfolio = window.mosinportfolio || {};

	function emit(name, detail) {
		document.dispatchEvent(new CustomEvent('mosinportfolio:' + name, { detail: detail }));
	}

	/* ---------- Full-screen menu ---------- */
	if (menu && toggle) {
		var label = toggle.querySelector('.menu-toggle__label');
		var closeTimer = 0;
		var isOpen = false;

		Array.prototype.forEach.call(menu.querySelectorAll('.menu--overlay > .menu-item'), function (li, i) {
			li.style.setProperty('--i', i);
		});

		// Only visible items count: the menu's own theme toggle is display:none
		// from 30em, and a hidden "last" item would let Tab escape the trap.
		var focusables = function () {
			return [toggle].concat(Array.prototype.filter.call(
				menu.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])'),
				function (el) {
					return el.getClientRects().length > 0;
				}
			));
		};

		var setLabel = function (open) {
			if (label) {
				label.textContent = open ? label.getAttribute('data-close') : label.getAttribute('data-open');
			}
		};

		var openMenu = function () {
			if (isOpen) {
				return;
			}
			isOpen = true;
			window.clearTimeout(closeTimer);
			menu.hidden = false;
			void menu.offsetHeight; // Commit the closed state so the clip-path transition runs.
			menu.classList.add('is-open');
			root.classList.add('menu-open');
			toggle.setAttribute('aria-expanded', 'true');
			setLabel(true);
			emit('menu', { open: true });
			var first = menu.querySelector('a[href]');
			if (first) {
				first.focus({ preventScroll: true });
			}
		};

		var closeMenu = function (returnFocus) {
			if (!isOpen) {
				return;
			}
			isOpen = false;
			menu.classList.remove('is-open');
			root.classList.remove('menu-open');
			toggle.setAttribute('aria-expanded', 'false');
			setLabel(false);
			emit('menu', { open: false });
			closeTimer = window.setTimeout(function () {
				menu.hidden = true;
			}, reduceMotion.matches ? 0 : 900);
			if (returnFocus) {
				toggle.focus({ preventScroll: true });
			}
		};

		toggle.addEventListener('click', function () {
			if (isOpen) {
				closeMenu(false);
			} else {
				openMenu();
			}
		});

		// Following a link closes the menu (matters for #anchors on the same page).
		menu.addEventListener('click', function (e) {
			if (e.target.closest('a[href]')) {
				closeMenu(false);
			}
		});

		document.addEventListener('keydown', function (e) {
			if (!isOpen) {
				return;
			}
			if ('Escape' === e.key) {
				closeMenu(true);
				return;
			}
			// Keep Tab inside the toggle + menu while it is open.
			if ('Tab' === e.key) {
				var items = focusables();
				var first = items[0];
				var last = items[items.length - 1];
				if (e.shiftKey && document.activeElement === first) {
					e.preventDefault();
					last.focus();
				} else if (!e.shiftKey && document.activeElement === last) {
					e.preventDefault();
					first.focus();
				}
			}
		});

		window.mosinportfolio.closeMenu = closeMenu;
	}

	/* ---------- Desktop dropdowns ---------- */
	var submenuToggles = document.querySelectorAll('.submenu-toggle');

	var closeSubmenus = function (except) {
		Array.prototype.forEach.call(submenuToggles, function (btn) {
			var li = btn.closest('.menu-item');
			if (li !== except) {
				btn.setAttribute('aria-expanded', 'false');
				li.classList.remove('is-open');
			}
		});
	};

	Array.prototype.forEach.call(submenuToggles, function (btn) {
		btn.addEventListener('click', function () {
			var li = btn.closest('.menu-item');
			var open = 'true' !== btn.getAttribute('aria-expanded');
			closeSubmenus(li);
			btn.setAttribute('aria-expanded', String(open));
			li.classList.toggle('is-open', open);
		});
	});

	if (submenuToggles.length) {
		document.addEventListener('click', function (e) {
			if (!e.target.closest('.menu--bar .menu-item-has-children')) {
				closeSubmenus(null);
			}
		});
		document.addEventListener('keydown', function (e) {
			if ('Escape' !== e.key) {
				return;
			}
			var openLi = document.querySelector('.menu--bar .menu-item.is-open');
			if (openLi) {
				closeSubmenus(null);
				var btn = openLi.querySelector('.submenu-toggle');
				if (btn) {
					btn.focus();
				}
			}
		});
		// Keyboard focus leaving a dropdown closes it.
		document.addEventListener('focusin', function (e) {
			var li = e.target.closest('.menu--bar .menu-item-has-children');
			closeSubmenus(li);
		});
	}

	/* ---------- Fit text to its box width ([data-fit-text], e.g. the footer wordmark) ---------- */
	var fitEls = document.querySelectorAll('[data-fit-text]');

	var fitText = function () {
		Array.prototype.forEach.call(fitEls, function (el) {
			el.style.fontSize = '100px';
			var style = window.getComputedStyle(el);
			var box = el.clientWidth - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight);
			var range = document.createRange();
			range.selectNodeContents(el);
			var textWidth = range.getBoundingClientRect().width;
			if (textWidth > 0 && box > 0) {
				el.style.fontSize = Math.floor(100 * box / textWidth * 0.99) + 'px';
			}
		});
	};

	if (fitEls.length) {
		fitText();
		if (document.fonts && document.fonts.ready) {
			document.fonts.ready.then(fitText);
		}
		var fitTimer = 0;
		window.addEventListener('resize', function () {
			window.clearTimeout(fitTimer);
			fitTimer = window.setTimeout(fitText, 150);
		});
	}

	/* ---------- Header: solid after scrolling, hides on the way down ---------- */
	if (header) {
		var lastY = window.scrollY;
		var ticking = false;

		var update = function () {
			var y = Math.max(0, window.scrollY);
			var h = header.offsetHeight;
			var delta = y - lastY;

			header.classList.toggle('is-scrolled', y > 8);

			if (!root.classList.contains('menu-open')) {
				var busy = header.contains(document.activeElement) || header.querySelector('.menu-item.is-open');
				if (y > h * 2 && delta > 4 && !busy) {
					header.classList.add('is-hidden');
				} else if (delta < -4 || y <= h) {
					header.classList.remove('is-hidden');
				}
			}

			lastY = y;
			ticking = false;
		};

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		}, { passive: true });

		header.addEventListener('focusin', function () {
			header.classList.remove('is-hidden');
		});

		update();
	}

	/* =========================================================
	   [data-copy-link]: copy a URL, then announce it in the
	   sibling .post-share__status live region.
	   ========================================================= */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest ? e.target.closest('[data-copy-link]') : null;
		if (!btn) {
			return;
		}
		var url = btn.getAttribute('data-copy-link');
		var status = btn.closest('.post-share') ? btn.closest('.post-share').querySelector('.post-share__status') : null;
		var done = function () {
			btn.classList.add('is-copied');
			if (status) {
				status.textContent = btn.getAttribute('data-copied-label') || 'Copied';
			}
			window.setTimeout(function () {
				btn.classList.remove('is-copied');
				if (status) {
					status.textContent = '';
				}
			}, 2200);
		};
		if (navigator.clipboard && window.isSecureContext) {
			navigator.clipboard.writeText(url).then(done, function () {});
		} else {
			var field = document.createElement('textarea');
			field.value = url;
			field.setAttribute('readonly', '');
			field.style.position = 'fixed';
			field.style.opacity = '0';
			document.body.appendChild(field);
			field.select();
			try {
				document.execCommand('copy');
				done();
			} catch (err) {
				// Copy not allowed: nothing else to do.
			}
			document.body.removeChild(field);
		}
	});

	/* =========================================================
	   [data-map-frame]: click-to-load map. The Google iframe is
	   only created after the visitor asks for it.
	   ========================================================= */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest ? e.target.closest('[data-map-load]') : null;
		var frame = btn ? btn.closest('[data-map-frame]') : null;
		if (!frame || frame.classList.contains('is-loaded')) {
			return;
		}
		var iframe = document.createElement('iframe');
		iframe.src = frame.getAttribute('data-map-src');
		iframe.title = frame.getAttribute('data-map-title') || 'Map';
		iframe.className = 'contact-map__iframe';
		iframe.setAttribute('loading', 'lazy');
		iframe.setAttribute('referrerpolicy', 'no-referrer-when-downgrade');
		iframe.setAttribute('allowfullscreen', '');
		frame.appendChild(iframe);
		frame.classList.add('is-loaded');
		iframe.focus();
	});

	/* =========================================================
	   [data-theme-toggle]: dark (default) / light theme.
	   The boot script in <head> applies the saved choice before
	   paint; this keeps the button state, <meta theme-color>
	   and localStorage ("mp-theme") in step.
	   ========================================================= */
	var themeToggles = document.querySelectorAll('[data-theme-toggle]');
	var themeMeta = document.querySelector('meta[data-theme-color]');

	var syncTheme = function () {
		var light = root.getAttribute('data-theme') === 'light';
		Array.prototype.forEach.call(themeToggles, function (btn) {
			btn.setAttribute('aria-pressed', light ? 'true' : 'false');
			btn.title = btn.getAttribute(light ? 'data-title-dark' : 'data-title-light') || btn.title;
		});
		if (themeMeta) {
			themeMeta.setAttribute('content', light ? '#fbfaf7' : '#0c1114');
		}
	};

	var setTheme = function (light) {
		var apply = function () {
			if (light) {
				root.setAttribute('data-theme', 'light');
			} else {
				root.removeAttribute('data-theme');
			}
			syncTheme();
		};
		try {
			window.localStorage.setItem('mp-theme', light ? 'light' : 'dark');
		} catch (err) {
			// Storage blocked: the choice lasts for this page only.
		}
		// Cross-fade the whole page where supported; instant otherwise.
		if (document.startViewTransition && !reduceMotion.matches) {
			document.startViewTransition(apply);
		} else {
			apply();
		}
		emit('theme', { light: light });
	};

	syncTheme();
	Array.prototype.forEach.call(themeToggles, function (btn) {
		btn.addEventListener('click', function () {
			setTheme(root.getAttribute('data-theme') !== 'light');
		});
	});

	// Another tab changed the theme.
	window.addEventListener('storage', function (e) {
		if (e.key === 'mp-theme') {
			if (e.newValue === 'light') {
				root.setAttribute('data-theme', 'light');
			} else {
				root.removeAttribute('data-theme');
			}
			syncTheme();
		}
	});
}());
