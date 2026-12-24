class clog {
	console(message, type = 'in') {
		if (type == 'er') {
			console.log("%c" + message, "color:yellow;color:#fff;font-weight:bold;padding:3px;background-color:#dc3545")
		} else if (type == 'wa') {
			console.log("%c" + message, "color:yellow;color:#000;font-weight:bold;padding:3px;background-color:#ffc107")
		} else if (type == 'su') {
			console.log("%c" + message, "color:yellow;color:#fff;font-weight:bold;padding:3px;background-color:#28a745")
		} else {
			console.log("%c" + message, "color:yellow;color:#fff;font-weight:bold;padding:3px;background-color:#000069")
		}
	}

	info(message) {
		console.log("%c" + message, "color:yellow;color:#fff;font-weight:bold;padding:3px;background-color:#000069")
	}
	error(message) {
		console.log("%c" + message, "color:yellow;color:#fff;font-weight:bold;padding:3px;background-color:#dc3545")
	}
	warning(message) {
		console.log("%c" + message, "color:yellow;color:#000;font-weight:bold;padding:3px;background-color:#ffc107")
	}
	success(message) {
		console.log("%c" + message, "color:yellow;color:#fff;font-weight:bold;padding:3px;background-color:#28a745")
	}
}

function handleResponses(result, formsel) {
	$("#" + formsel).find(".error-input").removeClass("error-input");
	$("#" + formsel + " .error-message").remove();
	var log = new clog;
	if (!result) {
		return false;
	}
	if (typeof(result) == "string") {
		result = JSON.parse(result);
	}

	if (result.responseJSON.status == 200) {
		if (result.responseJSON.callback) {
			eval(result.responseJSON.callback);
			return false;
		}
		if (result.responseJSON.redirect) {
			log.info("res.redirect = " + result.responseJSON.redirect);
			location.href = result.responseJSON.redirect;
		} else {
			location.reload();
		}
		return false;
	}

	switch (result.status) {
		case 422:
			if (result.responseText) {
				jsonErrorStick(result.responseText, formsel);
			} else {
				log.warning("no result.responseText");
			}
			break;
			case 103:
				if (result.message) {
					alert(result.message);
			} else {
				log.warning("no result.message");
			}
			break;
		case 400:
			let res = result;
			// log.success('400 result = ' + JSON.stringify(res));
			if(typeof(res) == 'string') {
				res = JSON.parse(res);
			}
			if (res.callback) {
				eval(res.callback);
				return false;
			}
			break;
			default:
				log.warning("No Case");
	}
}

function jsonErrorStick(result, formsel) {
	if (typeof result == "string") {
		result = JSON.parse(result);
	}
	$("#" + formsel).find(".error-input").removeClass("error-input");
	$("#" + formsel + " .error-message").remove();
	if (result.errors) {
		var log = new clog;
		for (var k in result.errors) {
			let s = $("#" + formsel).find('#' + k).parent().parent().find('.select2-primary');
			if(typeof(s.html()) == 'undefined') {
				$("#" + formsel).find('[name="' + k + '"]').parent().append('<div class="error-message">' + result.errors[k] + "</div>");
				$("#" + formsel).find('[name="' + k + '"]').addClass("error-input");
			} else {
				$(s).append('<div class="error-message">' + result.errors[k] + "</div>");
			}
		}
	}
}

$( document ).ajaxStart(function() {
	$('button,#submit-button').prop('disabled', true);
});

$( document ).ajaxComplete(function( event, xhr, settings ) {
	$('button,#submit-button').prop('disabled', false);
});

$( document ).ajaxError(function() {
	$('button,#submit-button').prop('disabled', false);
  });

$(document).ready(function () {
	$("body").on("blur", ".error-input", function () {
		$(this).parent().find(".error-message").remove();
		$(this).parent().find(".error-input").removeClass("error-input");
	});

	$("body").on("click", ".ask-confirm", function () {
		let p = $(this).data('prompt');
		if(typeof(p)!='undefined') {
			return confirm(p);
		} else {
			return confirm('Are you sure want to proceed?');
		}
	});

	$.ajaxSetup({
		headers: {
			"X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
		},
	});
});
