<div id='success'></div>
<div class="">
    <div class="col-lg-12 mb-3 mt-3 ">
        <div class="card grey-bg">
            <div class="card-body">             
                <div class="form-row">
                    <input type="hidden" name="hidden_id" id="hidden_id" value="{{$patient[0]->id}}">
                    <div class="col-md-12">
                        <div class="form-row"> 
                            <div class="col-md-4 right-divider">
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

                            <div class="col-md-4 right-divider">
                                <label data-toggle="tooltip" data-placement="right" title="Contact Number" data-original-title="Patient Phone No." for="Phone No">
                                    <i class="text-muted i-Old-Telephone"></i> : <b>{{ $patient[0]->country_code}} {{$patient[0]->mob}}</b></label> 
                                    <br>
                                <label for="CM" data-toggle="tooltip" data-placement="top" title="Email" data-original-title="Email">
                                    <b><i class="text-muted i-Talk-Man"></i></b>
                                     : {{ empty($patient[0]->email)? '':$patient[0]->email}}
                                </label>
                                <!-- <label data-toggle="tooltip" data-placement="right" id="basix-info-address" title="Address" data-original-title="Patient Address" for="Address" style="padding-right:2px;">
                                    <i class="text-muted i-Post-Sign"></i> : {{ $patient[0]->city}} {{ $patient[0]->state}} {{ $patient[0]->address}} {{ $patient[0]->zipcode}}</label>  -->
                            </div>

                            <div class="col-md-4 right">  
                                <label for="Practice" data-toggle="tooltip" data-placement="top" title="Practice" data-original-title="Patient Practice">
                                    <i class="text-muted i-Hospital"></i> : 
                                    {{empty($patient[0]->practices['name']) ? '' :  $patient[0]->practices['name']}}
                                </label><br>
                                <label for="surgeryDetails" data-toggle="tooltip" data-placement="top" title="surgeryDetails" data-original-title="Patient Surgery Details">
                                    <i class="text-muted i-ID-Card"></i>
                                     :{{ empty($patient_surgery->surgery_date) ? '' : date('m-d-Y', strtotime($patient_surgery->surgery_date)) }} |  {{ empty($patient_surgery->name) ? '' : $patient_surgery->name}}
                                </label>
                            </div>

                        </div>
                        
                    </div>
            </div> 
        </div>
    </div>
</div>

        