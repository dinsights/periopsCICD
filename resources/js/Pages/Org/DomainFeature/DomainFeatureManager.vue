<template>
<LayoutComponent ref="layoutComponentRef" >
    <div>
      <loading-spinner :isLoading="isLoading"></loading-spinner>
      <div class="breadcrusmb">
        <div class="row" style="margin-top: 10px">
          <div class="col-md-8">
            <h4 class="card-title mb-3">Domain Features</h4>
          </div>
          <div class="form-group col-md-4"></div>
        </div>
      </div>
      <div class="separator-breadcrumb border-top"></div>
      <div id='success'></div>
      <div class="row mb-4">
        <div class="col-md-12 mb-4">
          <div class="card text-left">
            <div class="card-body">
                <AgGridTable :rowData="passRowData" :columnDefs="columnDefs"/>
            </div>
          </div> <!--End of card-->
        </div>
      </div>

    </div>	
  </LayoutComponent>

  <Head>
    <title>{{ title }}</title>
    <meta name="description" content="Worklist listing page" />
  </Head>
</template>

<script>
import {
  reactive,
  ref,
  onMounted,
  computed,
  watch,
  AgGridTable,
  onBeforeMount,
  Head
} from '../../commonImports';
import LayoutComponent from '../../LayoutComponent.vue'; 
import PatientStatus from '../../Modals/PatientStatus.vue';


export default {
  props: {
      moduleId: Number,
      componentId: Number,
    },
  components: {
    LayoutComponent,
    PatientStatus,
    AgGridTable,
    Head
},
  setup(props) {
    const title = 'WorkList ';
    const { callExternalFunctionWithParams } = PatientStatus.setup();
    const layoutComponentRef = ref(null);
    const passRowData = ref([]);
    const isLoading = ref(false);
    const tableInstance = ref(null); 
    const showModal = ref(false);
    const selectedPractice = ref(null);
    const selectedPatients = ref(null);
    const practices = ref([]);
    const patients = ref([]);
    const selectedOption = ref(null);
    const timeValue = ref('00:20:00');
    const activedeactivestatus = ref(null);
    const patientsmodules = ref('3');
  

    const practice_id = computed(() => selectedPractice.value);
    const patient_id = computed(() => selectedPatients.value);
    const module_id = computed(() => patientsmodules.value);
    const timeoption = computed(() => selectedOption.value);
    const time = computed(() => (timeValue.value === '' ? null : timeValue.value));
    const activedeactivestatusComputed = computed(() =>
      activedeactivestatus.value === '' ? null : activedeactivestatus.value
    );

    const PatientStatusRef = ref();
    
    onBeforeMount(() => {
      document.title = 'Worklist | Renova Healthcare';
       fetchPractices();
        fetchPatients();
    });

    onMounted(async () => {
      fetchUserFilters();
    });


    const customCellRenderer = (params) => {
      const row = params.data;
      if (row && row.action) {
        return row.action; 
      } else {
        return ''; 
      }
    };


    const customCellRendererstatus = (params) => {
      const row = params.data;
      if (row && row.activedeactive) {
        return row.activedeactive; 
      } else {
        return ''; 
      }
    };

    const columnDefs = ref([
      {
        headerName: 'Sr. No.',
        valueGetter: 'node.rowIndex + 1',     flex: 1
      },
      { headerName: 'Feature Name', field: 'pppracticeemr'},
      { headerName: 'Feature value', field: 'pppracticeemr'},

      {
    headerName: 'Created By',
    field: 'full_name',
    cellRenderer: function (params) {
        const row = params.data;
        const camelCaseFullName = row.full_name.split(' ').map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()).join(' ');
        return `<div style="display: flex; align-items: center;">
                    <span style="margin-left: 4px;">${camelCaseFullName}</span>
                </div>`;
    },
    flex: 2
},
      
      { headerName: 'Action', field: 'action', cellRenderer: customCellRenderer, },
      
    ]);

    watch(selectedPractice, (newPracticeId) => {
      fetchPatients(newPracticeId);
    });

    const callExternalFunctionClick = (pid, pstatus) => {
      PatientStatusRef.value.openModal();
      callExternalFunctionWithParams(pid, pstatus);
    };

    const fetchPractices = async () => {
      try {
        const response = await fetch('../org/practiceslist');
        if (!response.ok) {
          throw new Error('Failed to fetch practices');
        }
        const data = await response.json();
        practices.value = data; 
      } catch (error) {
        console.error('Error fetching practices:', error);
      }
    };

    const fetchPatients = async (practiceId) => {
      try {
        if (practiceId === undefined) {
          return;
        }

        if(!practiceId){
          practiceId = null;
        }
        
        const response = await fetch('/patients/ajax/patientlist/' + practiceId + '/patientlist');
       if (!response.ok) {
          throw new Error('Failed to fetch patients');
        }
        const data = await response.json();
        patients.value = data; 
        return Promise.resolve(data);
      } catch (error) {
        console.error('Error fetching patients:', error);
        return Promise.reject(error);
      }
    };

    let pratices, patents, patentsmodules, tmeoption, tme, actvedeactivestatus;
    const fetchUserFilters = async () => {
      try {
        const response = await fetch('/patients/getuser-filters');
        const data = await response.json();  
         getPatientList(
          data.practice,
           data.patient,
           patientsmodules.value,
         data.timeoption,
          data.time,
           data.patientstatus
        );
        selectedPractice.value = data.practice;
        patientsmodules.value = patientsmodules.value;
          selectedOption.value = data.timeoption;
          timeValue.value = data.time;
          activedeactivestatus.value = data.patientstatus;
          selectedPatients.value = data.patient;
      } catch (error) {
        console.error('Error fetching user filters:', error);
      }
    };

    const handleChange = async () => {
      if (selectedOption.value === '4') {
        timeValue.value = '00:00:00';
      } else {
        timeValue.value = '00:20:00'; 
      }
    };

    const handleSubmit = async () => {
      try {
        isLoading.value = true;
         getPatientList(
          selectedPractice.value === '' ? null : selectedPractice.value,
          selectedPatients.value === '' ? null : selectedPatients.value,
          patientsmodules.value === '' ? null : patientsmodules.value,
          selectedOption.value === '' ? null : selectedOption.value,
          timeValue.value === '' ? null : timeValue.value,
          activedeactivestatus.value === '' ? null : activedeactivestatus.value
        );
         saveFilters();

      } catch (error) {
        console.error('Error fetching data:', error);
      }
    };

    const patientReloadFn = async ()=> {
      getPatientList(
        selectedPractice.value === '' ? null : selectedPractice.value,
          selectedPatients.value === '' ? null : selectedPatients.value,
          patientsmodules.value === '' ? null : patientsmodules.value,
          selectedOption.value === '' ? null : selectedOption.value,
          timeValue.value === '' ? null : timeValue.value,
          activedeactivestatus.value === '' ? null : activedeactivestatus.value
        );
    };

    const saveFilters = async () => {
      try {
        pratices = selectedPractice.value || null;
        patents = selectedPatients.value || null;
        patentsmodules = patientsmodules.value || null;
        tmeoption = selectedOption.value || null;
        tme = timeValue.value || null;
        actvedeactivestatus = activedeactivestatus.value || null;
        if (!patents) {
          
          patents = null;
        }
        if (!pratices) {
          pratices = null;
        }
        if(!actvedeactivestatus){
          actvedeactivestatus = null;
        }
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const response = await fetch(`/patients/worklist/saveuser-filters/${pratices}/${patents}/${patentsmodules}/${tmeoption}/${tme}/${actvedeactivestatus}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json', 
            'X-CSRF-TOKEN': csrfToken, 
          },
        });
        if (response.ok) {
        } else {
          console.error('Failed to save user filters:', response.statusText);
        }
      } catch (error) {
        console.error('Error saving user filters:', error);
      }
    };

    const handleReset = async () => {
      selectedPractice.value = "";
      selectedPatients.value = "";
    }

    const getPatientList = async (practice_id, patient_id, module_id, timeoption, time, activedeactivestatus) => {
  try {
 
        if (!patient_id) {
          patient_id = null;
        }
      const response = await fetch(`/patients/worklist/${practice_id}/${patient_id}/${module_id}/${timeoption}/${time}/${activedeactivestatus}`);
      if (!response.ok) {
        throw new Error('Failed to fetch patient list');
      }
      const data = await response.json();
      const processedData = data.data.map(row => ({
    ...row,
    full_name: [row.pfname, row.pmname, row.plname].filter(Boolean).join(' ')
}));

      passRowData.value = processedData || [];
      isLoading.value = false;
  } catch (error) {
    console.error('Error fetching patient list:', error);
    isLoading.value = false;
  }
};


    return {
      patientReloadFn,
      PatientStatusRef,
      columnDefs,
      isLoading,
      tableInstance,
      showModal,
      selectedPractice,
      selectedPatients,
      passRowData,
      practices,
      patients,
      selectedOption,
      timeValue,
      activedeactivestatus,
      patientsmodules,
      layoutComponentRef,
      handleSubmit,
      handleChange,
      handleReset,
      title
    };
  },
};
</script>
<style>
.fade {
    transition: opacity .15s linear!important;
}
.modal {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    background-color: rgba(0, 0, 0, 0.5); /* Adjust the last value (0.5) for the desired opacity */
    z-index: 1040; /* Adjust the z-index to be above the modal */
    display: none;
  }

.modal.open, .modal.show{
	display: block;
    overflow-x: hidden;
    overflow-y: auto;
}
.modal.open .modal-dialog,  .modal.show .modal-dialog{
    -webkit-transform: translate(0);
    transform: translate(0);
}
.modal-md{
	width:60%;
}
.modal-lg{
	width:80%;
}
.modal-xl{
	width:95%;
	max-width: 95%;
}
.goal-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
}
.model-open{
  padding-right: 17px;
  overflow: hidden;
}
</style>