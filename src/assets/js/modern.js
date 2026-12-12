/**
 * Small behaviors of the new design: the field that finds a collection, the
 * number of fields of each metadata section, the short values of the record as
 * capsules.
 */
(function () {
	'use strict';

	// Classes the pages of 2.x set while loading.
	document.body.classList.remove('loading-content');

	// "Back" beside the title: the previous page when it is on this site, the address of the link otherwise.
	document.addEventListener('click', function (event) {
		var back = event.target.closest('a[data-tt2-back]');
		if (!back || event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) {
			return;
		}
		var from = null;
		try {
			from = document.referrer ? new URL(document.referrer) : null;
		} catch (error) {
			from = null;
		}
		var here = window.location;
		// Not when the previous entry is this same page, reached by an anchor or after sending a comment.
		if (from && from.origin === here.origin && from.pathname + from.search !== here.pathname + here.search && window.history.length > 1) {
			event.preventDefault();
			window.history.back();
		}
	});

	var top = document.getElementById('return-to-top');
	if (top) {
		var shown = false;
		var place = function () {
			var show = window.scrollY >= 100;
			if (show !== shown) {
				shown = show;
				top.classList.toggle('tt2-is-shown', show);
			}
		};
		window.addEventListener('scroll', place, { passive: true });
		place();
		top.addEventListener('click', function (event) {
			event.preventDefault();
			var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			window.scrollTo({ top: 0, behavior: still ? 'auto' : 'smooth' });
		});
	}

	document.querySelectorAll('#comments ul.children').forEach(function (list) {
		list.classList.add('align-children');
	});
	function icon(name) {
		var i = document.createElement('i');
		i.className = 'tainacan-icon tainacan-icon-' + name;
		return i;
	}
	document.querySelectorAll('#comment-nav-below .nav-previous a').forEach(function (link) { link.before(icon('arrowleft')); });
	document.querySelectorAll('#comment-nav-below .nav-next a').forEach(function (link) { link.after(icon('arrowright')); });
	document.addEventListener('click', function (event) {
		var reply = event.target.closest('.comment-reply-link');
		var cancel = document.getElementById('cancel-comment-reply-link');
		var submit = document.querySelector('.form-submit');
		if (reply && cancel && submit) { submit.prepend(cancel); }

		var cell = event.target.closest('.tainacan-list-post .table .tainacan-list-collection td');
		var href = cell && cell.closest('.tainacan-list-collection').getAttribute('data-href');
		if (href && !event.target.closest('a')) { window.location = href; }
	});
	// A map that started inside a closed panel has no size until a resize.
	document.querySelectorAll('.tt2-section').forEach(function (section) {
		section.addEventListener('toggle', function () {
			if (section.open) { window.dispatchEvent(new Event('resize')); }
		});
	});

	var t = (window.tainacanInterfaceModern && window.tainacanInterfaceModern.i18n) || {};

	function fold(text) {
		var s = String(text || '').toLowerCase();
		return s.normalize ? s.normalize('NFD').replace(/[̀-ͯ]/g, '') : s;
	}

	function collectionsFilter() {
		var field = document.querySelector('[data-tt2-collections-filter]');
		if (!field) { return; }
		var cards = Array.prototype.slice.call(document.querySelectorAll('[data-tt2-collection-name]'));
		var none = document.querySelector('[data-tt2-collections-none]');
		if (none) { none.textContent = t.nothingFound || ''; }

		field.addEventListener('input', function () {
			var query = fold(field.value.trim());
			var shown = 0;
			cards.forEach(function (card) {
				var match = !query || fold(card.textContent).indexOf(query) >= 0;
				card.hidden = !match;
				if (match) { shown++; }
			});
			if (none) { none.hidden = shown > 0; }
		});
	}

	function sectionCounts() {
		document.querySelectorAll('.tt2-section').forEach(function (section) {
			var slot = section.querySelector('.tt2-section__count');
			if (!slot) { return; }
			var n = section.querySelectorAll('.s-item-collection--metadata .tainacan-metadata-value').length;
			if (!n) { return; }
			slot.textContent = ((1 === n ? t.fieldsOne : t.fieldsMany) || '').replace('%d', String(n));
		});
	}

	// A value that is one short line of text: no block inside but a single paragraph.
	// A compound value (groups with child labels), a list or a map is never a capsule.
	function plainShort(value) {
		var text = value.textContent.trim();
		if (!text || text.length > 48 || /\n/.test(text)) { return false; }
		var inline = /^(P|SPAN|EM|STRONG|B|I|SMALL|ABBR|TIME)$/;
		var all = value.querySelectorAll('*');
		for (var i = 0; i < all.length; i++) {
			if (!inline.test(all[i].tagName)) { return false; }
		}
		return value.querySelectorAll('p').length <= 1;
	}

	// Terms are links and become capsules by CSS; a short text value gets the same reading.
	function chips() {
		if (document.body.classList.contains('tt2-chips-plain')) { return; }
		document.querySelectorAll('.s-item-collection--metadata .tainacan-metadata-value').forEach(function (value) {
			if (plainShort(value)) { value.classList.add('tt2-chip-value'); }
		});
	}

	function start() {
		collectionsFilter();
		sectionCounts();
		chips();
	}

	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', start);
	} else {
		start();
	}
}());
