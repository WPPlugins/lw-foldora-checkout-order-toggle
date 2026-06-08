(function ($) {
	'use strict';

	var config = window.LWCOTConfig || {};
	var tableSelector = '.woocommerce-checkout-review-order-table';
	var controlSelector = '[data-lwcot-control-row]';
	var controlBarSelector = '[data-lwcot-control-bar]';
	var cartItemSelector = 'tbody .cart_item';
	var detailRowSelector = 'thead, tbody .cart_item, tfoot tr.cart-subtotal';
	var expanded = config.defaultState === 'expanded';

	function getDevice() {
		var viewportWidth = Math.min(
			window.innerWidth || 1025,
			document.documentElement ? document.documentElement.clientWidth || 1025 : 1025
		);

		if (viewportWidth <= 767 || window.matchMedia('(max-width: 767px)').matches) {
			return 'mobile';
		}

		if (viewportWidth <= 1024 || window.matchMedia('(min-width: 768px) and (max-width: 1024px)').matches) {
			return 'tablet';
		}

		return 'desktop';
	}

	function isEnabledForDevice(device) {
		var visibility = config.deviceVisibility || {};

		return visibility[device] === true;
	}

	function getLabels() {
		return {
			cartText: config.cartText || 'Back to cart',
			expandText: config.expandText || 'View order details',
			collapseText: config.collapseText || 'Hide order details'
		};
	}

	function buildControl() {
		var labels = getLabels();
		var control = document.createElement('div');
		var cartLink = document.createElement('a');
		var button = document.createElement('button');

		control.className = 'lwcot-control';
		control.setAttribute('data-lwcot-control', '');

		cartLink.className = 'lwcot-cart-link';
		cartLink.href = config.cartUrl || '';
		cartLink.textContent = labels.cartText;

		button.className = 'lwcot-toggle-button';
		button.type = 'button';
		button.setAttribute('data-lwcot-toggle', '');

		control.appendChild(cartLink);
		control.appendChild(button);

		return control;
	}

	function buildControlRow() {
		var row = document.createElement('tr');
		var cell = document.createElement('td');

		row.className = 'lwcot-control-row';
		row.setAttribute('data-lwcot-control-row', '');
		cell.colSpan = 2;
		cell.appendChild(buildControl());
		row.appendChild(cell);

		return row;
	}

	function buildControlBar() {
		var bar = document.createElement('div');

		bar.className = 'lwcot-control-bar';
		bar.setAttribute('data-lwcot-control-bar', '');
		bar.appendChild(buildControl());

		return bar;
	}

	function removeDuplicateControls(table) {
		var controls = table.querySelectorAll(controlSelector);
		Array.prototype.forEach.call(controls, function (control, index) {
			if (index > 0 && control.parentNode) {
				control.parentNode.removeChild(control);
			}
		});
	}

	function ensureControlRow(table) {
		var tbody = table.querySelector('tbody');
		var firstCartItem = table.querySelector(cartItemSelector);
		var control = table.querySelector(controlSelector);

		if (!tbody || !firstCartItem) {
			return null;
		}

		if (!control) {
			control = buildControlRow();
			tbody.insertBefore(control, firstCartItem);
		}

		removeDuplicateControls(table);
		return table.querySelector(controlSelector);
	}

	function removeTableControlRows(table) {
		var controls = table.querySelectorAll(controlSelector);

		Array.prototype.forEach.call(controls, function (control) {
			if (control.parentNode) {
				control.parentNode.removeChild(control);
			}
		});
	}

	function removeDuplicateControlBars(container) {
		var bars = container.querySelectorAll(controlBarSelector);

		Array.prototype.forEach.call(bars, function (bar, index) {
			if (index > 0 && bar.parentNode) {
				bar.parentNode.removeChild(bar);
			}
		});
	}

	function ensureControlBar(table) {
		var container = table.parentNode;
		var bar;

		if (!container) {
			return null;
		}

		bar = container.querySelector(controlBarSelector);

		if (!bar) {
			bar = buildControlBar();
			container.insertBefore(bar, container.firstElementChild || table);
		} else if (bar !== container.firstElementChild) {
			container.insertBefore(bar, container.firstElementChild || table);
		}

		removeDuplicateControlBars(container);

		return container.querySelector(controlBarSelector);
	}

	function updateBodyState(device, enabled) {
		document.body.classList.toggle('lwcot-device-mobile', device === 'mobile');
		document.body.classList.toggle('lwcot-device-tablet', device === 'tablet');
		document.body.classList.toggle('lwcot-device-desktop', device === 'desktop');
		document.body.classList.toggle('lwcot-device-enabled', enabled);
		document.body.classList.toggle('lwcot-details-expanded', enabled && expanded);
		document.body.classList.toggle('lwcot-details-collapsed', enabled && !expanded);
	}

	function setExpanded(table, nextExpanded, enabled) {
		var labels = getLabels();
		var container = table.parentNode || table;
		var buttons = container.querySelectorAll('[data-lwcot-toggle]');
		var rows = table.querySelectorAll(detailRowSelector);

		expanded = !!nextExpanded;

		Array.prototype.forEach.call(rows, function (row) {
			row.classList.toggle('lwcot-item-collapsed', enabled && !expanded);
		});

		Array.prototype.forEach.call(buttons, function (button) {
			button.setAttribute('aria-expanded', expanded ? 'true' : 'false');
			button.textContent = expanded ? labels.collapseText : labels.expandText;
		});
	}

	function findTableForButton(button) {
		var table = button.closest(tableSelector);
		var bar;
		var sibling;

		if (table) {
			return table;
		}

		bar = button.closest(controlBarSelector);

		if (bar) {
			sibling = bar.nextElementSibling;

			while (sibling) {
				if (sibling.matches && sibling.matches(tableSelector)) {
					return sibling;
				}

				sibling = sibling.nextElementSibling;
			}
		}

		return null;
	}

	function applyState() {
		var tables = document.querySelectorAll(tableSelector);
		var device = getDevice();
		var enabled = isEnabledForDevice(device);

		updateBodyState(device, enabled);

		Array.prototype.forEach.call(tables, function (table) {
			ensureControlBar(table);
			removeTableControlRows(table);

			if (!enabled) {
				setExpanded(table, true, false);
				return;
			}

			setExpanded(table, expanded, true);
		});
	}

	function bindEvents() {
		document.addEventListener('click', function (event) {
			var button = event.target.closest('[data-lwcot-toggle]');
			var table;

			if (!button || !isEnabledForDevice(getDevice())) {
				return;
			}

			table = findTableForButton(button);
			if (!table) {
				return;
			}

			setExpanded(table, button.getAttribute('aria-expanded') !== 'true', true);
			updateBodyState(getDevice(), true);
		});

		window.addEventListener('resize', applyState);

		if ($ && $.fn && $.fn.on) {
			$(document.body).on('updated_checkout', applyState);
		}
	}

	function init() {
		bindEvents();
		applyState();
		window.setTimeout(applyState, 250);
		window.setTimeout(applyState, 1000);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}

	window.addEventListener('load', applyState);
}(window.jQuery));
