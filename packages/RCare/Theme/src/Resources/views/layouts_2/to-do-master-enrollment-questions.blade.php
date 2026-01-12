<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Periop Ortho</title>

<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico')}}">
<link rel="stylesheet" href="{{ asset('assets/styles/external-css/fonts-googleapis.css')}}">

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f7f7f7;
}
.container {
    margin: 50px auto;
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
h1 { color: #0066cc; }
.question { margin-bottom: 25px; }
.followup {
    border-left: 3px solid #e9ecef;
    padding-left: 15px;
    margin-top: 10px;
}
.submit-btn {
    background-color: #0066cc;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    border: none;
}
.submit-btn:hover { background-color: #004a99; }
</style>
</head>

<body>

<div class="container" id="success" style="display:none">
    <h5 style="color:green;text-align:center">
        Thank you for choosing Periop Ortho. Your response was submitted successfully.
    </h5>
</div>

<div class="container" id="saved">
<h1>Welcome, {{ $patient[0]->fname }} {{ $patient[0]->lname }} {{ $patient[0]->suffix }} 👋</h1>
<p>Please answer the following questions.</p>

<form id="enrollment_questions_form">
@csrf
<input type="hidden" name="pid" id="pid" value="{{ $patient[0]->pid }}">

@foreach($enroll_question['question'] as $qIndex => $question)
<div class="question">

<label class="font-weight-bold">
Q{{ $qIndex }}. {{ $question['qs']['q'] }}
</label>

{{-- ================= TOP LEVEL OPTIONS ================= --}}
@foreach($question['qs']['opt'] as $opt)

{{-- RADIO --}}
@if($question['qs']['AF'] == 3)
<div class="form-check">
    <input class="form-check-input main-option"
        type="radio"
        name="question[{{ $qIndex }}][answer]"
        value="{{ $opt['val'] }}"
        data-question="{{ $qIndex }}"
        data-has-followup="{{ isset($opt['qs']) ? 1 : 0 }}">
    <label class="form-check-label">{{ $opt['val'] }}</label>
</div>
@endif

{{-- CHECKBOX --}}
@if($question['qs']['AF'] == 1)
<div class="form-check">
    <input class="form-check-input"
        type="checkbox"
        name="question[{{ $qIndex }}][answer][]"
        value="{{ $opt['val'] }}">
    <label class="form-check-label">{{ $opt['val'] }}</label>
</div>
@endif

@endforeach

{{-- ================= FOLLOW UPS ================= --}}
@php
$yesOption = collect($question['qs']['opt'])->first(fn($o) => isset($o['qs']));
@endphp

@if($yesOption)
<div class="followup" id="followup-{{ $qIndex }}" style="display:none">

@foreach($yesOption['qs'] as $subIndex => $subQ)

{{-- RADIO --}}
@if($subQ['AF'] == 3)
<div class="form-check">
    <input class="form-check-input"
        type="radio"
        name="question[{{ $qIndex }}][sub]"
        value="{{ $subQ['q'] }}">
    <label class="form-check-label">{{ $subQ['q'] }}</label>
</div>
@endif

{{-- CHECKBOX --}}
@if($subQ['AF'] == 1)
<div class="form-check">
    <input class="form-check-input"
        type="checkbox"
        name="question[{{ $qIndex }}][sub][]"
        value="{{ $subQ['q'] }}">
    <label class="form-check-label">{{ $subQ['q'] }}</label>
</div>
@endif

{{-- TEXTAREA --}}
@if(in_array($subQ['AF'], [2,5]))
<label class="mt-2">{{ $subQ['q'] }}</label>
<textarea class="form-control"
    name="question[{{ $qIndex }}][other]"
    placeholder="Please specify"></textarea>
@endif

{{-- NESTED (Dialysis etc.) --}}
@if(isset($subQ['opt']))
@foreach($subQ['opt'] as $nested)
<div class="form-check ml-4">
    <input class="form-check-input"
        type="radio"
        name="question[{{ $qIndex }}][nested]"
        value="{{ $nested['val'] }}">
    <label class="form-check-label">{{ $nested['val'] }}</label>
</div>
@endforeach
@endif

@endforeach
</div>
@endif

</div>
@endforeach

<button type="button" id="submit-btn" class="submit-btn">Submit</button>
</form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script>
$(document).on('change', '.main-option', function () {
    let qIndex = $(this).data('question');
    let hasFollowup = $(this).data('has-followup');

    $('#followup-' + qIndex).slideUp();

    if (hasFollowup == 1 && $(this).val().toLowerCase() === 'yes') {
        $('#followup-' + qIndex).slideDown();
    } else {
        $('#followup-' + qIndex).find('input,textarea')
            .prop('checked', false).val('');
    }
});

$('#submit-btn').on('click', function () {
    $.ajax({
        url: '/ajax/save/enroll_question/' + $('#pid').val(),
        type: 'POST',
        data: $('#enrollment_questions_form').serialize(),
        success: function () {
            $('#saved').hide();
            $('#success').show();
            window.location.href = '/questionnaire_response';
        }, 
        error: function () {
            alert('Error submitting form');
        }
    });
});
</script>

</body>
</html>
