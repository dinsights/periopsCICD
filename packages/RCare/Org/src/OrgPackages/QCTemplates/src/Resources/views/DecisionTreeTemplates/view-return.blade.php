<?php
            
            function renderTree($treeObj,$lab,$val,$tree_id){
                $optCount = count((array)$treeObj);
                $allKeys = array_keys((array)$treeObj);
               //print_r(array_keys($allKeysOfEmployee));
                    foreach($allKeys as &$i){
                    //for($i=1; $i<= $optCount ; $i++) {
                    if(property_exists($treeObj,$i)){
                    $id = $val.''.$i;
                    if(strlen($id)>16){
                        $id = $id.'t';
                    }
                    //echo "<li><a href='#'>";
                    $label_str = str_replace("[q]","",$lab);
                    $label = $label_str."[opt][".$i."][val]";
					if(property_exists($treeObj->$i, 'qs') ){
						$c = count((array)$treeObj->$i->qs);
						$qtkey = array_keys((array)$treeObj->$i->qs);
						$co = $qtkey[$c-1];
						}
                    ?>
                    <li class="lrm<?php if($treeObj->$i->val != 'default yes'){ echo $id; } ?>"><a href="#" onclick="return false;"><div class="row form-group rm"><input type="hidden" value="<?php if(property_exists($treeObj->$i, 'qs') ){echo $co;}else{echo 0;}  ?>" id="qscount<?php echo $id; ?>">
                    <?php if($treeObj->$i->val == 'default yes'){  ?> <input type="hidden" name="{{$label}}" id="label" class="form-control col-md-7 offset-md-1" value="<?php  echo $treeObj->$i->val; ?>" >
                    <?php }else{ ?>
                        <textarea name="{{$label}}" id="label" class="form-control col-md-7 offset-md-1" ><?php  echo $treeObj->$i->val; ?></textarea> 
                    <?php } ?>
            <?php if($treeObj->$i->val != 'default yes'){ ?>
            <i type="button" style="color: #f44336;  font-size: 22px;" class="remove col-md-1 i-Remove" id="<?php echo $id; ?>"></i>
            <i class="col-md-1 offset-md-1 i-Add  as" id="addSubQuestion" onclick='addSubQuestion("<?php echo $id ; ?>","<?php echo $label ;?>","<?php echo $tree_id."".$val ; ?>")'    style="color: #2cb8ea;  font-size: 22px;" ></i><?php } ?> </div></a>
                    <?php 
                    //echo "<br>";
                    if(property_exists($treeObj->$i, 'qs') ){
                        //echo "<b>qs starts here </b><br>";  
                        $qtncount = count((array)$treeObj->$i->qs);
						$qtnkey = array_keys((array)$treeObj->$i->qs);
                        //echo "QtnCount". $qtncount;
                        $j = 1;
                        echo "<ul class='abc' id='appendsub_div".$id."'>";
						foreach($qtnkey as &$j){
                        //for($j=1; $j<= $qtncount; $j++) {
                            if(property_exists($treeObj->$i->qs,$j)){
                            $ids = $id.''.$j; 
                            $qs_label = str_replace("[val]","",$label);
                            $question_label = $qs_label."[qs][".$j."][q]";
                            $af_label = $qs_label."[qs][".$j."][AF]";
                            echo "<li class='question_tree' id='subquestion_tree".$ids."'><a href='#' onclick='return false;'>" ; ?>
                            <div class="appendedQuestion" id="appendedSubQuestion_<?php echo $ids; ?>" >
                                <div class="form-group" >
                                    <div class="row">	
                                        <?php if(property_exists($treeObj->$i->qs->$j, 'opt')){
										$qoptc = count((array)$treeObj->$i->qs->$j->opt);
										$optkeys = array_keys((array)$treeObj->$i->qs->$j->opt);
										$qoptcount = $optkeys[$qoptc-1];
										} else{ $qoptcount=0;} ?>
                                            <input type="hidden" value="<?php echo  $qoptcount; ?>" id="lbcount">
                                            <label class="col-md-4" id="label">Question <span id="questionCounter"></span> </label>
                                        
                                            <!--input type="text" name="}" class="form-control col-md-3 qt" value=""-->
                                            <textarea name="{{$question_label}}" class="form-control col-md-7 qt" >{{$treeObj->$i->qs->$j->q}}</textarea>
                                            <!-- <i class="i-Add col-md-2" id="addQuestion" style="color: #2cb8ea;  font-size: 22px;"></i> -->
                                    </div>   
                                </div>
                                <div class="form-group" id="dropdown">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label>Answer Type </label>
                                        </div>
                                        <!-- @selectanswerformat("question[q][1][answerFormat]",["id" => "answerFormat", "class" => "form-control custom-select col-md-3"]) -->
                                        <select class="custom-select col-md-7" name="{{$af_label}}" id="answerSubFormat_<?php echo $ids; ?>" onchange="getChild(this)"> 
                                            <option value="{{ 3 }}" <?php if($treeObj->$i->qs->$j->AF==3){echo 'selected';} ?>>Radio</option>
                                            <option value="{{ 2 }}" <?php if($treeObj->$i->qs->$j->AF==2){echo 'selected';} ?>>Textbox</option>
                                            <option value="{{ 5 }}" <?php if($treeObj->$i->qs->$j->AF==5){echo 'selected';} ?>>Textarea</option>
                                            <option value="{{ 1 }}" <?php if ($treeObj->$i->qs->$j->AF==1){echo 'selected';} ?>>Checkbox</option>
                                        </select>
                                    </div> 
                                </div>

                                <div class="form-group" id="labels">
                                    <div class="row labels_container" id="labels_subcontainer_<?php echo $ids; ?>">
                                    
                                                <label class="col-md-4">Response Content : </label> 
                                                <div class="col-md-1"> <i id="add<?php echo $ids; ?>" type="button" <?php if($treeObj->$i->qs->$j->AF==2 || $treeObj->$i->qs->$j->AF==5){ ?> onclick="addLabelsQue(this);" <?php }else{ ?> onclick="addLabels(this);" <?php } ?> class="add i-Add" style="color: #2cb8ea;  font-size: 22px;"></i></div>
                                                
                                    </div>  
                                    <div>
                                        <i class="queSubRemove i-Remove" id="{{$ids}}" onclick="questionRemove(this)" style="color: #f44336;  font-size: 22px;"></i>
                                    </div> 
                                </div>
                            </div>
                          
                          <?php  
                          
                          echo "</a>";
                          echo "<ul class='new-text-div'>";
                          if(property_exists($treeObj->$i->qs->$j, 'opt')){ renderTree($treeObj->$i->qs->$j->opt,$question_label,$ids,'subquestion_tree'); }
                          echo "</ul>";
                          echo "</li>";
                           // echo "<br>";
                           // echo "question ".$j. " AF: ".$treeObj->$i->qs->$j->AF ;                        
                           //echo "<br>";
                          // echo "===============================================================<br>";
                           
                        }
                    }
                        echo "</ul>";
                    }else{ echo "<ul class='abc' id='appendsub_div".$id."'></ul>";}
                    echo "</li>";
                   // echo "===============================================================<br>";
                   
                 }
                }    
                    
                   
            }   
            $check = $data;
            if($check != null){
                $queDatas = json_decode($data['question']); 
                $number = 0;
                foreach($queDatas->question as $key => $qdata){
                $queData = $qdata;
            
           
                            
                            //dd($key);
            ?>
                <div class="tree" id="decision_tree_content_<?php echo $key; ?>">
                    <ul>
                        <li class="question_tree" id="question_tree_<?php echo $key; ?>" style="margin-top:50px;">
                            <a href="#" onclick="return false;"><button type="button" class="btn btn-info" data-toggle="collapse" data-target="#demo">Question </button>
                            <div class="question_div" id="demo">
                                        <div class="form-group" id = "question">
                                            <div class="row">
                                            <?php
                                            if(property_exists($queData->qs, 'opt')){ 
                                                $c = count((array)$queData->qs->opt) ; 
                                                $allKeys = array_keys((array)$queData->qs->opt);
                                                $co = $allKeys[$c-1];
                                            }
                                            ?>
                                            <input type="hidden" value="<?php if(property_exists($queData->qs, 'opt')){ echo $co ; }else{echo 0;} ?>" id="lbcount">    
                                            <input type="hidden" value="0" id="count">
                                            <input type="hidden" value="0" id="subcounter">
                                                    <label class="col-md-2">Question  <span class="error">*</span></label>
                                                    <textarea name="DT[{{$key}}][qs][q]" class="form-control col-md-3 qt" >{{$queData->qs->q}}</textarea>
                                            </div>   
                                        </div>

                                        <div class="form-group" id="dropdown">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <label>Answer Format <span class="error">*</span></label>
                                                </div>
                                                <select class="custom-select col-md-3" name="DT[{{$key}}][qs][AF]" id="answerFormat" onchange="getChild(this)"> 
                                                    <option value="{{ 3 }}" <?php if ($queData->qs->AF==3){echo 'selected';} ?>>Radio</option>
                                                    <option value="{{ 2 }}" <?php if ($queData->qs->AF==2){echo 'selected';} ?>>Textbox</option>
                                                    
                                                    <option value="{{ 5 }}" <?php if ($queData->qs->AF==5){echo 'selected';} ?>>Textarea</option>
                                                    <option value="{{ 1 }}" <?php if ($queData->qs->AF==1){echo 'selected';} ?>>Checkbox</option>
                                                </select>
                                            </div> 
                                        </div>

                                        <div class="form-group" id="labels">
                                            <div class="row labels_container" id="labels_container_1">
                                                        <label class="col-md-2">Response Content </label>
                                                        <div class="col-md-1"><i id="add1" type="button" <?php if($queData->qs->AF==2 || $queData->qs->AF==5){ ?> onclick="addLabelsQue(this);" <?php }else{ ?> onclick="addLabels(this);" <?php } ?> class="add i-Add"  style="color: #2cb8ea;  font-size: 22px;"></i></div>
                                                        @if($number!=0)
                                                        <div>
                                                            <i class="queSubRemove i-Remove" id="<?php echo $key; ?>" onclick="nextQRemove(this)" style="color: #f44336;  font-size: 22px;"></i>
                                                        </div>
                                                        @endif
                                                        <!--div class="new-text-div col-md-10"></div-->
                                                    <!-- @text("label", ["id" => "label", "placeholder" => "Enter Label", "class" => "form-control col-md-3"]) -->
                                            
                                            </div>   
                                        </div>
                                    </div>
                                    </a>   
                            <ul  class="new-text-div">
                            <?php           
                                if(property_exists($queData->qs, 'opt')){ renderTree($queData->qs->opt,'DT['.$key.'][qs][q]',$key,'question_tree_');}              
                            ?> 
                                
                            </ul>
                        </li>
                    </ul>
                </div>

            <?php $number++; } ?>
            <input type="hidden" value="{{$number}}" id="counter1">
            <?php }else{ ?>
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
            <?php } ?>
