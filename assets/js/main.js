/**
 * Liftoff Theme — Main JS
 *
 * Reading preferences panel, reader mode filtering, TOC generation.
 * No jQuery — vanilla JS only.
 *
 * @package LiftoffTheme
 */

(function () {
	'use strict';

	var PREFS_KEY = 'liftoff_reading_prefs';

	var defaults = {
		textSize: '',
		spacing: '',
		font: '',
		highContrast: false,
	};

	/* ========================================
	   Reading Preferences Panel
	   ======================================== */

	function getPrefs() {
		try {
			return JSON.parse(localStorage.getItem(PREFS_KEY)) || Object.assign({}, defaults);
		} catch (e) {
			return Object.assign({}, defaults);
		}
	}

	function savePrefs(prefs) {
		localStorage.setItem(PREFS_KEY, JSON.stringify(prefs));
	}

	function applyPrefs(prefs) {
		var html = document.documentElement;
		html.classList.remove('text-sm', 'text-lg', 'text-xl', 'spacing-relaxed', 'font-readable', 'font-dyslexic', 'high-contrast');
		if (prefs.textSize) html.classList.add(prefs.textSize);
		if (prefs.spacing) html.classList.add(prefs.spacing);
		if (prefs.font) html.classList.add(prefs.font);
		if (prefs.highContrast) html.classList.add('high-contrast');
	}

	function syncPanelUI(prefs) {
		var panel = document.getElementById('prefs-panel');
		if (!panel) return;

		panel.querySelectorAll('[data-pref]').forEach(function (btn) {
			var pref = btn.getAttribute('data-pref');
			var value = btn.getAttribute('data-value');

			var isActive = false;
			if (pref === 'highContrast') {
				isActive = prefs.highContrast ? value === 'true' : value === '';
			} else {
				isActive = prefs[pref] === value;
			}

			btn.setAttribute('aria-checked', isActive ? 'true' : 'false');
		});
	}

	function initPrefsPanel() {
		var toggle = document.getElementById('prefs-toggle');
		var sidebarToggle = document.getElementById('sidebar-prefs-toggle');
		var panel = document.getElementById('prefs-panel');
		if (!panel) return;

		var closeBtn = panel.querySelector('.prefs-panel__close');
		var resetBtn = panel.querySelector('.prefs-panel__reset');
		var prefs = getPrefs();

		syncPanelUI(prefs);

		function openPanel() {
			panel.setAttribute('aria-hidden', 'false');
			if (toggle) toggle.setAttribute('aria-expanded', 'true');
			closeBtn.focus();
		}

		function closePanel() {
			panel.setAttribute('aria-hidden', 'true');
			if (toggle) toggle.setAttribute('aria-expanded', 'false');
		}

		if (toggle) toggle.addEventListener('click', function () {
			var isOpen = panel.getAttribute('aria-hidden') === 'false';
			isOpen ? closePanel() : openPanel();
		});

		if (sidebarToggle) sidebarToggle.addEventListener('click', openPanel);
		if (closeBtn) closeBtn.addEventListener('click', closePanel);

		// Preference buttons.
		panel.querySelectorAll('[data-pref]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var pref = btn.getAttribute('data-pref');
				var value = btn.getAttribute('data-value');

				if (pref === 'highContrast') {
					prefs.highContrast = value === 'true';
				} else {
					prefs[pref] = value;
				}

				applyPrefs(prefs);
				savePrefs(prefs);
				syncPanelUI(prefs);
			});
		});

		// Reset.
		if (resetBtn) resetBtn.addEventListener('click', function () {
			prefs = Object.assign({}, defaults);
			applyPrefs(prefs);
			savePrefs(prefs);
			syncPanelUI(prefs);
		});

		// Close on escape.
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && panel.getAttribute('aria-hidden') === 'false') {
				closePanel();
			}
		});
	}

	/* ========================================
	   Reader Mode (Field Guide single)
	   ======================================== */

	function initReaderMode() {
		var sidebar = document.querySelector('.reader-mode');
		var mobileBar = document.getElementById('reader-mode-mobile');
		var content = document.querySelector('.guide-content__body');
		if (!content) return;

		// Show mobile bar on guide pages.
		if (mobileBar) mobileBar.setAttribute('aria-hidden', 'false');

		var currentMode = 'details';

		function applyMode(mode) {
			currentMode = mode;

			// Update sidebar buttons.
			if (sidebar) {
				sidebar.querySelectorAll('.reader-mode__option').forEach(function (btn) {
					var isActive = btn.getAttribute('data-mode') === mode;
					btn.classList.toggle('reader-mode__option--active', isActive);
					btn.setAttribute('aria-checked', isActive ? 'true' : 'false');
				});
			}

			// Update mobile buttons.
			if (mobileBar) {
				mobileBar.querySelectorAll('button').forEach(function (btn) {
					btn.classList.toggle('active', btn.getAttribute('data-mode') === mode);
				});
			}

			// Filter content.
			content.querySelectorAll('[data-mode]').forEach(function (el) {
				if (mode === 'details') {
					el.classList.remove('dimmed', 'highlighted');
				} else {
					var modes = el.getAttribute('data-mode').split(' ');
					if (modes.indexOf(mode) !== -1) {
						el.classList.remove('dimmed');
						el.classList.add('highlighted');
					} else {
						el.classList.remove('highlighted');
						el.classList.add('dimmed');
					}
				}
			});
		}

		// Bind sidebar buttons.
		if (sidebar) {
			sidebar.querySelectorAll('.reader-mode__option').forEach(function (btn) {
				btn.addEventListener('click', function () {
					applyMode(btn.getAttribute('data-mode'));
				});
			});
		}

		// Bind mobile buttons.
		if (mobileBar) {
			mobileBar.querySelectorAll('button').forEach(function (btn) {
				btn.addEventListener('click', function () {
					applyMode(btn.getAttribute('data-mode'));
				});
			});
		}
	}

	/* ========================================
	   Table of Contents (Field Guide single)
	   ======================================== */

	function initTOC() {
		var tocList = document.getElementById('guide-toc-list');
		var content = document.querySelector('.guide-content__body');
		if (!tocList || !content) return;

		var headings = content.querySelectorAll('h2');
		if (headings.length === 0) return;

		headings.forEach(function (h2, i) {
			// Add anchor ID if missing.
			if (!h2.id) {
				h2.id = 'section-' + i;
			}

			var li = document.createElement('li');
			var a = document.createElement('a');
			a.href = '#' + h2.id;
			a.textContent = h2.textContent;
			a.addEventListener('click', function (e) {
				e.preventDefault();
				h2.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
			li.appendChild(a);
			tocList.appendChild(li);
		});

		// Scroll tracking — highlight active section.
		var tocLinks = tocList.querySelectorAll('a');

		function updateActive() {
			var scrollPos = window.scrollY + 120;
			var active = null;

			headings.forEach(function (h2, i) {
				if (h2.offsetTop <= scrollPos) {
					active = i;
				}
			});

			tocLinks.forEach(function (link, i) {
				link.classList.toggle('active', i === active);
			});
		}

		window.addEventListener('scroll', updateActive, { passive: true });
		updateActive();
	}

	/* ========================================
	   Init
	   ======================================== */

	document.addEventListener('DOMContentLoaded', function () {
		initPrefsPanel();
		initReaderMode();
		initTOC();
	});
})();
