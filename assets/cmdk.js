(function () {
	'use strict';
	if (typeof window.eositeCledCmdk === 'undefined') {
		return;
	}
	var data = window.eositeCledCmdk;
	var overlay = null;
	var input = null;
	var list = null;
	var filtered = [];
	var activeIdx = 0;

	function ensureModal() {
		if (overlay) {
			return;
		}
		overlay = document.createElement('div');
		overlay.className = 'eosite-cled-cmdk-overlay';
		overlay.hidden = true;

		var box = document.createElement('div');
		box.className = 'eosite-cled-cmdk-box';

		input = document.createElement('input');
		input.type = 'search';
		input.className = 'eosite-cled-cmdk-input';
		input.placeholder = data.placeholder || 'Jump to admin screen...';

		list = document.createElement('ul');
		list.className = 'eosite-cled-cmdk-list';

		box.appendChild(input);
		box.appendChild(list);
		overlay.appendChild(box);
		document.body.appendChild(overlay);

		overlay.addEventListener('click', function (ev) {
			if (ev.target === overlay) {
				closeModal();
			}
		});
		input.addEventListener('input', function () {
			activeIdx = 0;
			renderList(input.value);
		});
		input.addEventListener('keydown', function (ev) {
			if (ev.key === 'Escape') {
				closeModal();
			} else if (ev.key === 'ArrowDown') {
				ev.preventDefault();
				activeIdx = Math.min(filtered.length - 1, activeIdx + 1);
				renderList(input.value);
			} else if (ev.key === 'ArrowUp') {
				ev.preventDefault();
				activeIdx = Math.max(0, activeIdx - 1);
				renderList(input.value);
			} else if (ev.key === 'Enter' && filtered[activeIdx]) {
				ev.preventDefault();
				window.location.href = filtered[activeIdx].url;
			}
		});
	}

	function renderList(query) {
		if (!list) {
			return;
		}
		var q = String(query || '').trim().toLowerCase();
		filtered = (data.cmds || []).filter(function (c) {
			return !q || (c.label + ' ' + c.cat).toLowerCase().indexOf(q) !== -1;
		});
		while (list.firstChild) {
			list.removeChild(list.firstChild);
		}
		filtered.forEach(function (cmd, idx) {
			var li = document.createElement('li');
			li.className = 'eosite-cled-cmdk-item' + (idx === activeIdx ? ' is-active' : '');
			var lbl = document.createElement('span');
			lbl.textContent = cmd.label;
			var cat = document.createElement('span');
			cat.className = 'eosite-cled-cmdk-cat';
			cat.textContent = cmd.cat;
			li.appendChild(lbl);
			li.appendChild(cat);
			li.addEventListener('click', function () {
				window.location.href = cmd.url;
			});
			list.appendChild(li);
		});
	}

	function openModal() {
		ensureModal();
		overlay.hidden = false;
		input.value = '';
		activeIdx = 0;
		renderList('');
		input.focus();
	}

	function closeModal() {
		if (overlay) {
			overlay.hidden = true;
		}
	}

	document.addEventListener('keydown', function (ev) {
		var key = (ev.key || '').toLowerCase();
		if ((ev.metaKey || ev.ctrlKey) && !ev.altKey && key === 'k') {
			var isOpen = Boolean(overlay && !overlay.hidden);
			var target = ev.target;
			var inBlockEditor = Boolean(document.body && document.body.classList && document.body.classList.contains('block-editor-page'));
			var inEditable = inBlockEditor || Boolean(
				target &&
				target.closest &&
				target.closest('[contenteditable="true"], [contenteditable=""], input, textarea, select')
			);
			// Yield Cmd/Ctrl+K inside Gutenberg or editable controls to native shortcuts unless Shift is held.
			if (!isOpen && inEditable && !ev.shiftKey) {
				return;
			}
			ev.preventDefault();
			if (isOpen) {
				closeModal();
			} else {
				openModal();
			}
		}
	});

	window.addEventListener('eosite-cled-open-spotlight', openModal);
})();
