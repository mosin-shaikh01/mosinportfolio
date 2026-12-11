/**
 * Project filter (archive-project.php).
 *
 * The filter links are real links to /projects/ and /project-type/<slug>/, and every
 * project is in the grid on every view, so this script only has to toggle
 * [hidden] on the items, update the active link, the URL and the title, and
 * animate the change with GSAP Flip. Without Flip, or with reduced motion, the
 * grid simply switches. Back/forward restore the filter.
 */
(function () {
	'use strict';

	var nav = document.querySelector('[data-filter-nav]');
	var grid = document.querySelector('[data-filter-grid]');
	if (!nav || !grid) {
		return;
	}

	var items = Array.prototype.slice.call(grid.children);
	var links = Array.prototype.slice.call(nav.querySelectorAll('[data-filter]'));
	var status = document.querySelector('[data-filter-status]');
	var gsap = window.gsap;
	var Flip = window.Flip;
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var animate = !!(gsap && Flip && !reduceMotion);
	var running = null;

	if (animate) {
		gsap.registerPlugin(Flip);
	}

	function linkFor(slug) {
		for (var i = 0; i < links.length; i++) {
			if (links[i].getAttribute('data-filter') === slug) {
				return links[i];
			}
		}
		return null;
	}

	function current() {
		var active = nav.querySelector('[aria-current="page"]');
		return active ? active.getAttribute('data-filter') : '*';
	}

	function refreshScroll() {
		if (window.ScrollTrigger) {
			window.ScrollTrigger.refresh();
		}
	}

	function apply(slug, push) {
		var link = linkFor(slug);
		if (!link) {
			return;
		}
		if (running) {
			running.progress(1);
		}

		var state = animate ? Flip.getState(items) : null;
		var shown = 0;

		items.forEach(function (item) {
			var cats = ' ' + (item.getAttribute('data-categories') || '') + ' ';
			var on = '*' === slug || cats.indexOf(' ' + slug + ' ') > -1;
			item.hidden = !on;
			if (on) {
				shown++;
			}
		});

		links.forEach(function (l) {
			var active = l === link;
			l.classList.toggle('is-active', active);
			if (active) {
				l.setAttribute('aria-current', 'page');
			} else {
				l.removeAttribute('aria-current');
			}
		});

		if (link.getAttribute('data-title')) {
			document.title = link.getAttribute('data-title');
		}
		if (push && window.history && window.history.pushState) {
			window.history.pushState({ projectFilter: slug }, '', link.href);
		}
		if (status) {
			var tpl = 1 === shown ? grid.getAttribute('data-status-one') : grid.getAttribute('data-status-many');
			status.textContent = (tpl || '%d').replace('%d', shown);
		}

		if (!state) {
			refreshScroll();
			return;
		}
		running = Flip.from(state, {
			duration: 0.75,
			ease: 'power3.inOut',
			absolute: true,
			scale: true,
			onEnter: function (els) {
				return gsap.fromTo(els, { autoAlpha: 0, scale: 0.92 }, { autoAlpha: 1, scale: 1, duration: 0.6, delay: 0.15 });
			},
			onLeave: function (els) {
				return gsap.to(els, { autoAlpha: 0, scale: 0.92, duration: 0.4 });
			},
			onComplete: function () {
				running = null;
				refreshScroll();
			}
		});
	}

	nav.addEventListener('click', function (e) {
		var link = e.target.closest ? e.target.closest('[data-filter]') : null;
		if (!link || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
			return;
		}
		e.preventDefault();
		var slug = link.getAttribute('data-filter');
		if (slug !== current()) {
			apply(slug, true);
		}
	});

	if (window.history && window.history.replaceState) {
		window.history.replaceState({ projectFilter: current() }, '');
		window.addEventListener('popstate', function (e) {
			var slug = e.state && e.state.projectFilter;
			if (slug && slug !== current()) {
				apply(slug, false);
			}
		});
	}
}());
