@extends('Theme::layouts_2.to-do-master')
@section('page-css')
    <style> 
        .disabled { 
            pointer-events: none; 
            cursor: default; 
        } 
    </style>
@endsection
<?php 
        if(isset($patient) && count($patient)>0){ 
            $patient_id = $patient[0]->pid;
    ?>
@section('main-content')

<div class="separator-breadcrumb "></div>
    <input type="hidden" id="patient_id" name="patient_id" value="{{ $patient_id }}">
      <div class="row text-align-center">
        @include('Theme::layouts_2.flash-message')  
        @csrf
        <div class="col-md-12">
           <div class="card">
                <div class="card-body">
                    <label data-toggle="tooltip" data-toggle="tooltip" data-placement="top" title="Name">
                    <i class="text-muted i-Doctor"></i> :  {{$patient[0]->fname}} {{$patient[0]->lname}} {{$patient[0]->suffix}}</label><br/>
                    <label data-toggle="tooltip" title="DOB" data-original-title="Patient DOB" for="dob">{{ date('m-d-Y', strtotime($patient[0]->dob)) }}</label>  |
                    <label data-toggle="tooltip" title="Gender" data-original-title="Patient Gender" for="gender"> 
                    <?php  if ($patient[0]->gender == 0){
                        echo "Male";
                    }else if($patient[0]->gender == 1){
                        echo "Female"; 
                    }else if($patient[0]->gender == 2){
                        echo "Other";
                    }else {
                        echo "Prefer Not to Say";
                    }?>
                    </label>
                </div>  
            </div> 

    </div>
</div>
<div id="app"></div>
@endsection
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/datatables.script.js')}}"></script>
<script src="{{asset('assets/js/tooltip.script.js')}}"></script>

@section('page-js')
    <!-- <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>    cmnt on 15thNov21 -->
     
    <!-- added on 15thnov21 -->
    <script src="{{asset(mix('assets/js/laravel/patientEnrollment.js'))}}"></script>
    <script type="text/javascript">
        $(document).ready(function(){
           
        });

    </script>
@endsection

<?php }else{ ?>
<!-- include("Ccm::monthly-monitoring.sub-steps.no-patient") -->
<?php } ?>