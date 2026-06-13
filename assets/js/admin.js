/*
 * Admin media selector script.
 *
 * Handles WordPress media library selection for desktop and mobile
 * popout banner images on the plugin settings page.
 *
 * @package VB_Popout_Banner
 * @since   1.0.0
 */

(function () {
	'use strict';

	var mediaFrame;

	function getConfig() {
		if ('undefined' === typeof window.vbPopoutBannerAdmin) {
			return {
				mediaFrameTitle: 'Select banner image',
				mediaFrameButton: 'Use this image'
			};
		}

		return window.vbPopoutBannerAdmin;
	}

	function removePreview(field) {
		var preview = field.querySelector('.vb-popout-banner-media-preview');

		if (preview && preview.parentNode) {
			preview.parentNode.removeChild(preview);
		}
	}

	function renderPreview(field, imageUrl) {
		var preview;
		var image;

		removePreview(field);

		if ('' === imageUrl) {
			return;
		}

		preview = document.createElement('div');
		preview.className = 'vb-popout-banner-media-preview';

		image = document.createElement('img');
		image.src = imageUrl;
		image.alt = '';

		preview.appendChild(image);
		field.appendChild(preview);
	}

	function selectImage(field) {
		var config = getConfig();
		var idInput = field.querySelector('[data-vb-popout-media-id]');
		var urlInput = field.querySelector('[data-vb-popout-media-url]');

		if (!idInput || !urlInput || 'undefined' === typeof window.wp || !window.wp.media) {
			return;
		}

		mediaFrame = window.wp.media({
			title: config.mediaFrameTitle,
			button: {
				text: config.mediaFrameButton
			},
			multiple: false
		});

		mediaFrame.on('select', function () {
			var attachment = mediaFrame.state().get('selection').first().toJSON();

			if (!attachment || !attachment.url) {
				return;
			}

			idInput.value = attachment.id ? attachment.id : '';
			urlInput.value = attachment.url;

			renderPreview(field, attachment.url);
		});

		mediaFrame.open();
	}

	function removeImage(field) {
		var idInput = field.querySelector('[data-vb-popout-media-id]');
		var urlInput = field.querySelector('[data-vb-popout-media-url]');

		if (idInput) {
			idInput.value = '';
		}

		if (urlInput) {
			urlInput.value = '';
		}

		removePreview(field);
	}

	document.addEventListener('click', function (event) {
		var selectButton = event.target.closest('[data-vb-popout-media-select]');
		var removeButton = event.target.closest('[data-vb-popout-media-remove]');
		var field;

		if (selectButton) {
			field = selectButton.closest('[data-vb-popout-media-field]');

			if (field) {
				event.preventDefault();
				selectImage(field);
			}

			return;
		}

		if (removeButton) {
			field = removeButton.closest('[data-vb-popout-media-field]');

			if (field) {
				event.preventDefault();
				removeImage(field);
			}
		}
	});
}());
