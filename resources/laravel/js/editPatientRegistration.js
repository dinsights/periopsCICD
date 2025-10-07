const URL_SAVE = "/ajax/submitRegistration";
const URL_POPULATE = "/patients/ajax/populateForm";

/**
 * Populate the form of the given patient
 *
 * 
 */
var populateForm = function (data, url) {
	$.get(url, data, function (result) {
		console.log(result);

		for (var key in result) {
			let staticData = result[key].static;

			// Enable POA fields if applicable
			if (staticData.poa) {
				$("#poa_first_name, #poa_last_name, #poa_relationship, #poa_phone, #poa_email").removeAttr("disabled");
			}

			// Email
			if (staticData.no_email === null || staticData.no_email == 0) {
				$("#email").val(staticData.email ?? '');
			} else {
				$("#email").val('');
			}

			// Military status toggle
			if (staticData.military_status == 0) {
				$('#veteran-question').show();
			} else {
				$('#veteran-question').hide();
			}

			// Cell phone check
			let hasPrimary = staticData.primary_cell_phone && staticData.primary_cell_phone !== "null";
			let hasSecondary = staticData.secondary_cell_phone && staticData.secondary_cell_phone !== "null";
			if (hasPrimary || hasSecondary) {
				$("#content_text").show();
			} else {
				$("#content_text").hide();
			}

			// Country code selection
			$('#country_code').val(staticData.country_code ?? 'US');
			$('#secondary_country_code').val(staticData.secondary_country_code ?? 'US');

			// Populate form fields dynamically
			form.dynamicFormPopulate(key, result[key]);

			// Update physician list
			util.updatePcpPhysicianList(
				parseInt($("[name='practice_id']").val()),
				$("#physician"),
				staticData.provider_id
			);

			// Fetch organization by practice ID
			let id = $("[name='practice_id']").val();
			$.ajax({
				url: "/patients/getOrg/" + id,
				type: 'GET',
				success: function (res) {
					$("#organization").val($.trim(res));
				}
			});

			// Age calculation
			$("#age").val(util.age(staticData.dob));

			// Profile image
			let profileImg = staticData.profile_img;
			let imgSrc = profileImg && profileImg !== '' ? profileImg : '/assets/images/faces/avatar.png';
			$('#viewprofileimg').html('<img id="img" src="' + imgSrc + '" width="100px" height="100px"/>');
			$('#image_path').val(profileImg);

			// Patient Services
			let patientServices = result[key].dynamic?.patientService ?? [];
			patientServices.forEach(service => {
				$("input[name='enroll[" + service.module_id + "]']").prop("checked", true);
			});

			// Patient Insurance
			let patientInsurance = result[key].dynamic?.patientInsurance ?? [];
			patientInsurance.forEach(ins => {
				if (ins.ins_type === 'primary') {
					$("#insurance_primary").val(ins.ins_provider ?? '');
					$("#insurance_primary_idnum").val(ins.ins_id ?? '');
					$("#primary_insurance_type").val(ins.ins_type ?? '');
				}
				if (ins.ins_type === 'secondary') {
					$("#insurance_secondary").val(ins.ins_provider ?? '');
					$("#insurance_secondary_idnum").val(ins.ins_id ?? '');
					$("#secondary_insurance_type").val(ins.ins_type ?? '');
				}
			});
		}
	}).fail(function (result) {
		console.error("Population Error:", result);
	});
};

var updateBmi = function () {
	var result = 0;
	try {
		let weight = $("[name='vital_weight']").val();
		let height = $("[name='vital_height']").val();
		result = weight / Math.pow(height, 2) * 703;
	} catch (e) {
		console.warn(e);
	}
	$("#bmi").val(result.toFixed(1));
};

/**
 * Add a practice via Ajax request
 */
var onPatientRegisteration = function (formObj, fields, response) {
	if (response.status == 200) {
		$('#error_msg').hide();
		$('#error_msg1').hide();
		$("form[name='patient_registration_form'] .alert").show();
		var scrollPos = $(".main-content").offset().top;
		$(window).scrollTop(scrollPos);
		setTimeout(function () {
			// console.log(JSON.stringify(response.data));
			var protocol = window.location.protocol;
			var sPageURL = window.location.hostname;
			
			var specific_url = response.data.trim();
			
			specific_url.trim();
			//console.log(protocol+"  testurl "+sPageURL+" check sPageURL"+specific_url);
			var res = specific_url.split("/");
			var new_url = '';
			if (res[1] == 'device-order') {
				new_url = (protocol + "//" + sPageURL + "/" + res[0] + "/" + res[1]).replace(/\s/g, '');
			}
			else {
				new_url = (protocol + "//" + sPageURL + "/" + specific_url).replace(/\s/g, '');
				
			}

			window.location.href = new_url;
			// window.location.href = '/patients/registered-patient-list';
		}, 3000);
	}
	else {
		// var keyone= JSON.stringify(response.data.errors);
		//console.log(keyone+"*****error"); 
		$('#error_msg').show();
		$('#error_msg1').show();
		var txt = '<div class="alert alert-danger alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Please Fill All Mandatory Fields!</strong></div>';

		$('#error_msg').html(txt);
		$('#error_msg1').html(txt);
		var keyone1 = response.data.errors;
		var keyval;
		for (var key1 in keyone1) {
			keyval1 = key1;
			break;
		}
		//console.log(keyval1 + " 1st key error");
		$("form[name='patient_registration_form'] input[name='" + keyval1 + "']").focus();
		var scrollPos = $("input[name='" + keyval1 + "']").offset().top;
		$(window).scrollTop(scrollPos);
	}
};

// $("#no_email").click(function () {
// 	if ($("#no_email").is(":checked")) {
// 		$("#email")
// 			.attr("disabled", "disabled")
// 			.val("");
// 		$("#email-preferred").attr("disabled", "disabled");
// 	} else {
// 		$("#email")
// 			.removeAttr("disabled");
// 		$("#email-preferred")
// 			.removeAttr("disabled");
// 	}
// });

$("#mob, #home_number").blur(function () {
	if ($("#mob").val() == '' && $("#home_number").val() == '') {
		$("#contact_preference_calling").prop('checked', false);
	} else {
		$("#contact_preference_calling").prop('checked', true);
	}

});

$("#home_number").blur(function () {
	if ($("#home_number").val() == '') {
		$('#scphn').hide()
	} else {
		$('#scphn').show()
	}
});

$("#consent_to_text").change(function () {
	//alert($("#consent_to_text-yes").val());
	if ($("#consent_to_text-yes").is(':checked')) {
		$("#contact_preference_sms").prop('checked', true);
	} else {
		$("#contact_preference_sms").prop('checked', false);
	}
});

$('#email').blur(function () {
	if (this.value != '') {
		$("#contact_preference_email").prop('checked', true);
	} else {
		$("#contact_preference_email").prop('checked', false);
	}
});

$("#no_email").click(function () {
	if ($('#no_email').prop("checked") == true) {
		$("#email").attr("disabled", "disabled").val("");
		$("#email-preferred").attr("disabled", "disabled");
		$("#contact_preference_email").prop('checked', false);
		// .css("background-color", "white");
	}
	else {
		$("#email").removeAttr("disabled");
		$("#email-preferred").removeAttr("disabled");
		// .css("background-color", "red");
	}
});

$("#primary_cell_phone, #secondary_cell_phone").change(function () {
	if ($("#primary_cell_phone-yes").is(':checked') || $("#secondary_cell_phone-yes").is(':checked')) {
		$("#content_text").show();
	} else {
		$("#consent_to_text-no").prop('checked', true);
		$("#contact_preference_sms").prop('checked', false);
		$("#content_text").hide();
	}
});


$("#poa").click(function () {
	if ($("#poa").is(":checked")) {
		$("#poa_first_name").removeAttr("disabled");
		$("#poa_last_name").removeAttr("disabled");
		$("#poa_relationship").removeAttr("disabled");
		$("#poa_phone").removeAttr("disabled");
		$("#poa_email").removeAttr("disabled");
	} else {
		$("#poa_first_name").attr("disabled", "disabled");
		$("#poa_last_name").attr("disabled", "disabled");
		$("#poa_relationship").attr("disabled", "disabled");
		$("#poa_phone").attr("disabled", "disabled");
		$("#poa_email").attr("disabled", "disabled");
	}
});

$("#physician").on("change", function () {
	var choose_option = $(this).val();
	if (choose_option == 0) {
		$('#choose_provider').removeClass("col-6").addClass("col-3");
		$('.providers_name').show();
	} else {
		$('#choose_provider').removeClass("col-3").addClass("col-6");
		$('.providers_name').hide();
	}
});

var init = function () {
	util.setLandingTime();
	util.redirectToWorklistPage();
	//form.ajaxForm("patient_registration_form", onPatientRegisteration, function(){});
	// $("#age").val(util.age($("#dob").val()));
	// $('#country_code option:contains(United States (US) +1)').attr('selected', 'selected');
	// $('#secondary_country_code option:contains(United States (US) +1)').attr('selected', 'selected');
	$('#submit').on('click', function () {
		var timer_paused = $("#time-container").text();
		$("#end_time").val(timer_paused);
		form.ajaxSubmit("patient_registration_form", onPatientRegisteration);
	});

	$("[name='dob'], #dob").change(function () {
		$("#age").val(util.age($(this).val()));
	});

	var sPageURL = window.location.pathname;
	parts = sPageURL.split("/"),
		id = parts[parts.length - 4];
	var patientId = id;
	$("#module_id").val(parts[parts.length - 3]);
	$("#submodule_id").val(parts[parts.length - 2]);
	$("#enroll_service").val(parts[parts.length - 1]);

	if ($(".form_start_time").val() == "undefined" || ($(".form_start_time").val() == '')) {
		var start_time = null;
	}else{
        var start_time = $(".form_start_time").val();
    }
	
    util.updateTimeEveryMinutes(patientId, module_id, start_time);
	var data = "";
	var formpopulateurl = URL_POPULATE + "/" + patientId;
	populateForm(data, formpopulateurl);

	if ($('#military').val() == '0') {
		$('#veteran-question').show();
	}
	//alert($('#military').val());
	$("#practices").on("change", function () {
		//util.updatePhysicianList(
		util.updatePcpPhysicianList( //added by priya 25feb2021 for remove other option
			parseInt($(this).val()), $("#physician"));
		$(".providers_name").val('');
		$(".providers_name").hide();
		var id = $(this).val();
		$.ajax({
			url: "/patients/getOrg/" + id,
			type: 'GET',
			// dataType: 'json', // added data type
			success: function (res) {
				// alert(res);
				$("#organization").val($.trim(res));

			}
		});

	});
};

var onResult = function (form, fields, response, error) {
	if (error) {
	} else {
		window.location.href = response.data.redirect;
	}
};

window.editPatientRegistration = {
	init: init,
	onResult: onResult
};