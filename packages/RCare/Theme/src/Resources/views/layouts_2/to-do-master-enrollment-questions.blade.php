<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Medical History Survey</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
body{
    background:#f4f6f9;
}
.card{
    border-radius:10px;
}
.question-title{
    font-weight:600;
    margin-bottom:10px;
}
.sub-box{
    display:none;
    margin-left:25px;
    margin-top:10px;
    padding:12px;
    background:#f8f9fa;
    border-radius:6px;
}
.section-header{
    background:#e9f2ff;
    padding:10px 15px;
    border-radius:6px;
    font-weight:600;
    margin-bottom:15px;
}
.is-invalid {
    outline: 2px solid #dc3545;
    border-radius: 4px;
}

.question-error {
    border: 1px solid #dc3545;
    padding: 10px;
    border-radius: 6px;
}
</style>
</head>

<body>
@php
    $alreadyFilled = !empty($responses);
@endphp
<div class="container my-4">
    <div class="card shadow-sm"> 
        <div class="card-body">
         {{-- ✅ IF ALREADY SUBMITTED --}}
            @if($alreadyFilled)
            <div class="container" id="filledData">
                <h5 class="text-success text-center"> 
                     Your responses were Captured!!!.
                </h5>
            </div>
            {{-- ✅ ELSE SHOW FORM --}}
            @else
                <div class="container" id="saved">
                    <h4 class="mb-4 text-primary">Welcome, {{ $patient->fname ?? '' }} {{ $patient->lname ?? '' }}</h4>
            
                    <form id="surveyForm">
                        <input type="hidden" id="pid" value="{{ $patient->pid ?? '' }}">
                        <!-- ================= Q1 ================= -->
                        <div class="question">
                        <b>1. Do you have high blood pressure?</b><br>
                        <label><input type="radio" name="q1" value="Yes" class="toggle" data-target="#q1_sub"> Yes</label>
                        <label><input type="radio" name="q1" value="No" class="toggle" data-target="#q1_sub"> No</label>

                        <div id="q1_sub" class="sub-box">
                        <label><input type="radio" name="q1_sub" value="Well Controlled"> Well Controlled</label><br>
                        <label><input type="radio" name="q1_sub" value="Not Well Controlled"> Not Well Controlled</label><br>
                        <label><input type="radio" name="q1_sub" value="Unsure"> Unsure</label>
                        </div>
                        </div>

                        <!-- ================= Q2 ================= -->
                        <div class="question">
                        <b>2. Have you been diagnosed with any heart conditions?</b><br>
                        <label><input type="radio" name="q2" value="Yes" class="toggle" data-target="#q2_sub"> Yes</label>
                        <label><input type="radio" name="q2" value="No" class="toggle" data-target="#q2_sub"> No</label>

                        <div id="q2_sub" class="sub-box">
                        <label><input type="checkbox" name="q2_sub[]" value="Heart Attack"> Heart Attack</label><br>
                        <label><input type="checkbox" name="q2_sub[]" value="Heart Failure"> Heart Failure</label><br>
                        <label><input type="checkbox" name="q2_sub[]" value="Congenital Heart Disease"> Congenital Heart Disease</label><br>
                        <label><input type="checkbox" name="q2_sub[]" value="Irregular Heartbeat"> Irregular Heartbeat</label><br>

                        <label><input type="checkbox" class="other-toggle" data-target="#q2_other"> Other</label>
                        <div id="q2_other" style="display:none">
                        <textarea class="form-control" name="q2_other" placeholder="Please specify"></textarea>
                        </div>
                        </div>
                        </div>

                        <!-- ================= Q3 ================= -->
                        <div class="question">
                        <b>3. Have you had any cardiac or vascular procedures within the last 3 years?</b><br>
                        <label><input type="radio" name="q3" value="Yes" class="toggle" data-target="#q3_sub"> Yes</label>
                        <label><input type="radio" name="q3" value="No" class="toggle" data-target="#q3_sub"> No</label>

                        <div id="q3_sub" class="sub-box">
                        <label><input type="checkbox" name="q3_sub[]" value="Stent"> Stent</label><br>
                        <label><input type="checkbox" name="q3_sub[]" value="Coronary artery bypass graft (CABG)"> Coronary artery bypass graft (CABG)</label><br>
                        <label><input type="checkbox" name="q3_sub[]" value="Angioplasty"> Angioplasty</label><br>
                        <label><input type="checkbox" name="q3_sub[]" value="Pacemaker"> Pacemaker</label><br>

                        <label><input type="checkbox" class="other-toggle" data-target="#q3_other"> Other</label>
                        <div id="q3_other" style="display:none">
                        <textarea class="form-control" name="q3_other" placeholder="Please specify"></textarea>
                        </div>
                        </div>
                        </div>

                        <!-- ================= Q4 ================= -->
                        <div class="question"> 
                        <b>4. Have you had any of the following in the last 2 years?</b><br>
                        <label><input type="checkbox" name="q4[]" value="Chest Pain"> Chest Pain</label><br>
                        <label><input type="checkbox" name="q4[]" value="Heart Attack"> Heart Attack</label><br>
                        <label><input type="checkbox" name="q4[]" value="Stroke"> Stroke</label>
                        </div>

                        <!-- ================= Q5 ================= -->
                        <div class="question">
                        <b>5. Do you have diabetes?</b><br>

                        <label>
                        <input type="radio" name="q5" value="Yes" class="toggle" data-target="#q5_sub">
                        Yes
                        </label>

                        <label>
                        <input type="radio" name="q5" value="No" class="toggle" data-target="#q5_sub">
                        No
                        </label>

                        <!-- diabetes control -->
                        <div id="q5_sub" class="sub-box">

                        <b>Diabetes control:</b><br>
                        <label><input type="radio" name="q5_control" value="Well Controlled"> Well Controlled</label><br>
                        <label><input type="radio" name="q5_control" value="Not Well Controlled"> Not Well Controlled</label><br>
                        <label><input type="radio" name="q5_control" value="Unsure"> Unsure</label>

                        <hr>

                        <!-- 🔥 GLP-1 QUESTION -->
                        <b>Do you take a GLP-1 medication (Ozempic, Wegovy, Mounjaro, Zepbound, Trulicity)?</b><br>

                        <label>
                        <input type="radio" name="q5_glp1" value="Yes">
                        Yes
                        </label>

                        <label>
                        <input type="radio" name="q5_glp1" value="No">
                        No
                        </label>
 
                        </div>
                        </div>
                        <!-- ================= Q6 ================= -->
                        <div class="question">
                        <b>6. Do you have any of the following breathing conditions?</b><br>
                        <label><input type="checkbox" name="q6[]" value="COPD"> COPD</label><br>
                        <label><input type="checkbox" name="q6[]" value="Asthma"> Asthma</label><br>
                        <label><input type="checkbox" name="q6[]" value="Sleep Apnea"> Sleep Apnea</label><br>
                        <label><input type="checkbox" name="q6[]" value="None"> None</label><br>
                        <label><input type="checkbox" class="other-toggle" data-target="#q6_other"> Other</label>
                        <div id="q6_other" style="display:none">
                        <textarea class="form-control" name="q6_other"></textarea> 
                        </div>
                        </div>

                        <!-- ================= Q7 ================= -->
                        <div class="question">
                        <b>7. Do you have kidney disease (i.e., Dialysis)?</b><br>

                        <label>
                        <input type="radio" name="q7" value="Yes" class="toggle" data-target="#q7_sub">
                        Yes
                        </label>

                        <label>
                        <input type="radio" name="q7" value="No" class="toggle" data-target="#q7_sub">
                        No
                        </label>

                        <!-- 🔥 Dialysis follow-up -->
                        <div id="q7_sub" class="sub-box">

                        <b>Are you on dialysis?</b><br>

                        <label>
                        <input type="radio" name="q7_dialysis" value="Yes">
                        Yes
                        </label>

                        <label>
                        <input type="radio" name="q7_dialysis" value="No">
                        No
                        </label>

                        </div>
                        </div>
                        <!-- ================= Q8 ================= -->
                        <div class="question">
                        <b>8. Do you have liver disease (i.e.; Hepatitis C, Liver cirrhosis, Liver failure)?</b><br>
                        <label><input type="radio" name="q8" value="Yes"> Yes</label>
                        <label><input type="radio" name="q8" value="No"> No</label>
                        </div>

                        <!-- ================= Q9 ================= -->
                        <div class="question">
                        <b>9. Do you have any of the following?</b><br>
                        <label><input type="checkbox" name="q9[]" value="Blood clotting disorder"> Blood clotting disorder</label><br>
                        <label><input type="checkbox" name="q9[]" value="Rheumatoid arthritis"> Rheumatoid arthritis</label><br>
                        <label><input type="checkbox" name="q9[]" value="Lupus"> Lupus</label><br>
                        <label><input type="checkbox" name="q9[]" value="Organ transplant"> Organ transplant</label><br>
                        <label><input type="checkbox" name="q9[]" value="None"> None</label>
                        </div>

                        <!-- ================= Q10 ================= -->
                        <div class="question">
                        <b>10. Do you currently use any nicotine products?</b><br>
                        <label><input type="radio" name="q10" value="Yes" class="toggle" data-target="#q10_sub"> Yes</label>
                        <label><input type="radio" name="q10" value="No" class="toggle" data-target="#q10_sub"> No</label>

                        <div id="q10_sub" class="sub-box">
                        <label><input type="checkbox" name="q10_sub[]" value="Cigarettes"> Cigarettes</label><br>
                        <label><input type="checkbox" name="q10_sub[]" value="Vape"> Vape/Electronic Cigarettes</label><br>
                        <label><input type="checkbox" name="q10_sub[]" value="Cigars"> Cigars</label><br>
                        <label><input type="checkbox" name="q10_sub[]" value="Smokeless tobacco"> Smokeless tobacco</label><br>
                        <label><input type="checkbox" name="q10_sub[]" value="Nicotine pouches"> Nicotine pouches</label><br>

                        <label><input type="checkbox" class="other-toggle" data-target="#q10_other"> Other</label>
                        <div id="q10_other" style="display:none">
                        <textarea class="form-control" name="q10_other"></textarea>
                        </div>
                        </div>
                        </div>

                        <!-- ================= Q11–Q15 ================= -->
                        <div class="question"><b>11. Are you currently taking a blood thinner? (i.e., Aspirin, Xarelto, Coumadin, Plavix, Savaysa, Lovenox, Brilinta, Eliquis, Arixtra, Fragmin, Effient, Pradaxa)</b><br>
                        <label><input type="radio" name="q11" value="Yes"> Yes</label>
                        <label><input type="radio" name="q11" value="No"> No</label>
                        </div>

                        <div class="question"><b>12. Immunosuppressive medications?</b><br>
                        <label><input type="radio" name="q12" value="Yes"> Yes</label>
                        <label><input type="radio" name="q12" value="No"> No</label>
                        </div>

                        <div class="question"><b>13. Do you have a history of chronic pain requiring pain management?</b><br>
                        <label><input type="radio" name="q13" value="Yes"> Yes</label>
                        <label><input type="radio" name="q13" value="No"> No</label>
                        </div>

                        <div class="question"><b>14. Have you ever had elective outpatient orthopedic surgery?</b><br>
                        <label><input type="radio" name="q14" value="Yes"> Yes</label>
                        <label><input type="radio" name="q14" value="No"> No</label>
                        </div>

                        <div class="question"><b>15. Have you ever experienced problems with anesthesia during a prior surgery?</b><br>
                        <label><input type="radio" name="q15" value="Yes"> Yes</label>
                        <label><input type="radio" name="q15" value="No"> No</label>
                        </div>

                        <button type="button" id="saveBtn">Submit</button>

                    </form>
                </div>
                <div id="success" style="display:none">
                        <h5 class="text-success text-center">
                            Thank you! Your responses were submitted successfully.
                        </h5>
                </div>
            @endif
        </div>
    </div>
</div>


<script>
    $(function(){

        $('.toggle').on('change', function(){
            let target = $(this).data('target');

            if($(this).val() === 'Yes'){
                $(target).slideDown();
            } else {
                $(target).slideUp();

                // ✅ only uncheck checkboxes/radios
                $(target).find('input:checkbox, input:radio').prop('checked', false);

                // ✅ only clear textareas
                $(target).find('textarea').val('');
            }
        });

        $('.other-toggle').on('change', function(){
            $($(this).data('target')).toggle(this.checked);
        });

        $('input[name="q9[]"]').on('change', function(){

            if($(this).val() === 'None' && $(this).is(':checked')){
                $('input[name="q9[]"]').not(this).prop('checked', false);
            } else {
                $('input[name="q9[]"][value="None"]').prop('checked', false);
            }

        });
        // ================= Q6 NONE LOGIC =================
        $('input[name="q6[]"]').on('change', function(){

            // If NONE selected → clear everything else
            if ($(this).val() === 'None' && $(this).is(':checked')) {
                // uncheck other checkboxes
                $('input[name="q6[]"]').not(this).prop('checked', false);
                // uncheck Other toggle
                $('#q6_other').hide();
                $('#q6_other textarea').val('');

                $('.other-toggle[data-target="#q6_other"]').prop('checked', false);
            } 
            else {
                // if any other selected → uncheck NONE
                $('input[name="q6[]"][value="None"]').prop('checked', false);
            }

        });

        /* ================= JSON BUILDER ================= */
        function buildSurveyJSON(){

        function radio(n){
            return $(`input[name="${n}"]:checked`).val() || null;
        }

        function check(n){
            let a=[];
            $(`input[name="${n}"]:checked`).each(function(){
                a.push($(this).val());
            });
            return a;
        }

        function text(name){
            let el=$(`[name="${name}"]`);
            return el.length && el.val().trim() ? el.val().trim() : null;
        }

        let data={};

        // ✅ Q1–Q7 (unchanged)
        data.q1={answer:radio('q1'),sub_answers:radio('q1_sub')?[radio('q1_sub')]:[],other_text:null};
        data.q2={answer:radio('q2'),sub_answers:check('q2_sub[]'),other_text:text('q2_other')};
        data.q3={answer:radio('q3'),sub_answers:check('q3_sub[]'),other_text:text('q3_other')};
        data.q4={answer:check('q4[]'),sub_answers:[],other_text:null};
        data.q5={answer:radio('q5'),sub_answers:[radio('q5_control'),radio('q5_glp1')].filter(Boolean),other_text:null};
        data.q6={answer:check('q6[]'),sub_answers:[],other_text:text('q6_other')};
        data.q7={answer:radio('q7'),sub_answers:radio('q7_dialysis')?[radio('q7_dialysis')]:[],other_text:null};
        // Q8
        data.q8 = {
        answer: radio('q8'),
        sub_answers: [],
        other_text: null
        };

        // Q9 (checkbox group)
        data.q9 = {
        answer: check('q9[]'),
        sub_answers: [],
        other_text: null
        };

        // Q10 (radio + sub checkbox)
        data.q10 = {
            answer: radio('q10'),
            sub_answers: check('q10_sub[]').filter(Boolean),
            other_text: text('q10_other')
        };
        // Q11–Q15 radios
        for(let i=11;i<=15;i++){
        data['q'+i] = {
            answer: radio('q'+i),
            sub_answers: [],
            other_text: null
        };
        }
        return data;
        }
        /* =================== Save Function ==================== */

        $('#saveBtn').click(function(){

            let valid = true;
            let firstError = null;

            // clear old errors
            $('.question').removeClass('question-error');
            $('.is-invalid').removeClass('is-invalid');

            function markError(el){
                valid = false;
                let q = el.closest('.question');
                q.addClass('question-error');

                if(!firstError) firstError = q;
            }

            // ✅ REQUIRED RADIO QUESTIONS
            const radioRequired = [
                'q1','q2','q3','q5','q7','q8','q10','q11','q12','q13','q14','q15'
            ];

            radioRequired.forEach(name=>{
                if(!$(`input[name="${name}"]:checked`).length){
                    markError($(`input[name="${name}"]`).first());
                }
            });

            // ✅ REQUIRED CHECKBOX GROUPS
            const checkboxRequired = ['q4[]','q6[]','q9[]'];

            checkboxRequired.forEach(name=>{
                if(!$(`input[name="${name}"]:checked`).length){
                    markError($(`input[name="${name}"]`).first());
                }
            });

            // ✅ CONDITIONAL VALIDATION

            // Q1 followup
            if($('input[name="q1"]:checked').val()==='Yes'){
                if(!$('input[name="q1_sub"]:checked').length){
                    markError($('input[name="q1_sub"]').first());
                }
            }

            // Q5 followup
            if($('input[name="q5"]:checked').val()==='Yes'){
                if(!$('input[name="q5_control"]:checked').length){
                    markError($('input[name="q5_control"]').first());
                }
                if(!$('input[name="q5_glp1"]:checked').length){
                    markError($('input[name="q5_glp1"]').first());
                }
            }

            // Q7 dialysis
            if($('input[name="q7"]:checked').val()==='Yes'){
                if(!$('input[name="q7_dialysis"]:checked').length){
                    markError($('input[name="q7_dialysis"]').first());
                }
            }

            // Q2 sub when Yes
            if($('input[name="q2"]:checked').val()==='Yes'){
                if(!$('input[name="q2_sub[]"]:checked').length &&
                !$('[name="q2_other"]').val()?.trim()){
                    markError($('input[name="q2_sub[]"]').first());
                } 
            }

            // Q3 sub when Yes
            if($('input[name="q3"]:checked').val()==='Yes'){
                if(!$('input[name="q3_sub[]"]:checked').length &&
                !$('[name="q3_other"]').val()?.trim()){
                    markError($('input[name="q3_sub[]"]').first());
                }
            }

            // Q10 sub when Yes
            if ($('input[name="q10"]:checked').val() === 'Yes') {
                const hasCheck =
                    $('input[name="q10_sub[]"]:checked').length > 0;
                const hasOther =
                    ($('[name="q10_other"]').val() || '').trim().length > 0;

                if (!hasCheck && !hasOther) {
                    markError($('input[name="q10_sub[]"]').first());
                }
            }

            // ❌ STOP if invalid
            if (!valid) {

                if (firstError && firstError.length) {
                    $('html,body').animate({
                        scrollTop: firstError.offset().top - 100
                    }, 400);
                }

                alert('Please answer all required questions.');
                return;
            }

            // ✅ AJAX SAVE
            let json=buildSurveyJSON();
            console.log(buildSurveyJSON()+"EnrollmentQuestion");
            $.ajax({
                url: '/ajax/save/enroll_question/' + $('#pid').val(),
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    question: json
                }, 
                success: function(res){
                    $('#saved').hide();
                    $('#success').show();
                },
                error: function(err){
                    alert('Submission failed');
                    console.log(err.responseText);
                }
            });

        });
    });
</script>

</body>
</html>