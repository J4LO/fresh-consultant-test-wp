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

	if (mobileToggle && mobileDrawer) {
		mobileToggle.addEventListener('click', function () {
			const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
			mobileToggle.setAttribute('aria-expanded', String(!isExpanded));
			mobileDrawer.hidden = isExpanded;
		});
	}

	if (searchToggle && searchBar) {
		searchToggle.addEventListener('click', function () {
			const isExpanded = searchToggle.getAttribute('aria-expanded') === 'true';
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
		if (mobileToggle && mobileDrawer && !mobileDrawer.hidden) {
			mobileToggle.setAttribute('aria-expanded', 'false');
			mobileDrawer.hidden = true;
		}
		if (searchToggle && searchBar && !searchBar.hidden) {
			searchToggle.setAttribute('aria-expanded', 'false');
			searchBar.hidden = true;
		}
	});

	const dropdownParents = document.querySelectorAll('.fc-nav-list .menu-item-has-children > a');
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

	// Active state tab navigasi Detail Pelatihan.
	const detailTabs = document.querySelectorAll('.fc-detail-tabs__link');
	detailTabs.forEach(function (tabLink) {
		tabLink.addEventListener('click', function () {
			detailTabs.forEach(function (item) {
				item.classList.remove('is-active');
			});
			tabLink.classList.add('is-active');
		});
	});
});
