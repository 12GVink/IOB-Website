export function formFails($, form, data) {
	form.addClass('event-signup--failed');

	var messages =
		data && Array.isArray(data.messages) && data.messages.length
			? data.messages
			: ['Something went wrong. Please try again.'];

	messages.forEach(function (message) {
		var errorMessage = $('<div>');
		errorMessage.addClass('event-signup__message event-signup__message--failed');
		errorMessage.text(message);
		form.prepend(errorMessage);
	});

	form.removeClass('event-signup--sending');
}

export function formSucceeds($, form, data) {
	var message =
		data && Array.isArray(data.messages)
			? data.messages.join(' ')
			: data && data.messages
				? data.messages
				: 'Registration complete.';

	var successMessage = $('<div>');
	successMessage.addClass('event-signup__message event-signup__message--success');
	successMessage.text(message);
	form.prepend(successMessage);
	form.addClass('event-signup--success');
	form.removeClass('event-signup--sending');
}

export function formhandling($) {
	$(document).on('submit', 'form.event-signup', function (e) {
		e.preventDefault();

		if (typeof wpjs_object === 'undefined' || !wpjs_object.ajaxurl) {
			return;
		}

		var form = $(this);
		var data = new FormData(form[0]);

		form.find('.event-signup__message').remove();
		form.removeClass('event-signup--failed');
		form.addClass('event-signup--sending');

		$.ajax({
			url: wpjs_object.ajaxurl,
			type: 'POST',
			dataType: 'json',
			data: data,
			processData: false,
			contentType: false,
			success: function (response) {
				if (!response || response.success === false) {
					formFails($, form, response);
				} else {
					formSucceeds($, form, response);
				}
			},
			error: function (jqXHR) {
				var response = jqXHR && jqXHR.responseJSON ? jqXHR.responseJSON : null;
				formFails($, form, response);
			},
		});
	});
}
