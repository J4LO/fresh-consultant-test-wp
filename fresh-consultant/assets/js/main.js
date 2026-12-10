/**
 * Script utama tema Fresh Consultant:
 * - Toggle navigasi mobile
 * - Toggle pencarian header
 * - Interaksi dropdown menu keyboard/touch
 */

document.addEventListener('DOMContentLoaded', function () {
	const mobileToggle = document.querySelector('.fc-mobile-toggle');
	const mobileDrawer = document.getElementById('fc-mobile-drawer');
	const searchToggle = document.querySelector('.fc-search-toggle');
	const searchBar = document.getElementById('fc-header-search');
	const searchInput = document.getElementById('fc-header-search-input');

	function closeSearchBar() {
		if (searchToggle && searchBar) {
			searchToggle.setAttribute('aria-expanded', 'false');
			searchBar.hidden = true;
		}
	}

	function closeMobileDrawer() {
		if (mobileToggle && mobileDrawer) {
			mobileToggle.setAttribute('aria-expanded', 'false');
			mobileDrawer.hidden = true;
		}
	}

	if (mobileToggle && mobileDrawer) {
		mobileToggle.addEventListener('click', function () {
			const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
			if (!isExpanded) {
				closeSearchBar();
			}
			mobileToggle.setAttribute('aria-expanded', String(!isExpanded));
			mobileDrawer.hidden = isExpanded;
		});
	}

	if (searchToggle && searchBar) {
		searchToggle.addEventListener('click', function () {
			const isExpanded = searchToggle.getAttribute('aria-expanded') === 'true';
			if (!isExpanded) {
				closeMobileDrawer();
			}
			searchToggle.setAttribute('aria-expanded', String(!isExpanded));
			searchBar.hidden = isExpanded;
			if (!isExpanded && searchInput) {
				searchInput.focus();
			}
		});
	}

	document.addEventListener('keydown', function (event) {
		if (event.key !== 'Escape') {
			return;
		}
		if (mobileDrawer && !mobileDrawer.hidden) {
			closeMobileDrawer();
		}
		if (searchBar && !searchBar.hidden) {
			closeSearchBar();
		}
	});

	const dropdownParents = document.querySelectorAll('.fc-nav-list .menu-item-has-children > a, .fc-mobile-nav-list .menu-item-has-children > a');
	dropdownParents.forEach(function (trigger) {
		trigger.addEventListener('click', function (event) {
			if (window.innerWidth > 900) {
				return;
			}
			const parent = trigger.parentElement;
			if (parent) {
				event.preventDefault();
				parent.classList.toggle('is-open');
			}
		});
	});

	const autoSubmitSelects = document.querySelectorAll('.fc-filter-form select[data-auto-submit="true"]');
	autoSubmitSelects.forEach(function (selectEl) {
		selectEl.addEventListener('change', function () {
			if (selectEl.form) {
				selectEl.form.submit();
			}
		});
	});

	// Accordion kurikulum pada halaman Detail Pelatihan.
	const accordionHeaders = document.querySelectorAll('.fc-accordion-card__header');
	accordionHeaders.forEach(function (headerBtn) {
		headerBtn.addEventListener('click', function () {
			const card = headerBtn.closest('.fc-accordion-card');
			if (!card) {
				return;
			}
			const isOpen = card.classList.toggle('is-open');
			headerBtn.setAttribute('aria-expanded', String(isOpen));
		});
	});

	// Active state tab navigasi Detail Pelatihan + scroll spy ringan.
	const detailTabs = document.querySelectorAll('.fc-detail-tabs__link');
	detailTabs.forEach(function (tabLink) {
		tabLink.addEventListener('click', function () {
			detailTabs.forEach(function (item) {
				item.classList.remove('is-active');
			});
			tabLink.classList.add('is-active');
		});
	});

	if (detailTabs.length > 0 && 'IntersectionObserver' in window) {
		const tabSectionMap = new Map();
		detailTabs.forEach(function (tabLink) {
			const href = tabLink.getAttribute('href');
			if (href && href.startsWith('#')) {
				const target = document.querySelector(href);
				if (target) {
					tabSectionMap.set(target, tabLink);
				}
			}
		});

		if (tabSectionMap.size > 0) {
			const tabObserver = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							const activeLink = tabSectionMap.get(entry.target);
							if (activeLink) {
								detailTabs.forEach(function (item) {
									item.classList.remove('is-active');
								});
								activeLink.classList.add('is-active');
							}
						}
					});
				},
				{ rootMargin: '-20% 0px -65% 0px', threshold: 0.01 }
			);

			tabSectionMap.forEach(function (_link, section) {
				tabObserver.observe(section);
			});
		}
	}

	// Animasi reveal ringan saat elemen masuk viewport.
	const revealTargets = document.querySelectorAll('.fc-training-card, .fc-detail-section, .fc-reg-card');
	const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (revealTargets.length > 0 && !prefersReducedMotion && 'IntersectionObserver' in window) {
		revealTargets.forEach(function (el) {
			el.classList.add('fc-reveal');
		});

		const revealObserver = new IntersectionObserver(
			function (entries, observer) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.08 }
		);

		revealTargets.forEach(function (el) {
			revealObserver.observe(el);
		});
	}

	// Helper pop-up modal notifikasi global (dipakai form 3 langkah & form sidebar detail).
	window.fcShowPopup = function (type, message) {
		const isSuccess = type === 'success';
		const prevFocus = document.activeElement;

		const existing = document.getElementById('fc-popup-backdrop');
		if (existing) {
			existing.remove();
		}

		const backdrop = document.createElement('div');
		backdrop.id = 'fc-popup-backdrop';
		backdrop.className = 'fc-popup-backdrop';
		backdrop.setAttribute('role', 'presentation');

		const dialog = document.createElement('div');
		dialog.className = 'fc-popup-dialog ' + (isSuccess ? 'is-success' : 'is-error');
		dialog.setAttribute('role', 'dialog');
		dialog.setAttribute('aria-modal', 'true');
		dialog.setAttribute('aria-labelledby', 'fc-popup-title');
		dialog.setAttribute('aria-describedby', 'fc-popup-message');

		const iconWrap = document.createElement('div');
		iconWrap.className = 'fc-popup-icon';
		iconWrap.setAttribute('aria-hidden', 'true');
		iconWrap.innerHTML = isSuccess
			? '<svg width="32" height="32" viewBox="0 0 24 24" fill="none"><path d="M5 13L9.5 17.5L19 7.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>'
			: '<svg width="32" height="32" viewBox="0 0 24 24" fill="none"><path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>';

		const titleEl = document.createElement('h3');
		titleEl.id = 'fc-popup-title';
		titleEl.className = 'fc-popup-title';
		titleEl.textContent = isSuccess ? 'Pendaftaran Berhasil' : 'Pendaftaran Gagal';

		const msgEl = document.createElement('p');
		msgEl.id = 'fc-popup-message';
		msgEl.className = 'fc-popup-message';
		msgEl.textContent = message;

		const closeBtn = document.createElement('button');
		closeBtn.type = 'button';
		closeBtn.className = 'fc-btn-pill fc-btn-pill--primary fc-popup-close';
		closeBtn.textContent = isSuccess ? 'OK, Mengerti' : 'Tutup';

		function closePopup() {
			document.removeEventListener('keydown', onKeyDown);
			backdrop.remove();
			if (prevFocus && typeof prevFocus.focus === 'function') {
				prevFocus.focus();
			}
		}

		function onKeyDown(ev) {
			if (ev.key === 'Escape') {
				closePopup();
			}
		}

		closeBtn.addEventListener('click', closePopup);
		backdrop.addEventListener('click', function (ev) {
			if (ev.target === backdrop) {
				closePopup();
			}
		});
		document.addEventListener('keydown', onKeyDown);

		dialog.appendChild(iconWrap);
		dialog.appendChild(titleEl);
		dialog.appendChild(msgEl);
		dialog.appendChild(closeBtn);
		backdrop.appendChild(dialog);
		document.body.appendChild(backdrop);

		closeBtn.focus();
	};

	// Handler form pendaftaran cepat di sidebar Detail Pelatihan.
	const quickForms = document.querySelectorAll('.fc-quick-form[data-fc-form="detail"]');
	quickForms.forEach(function (quickForm) {
		const submitBtn = quickForm.querySelector('button[type="submit"]');

		function setQuickError(input, msg) {
			const group = input.closest('.fc-form-group');
			if (!group) {
				return;
			}
			const errSpan = group.querySelector('.fc-field-error');
			if (msg) {
				group.classList.add('has-error');
				if (errSpan) {
					errSpan.textContent = msg;
				}
			} else {
				group.classList.remove('has-error');
				if (errSpan) {
					errSpan.textContent = '';
				}
			}
		}

		function validateQuickInput(input) {
			const val = (input.value || '').trim();
			if (input.hasAttribute('required') && val === '') {
				setQuickError(input, 'Field ini wajib diisi.');
				return false;
			}
			if (input.type === 'email' && val !== '') {
				const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
				if (!emailRegex.test(val)) {
					setQuickError(input, 'Format email tidak valid.');
					return false;
				}
			}
			setQuickError(input, '');
			return true;
		}

		quickForm.querySelectorAll('input, textarea').forEach(function (input) {
			input.addEventListener('input', function () {
				if (input.closest('.fc-form-group.has-error')) {
					validateQuickInput(input);
				}
			});
		});

		quickForm.addEventListener('submit', function (event) {
			event.preventDefault();
			let valid = true;
			quickForm.querySelectorAll('input:not([type="hidden"]), textarea').forEach(function (input) {
				if (!validateQuickInput(input)) {
					valid = false;
				}
			});
			if (!valid || typeof window.fcAjax === 'undefined') {
				return;
			}

			const origText = submitBtn ? submitBtn.textContent : '';
			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.textContent = 'Mengirim...';
			}

			const formData = new FormData(quickForm);
			formData.append('action', 'fc_submit_pendaftaran');
			formData.append('nonce', window.fcAjax.nonce);

			fetch(window.fcAjax.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData,
			})
				.then(function (res) {
					return res.json();
				})
				.then(function (result) {
					if (result && result.success) {
						window.fcShowPopup('success', result.data.message);
						quickForm.reset();
					} else {
						const msg = result && result.data && result.data.message ? result.data.message : 'Gagal mengirim pendaftaran.';
						if (result && result.data && result.data.errors) {
							Object.keys(result.data.errors).forEach(function (fieldName) {
								const targetInput = quickForm.querySelector('[name="' + fieldName + '"]');
								if (targetInput) {
									setQuickError(targetInput, result.data.errors[fieldName]);
								}
							});
						}
						window.fcShowPopup('error', msg);
					}
				})
				.catch(function () {
					window.fcShowPopup('error', 'Gagal terhubung ke server. Silakan coba lagi.');
				})
				.finally(function () {
					if (submitBtn) {
						submitBtn.disabled = false;
						submitBtn.textContent = origText;
					}
				});
		});
	});
});
