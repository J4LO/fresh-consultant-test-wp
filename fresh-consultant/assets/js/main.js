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

	// Helper toast notification global (dipakai form 3 langkah & form sidebar detail).
	window.fcShowToast = function (type, message) {
		let container = document.getElementById('fc-toast-container');
		if (!container) {
			container = document.createElement('div');
			container.id = 'fc-toast-container';
			container.className = 'fc-toast-container';
			document.body.appendChild(container);
		}

		const toast = document.createElement('div');
		toast.className = 'fc-toast ' + (type === 'success' ? 'fc-toast--success' : 'fc-toast--error');
		toast.setAttribute('role', 'status');
		toast.textContent = message;
		container.appendChild(toast);

		window.setTimeout(function () {
			toast.classList.add('is-leaving');
			window.setTimeout(function () {
				toast.remove();
			}, 300);
		}, 4500);
	};

	// Handler form pendaftaran cepat di sidebar Detail Pelatihan.
	const quickForms = document.querySelectorAll('.fc-quick-form[data-fc-form="detail"]');
	quickForms.forEach(function (quickForm) {
		const feedback = quickForm.querySelector('.fc-form-feedback');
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
			if (feedback) {
				feedback.hidden = true;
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
						if (feedback) {
							feedback.hidden = false;
							feedback.className = 'fc-form-feedback is-success';
							feedback.textContent = result.data.message;
						}
						window.fcShowToast('success', result.data.message);
						quickForm.reset();
					} else {
						const msg = result && result.data && result.data.message ? result.data.message : 'Gagal mengirim pendaftaran.';
						if (feedback) {
							feedback.hidden = false;
							feedback.className = 'fc-form-feedback is-error';
							feedback.textContent = msg;
						}
						window.fcShowToast('error', msg);
					}
				})
				.catch(function () {
					const msg = 'Gagal terhubung ke server. Silakan coba lagi.';
					if (feedback) {
						feedback.hidden = false;
						feedback.className = 'fc-form-feedback is-error';
						feedback.textContent = msg;
					}
					window.fcShowToast('error', msg);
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
