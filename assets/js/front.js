/*
 * Frontend popout banner behavior.
 *
 * Handles delayed display, close action and dismissal persistence
 * for the frontend popout banner.
 *
 * @package VB_Popout_Banner
 * @since   1.0.0
 */

(function () {
	'use strict';

	var storageKey = 'vb_popout_banner_dismissed_until';
	var sessionStorageKey = 'vb_popout_banner_dismissed_session';

	function getNumber(value, fallback) {
		var parsed = parseInt(value, 10);

		if (isNaN(parsed)) {
			return fallback;
		}

		return parsed;
	}

	function getStoredDismissedUntil() {
		var value;

		try {
			value = window.localStorage.getItem(storageKey);
		} catch {
			return 0;
		}

		return getNumber(value, 0);
	}

	function isDismissedForSession() {
		var value;

		try {
			value = window.sessionStorage.getItem(sessionStorageKey);
		} catch {
			return false;
		}

		return '1' === value;
	}

	function setStoredDismissedUntil(days) {
		var dismissedUntil;
		var millisecondsInDay = 24 * 60 * 60 * 1000;

		if (0 >= days) {
			try {
				window.sessionStorage.setItem(sessionStorageKey, '1');
			} catch {
				return;
			}

			return;
		}

		dismissedUntil = Date.now() + (days * millisecondsInDay);

		try {
			window.localStorage.setItem(storageKey, String(dismissedUntil));
		} catch {
			return;
		}
	}

	function shouldDisplayBanner() {
		var dismissedUntil = getStoredDismissedUntil();

		if (isDismissedForSession()) {
			return false;
		}

		if (0 === dismissedUntil) {
			return true;
		}

		return Date.now() >= dismissedUntil;
	}

	function showBanner(banner) {
		banner.hidden = false;
		banner.classList.add('is-visible');
	}

	function closeBanner(banner) {
		var dismissDays = getNumber(banner.getAttribute('data-vb-popout-dismiss-days'), 0);

		setStoredDismissedUntil(dismissDays);

		banner.classList.remove('is-visible');
		banner.hidden = true;
	}

	function initBanner(banner) {
		var closeButton = banner.querySelector('[data-vb-popout-close]');
		var delaySeconds = getNumber(banner.getAttribute('data-vb-popout-delay'), 0);
		var delayMilliseconds = Math.max(0, delaySeconds) * 1000;

		if (!shouldDisplayBanner()) {
			return;
		}

		window.setTimeout(function () {
			showBanner(banner);
		}, delayMilliseconds);

		if (closeButton) {
			closeButton.addEventListener('click', function () {
				closeBanner(banner);
			});
		}
	}

	document.addEventListener('DOMContentLoaded', function () {
		var banner = document.querySelector('[data-vb-popout-banner]');

		if (!banner) {
			return;
		}

		initBanner(banner);
	});
}());
