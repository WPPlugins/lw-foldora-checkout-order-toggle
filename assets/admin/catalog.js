(function () {
	'use strict';

	var catalog = document.querySelector('.lwcot-catalog');
	var filters;
	var filterButtons;
	var entries;
	var dialog;
	var dialogImage;
	var dialogTitle;

	if (!catalog) {
		return;
	}

	filters = catalog.querySelector('.lwcot-catalog-filters');
	filterButtons = Array.prototype.slice.call(filters.querySelectorAll('[data-lwcot-catalog-filter]'));
	entries = catalog.querySelectorAll('[data-lwcot-catalog-edition]');

	filters.hidden = false;
	filters.addEventListener('click', function (event) {
		var selected = event.target.closest('[data-lwcot-catalog-filter]');
		var edition;

		if (!selected) {
			return;
		}

		edition = selected.getAttribute('data-lwcot-catalog-filter');
		filterButtons.forEach(function (button) {
			button.setAttribute('aria-pressed', button === selected ? 'true' : 'false');
		});
		Array.prototype.forEach.call(entries, function (entry) {
			entry.hidden = 'all' !== edition && edition !== entry.getAttribute('data-lwcot-catalog-edition');
		});
	});

	dialog = catalog.querySelector('dialog');
	if (!dialog || 'function' !== typeof dialog.showModal) {
		return;
	}

	dialogImage = dialog.querySelector('img');
	dialogTitle = dialog.querySelector('h2');

	Array.prototype.forEach.call(catalog.querySelectorAll('[data-lwcot-catalog-artwork]'), function (link) {
		link.setAttribute('aria-haspopup', 'dialog');
	});

	catalog.addEventListener('click', function (event) {
		var artwork = event.target.closest('[data-lwcot-catalog-artwork]');
		var image;

		if (!artwork || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
			return;
		}

		event.preventDefault();
		image = artwork.querySelector('img');
		dialogTitle.textContent = image ? image.alt : '';
		dialogImage.src = artwork.href;
		dialog.showModal();
	});

	dialog.addEventListener('click', function (event) {
		var rect;

		if (event.target !== dialog) {
			return;
		}

		rect = dialog.getBoundingClientRect();
		if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) {
			dialog.close();
		}
	});
}());
