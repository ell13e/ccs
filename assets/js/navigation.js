/**
 * Mobile navigation: menu toggle, accordion submenus, ESC close, body scroll lock.
 * Breakpoint: 1024px (mobile below, desktop 1024+).
 *
 * @package CCS_WP_Theme
 * @since 1.0.0
 */

(function() {
	'use strict';

	var MOBILE_BREAKPOINT = 1024;
	var NAV_OPEN_CLASS = 'nav-open';
	var NAV_OPEN_CLASS_NAV = 'is-open';
	var SUBMENU_EXPANDED_CLASS = 'is-expanded';

	/* CTA-style: #mobile-menu-button toggles #mobile-navigation; else legacy .site-header__toggle + #site-navigation */
	var toggle = document.querySelector('#mobile-menu-button') || document.querySelector('.site-header__toggle');
	var mobilePanel = document.querySelector('#mobile-navigation');
	var nav = mobilePanel || document.querySelector('#site-navigation');
	/*
	 * Both menus need submenu toggles. This used to be `#primary-menu ||
	 * #mobile-menu-list`, so only the desktop list was processed (where CSS then
	 * hides the toggles anyway) and the mobile panel got none at all — leaving
	 * every child page unreachable on mobile.
	 */
	var menus = [
		document.querySelector('#primary-menu'),
		document.querySelector('#mobile-menu-list')
	].filter(Boolean);

	/* Labels (can be overridden via wp_localize_script) */
	var labels = window.ccsNavigation || {};
	var openLabel = labels.openMenu || 'Open menu';
	var closeLabel = labels.closeMenu || 'Close menu';
	var expandLabel = labels.expandSubmenu || 'Expand submenu';
	var collapseLabel = labels.collapseSubmenu || 'Collapse submenu';
	var overviewLabel = labels.overview || '%s overview';
	var DESKTOP_OPEN_CLASS = 'is-open';

	function isMobile() {
		return window.innerWidth < MOBILE_BREAKPOINT;
	}

	var isCtaStyle = !!mobilePanel;

	/*
	 * Scroll lock, on <html> only: the document scrolls on <html>
	 * (document.scrollingElement is documentElement here), so that's the one to
	 * stop. Setting overflow on <body> alone did nothing.
	 *
	 * Never on <body> as well (Nov 2026, client: "mobile menu is jerky to
	 * open"). With both hidden, <body> becomes a scroll box of its own, and the
	 * sticky header sticks to that box instead of the screen. Opened partway
	 * down a page, the header jumped back to the top of the document, out of
	 * view; the page dimmed with nothing in front of it, and the menu (placed
	 * from the header's position) snapped in at the end, without its header.
	 * Measured frame by frame in headless Chrome at phone size.
	 */
	function setScrollLock(locked) {
		var value = locked ? 'hidden' : '';
		document.documentElement.style.overflow = value;
		/*
		 * Keep the scrollbar's space while locked. Where scrollbars take up room
		 * (a desktop browser below 1024px wide), overflow:hidden removed the bar
		 * and the whole page, header included, jumped sideways by its width.
		 */
		document.documentElement.style.scrollbarGutter = locked ? 'stable' : '';
	}

	/*
	 * The panel animates in from opacity 0 (header.css), which needs it to be
	 * rendered for a frame before .is-open lands: coming straight out of
	 * display:none ([hidden]) there is no start state and it just appears. On
	 * close, [hidden] goes back on only after the fade, or the fade never shows.
	 */
	var hideTimer = null;

	function panelDuration() {
		var d = parseFloat(window.getComputedStyle(nav).transitionDuration) || 0;
		return d * 1000;
	}

	function showPanel() {
		window.clearTimeout(hideTimer);
		nav.removeAttribute('hidden');
		void nav.offsetWidth; // Commit the closed state so the transition has somewhere to start.
		nav.classList.add(NAV_OPEN_CLASS_NAV);
	}

	function hidePanel() {
		nav.classList.remove(NAV_OPEN_CLASS_NAV);
		window.clearTimeout(hideTimer);
		hideTimer = window.setTimeout(function() {
			if (!nav.classList.contains(NAV_OPEN_CLASS_NAV)) {
				nav.setAttribute('hidden', '');
			}
		}, panelDuration());
	}

	function setMenuOpen(open) {
		if (!toggle || !nav) return;
		toggle.setAttribute('aria-expanded', open);
		toggle.setAttribute('aria-label', open ? closeLabel : openLabel);
		if (isCtaStyle) {
			if (open) {
				showPanel();
			} else {
				hidePanel();
			}
			document.body.classList.toggle('ccs-mobile-nav-open', open);
			setScrollLock(open);
		} else {
			nav.classList.toggle(NAV_OPEN_CLASS_NAV, open);
			document.documentElement.classList.toggle(NAV_OPEN_CLASS, open);
			setScrollLock(open);
		}
	}

	function closeMenu() {
		setMenuOpen(false);
	}

	function openMenu() {
		setMenuOpen(true);
	}

	function toggleMenu() {
		var open = toggle.getAttribute('aria-expanded') === 'true';
		setMenuOpen(!open);
	}

	function onKeyDown(e) {
		if (e.key !== 'Escape') return;
		if (nav && nav.classList.contains(NAV_OPEN_CLASS_NAV)) {
			closeMenu();
			toggle.focus();
		} else {
			/*
			 * Close any expanded submenu on mobile. This read `menu`, a variable
			 * that was never declared (the list is `menus`), so Escape threw a
			 * ReferenceError whenever the panel was closed.
			 */
			var expanded = null;
			menus.some(function(list) {
				expanded = list.querySelector('.menu-item.' + SUBMENU_EXPANDED_CLASS);
				return !!expanded;
			});
			if (expanded && isMobile()) {
				var btn = expanded.querySelector('.nav-sub-toggle');
				if (btn) {
					expanded.classList.remove(SUBMENU_EXPANDED_CLASS);
					btn.setAttribute('aria-expanded', 'false');
					btn.setAttribute('aria-label', expandLabel);
				}
			}
		}
	}

	if (toggle && nav) {
		toggle.addEventListener('click', function() {
			toggleMenu();
		});
	}

	document.addEventListener('keydown', onKeyDown);

	document.addEventListener('click', function(e) {
		if (!nav || !nav.classList.contains(NAV_OPEN_CLASS_NAV) || !isMobile()) return;
		if (nav.contains(e.target) || (toggle && toggle.contains(e.target))) return;
		closeMenu();
	});

	/* Scroll lock: ensure it is released if the viewport resizes to desktop while open */
	window.addEventListener('resize', function() {
		if (!isMobile() && nav && nav.classList.contains(NAV_OPEN_CLASS_NAV)) {
			closeMenu();
		}
		if (isMobile()) return;
		setScrollLock(false);
	});

	/* Close the wide-screen panels opened by tap (all, or all but one). */
	function closeDesktopPanels(except) {
		var closed = false;
		menus.forEach(function(list) {
			Array.prototype.forEach.call(list.querySelectorAll('.menu-item.' + DESKTOP_OPEN_CLASS), function(open) {
				if (open === except) return;
				open.classList.remove(DESKTOP_OPEN_CLASS);
				var a = open.querySelector(':scope > a');
				if (a) a.removeAttribute('aria-expanded');
				closed = true;
			});
		});
		return closed;
	}

	/* A tap outside an open panel, or Escape, closes it. */
	document.addEventListener('click', function(e) {
		if (isMobile()) return;
		if (e.target.closest && e.target.closest('.menu-item.' + DESKTOP_OPEN_CLASS)) return;
		closeDesktopPanels(null);
	});
	document.addEventListener('keydown', function(e) {
		if (e.key === 'Escape') closeDesktopPanels(null);
	});
	window.addEventListener('resize', function() {
		if (isMobile()) closeDesktopPanels(null);
	});

	/* Submenu accordion: inject toggle buttons and bind, for every menu present */
	var submenuIndex = 0;
	menus.forEach(function(menu) {
		var parents = menu.querySelectorAll('.menu-item-has-children');

		parents.forEach(function(item) {
			var link = item.querySelector(':scope > a');
			var sub = item.querySelector(':scope > .sub-menu');
			if (!link || !sub) return;

			var id = sub.id;
			if (!id) {
				id = 'submenu-' + (submenuIndex++);
				sub.id = id;
			}

			var btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'nav-sub-toggle';
			btn.setAttribute('aria-expanded', 'false');
			btn.setAttribute('aria-controls', id);
			btn.setAttribute('aria-label', expandLabel);
			btn.innerHTML = '<span class="nav-sub-toggle__icon" aria-hidden="true"></span>';

			link.parentNode.insertBefore(btn, link.nextSibling);

			btn.addEventListener('click', function(e) {
				e.preventDefault();
				e.stopPropagation();
				if (!isMobile()) return;
				var expanded = item.classList.toggle(SUBMENU_EXPANDED_CLASS);
				btn.setAttribute('aria-expanded', expanded);
				btn.setAttribute('aria-label', expanded ? collapseLabel : expandLabel);
			});

			/*
			 * In the drawer the whole row opens the section (Nov 2026). People tap
			 * the name and the arrow interchangeably, and tapping the name used to
			 * leave for the section's page instead of showing what was inside. The
			 * section's own page is the first link inside, so it is still one tap
			 * away once the section is open.
			 */
			/*
			 * Wide screens too (client, Nov 2026: people may not realise the
			 * name on the bar is itself a link to a page). Each dropdown opens
			 * with that page as its first row. The services panel is left out:
			 * its photo panel already says "See all our services".
			 */
			var inDrawer = menu.id === 'mobile-menu-list';
			var isServicesPanel = item.classList.contains('nav-mega--services');
			if ((inDrawer || !isServicesPanel) && link.getAttribute('href') && link.getAttribute('href') !== '#') {
				var overview = document.createElement('li');
				overview.className = 'menu-item nav-overview';
				var overviewLink = document.createElement('a');
				overviewLink.className = inDrawer ? link.className : '';
				overviewLink.href = link.getAttribute('href');
				overviewLink.textContent = overviewLabel.replace('%s', link.textContent.trim());
				overview.appendChild(overviewLink);
				sub.insertBefore(overview, sub.firstChild);
			}

			link.addEventListener('click', function(e) {
				if (isMobile()) {
					e.preventDefault();
					var exp = item.classList.toggle(SUBMENU_EXPANDED_CLASS);
					btn.setAttribute('aria-expanded', exp);
					btn.setAttribute('aria-label', exp ? collapseLabel : expandLabel);
					return;
				}
				/*
				 * Wide screens with no mouse (a tablet on its side, a touch laptop):
				 * the panels open on hover, which a finger cannot do. The first tap
				 * on a name opens its panel; a second tap follows the link. Mouse
				 * clicks are untouched: hover has already opened the panel.
				 */
				var byTouch = e.pointerType ? e.pointerType !== 'mouse' : (window.matchMedia && window.matchMedia('(hover: none)').matches);
				if (!byTouch || e.detail === 0) return;
				if (!item.classList.contains(DESKTOP_OPEN_CLASS)) {
					e.preventDefault();
					closeDesktopPanels(item);
					item.classList.add(DESKTOP_OPEN_CLASS);
					link.setAttribute('aria-expanded', 'true');
				}
			});
		});
	});

	/*
	 * Publish the real header height as --ccs-header-h so the mobile panel can
	 * start exactly below it. Previously the panel used a hardcoded 4.5rem top
	 * padding tuned for an older, taller header, which left a white band at the
	 * top and pushed the first item behind the header. Measured, so it stays
	 * correct if the logo size or the emergency banner changes.
	 */
	var headerEl = document.getElementById('masthead');
	if (headerEl) {
		var headerBottom = '';
		var setHeaderHeight = function() {
			/*
			 * Use the header's bottom edge, not its height: the WP admin bar (and
			 * any emergency banner) pushes the header down the page, so height
			 * alone left the panel starting partway up behind the header.
			 */
			var bottom = Math.max(0, headerEl.getBoundingClientRect().bottom) + 'px';
			/* Only when it has changed: this runs on every scroll, and writing to
			   the root makes the browser restyle the page each time. */
			if (bottom === headerBottom) return;
			headerBottom = bottom;
			document.documentElement.style.setProperty('--ccs-header-h', bottom);
		};
		setHeaderHeight();
		window.addEventListener('resize', setHeaderHeight);
		if (typeof ResizeObserver !== 'undefined') {
			new ResizeObserver(setHeaderHeight).observe(headerEl);
		}
		/* The header is sticky, so its bottom edge moves until it sticks. */
		window.addEventListener('scroll', setHeaderHeight, { passive: true });
		/* And re-measure the moment the panel opens, whatever the scroll state. */
		if (toggle) {
			toggle.addEventListener('click', setHeaderHeight);
		}
	}

	/* Sticky header scroll shadow: adds .is-scrolled once the page has scrolled past the top. */
	var siteHeader = document.getElementById('masthead');
	if (siteHeader) {
		var scrolled = false;
		var updateScrolled = function() {
			var shouldBeScrolled = window.scrollY > 8;
			if (shouldBeScrolled !== scrolled) {
				scrolled = shouldBeScrolled;
				siteHeader.classList.toggle('is-scrolled', scrolled);
			}
		};
		updateScrolled();
		window.addEventListener('scroll', updateScrolled, { passive: true });
	}
})();
