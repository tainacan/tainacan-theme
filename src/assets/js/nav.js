/**
 * Site header: the menu panel on phones, the submenus and the search box.
 *
 * Each toggle is a button with data-tt2-toggle (panel or submenu) and
 * aria-controls; the open state is aria-expanded on the button and the
 * is-open class on what it controls. Escape closes and gives the focus back.
 */
(function () {
	'use strict';

	function target(toggle) {
		var id = toggle.getAttribute('aria-controls');
		return id ? document.getElementById(id) : null;
	}

	function set(toggle, open) {
		var box = target(toggle);
		if (!box) { return; }
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		box.classList.toggle('is-open', open);
		if (toggle.parentNode && 'submenu' === toggle.getAttribute('data-tt2-toggle')) {
			toggle.parentNode.classList.toggle('is-open', open);
		}
		document.body.classList.toggle('tt2-panel-open', !!document.querySelector('[data-tt2-toggle="panel"][aria-expanded="true"]'));
		if (open) {
			var field = box.querySelector('input[type="search"], input[type="text"]');
			if (field) { field.focus(); }
		}
	}

	function closeAll(except) {
		document.querySelectorAll('[data-tt2-toggle][aria-expanded="true"]').forEach(function (toggle) {
			var box = target(toggle);
			if (toggle === except || (except && box && box.contains(except))) { return; }
			set(toggle, false);
		});
	}

	document.addEventListener('click', function (event) {
		var toggle = event.target.closest ? event.target.closest('[data-tt2-toggle]') : null;
		if (toggle) {
			event.preventDefault();
			var open = 'true' !== toggle.getAttribute('aria-expanded');
			closeAll(toggle);
			set(toggle, open);
			return;
		}
		// A click inside what is open keeps it open; anywhere else closes.
		var inside = event.target.closest ? event.target.closest('.is-open') : null;
		if (!inside) { closeAll(null); }
	});

	document.addEventListener('keydown', function (event) {
		if ('Escape' !== event.key) { return; }
		var open = document.querySelectorAll('[data-tt2-toggle][aria-expanded="true"]');
		if (!open.length) { return; }
		var last = open[open.length - 1];
		set(last, false);
		last.focus();
	});

	// A submenu opens with the pointer too, where there is one.
	if (window.matchMedia('(hover: hover) and (min-width: 768px)').matches) {
		document.querySelectorAll('.tt2-menu .menu-item-has-children').forEach(function (item) {
			var toggle = item.querySelector(':scope > [data-tt2-toggle="submenu"]');
			if (!toggle) { return; }
			item.addEventListener('mouseenter', function () { set(toggle, true); });
			item.addEventListener('mouseleave', function () { set(toggle, false); });
		});
	}
}());
