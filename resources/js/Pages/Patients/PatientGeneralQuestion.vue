<template>
  <loading-spinner :isLoading="isLoading"></loading-spinner>
  <div class="card">
      <form id="qualitymetrices_form" name="qualitymetrices_form" @submit.prevent="submitQualityForm">
          <div class="card-body">
              <input type="hidden" name="uid" :value="patientId"/>
              <input type="hidden" name="patient_id" :value="patientId" />
              <input type="hidden" name="start_time" value="00:00:00">
              <input type="hidden" name="end_time" value="00:00:00">
              
              <input type="hidden" name="stage_id" v-model="stageId">
              <input type="hidden" name="hid_stage_id" />
              <input type="hidden" name="form_name" value="qualitymetrices_form">
              <input type="hidden" name="timearr[form_start_time]" class="timearr form_start_time">
              <input type="hidden" name="m_id" :value="moduleId" />
              <input type="hidden" name="c_id" :value="componentId" />
              <input type="hidden" name="step_id" v-model="stepId">
              <!--input type="hidden" name="timearr[form_start_time]" class="timearr form_start_time" :value="time"-->
              <div class="alert alert-success" :style="{ display: showAlert ? 'block' : 'none' }">
                  <button type="button" class="close" data-dismiss="alert">x</button>
                  <strong> Question saved successfully! </strong><span id="text"></span>
              </div>

              <div v-for="(value, index) in templates" :key="index">
                 
                  <input type="hidden" :name="'stage_code['+index+']'" v-model="stepId">
                  <input type="hidden" :name="'template_id['+index+']'"  :value="value.id">
                  <input type="hidden" :name="'module_id['+index+']'" :value="moduleId" />
                  <input type="hidden" :name="'component_id['+index+']'" :value="componentId" />
                  <Render :index="index" :tree="value.tree" :id="value.id" :title="value.title" :template="value.template" />
              </div>
              <div class="alert alert-success" id="success-alert" :style="{ display: showAlert ? 'block' : 'none' }">
                  <button type="button" class="close" data-dismiss="alert">x</button>
                  <strong> Question saved successfully! </strong><span id="text"></span>
              </div>
          </div>
          <div class="card-footer">
              <div class="mc-footer">
                  <div class="row">
                      <div class="col-lg-12 text-right">
                          <button type="submit" id="save-question" class="btn btn-primary m-1"
                              :disabled="(timerStatus == 1) === true">Next</button>
                      </div>
                  </div>
              </div>
          </div>
      </form>
  </div>
</template>

<script>
import { reactive, ref, onMounted, computed } from 'vue';
import axios from 'axios';
import  Render from './Render.vue';
export default {
  props: {
      patientId: Number,
      moduleId: Number,
      componentId: Number
  },
  components: {
      Render
  },
  setup(props, {emit}) {
      const stageId = ref('');
      const stepId = ref('');
      const templates = reactive([]);
      const genQuestion = reactive([]);
      const question = ref('');
      const nextQuestion = reactive({});
      const decisionTree = ref([]);
      const answarForamte = ref('');
      const optionArray = reactive([]);
      const optionlength = ref('');
      const monthlyNotes =  ref('');
      const saveedTemplate = ref('');
      const isLoading = ref(false);
      const showAlert = ref(false);
      const currentMonth = ref(new Date().toLocaleString('default', { month: 'long' }));
      const months = ref([]);


      const getQuestions = async () => {
          try {
              const response = await fetch(`/ccm/get-master-question/${props.patientId}/${props.moduleId}/${props.componentId}/${stageId.value}/${stepId.value}/render`);
              if (!response.ok) {
                  throw new Error(`Failed to fetch template Question - ${response.status} ${response.statusText}`);
              }
              const datas = await response.json();
              const data = datas.question;
              const generalQuestion = datas.genQuestion;

              for (var i = 0; i < data.length; i++) {
                  decisionTree.value = JSON.parse(data[i].question);
                  monthlyNotes.value = generalQuestion.filter(q => q.template_id === data[i].id).map(q => q.monthly_notes).join('');
                  const temp = generalQuestion.filter(q => q.template_id === data[i].id).map(q => q.template).join('');
                  if(temp != ''){
                     saveedTemplate.value = JSON.parse(temp);
                  }else{
                    saveedTemplate.value = '';
                  }
                      const template = {
                          "tree" : decisionTree.value,
                          "id" : data[i].id,
                          "title" : data[i].doc_title,
                          "monthly_notes" : monthlyNotes.value,
                          "template" : saveedTemplate.value
                      };

                      templates.push(template);
              
              }


          } catch (error) {
              console.error('Error fetching Patient Preparation:', error.message);
          }
      }

      const submitQualityForm = async () => {
          isLoading.value = true;
          let myForm = document.getElementById('qualitymetrices_form');
          let formData = new FormData(myForm);
          axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
          try {
      const response = await axios.post('/ccm/saveGeneralQuestionRcare', formData);
      if (response && response.status == 200) {
                  showAlert.value = true;
                  isLoading.value = false;
                  setTimeout(() => {
                      showAlert.value = false;
                      emit('form-submitted');
                  }, 3000);
      }
              isLoading.value = false;
    } catch (error) {
              isLoading.value = false;
      if (error.response && error.response.status === 422) {
        formErrors.value = error.response.data.errors;
        
        console.log(error.response.data.errors);
      } else {
        // Handle other types of errors
        console.error('Error submitting form:', error);
        
      }
    }
      }

      
      onMounted(() => {
        stageId.value = 0;
        stepId.value = 0;        
        getQuestions();
      });

      return {
          stageId,
          templates,
          genQuestion,
          question,
          nextQuestion,
          decisionTree,
          answarForamte,
          optionArray,
          optionlength,
          stepId,
          monthlyNotes,
          saveedTemplate,
          isLoading,
          showAlert,
          currentMonth,
          months,
          getQuestions,
          submitQualityForm,
      }
  }

};
</script>