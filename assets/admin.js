(function () {
	'use strict';
	var root = document.querySelector('.cl-studio');
	if (!root) return;

	var toast = document.getElementById('cl-toast');
	function showToast(msg) {
		if (!toast) return;
		toast.textContent = msg;
		toast.classList.add('is-visible');
		setTimeout(function () { toast.classList.remove('is-visible'); }, 3200);
	}
	if (toast && toast.classList.contains('is-visible') && toast.textContent.trim()) {
		setTimeout(function () { toast.classList.remove('is-visible'); }, 3400);
	}

	root.querySelectorAll('.cl-tab').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var target = btn.getAttribute('data-tab');
			root.querySelectorAll('.cl-tab').forEach(function (t) { t.classList.toggle('is-active', t === btn); });
			root.querySelectorAll('.cl-tab-pane').forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-pane') === target); });
		});
	});

	var cmdBtn = document.getElementById('cl-open-cmdk');
	if (cmdBtn) cmdBtn.addEventListener('click', function () { if (window.cledgerOpenCmdk) window.cledgerOpenCmdk(); });

	var printBtn = document.getElementById('cl-print-btn');
	if (printBtn) printBtn.addEventListener('click', function () { window.print(); });

	root.querySelectorAll('.cl-copy-rules').forEach(function (b) {
		b.addEventListener('click', function () {
			if (!navigator.clipboard) return;
			navigator.clipboard.writeText(b.getAttribute('data-rules') || '').then(function () {
				showToast(typeof CLEDGER_DATA !== 'undefined' ? CLEDGER_DATA.copied : 'Copied!');
			});
		});
	});
})();
