(function () {
	'use strict';

	const cfg = window.fcTheme || { ajaxUrl: '', i18n: {} };
	const i18n = cfg.i18n || {};

	function statusIconSvg(type, cls) {
		const path = type === 'error'
			? '<circle cx="12" cy="12" r="9"/><path d="M12 7.5V13M12 16.4v.2"/>'
			: '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5.5-6"/>';
		return '<svg class="fc-icon ' + cls + '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + path + '</svg>';
	}

	function showToast(message, type) {
		const region = document.querySelector('[data-toast-region]');
		if (!region) return;

		const kind = type === 'error' ? 'error' : 'success';
		const toast = document.createElement('div');
		toast.className = 'fc-toast fc-toast--' + kind;
		toast.setAttribute('role', kind === 'error' ? 'alert' : 'status');
		toast.insertAdjacentHTML('afterbegin', statusIconSvg(kind, 'fc-toast__icon'));

		const text = document.createElement('span');
		text.textContent = message;

		const dismiss = function () {
			toast.classList.remove('is-shown');
			window.setTimeout(function () {
				toast.remove();
			}, 220);
		};

		const close = document.createElement('button');
		close.type = 'button';
		close.className = 'fc-toast__close';
		close.setAttribute('aria-label', i18n.close || 'Tutup');
		close.textContent = '\u00d7';
		close.addEventListener('click', dismiss);

		toast.append(text, close);
		region.appendChild(toast);

		window.requestAnimationFrame(function () {
			toast.classList.add('is-shown');
		});

		window.setTimeout(dismiss, 6000);
	}

	function setStatusAlert(statusEl, message, type) {
		if (!statusEl) return;
		statusEl.replaceChildren();
		if (!message) return;

		const kind = type === 'error' ? 'error' : 'success';
		const box = document.createElement('div');
		box.className = 'fc-alert fc-alert--' + kind;
		box.setAttribute('role', kind === 'error' ? 'alert' : 'status');
		box.insertAdjacentHTML('afterbegin', statusIconSvg(kind, 'fc-alert__icon'));

		const p = document.createElement('p');
		p.textContent = message;
		box.appendChild(p);
		statusEl.appendChild(box);
		statusEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
	}

	/* Sticky header: transparent at top on all pages, solid white on scroll */
	const header = document.querySelector('[data-header]');
	if (header) {
		let lastScrolled = null;
		const onScroll = function () {
			const scrolled = window.scrollY > 24;
			if (scrolled !== lastScrolled) {
				lastScrolled = scrolled;
				header.classList.toggle('is-scrolled', scrolled);
			}
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	/* Accessible dropdown toggles for parent nav items (click + keyboard) */
	document.querySelectorAll('[data-desktop-nav] .menu-item-has-children, .fc-drawer__nav .menu-item-has-children').forEach(function (item) {
		const dropdownBtn = item.querySelector(':scope > [data-nav-dropdown-btn]');
		if (dropdownBtn) {
			dropdownBtn.addEventListener('click', function () {
				const open = item.classList.toggle('is-open');
				dropdownBtn.setAttribute('aria-expanded', String(open));
			});
			item.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && item.classList.contains('is-open')) {
					item.classList.remove('is-open');
					dropdownBtn.setAttribute('aria-expanded', 'false');
					dropdownBtn.focus();
				}
			});
			return;
		}

		const link = item.querySelector(':scope > a');
		const sub = item.querySelector(':scope > .sub-menu');
		if (!link || !sub || !item.closest('[data-desktop-nav]')) return;

		const toggle = document.createElement('button');
		toggle.type = 'button';
		toggle.className = 'fc-sub-toggle';
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-label', 'Buka submenu ' + link.textContent.trim());
		toggle.innerHTML = '<svg class="fc-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>';

		link.insertAdjacentElement('afterend', toggle);

		toggle.addEventListener('click', function () {
			const open = item.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', String(open));
		});

		item.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && item.classList.contains('is-open')) {
				item.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.focus();
			}
		});
	});

	document.addEventListener('click', function (e) {
		document.querySelectorAll('[data-desktop-nav] .menu-item-has-children.is-open').forEach(function (item) {
			if (!item.contains(e.target)) {
				item.classList.remove('is-open');
				const btn = item.querySelector('[data-nav-dropdown-btn], .fc-sub-toggle');
				if (btn) btn.setAttribute('aria-expanded', 'false');
			}
		});
	});

	/* Mobile drawer & Search dialog */
	function setupDialog(openSel, closeSel, dialogId, focusSel) {
		const dialog = document.getElementById(dialogId);
		const triggers = document.querySelectorAll(openSel);
		if (!dialog || !triggers.length) return;

		let lastTrigger = null;

		function open(trigger) {
			lastTrigger = trigger;
			dialog.hidden = false;
			document.body.classList.add('is-locked');
			triggers.forEach(function (t) {
				if (t.hasAttribute('aria-expanded')) t.setAttribute('aria-expanded', 'true');
			});
			const target = dialog.querySelector(focusSel);
			if (target) target.focus();
		}

		function close() {
			if (dialog.hidden) return;
			dialog.hidden = true;
			document.body.classList.remove('is-locked');
			triggers.forEach(function (t) {
				if (t.hasAttribute('aria-expanded')) t.setAttribute('aria-expanded', 'false');
			});
			if (lastTrigger) lastTrigger.focus();
		}

		triggers.forEach(function (t) {
			t.addEventListener('click', function () {
				open(t);
			});
		});

		dialog.querySelectorAll(closeSel).forEach(function (btn) {
			btn.addEventListener('click', close);
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !dialog.hidden) close();
		});
	}

	setupDialog('[data-menu-open]', '[data-menu-close]', 'fc-mobile-drawer', '[data-menu-close]');
	setupDialog('[data-search-open]', '[data-search-close]', 'fc-search-dialog', '#fc-modal-search-input');

	/* Custom dropdown matching the Pelatihan submenu look (used by filters & form selects) */
	function closeAllDropdowns(except) {
		document.querySelectorAll('.fc-dropdown.is-open').forEach(function (dd) {
			if (dd === except) return;
			dd.classList.remove('is-open');
			const btn = dd.querySelector('.fc-dropdown__trigger');
			if (btn) btn.setAttribute('aria-expanded', 'false');
		});
	}

	function enhanceDropdown(select, isFilter) {
		const wrap = select.closest('.fc-select-wrap');
		if (!wrap || wrap.classList.contains('fc-dropdown')) return;

		wrap.classList.add('fc-dropdown');
		select.classList.add('screen-reader-text');
		select.tabIndex = -1;
		const nativeChevron = wrap.querySelector('.fc-select-wrap__chevron');
		if (nativeChevron) nativeChevron.remove();

		const trigger = document.createElement('button');
		trigger.type = 'button';
		trigger.className = 'fc-dropdown__trigger';
		trigger.setAttribute('aria-haspopup', 'listbox');
		trigger.setAttribute('aria-expanded', 'false');

		const labelSpan = document.createElement('span');
		trigger.appendChild(labelSpan);
		trigger.insertAdjacentHTML(
			'beforeend',
			'<svg class="fc-icon fc-dropdown__chevron" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>'
		);

		const menu = document.createElement('ul');
		menu.className = 'fc-dropdown__menu';
		menu.setAttribute('role', 'listbox');

		function syncDropdown() {
			const selected = select.options[select.selectedIndex] || select.options[0];
			labelSpan.textContent = selected ? selected.textContent.trim() : '';
			if (isFilter) {
				trigger.classList.toggle('is-active', select.value !== '' && select.value !== 'terbaru');
			} else {
				trigger.classList.toggle('is-placeholder', select.value === '');
				if (select.getAttribute('aria-invalid') === 'true') {
					trigger.setAttribute('aria-invalid', 'true');
				} else {
					trigger.removeAttribute('aria-invalid');
				}
			}
			menu.querySelectorAll('.fc-dropdown__option').forEach(function (optBtn) {
				optBtn.setAttribute('aria-selected', String(optBtn.dataset.value === select.value));
			});
		}

		Array.from(select.options).forEach(function (opt) {
			const li = document.createElement('li');
			const btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'fc-dropdown__option';
			btn.setAttribute('role', 'option');
			btn.dataset.value = opt.value;
			btn.textContent = opt.textContent.trim();
			btn.addEventListener('click', function () {
				const changed = select.value !== opt.value;
				select.value = opt.value;
				syncDropdown();
				wrap.classList.remove('is-open');
				trigger.setAttribute('aria-expanded', 'false');
				trigger.focus();
				if (changed) {
					select.dispatchEvent(new Event('change', { bubbles: true }));
					select.dispatchEvent(new Event('input', { bubbles: true }));
				}
			});
			li.appendChild(btn);
			menu.appendChild(li);
		});

		trigger.addEventListener('click', function () {
			const willOpen = !wrap.classList.contains('is-open');
			closeAllDropdowns(wrap);
			wrap.classList.toggle('is-open', willOpen);
			trigger.setAttribute('aria-expanded', String(willOpen));
		});

		wrap.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && wrap.classList.contains('is-open')) {
				wrap.classList.remove('is-open');
				trigger.setAttribute('aria-expanded', 'false');
				trigger.focus();
			}
		});

		if (select.id) {
			const lbl = document.querySelector('label[for="' + select.id + '"]');
			if (lbl) {
				lbl.addEventListener('click', function (e) {
					e.preventDefault();
					trigger.focus();
					trigger.click();
				});
			}
		}

		wrap.append(trigger, menu);
		select._dropdownTrigger = trigger;
		select._syncDropdown = syncDropdown;
		syncDropdown();
	}

	document.addEventListener('click', function (e) {
		if (!e.target.closest('.fc-dropdown')) {
			closeAllDropdowns(null);
		}
	});

	/* Listing filter & pagination via fetch with loading + error fallback */
	const listingForm = document.querySelector('[data-listing-form]');
	const resultsEl = document.querySelector('[data-listing-results]');

	if (listingForm && resultsEl) {
		let controller = null;

		async function loadListing(url, pushHistory) {
			if (controller) controller.abort();
			controller = new AbortController();
			resultsEl.classList.add('is-loading');

			try {
				const res = await fetch(url, { signal: controller.signal, credentials: 'same-origin' });
				if (!res.ok) throw new Error('HTTP ' + res.status);

				const html = await res.text();
				const doc = new DOMParser().parseFromString(html, 'text/html');
				const nextResults = doc.querySelector('[data-listing-results]');
				const nextForm = doc.querySelector('[data-listing-form]');

				if (!nextResults) throw new Error('Missing results container');

				resultsEl.innerHTML = nextResults.innerHTML;
				if (nextForm) {
					const currentReset = listingForm.querySelector('[data-filter-reset]');
					const nextReset = nextForm.querySelector('[data-filter-reset]');
					const selectRow = listingForm.querySelector('.fc-filter-form__selects');
					if (currentReset && !nextReset) currentReset.remove();
					if (!currentReset && nextReset && selectRow) selectRow.appendChild(nextReset);
				}

				if (pushHistory && window.history && window.history.pushState) {
					window.history.pushState({ fcUrl: url }, '', url);
				}
			} catch (err) {
				if (err.name === 'AbortError') return;
				const wrap = document.createElement('div');
				wrap.className = 'fc-container';
				wrap.style.paddingBlock = '32px';

				const box = document.createElement('div');
				box.className = 'fc-empty-state';

				const title = document.createElement('p');
				title.className = 'fc-empty-state__title';
				title.textContent = i18n.loadError || 'Daftar pelatihan gagal dimuat.';

				const retry = document.createElement('a');
				retry.className = 'fc-btn fc-btn--outline';
				retry.href = url;
				retry.textContent = i18n.retry || 'Muat ulang halaman';

				box.append(title, retry);
				wrap.appendChild(box);
				resultsEl.replaceChildren(wrap);
			} finally {
				resultsEl.classList.remove('is-loading');
			}
		}

		function buildFormUrl() {
			const url = new URL(listingForm.action, window.location.origin);
			const fd = new FormData(listingForm);
			fd.forEach(function (val, key) {
				const trimmed = String(val).trim();
				if (trimmed && !(key === 'urut' && trimmed === 'terbaru')) {
					url.searchParams.set(key, trimmed);
				}
			});
			return url.toString();
		}

		listingForm.addEventListener('submit', function (e) {
			e.preventDefault();
			loadListing(buildFormUrl(), true);
		});

		listingForm.querySelectorAll('[data-auto-submit]').forEach(function (select) {
			enhanceDropdown(select, true);
			select.addEventListener('change', function () {
				select.classList.toggle('is-active', select.value !== '' && select.value !== 'terbaru');
				if (select._syncDropdown) select._syncDropdown();
				loadListing(buildFormUrl(), true);
			});
		});

		document.addEventListener('click', function (e) {
			const pageLink = e.target.closest('[data-page-link]');
			if (pageLink && resultsEl.contains(pageLink)) {
				e.preventDefault();
				const href = pageLink.getAttribute('href');
				loadListing(href, true).then(function () {
					const hash = href.split('#')[1];
					const section = hash ? document.getElementById(hash) : resultsEl;
					if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
				});
				return;
			}

			const resetLink = e.target.closest('[data-filter-reset]');
			if (resetLink) {
				e.preventDefault();
				listingForm.reset();
				listingForm.querySelectorAll('.fc-select').forEach(function (s) {
					s.value = s.name === 'urut' ? 'terbaru' : '';
					s.classList.remove('is-active');
					if (s._syncDropdown) s._syncDropdown();
				});
				const input = listingForm.querySelector('input[name="cari"]');
				if (input) input.value = '';
				loadListing(resetLink.getAttribute('href'), true);
			}
		});

		window.addEventListener('popstate', function () {
			loadListing(window.location.href, false);
		});
	}

	/* Detail page: smooth scroll + focus CTA, accordions, tab scrollspy */
	document.querySelectorAll('[data-scroll-focus]').forEach(function (link) {
		link.addEventListener('click', function (e) {
			const href = link.getAttribute('href');
			const target = href ? document.querySelector(href) : null;
			if (!target) return;
			e.preventDefault();
			target.scrollIntoView({ behavior: 'smooth', block: 'start' });
			const field = document.querySelector(link.getAttribute('data-scroll-focus'));
			if (field) {
				window.setTimeout(function () {
					field.focus({ preventScroll: true });
				}, 350);
			}
		});
	});

	document.querySelectorAll('[data-accordion-trigger]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			const expanded = btn.getAttribute('aria-expanded') === 'true';
			const panel = document.getElementById(btn.getAttribute('aria-controls'));
			btn.setAttribute('aria-expanded', String(!expanded));
			if (panel) panel.hidden = expanded;
		});
	});

	const tabNav = document.querySelector('[data-detail-tabs]');
	if (tabNav && 'IntersectionObserver' in window) {
		const links = Array.from(tabNav.querySelectorAll('[data-tab-link]'));
		const sections = Array.from(document.querySelectorAll('[data-tab-section]'));
		const setActive = function (id) {
			links.forEach(function (a) {
				a.classList.toggle('is-active', a.getAttribute('data-tab-link') === id);
			});
		};

		const observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						setActive(entry.target.getAttribute('data-tab-section'));
					}
				});
			},
			{ rootMargin: '-140px 0px -60% 0px', threshold: 0 }
		);

		sections.forEach(function (sec) {
			observer.observe(sec);
		});
	}

	/* Form validation & AJAX submission (detail sidebar + 3-step wizard) */
	document.querySelectorAll('.fc-form select.fc-input--select').forEach(function (select) {
		enhanceDropdown(select, false);
	});

	function setFieldError(form, name, msg) {
		const field = form.querySelector('[name="' + name + '"]');
		const err = form.querySelector('[data-error-for="' + name + '"]');
		if (field) {
			if (msg) field.setAttribute('aria-invalid', 'true');
			else field.removeAttribute('aria-invalid');
			if (field._syncDropdown) field._syncDropdown();
		}
		if (err) err.textContent = msg || '';
	}

	function validateField(field) {
		const val = String(field.value || '').trim();
		if (field.hasAttribute('required') && !val) {
			return i18n.required || 'Kolom ini wajib diisi.';
		}
		if (!val) return '';

		if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
			return i18n.email || 'Format email belum benar.';
		}
		if (field.type === 'tel') {
			const clean = val.replace(/[\s\-().]/g, '');
			if (!/^\+?\d{9,15}$/.test(clean)) {
				return i18n.phone || 'Nomor WhatsApp hanya berisi angka, 9 sampai 15 digit.';
			}
		}
		if (field.type === 'number') {
			const n = Number(val);
			if (!Number.isInteger(n) || n < 1) {
				return i18n.number || 'Isi dengan angka minimal 1.';
			}
		}
		return '';
	}

	function validateScope(form, scope) {
		let firstBad = null;
		scope.querySelectorAll('input, select, textarea').forEach(function (field) {
			if (!field.name || field.type === 'hidden' || field.name === 'fc_website') return;
			const msg = validateField(field);
			setFieldError(form, field.name, msg);
			if (msg && !firstBad) firstBad = field;
		});
		if (firstBad) (firstBad._dropdownTrigger || firstBad).focus();
		return !firstBad;
	}

	/* Multi-step wizard navigation */
	const wizard = document.querySelector('[data-wizard]');
	if (wizard) {
		const steps = Array.from(wizard.querySelectorAll('[data-step]'));
		const bars = Array.from(document.querySelectorAll('[data-step-bar]'));
		const progress = document.querySelector('[data-stepper-progress]');
		const countEl = document.querySelector('[data-step-count]');
		const labelEl = document.querySelector('[data-step-label]');
		let current = 0;

		function goTo(index) {
			current = Math.max(0, Math.min(index, steps.length - 1));
			steps.forEach(function (step, idx) {
				step.classList.toggle('is-active', idx === current);
			});
			bars.forEach(function (bar, idx) {
				bar.classList.toggle('is-done', idx < current);
				bar.classList.toggle('is-active', idx === current);
			});
			if (progress) progress.setAttribute('aria-valuenow', String(current + 1));
			if (countEl) {
				const tpl = i18n.stepOf || 'Langkah %1$s dari %2$s';
				countEl.textContent = tpl.replace('%1$s', String(current + 1)).replace('%2$s', String(steps.length));
			}
			if (labelEl) {
				labelEl.textContent = steps[current].getAttribute('data-step-name') || '';
			}
		}

		wizard.querySelectorAll('[data-wizard-next]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (validateScope(wizard, steps[current])) {
					goTo(current + 1);
					const firstInput = steps[current].querySelector('input, select, textarea');
					if (firstInput) firstInput.focus();
				}
			});
		});

		wizard.querySelectorAll('[data-wizard-prev]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				goTo(current - 1);
			});
		});

		wizard._goToStep = goTo;
		goTo(0);
	}

	/* Scroll-reveal transition for page sections */
	const revealTargets = document.querySelectorAll('.fc-home-section, .fc-training-section, .fc-detail-section, .fc-related, .fc-cta-band, .fc-register-card');
	if (revealTargets.length && 'IntersectionObserver' in window) {
		const revealObserver = new IntersectionObserver(
			function (entries, obs) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						obs.unobserve(entry.target);
					}
				});
			},
			{ rootMargin: '0px 0px -40px 0px', threshold: 0.05 }
		);
		revealTargets.forEach(function (el) {
			el.setAttribute('data-reveal', '');
			revealObserver.observe(el);
		});
	}

	/* Shared AJAX submit for both forms */
	document.querySelectorAll('[data-ajax-form]').forEach(function (form) {
		form.querySelectorAll('input, select, textarea').forEach(function (field) {
			if (!field.name || field.type === 'hidden' || field.name === 'fc_website') return;

			field.addEventListener('blur', function () {
				if (field.hasAttribute('required') || String(field.value || '').trim() !== '') {
					setFieldError(form, field.name, validateField(field));
				}
			});

			field.addEventListener('input', function () {
				if (field.getAttribute('aria-invalid') === 'true') {
					setFieldError(form, field.name, validateField(field));
				}
			});
		});

		form.addEventListener('submit', async function (e) {
			if (!cfg.ajaxUrl) return;
			e.preventDefault();

			const statusEl = form.querySelector('[data-form-status]');
			const submitBtn = form.querySelector('[data-submit-btn]');
			setStatusAlert(statusEl, '', 'success');

			if (!validateScope(form, form)) {
				const errMsg = i18n.validationSummary || 'Periksa kembali kolom yang ditandai merah sebelum mengirim.';
				setStatusAlert(statusEl, errMsg, 'error');
				showToast(errMsg, 'error');
				// If a wizard field in an earlier step failed, jump to that step.
				if (form._goToStep) {
					const bad = form.querySelector('[aria-invalid="true"]');
					const stepEl = bad ? bad.closest('[data-step]') : null;
					if (stepEl) form._goToStep(Number(stepEl.getAttribute('data-step')) - 1);
				}
				return;
			}

			const origLabel = submitBtn ? submitBtn.textContent : '';
			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.textContent = i18n.sending || 'Mengirim...';
			}

			try {
				const res = await fetch(cfg.ajaxUrl, {
					method: 'POST',
					body: new FormData(form),
					credentials: 'same-origin',
				});
				const payload = await res.json();

				if (payload.success) {
					setStatusAlert(statusEl, payload.message, 'success');
					showToast(payload.message, 'success');
					form.reset();
					form.querySelectorAll('[aria-invalid="true"]').forEach(function (el) {
						el.removeAttribute('aria-invalid');
					});
					form.querySelectorAll('select').forEach(function (s) {
						if (s._syncDropdown) s._syncDropdown();
					});
					form.querySelectorAll('[data-error-for]').forEach(function (el) {
						el.textContent = '';
					});
					if (form._goToStep) form._goToStep(0);
				} else {
					const errors = payload.errors || {};
					let firstBad = null;
					Object.keys(errors).forEach(function (key) {
						setFieldError(form, key, errors[key]);
						if (!firstBad) firstBad = form.querySelector('[name="' + key + '"]');
					});
					if (firstBad) {
						if (form._goToStep) {
							const stepEl = firstBad.closest('[data-step]');
							if (stepEl) form._goToStep(Number(stepEl.getAttribute('data-step')) - 1);
						}
						(firstBad._dropdownTrigger || firstBad).focus();
					}
					setStatusAlert(statusEl, payload.message, 'error');
					showToast(payload.message, 'error');
				}
			} catch (err) {
				const msg = i18n.networkError || 'Koneksi terputus. Silakan coba lagi.';
				setStatusAlert(statusEl, msg, 'error');
				showToast(msg, 'error');
			} finally {
				if (submitBtn) {
					submitBtn.disabled = false;
					submitBtn.textContent = origLabel;
				}
			}
		});
	});
})();
