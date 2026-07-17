(function () {
	'use strict';

	function initSettingsPage() {
		var form = document.querySelector('.lwcot-settings-form');
		var preview = document.querySelector('[data-lwcot-preview]');
		var stateSelect = document.getElementById('lwcot_default_state');
		var expandText = document.getElementById('lwcot_expand_text');
		var collapseText = document.getElementById('lwcot_collapse_text');
		var cartText = document.getElementById('lwcot_cart_text');
		var previewToggle = document.querySelector('[data-lwcot-preview-toggle]');
		var previewToggleText = document.querySelector('[data-lwcot-preview-toggle-text]');
		var previewArrow = document.querySelector('[data-lwcot-preview-arrow]');
		var previewState = document.querySelector('[data-lwcot-preview-state]');
		var previewCartText = document.querySelector('[data-lwcot-preview-cart-text]');
		var resetButton = document.querySelector('[data-lwcot-reset]');
		var previewExpanded = stateSelect && stateSelect.value === 'expanded';

		if (!form || !preview) {
			return;
		}

		function getText(input, fallback) {
			var value = input ? input.value.trim() : '';

			return value || fallback;
		}

		function updateDevice(key) {
			var input = document.getElementById('lwcot_enable_' + key);
			var pill = document.querySelector('[data-lwcot-preview-device="' + key + '"]');
			var state = pill ? pill.querySelector('[data-lwcot-preview-device-state]') : null;
			var enabled = !!(input && input.checked);

			if (!pill || !state) {
				return;
			}

			pill.classList.toggle('is-off', !enabled);
			state.textContent = enabled
				? preview.getAttribute('data-on-label')
				: preview.getAttribute('data-off-label');
		}

		function renderPreview() {
			var fallbackExpand = preview.getAttribute('data-default-expand');
			var fallbackCollapse = preview.getAttribute('data-default-collapse');
			var fallbackCart = preview.getAttribute('data-default-cart');

			updateDevice('mobile');
			updateDevice('tablet');
			updateDevice('desktop');

			preview.classList.toggle('is-expanded', previewExpanded);

			if (previewToggle) {
				previewToggle.setAttribute('aria-expanded', previewExpanded ? 'true' : 'false');
			}

			if (previewToggleText) {
				previewToggleText.textContent = previewExpanded
					? getText(collapseText, fallbackCollapse)
					: getText(expandText, fallbackExpand);
			}

			if (previewArrow) {
				previewArrow.textContent = previewExpanded ? '↑' : '↓';
			}

			if (previewState) {
				previewState.textContent = previewExpanded
					? preview.getAttribute('data-expanded-label')
					: preview.getAttribute('data-collapsed-label');
			}

			if (previewCartText) {
				previewCartText.textContent = getText(cartText, fallbackCart);
			}
		}

		form.addEventListener('change', function (event) {
			if (event.target === stateSelect) {
				previewExpanded = stateSelect.value === 'expanded';
			}

			renderPreview();
		});

		form.addEventListener('input', renderPreview);

		if (previewToggle) {
			previewToggle.addEventListener('click', function () {
				previewExpanded = !previewExpanded;
				renderPreview();
			});
		}

		if (resetButton) {
			resetButton.addEventListener('click', function () {
				window.setTimeout(function () {
					previewExpanded = stateSelect && stateSelect.value === 'expanded';
					renderPreview();
				}, 0);
			});
		}

		renderPreview();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initSettingsPage, { once: true });
	} else {
		initSettingsPage();
	}
}());
