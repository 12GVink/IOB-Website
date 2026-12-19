import { formFails } from './formhandling.js';

function createListSucceeds($, form, data) {
	var items = Array.isArray(data) ? data : [];
	var successMessage = $('<div>');
	successMessage.addClass('event-signup__message event-signup__message--success');

	items.forEach(function (item, index) {
		if (index > 0) {
			successMessage.append(document.createElement('br'));
		}
		successMessage.append(document.createTextNode(String(item)));
	});

	form.append(successMessage);
	form.addClass('show-participants--success');
	form.removeClass('show-participants--sending');
}

export function showParticipants($) {
	$(document).on('submit', 'form.show-participants', function (e) {
		e.preventDefault();

		if (typeof wpjs_object === 'undefined' || !wpjs_object.ajaxurl) {
			return;
		}

		var form = $(this);
		var data = new FormData(form[0]);

		if (wpjs_object.participantsNonce && !data.has('participants_nonce')) {
			data.append('participants_nonce', wpjs_object.participantsNonce);
		}

		form.find('.event-signup__message').remove();
		form.addClass('show-participants--sending');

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
					createListSucceeds($, form, response);
				}
			},
			error: function (jqXHR) {
				var response = jqXHR && jqXHR.responseJSON ? jqXHR.responseJSON : null;
				formFails($, form, response);
			},
		});
	});
}
