<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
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
</style>
</head>

<body>
<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-body">
        <h4 class="mb-4 text-primary">Patient Medical History Survey</h4>
        <form id="surveyForm">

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
            <textarea name="q2_other" placeholder="Please specify"></textarea>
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
            <label><input type="checkbox" name="q3_sub[]" value="CABG"> CABG</label><br>
            <label><input type="checkbox" name="q3_sub[]" value="Angioplasty"> Angioplasty</label><br>
            <label><input type="checkbox" name="q3_sub[]" value="Pacemaker"> Pacemaker</label><br>

            <label><input type="checkbox" class="other-toggle" data-target="#q3_other"> Other</label>
            <div id="q3_other" style="display:none">
            <textarea name="q3_other" placeholder="Please specify"></textarea>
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
            <b>6. Breathing conditions</b><br>
            <label><input type="checkbox" name="q6[]" value="COPD"> COPD</label><br>
            <label><input type="checkbox" name="q6[]" value="Asthma"> Asthma</label><br>
            <label><input type="checkbox" name="q6[]" value="Sleep Apnea"> Sleep Apnea</label><br>

            <label><input type="checkbox" class="other-toggle" data-target="#q6_other"> Other</label>
            <div id="q6_other" style="display:none">
            <textarea name="q6_other"></textarea>
            </div>
            </div>

            <!-- ================= Q7 ================= -->
            <div class="question">
            <b>7. Do you have kidney disease?</b><br>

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
            <b>8. Do you have liver disease?</b><br>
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
            <textarea name="q10_other"></textarea>
            </div>
            </div>
            </div>

            <!-- ================= Q11–Q15 ================= -->
            <div class="question"><b>11. Blood thinner?</b><br>
            <label><input type="radio" name="q11" value="Yes"> Yes</label>
            <label><input type="radio" name="q11" value="No"> No</label>
            </div>

            <div class="question"><b>12. Immunosuppressive medications?</b><br>
            <label><input type="radio" name="q12" value="Yes"> Yes</label>
            <label><input type="radio" name="q12" value="No"> No</label>
            </div>

            <div class="question"><b>13. Chronic pain history?</b><br>
            <label><input type="radio" name="q13" value="Yes"> Yes</label>
            <label><input type="radio" name="q13" value="No"> No</label>
            </div>

            <div class="question"><b>14. Elective outpatient orthopedic surgery?</b><br>
            <label><input type="radio" name="q14" value="Yes"> Yes</label>
            <label><input type="radio" name="q14" value="No"> No</label>
            </div>

            <div class="question"><b>15. Problems with anesthesia?</b><br>
            <label><input type="radio" name="q15" value="Yes"> Yes</label>
            <label><input type="radio" name="q15" value="No"> No</label>
            </div>

            <button type="button" id="saveBtn">Save JSON</button>

        </form>
        </div>
    </div>
</div>

<pre id="output"></pre>


<script>
$(function(){

$('.toggle').on('change', function(){
    let target=$(this).data('target');
    if($(this).val()==='Yes'){
        $(target).slideDown();
    }else{
        $(target).slideUp();
        $(target).find('input,textarea').prop('checked',false).val('');
    }
});

$('.other-toggle').on('change', function(){
    $($(this).data('target')).toggle(this.checked);
});

$('#saveBtn').click(function(){
    let data=$('#surveyForm').serializeArray();
    let json={};
    data.forEach(x=>{
        if(json[x.name]){
            if(!Array.isArray(json[x.name])) json[x.name]=[json[x.name]];
            json[x.name].push(x.value);
        }else json[x.name]=x.value;
    });
    $('#output').text(JSON.stringify(json,null,2));
});

});
</script>

</body>
</html>