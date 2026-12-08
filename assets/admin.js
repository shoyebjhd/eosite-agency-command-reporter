(function () {
	'use strict';
	if (typeof window.eositeCledData === 'undefined') {
		return;
	}
	var cfg = window.eositeCledData;
	var toastEl = document.getElementById('eosite-cled-toast');

	function showToast(msg) {
		if (!toastEl) {
			return;
		}
		toastEl.textContent = msg;
		toastEl.classList.add('is-visible');
		window.clearTimeout(toastEl._t);
		toastEl._t = window.setTimeout(function () {
			toastEl.classList.remove('is-visible');
		}, 2800);
	}

	function api(endpoint, payload) {
		return window.fetch(cfg.restUrl + endpoint, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': cfg.nonce
			},
			body: JSON.stringify(payload || {})
		}).then(function (r) {
			if (!r.ok) {
				throw new Error('HTTP ' + r.status);
			}
			return r.json();
		});
	}

	document.querySelectorAll('.eosite-cled-tab').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var tab = btn.getAttribute('data-tab');
			document.querySelectorAll('.eosite-cled-tab').forEach(function (b) {
				b.classList.toggle('is-active', b === btn);
				b.setAttribute('aria-selected', b === btn ? 'true' : 'false');
			});
			document.querySelectorAll('.eosite-cled-tab-pane').forEach(function (p) {
				p.classList.toggle('is-active', p.getAttribute('data-pane') === tab);
			});
		});
	});

	document.querySelectorAll('.eosite-cled-filter').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var status = btn.getAttribute('data-status');
			document.querySelectorAll('.eosite-cled-filter').forEach(function (b) {
				b.classList.toggle('is-active', b === btn);
			});
			document.querySelectorAll('#eosite-cled-qa-table tbody tr').forEach(function (tr) {
				var st = tr.getAttribute('data-status');
				tr.style.display = (status === 'ALL' || st === status) ? '' : 'none';
			});
		});
	});

	document.querySelectorAll('.eosite-cled-copy').forEach(function (btn) {
		btn.addEventListener('click', function () {
			if (navigator.clipboard) {
				navigator.clipboard.writeText(btn.getAttribute('data-copy') || '').then(function () {
					showToast(cfg.i18n.copied);
				});
			}
		});
	});

	var printBtn = document.getElementById('eosite-cled-print-btn');
	if (printBtn) {
		printBtn.addEventListener('click', function () {
			window.print();
		});
	}

	var openCmdkBtn = document.getElementById('eosite-cled-open-cmdk');
	if (openCmdkBtn) {
		openCmdkBtn.addEventListener('click', function () {
			window.dispatchEvent(new CustomEvent('eosite-cled-open-spotlight'));
		});
	}

	var saveBrandBtn = document.getElementById('eosite-cled-save-brand');
	if (saveBrandBtn) {
		saveBrandBtn.addEventListener('click', function () {
			var g = function (id) { var e = document.getElementById(id); return e ? e.value.trim() : ''; };
			var dEn = document.getElementById('eosite-cled-digest-en');
			api('brand', {
				agency_name: g('eosite-cled-agency'),
				client_name: g('eosite-cled-client'),
				accent_color: g('eosite-cled-accent'),
				exec_note: g('eosite-cled-note'),
				digest_enabled: dEn ? !!dEn.checked : false,
				digest_email: g('eosite-cled-digest-email')
			}).then(function () {
				showToast(cfg.i18n.brandSaved);
				window.setTimeout(function () { window.location.reload(); }, 500);
			}).catch(function () {
				showToast(cfg.i18n.error);
			});
		});
	}

	var sendDigestBtn = document.getElementById('eosite-cled-send-digest');
	if (sendDigestBtn) {
		sendDigestBtn.addEventListener('click', function () {
			api('send-digest', {}).then(function (res) {
				showToast(String(res.message || ''));
			}).catch(function () {
				showToast(cfg.i18n.error);
			});
		});
	}

	var testMailBtn = document.getElementById('eosite-cled-test-mail-btn');
	if (testMailBtn) {
		testMailBtn.addEventListener('click', function () {
			var emailEl = document.getElementById('eosite-cled-digest-email');
			api('test-mail', { email: emailEl ? emailEl.value.trim() : '' }).then(function (res) {
				showToast(String(res.message || ''));
			}).catch(function () {
				showToast(cfg.i18n.error);
			});
		});
	}

	var saveManualBtn = document.getElementById('eosite-cled-save-manual');
	if (saveManualBtn) {
		saveManualBtn.addEventListener('click', function () {
			var payload = {};
			document.querySelectorAll('[data-cled-manual]').forEach(function (cb) {
				payload[cb.getAttribute('data-cled-manual')] = !!cb.checked;
			});
			api('manual-qa', payload).then(function () {
				showToast(cfg.i18n.qaSaved);
			}).catch(function () {
				showToast(cfg.i18n.error);
			});
		});
	}

	var domBtn = document.getElementById('eosite-cled-dom-probe-btn');
	if (domBtn) {
		domBtn.addEventListener('click', function () {
			showToast(cfg.i18n.probing);
			api('dom-probe', {}).then(function (res) {
				var pre = document.getElementById('eosite-cled-dom-output');
				if (pre) {
					pre.hidden = false;
					pre.textContent = JSON.stringify(res, null, 2);
				}
			}).catch(function () {
				showToast(cfg.i18n.error);
			});
		});
	}

	var clear404Btn = document.getElementById('eosite-cled-clear-404');
	if (clear404Btn) {
		clear404Btn.addEventListener('click', function () {
			api('clear-404', {}).then(function () {
				showToast(cfg.i18n.cleared404);
				window.setTimeout(function () { window.location.reload(); }, 500);
			}).catch(function () {
				showToast(cfg.i18n.error);
			});
		});
	}

	var brokenBtn = document.getElementById('eosite-cled-broken-links-btn');
	if (brokenBtn) {
		brokenBtn.addEventListener('click', function () {
			showToast(cfg.i18n.probing);
			api('broken-links', {}).then(function (res) {
				var pre = document.getElementById('eosite-cled-dom-output');
				if (pre) {
					pre.hidden = false;
					pre.textContent = JSON.stringify(res, null, 2);
				}
			}).catch(function () { showToast(cfg.i18n.error); });
		});
	}

	var expBpBtn = document.getElementById('eosite-cled-export-bp');
	if (expBpBtn) {
		expBpBtn.addEventListener('click', function () {
			window.fetch(cfg.restUrl + 'blueprint', {
				method: 'GET',
				headers: { 'X-WP-Nonce': cfg.nonce }
			}).then(function (r) { return r.json(); }).then(function (res) {
				var box = document.getElementById('eosite-cled-imp-box');
				var ta = document.getElementById('eosite-cled-bp-textarea');
				if (box) { box.hidden = false; }
				if (ta) { ta.value = JSON.stringify(res, null, 2); }
				if (navigator.clipboard) {
					navigator.clipboard.writeText(JSON.stringify(res, null, 2)).catch(function () {});
				}
				showToast(cfg.i18n.copied);
			}).catch(function () { showToast(cfg.i18n.error); });
		});
	}

	var togImpBtn = document.getElementById('eosite-cled-toggle-imp');
	if (togImpBtn) {
		togImpBtn.addEventListener('click', function () {
			var box = document.getElementById('eosite-cled-imp-box');
			if (box) { box.hidden = !box.hidden; }
		});
	}

	var impBpBtn = document.getElementById('eosite-cled-import-bp');
	if (impBpBtn) {
		impBpBtn.addEventListener('click', function () {
			var ta = document.getElementById('eosite-cled-bp-textarea');
			if (!ta || !ta.value.trim()) { return; }
			api('blueprint', { payload: ta.value.trim() }).then(function (res) {
				showToast(String((res && res.message) || cfg.i18n.brandSaved));
				window.setTimeout(function () { window.location.reload(); }, 550);
			}).catch(function () { showToast(cfg.i18n.error); });
		});
	}

	var pingBtn = document.getElementById('eosite-cled-ping-uptime');
	if (pingBtn) {
		pingBtn.addEventListener('click', function () {
			api('uptime-ping', {}).then(function (res) {
				var p = (res && res.ping) || {};
				showToast('HTTP ' + String(p.code || 0) + ' in ' + String(p.ms || 0) + 'ms');
				window.setTimeout(function () { window.location.reload(); }, 600);
			}).catch(function () { showToast(cfg.i18n.error); });
		});
	}

	var psiBtn = document.getElementById('eosite-cled-fetch-psi');
	if (psiBtn) {
		psiBtn.addEventListener('click', function () {
			showToast(cfg.i18n.probing);
			api('psi-snapshot', { strategy: 'mobile' }).then(function (res) {
				if (res && res.ok) {
					showToast('PSI Perf ' + String(res.performance) + ' / SEO ' + String(res.seo));
					window.setTimeout(function () { window.location.reload(); }, 600);
				} else {
					showToast(String((res && res.message) || cfg.i18n.error));
				}
			}).catch(function () { showToast(cfg.i18n.error); });
		});
	}

	var snapBtn = document.getElementById('eosite-cled-save-snapshot');
	if (snapBtn) {
		snapBtn.addEventListener('click', function () {
			api('snapshots', {}).then(function (res) {
				showToast('Archived snapshot: ' + String((res && res.snapshot && res.snapshot.month) || 'saved'));
				window.setTimeout(function () { window.location.reload(); }, 600);
			}).catch(function () { showToast(cfg.i18n.error); });
		});
	}
})();
