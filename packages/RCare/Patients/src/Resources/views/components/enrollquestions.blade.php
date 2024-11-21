<div class="card">
    <div class="card-header">
        <h4>Health Questionnaire</h4>
    </div>
    <div class="card-body">
        <div class="mb-4 ">
            <label for="are-you-in-pain" class="col-md-12"><b>1 Do you have diabetes?</b></label>
            <div class="d-inline-flex mb-2 col-md-12">
                <span> <?php if($patient[0]->diabetes == 1){ echo "Yes"; }else if($patient[0]->diabetes == '0'){ echo "No"; }else{ echo ''; } ?></span>
            </div>
        </div>
        <div class="mb-4 ">
            <label for="are-you-in-pain" class="col-md-12"><b>2 Do you have high blood pressure?</b></label>
            <div class="d-inline-flex mb-2 col-md-12">
                <span><?php if($patient[0]->blood_presure == 1){ echo "Yes"; }else if($patient[0]->blood_presure == '0'){ echo "No"; }else{ echo ''; } ?></span>
            </div>
        </div>
        <div class="mb-4 ">
            <label for="are-you-in-pain" class="col-md-12"><b>3 Do you smoke?</b></label>
            <div class="d-inline-flex mb-2 col-md-12">
                <span><?php if($patient[0]->smoke == 1){ echo "Yes"; }else if($patient[0]->smoke == '0'){ echo "No"; }else{ echo ''; } ?> </span>
            </div>
        </div>
        <div class="mb-4 ">
            <label for="are-you-in-pain" class="col-md-12"><b>4 Are you currently taking any medications?</b></label>
            <div class="d-inline-flex mb-2 col-md-12">
                <span><?php if($patient[0]->any_medications == 1){ echo "Yes"; }else if($patient[0]->any_medications == '0'){ echo "No"; }else{ echo ''; } ?> </span>
            </div>
            <?php 
            if ($patient[0]->any_medications == 1) {
                echo "<b>Medication Name :</b>";
                
                $medicationList = '';
                foreach ($medication as $med) {
                    $medicationList .= $med['medications'] . ', ';
                }
                
                // Remove the trailing comma and add a period
                $medicationList = rtrim($medicationList, ', ') . '.';
                echo $medicationList;
            }
            ?>

        </div>
     </div>
</div> 