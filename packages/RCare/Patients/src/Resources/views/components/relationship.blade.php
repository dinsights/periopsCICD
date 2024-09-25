<?php

    $rmodule_id = getPageModuleName();
    $rsubmodule_id = 87;
    $patient_id = $patient[0]->pid;
?>

    {{ getSavedQuestion($rmodule_id, $patient_id, 0, 0) }}


