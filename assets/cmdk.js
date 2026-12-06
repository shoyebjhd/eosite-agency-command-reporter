(function () {
	'use strict';
	if (typeof CLEDGER_CMDK === 'undefined' || !document.body) return;
	var overlay = document.createElement('div');
	overlay.id = 'cledger-cmdk';
	overlay.setAttribute('role', 'dialog');
	overlay.setAttribute('aria-modal', 'true');
	overlay.innerHTML = '<div class="cledger-cmdk-box"><input type="text" id="cledger-cmdk-input" autocomplete="off"><div id="cledger-cmdk-list"></div></div>';
	document.body.appendChild(overlay);

	var input = document.getElementById('cledger-cmdk-input');
	var list = document.getElementById('cledger-cmdk-list');
	input.placeholder = CLEDGER_CMDK.placeholder || 'Search wp-admin...';
	var cmds = CLEDGER_CMDK.cmds || [];
	var idx = 0;

	function render(q) {
		var term = (q || '').toLowerCase().trim();
		list.innerHTML = '';
		var filtered = cmds.filter(function (c) {
			return !term || (c.label + ' ' + c.cat).toLowerCase().indexOf(term) !== -1;
		});
		idx = 0;
		filtered.forEach(function (c, i) {
			var a = document.createElement('a');
			a.href = c.url;
			a.className = 'cledger-cmdk-item' + (i === 0 ? ' is-selected' : '');
			a.innerHTML = '<span>' + String(c.label) + '</span><span class="cledger-cmdk-cat">' + String(c.cat) + '</span>';
			list.appendChild(a);
		});
	}

	window.cledgerOpenCmdk = function () {
		overlay.classList.add('is-open');
		input.value = '';
		render('');
		setTimeout(function () { input.focus(); }, 20);
	};

	document.addEventListener('keydown', function (e) {
		if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
			e.preventDefault();
			window.cledgerOpenCmdk();
		} else if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
			overlay.classList.remove('is-open');
		}
	});

	input.addEventListener('keydown', function (e) {
		var items = list.querySelectorAll('.cledger-cmdk-item');
		if (!items.length) return;
		if (e.key === 'ArrowDown') {
			e.preventDefault();
			idx = (idx + 1) % items.length;
		} else if (e.key === 'ArrowUp') {
			e.preventDefault();
			idx = (idx - 1 + items.length) % items.length;
		} else if (e.key === 'Enter' && items[idx]) {
			e.preventDefault();
			window.location.href = items[idx].href;
			return;
		} else {
			return;
		}
		items.forEach(function (el, i) { el.classList.toggle('is-selected', i === idx); });
	});

	overlay.addEventListener('click', function (e) { if (e.target === overlay) overlay.classList.remove('is-open'); });
	input.addEventListener('input', function () { render(input.value); });
})();
