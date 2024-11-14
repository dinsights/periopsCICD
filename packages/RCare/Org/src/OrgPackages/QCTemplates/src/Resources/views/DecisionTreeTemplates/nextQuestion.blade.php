<div class="tree" id="decision_tree_content">
    <ul>
		<li class="question_tree" id="question_tree" style="margin-top:50px;">
			<a href="#" onclick="return false;"><button type="button" class="btn btn-info" data-toggle="collapse" data-target="#demo">Next Question</button>
            <div class="question_div" id="demo">
                        <div class="form-group" id = "question">
                            <div class="row">
                            <input type="hidden" value="0" id="lbcount">    
                            <input type="hidden" value="0" id="count">
                            <input type="hidden" value="0" id="subcounter">
                                    <label class="col-md-2">Question  <span class="error">*</span></label>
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
                            <div class="row labels_container" id="labels_container">
                                <label class="col-md-2">Response Content </label>
                                <div class="col-md-1"><i id="add1" type="button" onclick="addLabels(this);" class="add i-Add"  style="color: #2cb8ea;  font-size: 22px;"></i></div>
                                <i class="queSubRemove i-Remove" id="test" onclick="nextRemove(this)" style="color: #f44336;  font-size: 22px;"></i>
                            </div>   
                        </div>
                    </div>
                    </a>   
			<ul  class="new-text-div">
                
			</ul>
		</li>
	</ul>
</div>