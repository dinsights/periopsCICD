<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Periop Ortho</title>

<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<style>
body { background:#f7f7f7; font-family:Arial,sans-serif; }
.container {
    background:#fff;
    margin:40px auto;
    padding:25px;
    border-radius:8px;
    box-shadow:0 0 15px rgba(0,0,0,.1);
}
.question { margin-bottom:30px; }
.followup {
    border-left:3px solid #e9ecef;
    padding-left:15px;
    margin-top:10px;
}
</style>
</head>

<body>

<div class="container" id="success" style="display:none">
    <h5 class="text-success text-center">
        Thank you! Your responses were submitted successfully.
    </h5>
</div>

<div class="container" id="saved">
<h4>Welcome, {{ $patient[0]->fname }} {{ $patient[0]->lname }}</h4>

<form id="enrollment_questions_form">
@csrf
<input type="hidden" id="pid" value="{{ $patient[0]->pid }}">

@foreach($enroll_question['question'] as $qIndex => $question)
<div class="question">

<label class="font-weight-bold">
Q{{ $qIndex }}. {{ $question['qs']['q'] }}
</label>

{{-- ================= TOP LEVEL OPTIONS ================= --}}
@foreach($question['qs']['opt'] as $optIndex => $opt)

{{-- RADIO --}}
@if($question['qs']['AF'] == 3)
<div class="form-check">
    <input class="form-check-input main-option"
        type="radio"
        name="question[{{ $qIndex }}][answer]"
        value="{{ $opt['val'] }}"
        data-followup="followup-{{ $qIndex }}-{{ $optIndex }}">
    <label class="form-check-label">{{ $opt['val'] }}</label>
</div>
@endif

{{-- CHECKBOX --}}
@if($question['qs']['AF'] == 1)
<div class="form-check">
    <input class="form-check-input other-trigger"
        type="checkbox"
        name="question[{{ $qIndex }}][answer][]"
        value="{{ $opt['val'] }}"
        data-other="{{ strtolower($opt['val']) == 'other' ? 1 : 0 }}"
        data-q="{{ $qIndex }}">
    <label class="form-check-label">{{ $opt['val'] }}</label>
</div>
@endif

{{-- ================= FOLLOWUP ================= --}}
@if(isset($opt['qs']))
<div class="followup"
     id="followup-{{ $qIndex }}-{{ $optIndex }}"
     style="display:none">

@foreach($opt['qs'] as $subIndex => $subQ)

{{-- SUB RADIO --}}
@if($subQ['AF'] == 3)
<div class="form-check ml-3">
    <input class="form-check-input sub-option"
        type="radio"
        name="question[{{ $qIndex }}][sub]"
        value="{{ $subQ['q'] }}"
        data-nested="nested-{{ $qIndex }}-{{ $optIndex }}-{{ $subIndex }}">
    <label class="form-check-label">{{ $subQ['q'] }}</label>
</div>
@endif

{{-- SUB CHECKBOX --}}
@if($subQ['AF'] == 1)
<div class="form-check ml-3">
    <input class="form-check-input" 
        type="checkbox"
        name="question[{{ $qIndex }}][sub][]"
        value="{{ $subQ['q'] }}">
    <label class="form-check-label">{{ $subQ['q'] }}</label>
</div>
@endif

{{-- SUB OTHER --}}
@if(in_array($subQ['AF'], [2,5]))
<div class="ml-3 mt-1">
    <div class="form-check">
        <input class="form-check-input sub-other-trigger"
            type="checkbox"
            data-target="sub-other-{{ $qIndex }}-{{ $subIndex }}">
        <label class="form-check-label">{{ $subQ['q'] }}</label>
    </div>

    <textarea
        id="sub-other-{{ $qIndex }}-{{ $subIndex }}"
        class="form-control mt-2"
        name="question[{{ $qIndex }}][sub_other]"
        placeholder="Please specify"
        style="display:none"></textarea>
</div>
@endif

{{-- ✅ NESTED (Dialysis Yes / No) --}}
@if(isset($subQ['opt']))
<div class="followup ml-4"
     id="nested-{{ $qIndex }}-{{ $optIndex }}-{{ $subIndex }}"
     style="display:none">

@foreach($subQ['opt'] as $nested)
<div class="form-check">
    <input class="form-check-input"
        type="radio"
        name="question[{{ $qIndex }}][nested]"
        value="{{ $nested['val'] }}">
    <label class="form-check-label">{{ $nested['val'] }}</label>
</div>
@endforeach

</div>
@endif

@endforeach
</div>
@endif

@endforeach

{{-- TOP LEVEL OTHER --}}
<textarea class="form-control mt-2"
    id="other-text-{{ $qIndex }}"
    name="question[{{ $qIndex }}][other_text]"
    style="display:none"
    placeholder="Please specify"></textarea>

</div>
@endforeach

<button type="button" id="submit-btn" class="btn btn-primary">Submit</button>
</form>
</div>

<script>
/* MAIN OPTION */
$(document).on('change','.main-option',function(){
    let box=$(this).closest('.question');
    box.find('.followup').slideUp().each(function(){ reset($(this)); });
    let id=$(this).data('followup');
    if(id){ $('#'+id).slideDown(); }
});

/* SUB OPTION */
$(document).on('change','.sub-option',function(){
    let box=$(this).closest('.followup');
    box.find('.followup').slideUp().each(function(){ reset($(this)); });
    let id=$(this).data('nested');
    if(id){ $('#'+id).slideDown(); }
});

/* OTHER TEXT */
$(document).on('change','.other-trigger',function(){
    let q=$(this).data('q');
    let t=$('#other-text-'+q);
    if($(this).data('other') && $(this).is(':checked')){
        t.slideDown().prop('required',true);
    }else if($(this).data('other')){
        t.slideUp().val('').prop('required',false);
    }
});

/* SUB OTHER */
$(document).on('change','.sub-other-trigger',function(){
    let t=$('#'+$(this).data('target'));
    if($(this).is(':checked')){
        t.slideDown().prop('required',true);
    }else{
        t.slideUp().val('').prop('required',false);
    }
});

/* SUBMIT */
$('#submit-btn').on('click', function () {

    let valid = true;

    /* ================= TOP LEVEL QUESTIONS ================= */
    $('.question').each(function () {

        let answered = false;

        // radio answered?
        if ($(this).find('input[type=radio]').length) {
            answered = $(this).find('input[type=radio]:checked').length > 0;
        }

        // checkbox answered?
        if ($(this).find('input[type=checkbox]').length && !answered) {
            answered = $(this).find('input[type=checkbox]:checked').length > 0;
        }

        if (!answered) {
            valid = false;
            $(this).addClass('border border-danger p-2');
        } else {
            $(this).removeClass('border border-danger p-2');
        }
    });

    /* ================= FOLLOWUPS ================= */
    $('.followup:visible').each(function () {

        let hasAnswer =
            $(this).find('input:checked').length > 0 ||
            $(this).find('textarea').filter(function () {
                return $(this).val().trim() !== '';
            }).length > 0;

        if (!hasAnswer) {
            valid = false;
            $(this).addClass('border border-danger');
        } else {
            $(this).removeClass('border border-danger');
        }
    });

    if (!valid) {
        alert('Please answer every question before submitting.');
        return;
    }

    /* ================= SUBMIT ================= */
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
            alert('Submission failed');
        }
    });
});


function reset(c){
    c.find('input').prop('checked',false).prop('required',false);
    c.find('textarea').val('').prop('required',false);
}
</script>

</body>
</html>
