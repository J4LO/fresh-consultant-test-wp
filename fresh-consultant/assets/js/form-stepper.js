/**
 * Logika form pendaftaran 3 langkah + validasi client-side + AJAX submit.
 */

document.addEventListener('DOMContentLoaded', function () {
	const form = document.getElementById('fc-stepper-form');
	if (!form) {
		return;
	}

	const stepPanels = form.querySelectorAll('.fc-step-panel');
	const stepBars = document.querySelectorAll('[data-step-bar]');
	const counterEl = document.getElementById('fc-step-counter');
	const nextLabelEl = document.getElementById('fc-step-next-label');
	const feedbackEl = document.getElementById('fc-stepper-feedback');
	const submitBtn = document.getElementById('fc-stepper-submit');

	const nextLabels = {
		1: 'Kebutuhan Pelatihan',
		2: 'Data Kontak',
		3: 'Konfirmasi & Kirim',
	};

	let currentStep = 1;

	function setFieldError(input, message) {
		const group = input.closest('.fc-form-group');
		if (!group) {
			return;
		}
		const errSpan = group.querySelector('.fc-field-error');
		if (message) {
			group.classList.add('has-error');
			if (errSpan) {
				errSpan.textContent = message;
			}
		} else {
			group.classList.remove('has-error');
			if (errSpan) {
				errSpan.textContent = '';
			}
		}
	}

	function validateField(input) {
		const value = (input.value || '').trim();
		const name = input.getAttribute('name');

		if (input.hasAttribute('required') && value === '') {
			setFieldError(input, 'Field ini wajib diisi.');
			return false;
		}

		if (name === 'jumlah_peserta' && value !== '') {
			const count = Number(value);
			if (!Number.isInteger(count) || count < 1) {
				setFieldError(input, 'Jumlah peserta minimal 1 orang.');
				return false;
			}
		}

		if (input.type === 'email' && value !== '') {
			const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
			if (!emailRegex.test(value)) {
				setFieldError(input, 'Format email tidak valid.');
				return false;
			}
		}

		setFieldError(input, '');
		return true;
	}

	function validateStep(stepNumber) {
		const panel = form.querySelector('.fc-step-panel[data-step="' + stepNumber + '"]');
		if (!panel) {
			return true;
		}
		const inputs = panel.querySelectorAll('input, select, textarea');
		let allValid = true;
		inputs.forEach(function (input) {
			if (!validateField(input)) {
				allValid = false;
			}
		});
		return allValid;
	}

	function goToStep(targetStep) {
		currentStep = targetStep;

		stepPanels.forEach(function (panel) {
			const stepNum = Number(panel.getAttribute('data-step'));
			const isActive = stepNum === targetStep;
			panel.hidden = !isActive;
			panel.classList.toggle('is-active', isActive);
		});

		stepBars.forEach(function (bar) {
			const barStep = Number(bar.getAttribute('data-step-bar'));
			bar.classList.toggle('is-active', barStep <= targetStep);
		});

		if (counterEl) {
			counterEl.textContent = 'Langkah ' + targetStep + ' dari 3';
		}

		if (nextLabelEl) {
			nextLabelEl.textContent = nextLabels[targetStep] || '';
		}
	}

	function showFeedback(type, message) {
		if (!feedbackEl) {
			return;
		}
		feedbackEl.hidden = false;
		feedbackEl.classList.remove('is-success', 'is-error');
		feedbackEl.classList.add(type === 'success' ? 'is-success' : 'is-error');
		feedbackEl.textContent = message;

		if (typeof window.fcShowToast === 'function') {
			window.fcShowToast(type, message);
		}
	}

	form.querySelectorAll('input, select, textarea').forEach(function (input) {
		input.addEventListener('input', function () {
			if (input.closest('.fc-form-group.has-error')) {
				validateField(input);
			}
		});
		input.addEventListener('change', function () {
			if (input.closest('.fc-form-group.has-error')) {
				validateField(input);
			}
		});
	});

	form.querySelectorAll('[data-step-next]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			const nextStep = Number(btn.getAttribute('data-step-next'));
			if (validateStep(currentStep)) {
				goToStep(nextStep);
			}
		});
	});

	form.querySelectorAll('[data-step-prev]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			const prevStep = Number(btn.getAttribute('data-step-prev'));
			goToStep(prevStep);
		});
	});

	form.addEventListener('submit', function (event) {
		event.preventDefault();

		if (!validateStep(currentStep)) {
			return;
		}

		if (typeof window.fcAjax === 'undefined') {
			showFeedback('error', 'Konfigurasi AJAX tidak ditemukan.');
			return;
		}

		const originalLabel = submitBtn ? submitBtn.textContent : '';
		if (submitBtn) {
			submitBtn.disabled = true;
			submitBtn.textContent = 'Mengirim...';
		}
		if (feedbackEl) {
			feedbackEl.hidden = true;
		}

		const formData = new FormData(form);
		formData.append('action', 'fc_submit_pendaftaran');
		formData.append('nonce', window.fcAjax.nonce);

		fetch(window.fcAjax.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData,
		})
			.then(function (response) {
				return response.json();
			})
			.then(function (result) {
				if (result && result.success) {
					showFeedback('success', result.data.message);
					form.reset();
					goToStep(1);
				} else {
					const errMsg = result && result.data && result.data.message ? result.data.message : 'Terjadi kesalahan saat mengirim pendaftaran.';
					showFeedback('error', errMsg);
					if (result && result.data && result.data.errors) {
						Object.keys(result.data.errors).forEach(function (fieldName) {
							const targetInput = form.querySelector('[name="' + fieldName + '"]');
							if (targetInput) {
								setFieldError(targetInput, result.data.errors[fieldName]);
							}
						});
					}
				}
			})
			.catch(function () {
				showFeedback('error', 'Gagal terhubung ke server. Periksa koneksi Anda dan coba lagi.');
			})
			.finally(function () {
				if (submitBtn) {
					submitBtn.disabled = false;
					submitBtn.textContent = originalLabel;
				}
			});
	});
});
