@extends('Theme::layouts.master')
@section('page-css')
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-tagsinput/1.3.6/jquery.tagsinput.min.css">
<script src="https://cdn.ckeditor.com/4.8.0/full-all/ckeditor.js"></script>
<style>
/*Now the CSS Created by R.S*/
* {margin: 0; padding: 0;}

.tree ul {
    padding-top: 20px; position: relative;
	
	transition: all 0.5s;
	-webkit-transition: all 0.5s;
	-moz-transition: all 0.5s;
}

.tree li {
	float: left; text-align: center;
	list-style-type: none;
	position: relative;
	padding: 20px 5px 0 5px;
	
	transition: all 0.5s;
	-webkit-transition: all 0.5s;
	-moz-transition: all 0.5s;
}

/*We will use ::before and ::after to draw the connectors*/

.tree li::before, .tree li::after{
	content: '';
	position: absolute; top: 0; right: 50%;
	border-top: 1px solid #ccc;
	width: 50%; height: 20px;
}
.tree li::after{
	right: auto; left: 50%;
	border-left: 1px solid #ccc;
}

/*We need to remove left-right connectors from elements without 
any siblings*/
.tree li:only-child::after, .tree li:only-child::before {
	display: none;
}

/*Remove space from the top of single children*/
.tree li:only-child{ padding-top: 0;width: 100%;}

/*Remove left connector from first child and 
right connector from last child*/
.tree li:first-child::before, .tree li:last-child::after{
	border: 0 none;
}
/*Adding back the vertical connector to the last nodes*/
.tree li:last-child::before{
	border-right: 1px solid #ccc;
	border-radius: 0 5px 0 0;
	-webkit-border-radius: 0 5px 0 0;
	-moz-border-radius: 0 5px 0 0;
}
.tree li:first-child::after{
	border-radius: 5px 0 0 0;
	-webkit-border-radius: 5px 0 0 0;
	-moz-border-radius: 5px 0 0 0;
}

/*Time to add downward connectors from parents*/
.tree ul ul::before{
	content: '';
	position: absolute; top: 0; left: 50%;
	border-left: 1px solid #ccc;
	width: 0; height: 20px;
}

.tree li a{
	border: 1px solid #ccc;
	padding: 5px 10px;
	text-decoration: none;
	color: #666;
	font-family: arial, verdana, tahoma;
	font-size: 11px;
	display: inline-block;
	
	border-radius: 5px;
	-webkit-border-radius: 5px;
	-moz-border-radius: 5px;
	
	transition: all 0.5s;
	-webkit-transition: all 0.5s;
	-moz-transition: all 0.5s;
    width: 100%;
}

/*Time for some hover effects*/
/*We will apply the hover effect the the lineage of the element also*/
.tree li a:hover, .tree li a:hover+ul li a {
	background: #c8e4f8; color: #000; border: 1px solid #94a0b4;
}
/*Connector styles on hover*/
.tree li a:hover+ul li::after, 
.tree li a:hover+ul li::before, 
.tree li a:hover+ul::before, 
.tree li a:hover+ul ul::before{
	border-color:  #94a0b4;
}
.badtag {
  border: solid 1px red !important;
  background-color: #d24a4a !important;
  color: white !important;
}

.badtag a {
  color: #ad2b2b !important;
}
.badtag span{
    background:none!important;
}
/*Thats all. I hope you enjoyed it.
Thanks :)*/

input#mandatory_module {
    width: 20px !important;
    height: 20px !important;
    border: 1px solid #ced4da !important;
    color: #777 !important;
};
</style>
@endsection

@section('main-content')

	<!--
We will create a family tree using just.
The markup will be simple nested lists
-->
<div class="breadcrusmb">

  <div class="row">
                <div class="col-md-11">
                   <h4 class="card-title mb-3">Add Decision Tree  Template</h4>
                </div>
                
                <!-- <div class="col-md-1">
                 <a class="float-right" href="listQuestionnaire" ><i class="add-icons i-Blinklist" data-toggle="tooltip" data-placement="top" title="Questionnaire Template"></i>&nbsp;<i class="plus-icons i-Add" data-toggle="tooltip" data-placement="top" title="Questionnaire Template"></i></a>  
                </div>  -->
              </div>
   <!-- ss -->             
</div>
<div class="separator-breadcrumb border-top"></div>
<div class="row mb-4">
    <div class="col-md-12 mb-4">
        <div class="card text-left">
            <div class="card-body">
            <div class="alert" style="display: none;">
                <button type="button" class="close" data-dismiss="alert">x</button>
                <strong class="user-msg"></strong><span id="text"></span>
            </div>
                <form class="" method="post" id="template-form" action="{{ route('save-dtemplate') }}"> 
                    @csrf        
                    <div class="row">
                                                
                    <div class="col-md-4 form-group mb-3">
                        <label for="clinic_select" class=""> Clinic </label>
                        @selectpracticesmulti("practice_id",["id"=>"practices", "class"=>"select2","multiple"=>"multiple"]) 
                    </div>
                  
                    <div class="col-md-4 form-group mb-3">
                        <label for="physician_select" class=""> Physician </label>
                        @selectprovidermulti("provider_id", ["id"=>"provider", "class"=>"select2", "multiple"=>"multiple"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="surgery_select" class=""> Surgery</label>
                        @selectsurgerymulti("surgery_id",["id"=>"surgery_name", "class"=>"select2","multiple"=>"multiple"])
                    </div>   

                    <div class="col-md-4 form-group mb-3">
                        <label class="">Content Title <span class="error">*</span></label>  
                        @text("content_title", ["id"=>"content_title"])
                        
                        <div><span class="cerror" style="display:none;color:red">Content Name Required</span></div>
                    </div>  
                    <div class="col-md-4 form-group mb-3">
                        <label class="">Sequence <span class="error">*</span></label>
                        <input type="number" class="form-control " name="sequence" id="sequence">  
                        
                        <div><span class="cerror1" style="display:none;color:red">Sequence Required</span></div>     
                    </div>
                    <!-- <div class="col-md-4 form-group mb-3">
                            <label>Surgery</label>
                            @selectsurgery("surgery", ["id" => "surgery"])
                     </div> -->
                    <!-- <div class="col-md-4 form-group mb-3">
                        <label class="">Template Title <span class="error">*</span></label>
                        <input type="text" class="form-control " name="template_title" id="template_title">       
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label class="">template prefix <span class="error">*</span></label>
                        <textarea class="form-control " name="template_prefix" id="template_prefix"></textarea>      
                    </div> -->
                           

                    <div class="col-md-4 form-group mb-3">
                        <label> Mandatory Module </label> <br>
                        <input type="checkbox" id="mandatory_module" name="mandatory_module">
                    </div> 
                            
                    <div class="col-md-2 offset-md-1" style="display:none"><label>Content Type <span class="error">*</span></label></div>
                        <select class="custom-select col-md-3" name="template_type" id="template_type"  style="display:none">
                                <option value="{{ 6 }}">Decision Tree</option>
                
                        </select>      
                    </div>  

                    <!-- <div class="form-group" >  
                        <div class="col-md-2"><span class="cerror" style="display:none;color:red">Content Name Required</span></div>
                    </div>   -->
                    <div class="form-group" style="display:none">
                        <div class="row"><label class="col-md-2">Module <span class="error">*</span></label>
                        <select class="custom-select col-md-3" name="module" id="module" >
                           
                            @foreach($service as $value)
                            <option value="{{ $value->id }}">{{ $value->module }}</option>
                            @endforeach
                        </select>
                        
                        <label class="col-md-2 offset-md-1">Sub Module<span class="error">*</span></label>
                        
                        <select class="custom-select col-md-3" name="sub_module" id="sub_module" >
                             <option selected>Choose One...</option>
                        
                        </select></div>
                    </div>
                    <div class="form-group" style="display:none">  
                        <div class="col-md-3 offset-md-4"><span class="merror" style="display:none;color:red">Select module</span></div>
                        <div class="col-md-2 offset-md-10"><span class="smerror" style="display:none;color:red">Select Sub module</span></div>
                    </div> 

                    <div class="form-group" style="display:none">
                        <div class="row">
                        <label class="col-md-2" id="stage_label" >Stage</label>
                            <select class="custom-select col-md-3" name="stage_id" id="stages"  >
            
                            </select>
                            <label class="col-md-2 offset-md-1">Step</label>
                                    @select("Step", "stage_code", [], ["id" => "stage_code", "class"=>"custom-select col-md-3 capital-first"])
                            
                        </div>
                    </div> 
                    <div class="form-group" style="display:none">  
                        <div class="col-md-3 offset-md-4"><span class="stageerror" style="display:none;color:red">Select Stage</span></div>
                        <div class="col-md-2 offset-md-10"><span class="steperror" style="display:none;color:red">Select Step</span></div> 
                    </div> 
                    <div class="form-group" style="display:none">
                        <div class="row">
                           

                        <label class="col-md-2 offset-md-1" >Months</label>
                            <div class="wrapMulDrop col-md-3">
                                <button type="button" id="multiDrop" class="multiDrop form-control col-md-12">Select month<i style="float:right;" class="icon ion-android-arrow-dropdown"></i></button>
                                    <ul>    
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[January]"  type="checkbox"><span class="">Jan</span><span class="checkmark"></span>            
                                            </label>
                                        </li>  
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[February]"  type="checkbox"><span class="">Feb</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[March]"  type="checkbox"><span class="">Mar</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[April]"  type="checkbox"><span class="">Apr</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[May]"  type="checkbox"><span class="">May</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[June]"  type="checkbox"><span class="">Jun</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[July]"  type="checkbox"><span class="">Jul</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[August]"  type="checkbox"><span class="">Aug</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[September]"  type="checkbox"><span class="">Sep</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[October]"  type="checkbox"><span class="">Oct</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[November]"  type="checkbox"><span class="">Nov</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                        <li>
                                            <label class="forms-element checkbox checkbox-outline-primary"> 
                                                <input class="" name ="months[December]"  type="checkbox"><span class="">Dec</span><span class="checkmark"></span>             
                                            </label>
                                        </li> 
                                    </ul>  
                            </div> 
                        </div>
                    </div> 
                    <div class="form-group">  
                        <div class="row">
                            <!--<div class="col-md-6 form-group mt-2 team-invite">
                                <label for="tags" class="">Enter Tags</label>
                                <input type="text" id='tags' name='tags' placeholder='enter tags here' size="30">
                                <br>
                                <p id='subtext'>You can enter multiple tags with comma</p>
                            </div>-->
                        </div>
                    </div>  
                    <hr>
                    <div class="form-group">  
                        <div class="row">
                            <div class="col-md-6 form-group mb-3" style="display: none;">
                                <label for="copy_from" class="">Copy Decision Tree From </label>
                                <select class="custom-select select2" name="copy_from" id="copy_from"  >

                                </select>
                            </div>
                        </div>
                    </div>
                    <label><b>Content</b></label>
                    <textarea name="content" id="editor" class="form-control content"></textarea>
                    <div id="editorError" class="invalid-feedback"></div>
            <input type='hidden' id='counter' value='1'>
<div class="tree" id="decision_tree_content">
    <ul>
		<li class="question_tree" id="question_tree_1">
			<a href="#" onclick="return false;"><button type="button" class="btn btn-info" data-toggle="collapse" data-target="#demo">Question </button>
            <div class="question_div" id="demo">
                        <div class="form-group" id = "question">
                            <div class="row">
                            <input type="hidden" value="0" id="lbcount">    
                            <input type="hidden" value="0" id="count">
                            <input type="hidden" value="0" id="subcounter">
                                    <label class="col-md-2">Question 1 <span class="error">*</span></label>
                                    <textarea name="DT[1][qs][q]" class="form-control col-md-3 qt" placeholder="Enter Question"></textarea>
                            </div>   
                            <div class="row"><span id="error" class="col-md-9" style="display:none;color:red">Please enter question</span></div>
                        </div>
                        <div class="form-group" id="dropdown">
                            <div class="row">
                                <div class="col-md-2">
                                    <label>Answer Format <span class="error">*</span></label>
                                </div>
                                <select class="custom-select col-md-3" name="DT[1][qs][AF]" id="answerFormat" onchange="getChild(this)"> 
                                    <option value="{{ 3 }}">Radio</option>
                                    <option value="{{ 2 }}">Textbox</option>
                                    <option value="{{ 5 }}">Textarea</option>
                                    <option value="{{ 1 }}">Checkbox</option>
                                </select>
                            </div> 
                        </div>

                        <div class="form-group" id="labels">
                            <div class="row labels_container" id="labels_container_1">
                                <label class="col-md-2">Response Content </label>
                                <div class="col-md-1"><i id="add1" type="button" onclick="addLabels(this);" class="add i-Add"  style="color: #2cb8ea;  font-size: 22px;"></i></div>
                            </div>   
                        </div>
                    </div>
                    </a>   
			<ul  class="new-text-div">
                
			</ul>
		</li>
	</ul>
</div>

<!-- <div class="tree" id="decision_tree_content_hidden"  class="tree" hidden>
    <ul>
		<li class="question_tree" id="question_tree_1">
			<a href="#" onclick="return false;"><button type="button" class="btn btn-info" data-toggle="collapse" data-target="#demo">Question </button>
            <div class="question_div" id="demo">
                        <div class="form-group" id = "question">
                            <div class="row">
                            <input type="hidden" value="0" id="lbcount">    
                            <input type="hidden" value="0" id="count">
                            <input type="hidden" value="0" id="subcounter">
                                    <label class="col-md-2">Question 1 <span class="error">*</span></label>
                                    <textarea name="DT[1][qs][q]" class="form-control col-md-3 qt" placeholder="Enter Question"></textarea>
                            </div>   
                            <div class="row"><span id="error" class="col-md-9" style="display:none;color:red">Please enter question</span></div>
                        </div>
                        <div class="form-group" id="dropdown">
                            <div class="row">
                                <div class="col-md-2">
                                    <label>Answer Format <span class="error">*</span></label>
                                </div>
                                <select class="custom-select col-md-3" name="DT[1][qs][AF]" id="answerFormat" onchange="getChild(this)"> 
                                    <option value="{{ 3 }}">Radio</option>
                                    <option value="{{ 2 }}">Textbox</option>
                                    <option value="{{ 5 }}">Textarea</option>
                                    <option value="{{ 1 }}">Checkbox</option>
                                </select>
                            </div> 
                        </div>

                        <div class="form-group" id="labels">
                            <div class="row labels_container" id="labels_container_1">
                                <label class="col-md-2">Response Content </label>
                                <div class="col-md-1"><i id="add1" type="button" onclick="addLabels(this);" class="add i-Add"  style="color: #2cb8ea;  font-size: 22px;"></i></div>
                            </div>   
                        </div>
                    </div>
                    </a>   
			<ul  class="new-text-div">
                
			</ul>
		</li>
	</ul>
</div> -->

<div class="tree" id="append_div">
</div>

<button type="button" class="btn btn-info" style="height: fit-content;" id="addNextQuestion">Add Question</button><br>
<div class="alert" style="display: none;">
    <button type="button" class="close" data-dismiss="alert">x</button>
    <strong class="user-msg"></strong><span id="text"></span>
</div>
<div class="card-footer">
    <div class="mc-footer">
        <div class="row">
            <div class="col-lg-12 text-right">
                <button type="submit" name="tree" class="btn  btn-primary m-1" onClick="return empty()">Save</button>
            </div>
        </div>
    </div>
</div>
</form>
            </div>
        </div>
    </div>
</div>           
	
@endsection
@section('page-js')

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-tagsinput/1.3.6/jquery.tagsinput.min.js"></script>
<script>

    // This will handle form submission
    $('form').submit(function (e) {
        
        e.preventDefault();  // Prevent the default form submission
        var pathArray = window.location.pathname.split('/');
        var url = window.location.protocol + "//" + window.location.host + "/" + pathArray[1] + "/save-dtemplate";
        console.log(url);
        // Create a new FormData object
        var formData = new FormData(this);

        // Collect selected practices
        var selectedPractices = [];
        $('#practices option:selected').each(function() {
            selectedPractices.push($(this).val());
        });

        // Check if "Select All Clinics" (value=0) is selected
        if (selectedPractices.includes('0')) {
            selectedPractices = ['0'];  // Reset the selectedPractices to ['0'] if Select All Clinics is selected
        }

        // Collect selected providers
        var selectedProvider = [];
        $('#provider option:selected').each(function() {
            selectedProvider.push($(this).val());
        });

        // Collect selected surgeries
        var selectedSurgery = [];
        $('#surgery_name option:selected').each(function() {
            selectedSurgery.push($(this).val());
        });

        // Append selected data to FormData
        formData.append("practice_id", selectedPractices);
        formData.append("provider_id", selectedProvider);
        formData.append("surgery_id", selectedSurgery);

        // Now, submit the form with FormData
        e.preventDefault();  // Prevent the default form submission
        $.ajax({
        type: 'POST',
            url: url,
            data: formData,
            processData: false, // Important to tell jQuery not to process data
            contentType: false, // Important to tell jQuery not to set contentType
            success: function(response) {
                if ($.trim(response) == 'success') {
                    $(".alert").removeClass('alert-danger');
                    $(".alert").addClass('alert-success');
                    $(".user-msg").text("Template saved successfully!");
                    $(".alert").show();
                    $('#template-form')[0].reset();
                    // // CKEDITOR.instances['editor'].setData(''); // Reset CKEditor content
                    $("#preloader").hide(); 
                    var redirect_url = "{{ route('patients-decisiontree-template') }}";  // Adjust based on your redirect URL
                    window.location = redirect_url;
                    }
                },
            error: function (error) {
                // Handle error response
                console.log('Error:', error);
                // Add error handling if needed (e.g., show an error message)
                
            }
    });
    });

    function getChild(id){
        var parentId = $(id).parents(".question_tree").attr("id");
        
        if(id.value==2 || id.value==5){
            $("#"+parentId).find("#lbcount").attr("value", 0);
            $("#"+parentId).find(".add").attr("onclick", 'addLabelsQue(this);');
            $("#"+parentId).find("li").remove();
            $("#"+parentId).find(".add").click();
        }else{
            $("#"+parentId).find(".add").attr("onclick", 'addLabels(this);');
            $("#"+parentId).find(".lrm").remove();
        }
        

    }
   
    var counters = 0;
function addLabels(obj){   
    
   
    var res = (obj.id).replace("add", ""); 
    
   
           // e.preventDefault();
           var parentId = $(obj).parents(".question_tree").attr("id");
           var name = $("#"+parentId).find("textarea.qt").prop("name");
          
           var lbel =  name.replace('[q]','');
           
           // $('<div/>').addClass( 'new-text-div' )
          // var count=parseInt($('#count').val());
           //var subcount=parseInt($('#subcounter').val()) + 1;
           //$('#subcounter').val(subcount);
           //$('#count').val(0);
           var QuestionVal =  $("#"+parentId).find(".qt").val();
           if(QuestionVal == '' || QuestionVal ==' '){
            $("#"+parentId).find("#error").show();
               return false;
           }else{
            $("#"+parentId).find("#error").hide();
           }
          
           var myid1 =  parseInt($("#"+parentId).find("#lbcount").attr("value"))+1;
           $("#"+parentId).find("#lbcount").attr("value", myid1);
           var myid = res+''+myid1;
           if(myid.length > 16){
               myid = myid+'t';
           };
           var label_name = lbel+'[opt]['+myid1+'][val]';

           $("#"+parentId).children(".new-text-div").append( $('<li class="lrm'+myid+'"><a href="#" onclick="return false;"><div class="row form-group rm"><input type="hidden" value="0" id="qscount'+myid+'"><input type="textbox" name="'+label_name+'" id="label" class="form-control col-md-7 offset-md-1"/> <i type="button" style="color: #f44336;  font-size: 22px;" class="lremove col-md-1 i-Remove" id='+myid+'></i><i class="col-md-1 offset-md-1 i-Add  as" id="addSubQuestion" onclick=addSubQuestion("'+myid+'","'+label_name+'","'+parentId+'")  style="color: #2cb8ea;  font-size: 22px;" ></i> </div><div class="row"><span id="lberror" class="col-md-12" style="display:none;color:red">Please enter label</span></div></a><ul class="abc" id="appendsub_div'+myid+'""></ul></li>'));
            var otherValue = $("#other_amount").val();
            // count++;
}
function addLabelsQue(obj){   
    
   
    var res = (obj.id).replace("add", ""); 
    
   
           // e.preventDefault();
           var parentId = $(obj).parents(".question_tree").attr("id");
           var name = $("#"+parentId).find("textarea.qt").prop("name");
          
           var lbel =  name.replace('[q]','');
           
           // $('<div/>').addClass( 'new-text-div' )
          // var count=parseInt($('#count').val());
           //var subcount=parseInt($('#subcounter').val()) + 1;
           //$('#subcounter').val(subcount);
           //$('#count').val(0);
          
           var myid1 =  parseInt($("#"+parentId).find("#lbcount").attr("value"))+1;
           $("#"+parentId).find("#lbcount").attr("value", myid1);
           var myid = res+''+myid1;
           if(myid.length > 16){
               myid = myid+'t';
           };
           var label_name = lbel+'[opt]['+myid1+'][val]';

           $("#"+parentId).children(".new-text-div").append( $('<li class="lrm"><a href="#" onclick="return false;"><div class="row form-group rm"><input type="hidden" value="0" id="qscount'+myid+'"><input type="hidden" name="'+label_name+'" value="default yes" id="label" class="form-control col-md-7 offset-md-1"/> </div><div class="row"><span id="lberror" class="col-md-12" style="display:none;color:red">Please enter question</span></div></a><ul class="abc" id="appendsub_div'+myid+'""></ul></li>'));
            var otherValue = $("#other_amount").val();
        addSubQuestion(myid,label_name,parentId);
            // count++;
}

function empty(){
    if($("#content_title").val()=='' || $("#content_title").val()==' '){
       $('.cerror').show();
        return false;
    }else{
        $('.cerror').hide();
    }
    if($("#sequence").val()=='' || $("#sequence").val()==' '){
       $('.cerror1').show();
        return false;
    }else{
        $('.cerror1').hide();
    }
    // if($('#module').val()==0){
    //     $('.merror').show();
    //     return false;
    // }else{ $('.merror').hide();}
    // if($('#sub_module').val()=='Select Sub Module'){
    //     $('.smerror').show();
    //     return false;
    // }else{ $('.smerror').hide();}
    // if($('#stages').val()=='Select Stage'){
    //     $('.stageerror').show();
    //     return false;
    // }else{ $('.stageerror').hide();}
    // if($('#stage_code').val()=='Select Stage Code'){
    //     $('.steperror').show();
    //     return false;
    // }else{ $('.steperror').hide();}
    
    var valid = true;
    $(".qt").each(function(){
        var parentId = $(this).parents(".question_tree").attr("id");
        if(this.value=='' && $('#'+parentId).parents(".lrm").find('#label').attr("value") != 'default yes'){
            //alert($('#'+parentId).parents(".lrm").find('#label').attr("value"));
            $("#"+parentId).find("#error").show();
            valid = false;
        }else{  $("#"+parentId).find("#error").hide();}
   })

   $("form input[type='textbox']").each(function(){
        var pId = $(this).parents("li").attr("class");
       if(this.value==''){
        $("."+pId).find("#lberror").show();
        valid = false;
       }else{$("."+pId).find("#lberror").hide();}
   })
   return valid;
    
}
/*
function addSubLabels(obj){   
           // e.preventDefault();
           var parentId = $(obj).parents(".question_tree").attr("id");
           var res = (obj.id).replace("add", ""); 
          // alert(parentId);
           // $('<div/>').addClass( 'new-text-div' )
           var count=parseInt($('#subcounter').val());
            $("#"+parentId).children(".new-text-div").append( $('<li class="lrm"><a href="#"><div class="row form-group rm"><input type="textbox" name="question[q]['+ count + '][label][]" id="label" class="form-control col-md-7 offset-md-1"/> <i type="button" style="color: #f44336;  font-size: 22px;" class="remove col-md-1 i-Remove"></i><i class="col-md-1 offset-md-1 i-Add  as" id="addSubQuestion" onclick="addSubQuestion('+count+');";  style="color: #2cb8ea;  font-size: 22px;" ></i> </div></a><ul class="class="abc" id="appendsub_div'+count+'""></ul></li>'));
            var otherValue = $("#other_amount").val();
            // count++;
         }  */

/*
$(document).on('click', 'i.queRemove', function( e ) {
        var count=parseInt($('#counter').val());
        var id = $(this).parents( 'div.appendedQuestion' ).find('.labels_container').attr("id");
        var c =  id.substring(id.length- 1);
       if(count==c){
        var countvalue=parseInt($('#counter').val()) - 1;
            $('#counter').val(countvalue);
        e.preventDefault();
            $(this).parents( 'ul.appendedul' ).remove();
       }else{
           alert('Cant remove intermediate question');
       }
           
    });   */   
   // $(".queSubRemove").click(function(){
  //alert("The paragraph was clicked.");
//});


$(document).on('click', 'i.lremove', function( e ) {
        e.preventDefault();
        //alert($('li.lrm'+this.id).parents(".question_tree").attr("id"));
        //$(this).parents( 'li.lrm'+this.id ).remove();
        var parentId = $('.lrm'+this.id).parents(".question_tree").attr("id");
        var myid1 = parseInt($("#"+parentId).find("#lbcount").attr("value"))-1;
        $("#"+parentId).find("#lbcount").attr("value", myid1);
        $(this).parents( 'li.lrm'+this.id ).remove();
});    
    



$('#addNextQuestion').on('click', function( e ) {
        $.ajax({
        url: "next-question",
        success: function (data) {  
            template = $(data);
            var count1=parseInt($('#counter').val()) + 1;
            //for copy decision tree 
            var count2=parseInt($('#counter1').val()) + 1;

            var count = count2 > 1 ? count2 : count1;
            // console.log(count1);
            // console.log(count2);
            // console.log(count);
            
            $('#counter').val(count);
            template.find('.question_tree').attr('id', 'question_tree_'+count);
            template.find('.tree').attr('id', 'decision_tree_content_'+count);
            //template.find('.btn-info').attr('data-target', '#appendedQuestion_'+count);
            //template.find('.appendedQuestion').attr('id', 'appendedQuestion_'+count);           
            template.find('.qt').attr('name', "DT["+count+"][qs][q]");
            //template.find('#question').attr('id', 'question_'+count);
            template.find('#answerFormat').attr('name', "DT["+count+"][qs][AF]");
            template.find('#answerFormat').attr('id', 'answerFormat'+count);
            // $('#label').attr('name', "question[q]["+count+"][label]");
            // $('#label').attr('id', 'label_'+count);

            template.find('.labels_container').attr('id', 'labels_container_'+count);
            template.find('.add').attr('id', 'add'+count);
            template.find('.add').attr('id', 'add'+count);
            template.find('.queSubRemove').attr('id', count);
            template.find('#questionCounter').text(count);
            // template.find('#label').attr('value', ''+count);
            // alert((template).html());
            $("#append_div" ).append(template);
            $('#removeButton').show(); },
        dataType: 'html'
        });
        
    });
   
function questionRemove(obj){

    if($('li#subquestion_tree'+obj.id).parents('li.lrm').find('#label').attr('value')=='default yes'){
        $('li#subquestion_tree'+obj.id).parents('li.lrm').remove();
    }else{
        $(obj).parents( 'li#subquestion_tree'+obj.id ).remove();
    }
    
}

function nextRemove(obj){
    $("#"+obj.id).parents('#decision_tree_content').remove();
}

function addSubQuestion(valOfCount,labelname,lbid) {
    //alert($("#question_tree_1").find(.'#qscount').attr('value'));
    if($("#"+lbid).find('select').val() == '1')
    {
        return false;
    }    
    $.ajax({
        url: "dynamic-template-decision",
        success: function (data) {  
            template = $(data);
            var count=parseInt($("#"+lbid).find('#qscount'+valOfCount).attr('value')) + 1;
           if($(".lrm"+valOfCount).find('#label').val()=='' || $(".lrm"+valOfCount).find('#label').val()==' '){
                $(".lrm"+valOfCount).find('#lberror').show();
                return false;
            }else{
                $(".lrm"+valOfCount).find('#lberror').hide();
            }
            $("#"+lbid).find('#qscount'+valOfCount).attr('value', count);
            //$('#count').val(count);
            //alert(count);
            var label  =  labelname.replace('[val]','');
            var label_question = label+'[qs]['+count+'][q]';
            var label_af = label+'[qs]['+count+'][AF]';
            //alert($('#addSubQuestion').prev("input").attr("name"));
            //var count=parseInt($('#count').val()) + 1;
            //var subcount
            //template.find('.question_tree_list').attr('id', 'addtree_'+valOfCount);
            
            template.find('.btn-info').attr('data-target', '#appendedSubQuestion_'+valOfCount+''+count);
            template.find('.appendedQuestion').attr('id', 'appendedSubQuestion_'+valOfCount+''+count);           
            template.find('#question').attr('name', label_question);
            template.find('#question').attr('id', 'question_'+valOfCount);
            template.find('#answerFormat').attr('name', label_af);
            template.find('#answerFormat').attr('id', 'answerSubFormat_'+valOfCount+''+count);
            // $('#label').attr('name', "question[q]["+count+"][label]");
            // $('#label').attr('id', 'label_'+count);

            template.find('.labels_container').attr('id', 'labels_subcontainer_'+valOfCount+''+count);
            template.find('.add').attr('id', 'add'+valOfCount+''+count);
            template.find('.queSubRemove ').attr('id', valOfCount+''+count);
            // template.find('#questionCounter').text(valOfCount+''+count);
            // template.find('#label').attr('value', ''+count);
            var valOfdiv = valOfCount;
            $("#appendsub_div"+valOfdiv ).append('<li class="question_tree" id="subquestion_tree'+valOfCount+''+count+'"></li>');
            $("#subquestion_tree"+valOfCount+''+count).append(template);
            $('#removeButton').show(); },
        dataType: 'html'
        });
        
       
}

function copyform(selectedPractices, selectedProvider, selectedSurgery) {
    console.log("incopyfuntion123");
    $.ajax({
        url: "{{ url('/patients/get-copy-from-options') }}", // Replace this with the actual URL for the 'copy_from' options
        type: "POST",
        data: {
            practice_ids: selectedPractices, // Pass selected practices (or null)
            provider_ids: selectedProvider, // Pass selected provider (or null)
            surgery_id: selectedSurgery, // Pass selected surgery (or null)
            _token: "{{ csrf_token() }}"
        },
        success: function (data) {
            var copyFromDropdown = $('#copy_from');
            var selectedOption = copyFromDropdown.val(); // Get the currently selected option value before clearing
            
            copyFromDropdown.empty(); // Clear existing options
            copyFromDropdown.append('<option value="0">Select Copy Decision Tree From</option>');

            var newSelectedOption = null;

            $.each(data, function (index, option) {
                // Append the new option to the dropdown
                if (option.content_title) {
                    copyFromDropdown.append('<option value="' + option.id + '">' + option.content_title + '</option>');
                    
                    // Check if the previously selected option exists in the new options
                    if (option.id == selectedOption) {
                        newSelectedOption = option.id; // Mark it as the new selected option if found
                    }
                } else {
                    console.log('Missing content_title for id: ' + option.id);  // Log missing titles
                }
            });

            // If the previously selected option exists in the new options, set it as selected
            if (newSelectedOption) {
                copyFromDropdown.val(newSelectedOption); // Set the selected option
            }

            copyFromDropdown.trigger('change'); // Refresh select2 if needed
        }
    });
}


    $(document).ready(function(){        
        var module_id    = '{{ getPageModuleName() }}';
        $("#module").val(module_id);
        util.updateSubModuleList(parseInt(module_id), $("#sub_module"));
        util.getToDoListData(0, {{getPageModuleName()}});
        $('#tags').tagsInput({
        'width': 'auto',
        'delimiter': ',',
        'defaultText': 'Enter Tag',
        onAddTag: function(item) {
            $($(".tagsinput").get(0)).find(".tag").each(function() {
            if (!ValidateEmail($(this).text().trim().split(/(\s+)/)[0])) {
                $(this).addClass("badtag");
            }
            });
        },
        'onChange': function(item) {
                $($(".tagsinput").get(0)).find(".tag").each(function() {
            if (!ValidateEmail($(this).text().trim().split(/(\s+)/)[0])) {
                $(this).addClass("badtag");
            }
            });
        }

        });

        $('#practices').on('change', function () {
                var selectedPractices = $(this).val(); // Get selected practice IDs

                var selectedSurgery = $('#surgery_name').val() || null; 
                var selectedPracticesifnull = $(this).val() || null; 
                var selectedProvider =$('#provider').val() || null; 

                // copyform(selectedPracticesifnull, selectedProvider, selectedSurgery);

                $.ajax({
                    url: "{{ url('/org/get-practices-provider') }}",
                    type: "POST",
                    data: {
                        practice_ids: selectedPractices,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (data) {
                        console.log(data);
                        var providerDropdown = $('#provider');
                        providerDropdown.empty(); // Clear existing options

                        providerDropdown.append('<option value="0">Select all Physicians</option>');

                        
                        $.each(data, function (index, provider) {
                            if (provider.users_physician === null) {
                                console.log("Skipping provider due to null users_physician:", provider);
                                return true; // Continue to the next iteration
                            }

                            console.log("Adding provider:", provider);  
                            providerDropdown.append('<option value="' + provider.id + '">' + provider.users_physician.f_name + ' ' + provider.users_physician.l_name + '</option>');
                        });

                        providerDropdown.trigger('change'); // Refresh select2 if needed
                    }
                });
        });

        $('#provider').on('change', function () {
                var selectedProvider = $(this).val(); // Get selected practice IDs

                var selectedSurgery = $('#surgery_name').val() || null; 
                var selectedPractices = $('#practices').val() || null; 
                var selectedProviderifnull =$(this).val() || null; 

                // copyform(selectedPractices, selectedProviderifnull, selectedSurgery);
                if(selectedProvider){
                $.ajax({
                    url: "{{ url('/org/get-providers-surgery') }}",
                    type: "POST",
                    data: {
                        provider_ids: selectedProvider,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (data) {
                        var surgeryDropdown = $('#surgery_name');
                        surgeryDropdown.empty(); // Clear existing options

                        surgeryDropdown.append('<option value="0">Select all Surgery</option>');

                        $.each(data, function (index, surgery) {
                            surgeryDropdown.append('<option value="' + surgery.id + '">' + surgery.name  + '</option>');
                        });

                        surgeryDropdown.trigger('change'); // Refresh select2 if needed
                    }
                });
                }
            });

             
        $('#surgery_name').on('change', function () {
            var selectedSurgery = $(this).val() || null; 
            var selectedPractices = $('#practices').val() || null; 
            var selectedProvider = $('#provider').val() || null; 

            //copyform(selectedPractices, selectedProvider, selectedSurgery);
        });
    });      

    function ValidateEmail(mail) {
  if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(mail)) {
    return (true)
  }
  return (false)
}


    $("[name='module']").on("change", function () {
        util.updateSubModuleList(parseInt($(this).val()), $("#sub_module"));
    });

    $("[name='sub_module']").on("change", function () {
        var module_id    = '{{ getPageModuleName() }}';
        util.updateStageList(parseInt($(this).val()), $("#stages"));
        util.updateTemplateLists(module_id, parseInt($(this).val()), $("#copy_from"), 6);
    });

    $("[name='stage_id']").on("change", function () {
        util.updateStageCodeList(parseInt($(this).val()), $("#stage_code"));
    });

    $("[name='copy_from']").on("change", function () {  console.log("inonchangefuntion");
        // var originalDecisionTreeContent = $('#decision_tree_content_hidden').html();
        
        var templateid = parseInt($(this).val());
        console.log(templateid);
        // if (templateid === 0) { 
            // $('#decision_tree_content').html(originalDecisionTreeContent);
            // return; // Do not run the AJAX request for id=0
        // }

        var templatetype = $("#template_type").val();
        $('#decision_tree_content').html('');
        var url = '/ccm/render-template';
        $.ajax({
					url: url, 
					type: 'POST',
					data:{"_token": "{{ csrf_token() }}", id:templateid, type:templatetype},
					dataType:"JSON",
					success : function(response) {
                        $('#decision_tree_content').append(response.html);
					}
				});
    });
     //Multiple Dropdown Select
     $('.multiDrop').on('click', function (event) { 
        event.stopPropagation();
        $(this).next('ul').slideToggle();
    });

    $(document).on('click', function () {
        if (!$(event.target).closest('.wrapMulDrop').length) {
            $('.wrapMulDrop ul').slideUp();
            // $('#drpdwn_task_notes').hide(); //hide notes 
        }
    }); 
    
    $('.wrapMulDrop ul li input[type="checkbox"]').on('change', function () {
        var x = $('.wrapMulDrop ul li input[type="checkbox"]:checked').length;
        // alert(x);
        if (x != "") {
            $('.multiDrop').html(x + " " + "selected");
        } else if (x < 1) {
            $('.multiDrop').html('Select month<i style="float:right;" class="icon ion-android-arrow-dropdown"></i>');
        }
    });

</script>
@endsection