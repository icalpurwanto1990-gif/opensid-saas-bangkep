// automatically send CSRF token for all AJAX and POST requests

function getLiveCsrfToken() {
	if (typeof $ !== 'undefined' && typeof $.cookie === 'function') {
		const cookieVal = $.cookie(csrfParam);
		if (cookieVal) {
			return cookieVal;
		}
	}
	return typeof getCsrfToken === 'function' ? getCsrfToken() : '';
}

function addCsrfField(form) {
	if (form.method.toUpperCase() !== 'GET') {
		const liveToken = getLiveCsrfToken();
		// Check if the input with the name csrfParam already exists
		let input = form.querySelector(`input[name="${csrfParam}"]`);
		if (! input) {
			input = document.createElement('input');
			input.type = 'hidden';
			input.name = csrfParam;
			input.value = liveToken;

			form.append(input);
		} else if (liveToken) {
			input.value = liveToken;
		}
	}
}

function csrf_semua_form()
{
	document.querySelectorAll('form').forEach((form) => {
		addCsrfField(form)
		form.addEventListener('submit', (e) => addCsrfField(e.target))
	})	

	document.addEventListener('submit', (e) => {
		if (e.target.nodeName === 'FORM') {
			addCsrfField(e.target)
		}
	})
}

function refreshFormCsrf() {
	const liveToken = getLiveCsrfToken();
	if (! liveToken) {
		return;
	}
	$('form')
		.find('input[type="hidden"]')
		.filter(`[name="${csrfParam}"]`)
		.val(liveToken);
}

$('document').ready(function() {
	csrf_semua_form();

	$(document).ajaxComplete(function() {
		refreshFormCsrf();
	});

	$.ajaxPrefilter((opts, origOpts, xhr) => {
		if (!opts.crossDomain && !['HEAD', 'GET', 'OPTIONS'].includes(opts.type)) {
			const csrfToken = getLiveCsrfToken();

			if (opts.data instanceof FormData) {
				opts.data.append(csrfParam, csrfToken);
			} else {
				opts.data = `${opts.data || ''}&${csrfParam}=${csrfToken}`;
			}
		}
	})
})
