<template>
  <LayoutComponent ref="layoutComponentRef">
    <div>
      <loading-spinner :isLoading="isLoading"></loading-spinner>
      <div class="breadcrusmb">
        <div class="row" style="margin-top: 10px">
          <div class="col-md-8"></div>
          <div class="form-group col-md-2"></div>
          <div class="form-group col-md-1">
            <div data-toggle="tooltip" id="basix-info-speciality" title="speciality" class="mb-1 pr-4">
              <a class="btn btn-info btn-sm speciality" @click="add_speciality" style="background-color:#27a7de;border:none;" href="javascript:void(0)" id="addspeciality">
                ADD Speciality
              </a>
              <div v-if="isSpecialityOpen" class="modal fade show">
                <loading-spinner :isLoading="isSpecialityLoading"></loading-spinner>
                <!-- <div class="modal-dialog"> -->
                  <div class="modal-dialog" >
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title"  id=" domain modelHeading">Add Speciality</h4>
                      <button type="button" class="close" @click="closeSpecialityModal">×</button>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="col-md-12">
                          <form id="speciality_form" name="speciality_form" @submit.prevent="submitSpecialityForm">
                            <input type="hidden" name="id" id="id" value="">
                            <div class="row">
                              <div class="col-md-12 form-group mb-3">
                                <label for="speciality">Speciality</label><br />
                                <input type="text" name="speciality" id="speciality"  class="form-control"/>
                                <div class="invalid-feedback" v-if="formErrors.speciality" style="display: block;"> {{ formErrors.speciality[0] }}</div>
                              </div>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="card-footer">
                      <div class="mc-footer">
                        <div class="row">
                          <div class="col-lg-12 text-right">
                            <button type="submit" class="btn btn-primary float-right ml-2" @click="submitSpecialityForm">Save</button>
                            <button type="button" class="btn btn-default" @click="closeSpecialityModal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>            
            </div>
          </div>
        </div>
      </div>
      <div class="separator-breadcrumb border-top"></div>
      <div id='success'></div>
      <div class="alert alert-success" :style="{ display: showSpecialityAlert ? 'block' : 'none' }">
        <button type="button" class="close" data-dismiss="alert">x</button>
        <strong>{{ subAlertMessage }}</strong>
        <span id="text"></span>
      </div>
      <div class="row mb-4">
        <div class="col-md-12 mb-4">
          <div class="card text-left">
            <div class="card-body">
              <AgGridTable :rowData="passSpecialityRowData" :columnDefs="specialityDefs"/>
            </div>
          </div>
        </div>
      </div>
    </div>
  </LayoutComponent>
  <Head>
    <title>{{ title }}</title>
    <meta name="description" content="Speciality" />
  </Head>
</template>

<script>
import { ref, watch, onBeforeMount, onMounted ,AgGridTable } from '../../commonImports';
import axios from 'axios';

export default {
  components: {
    AgGridTable,
  },
  props: {
  },
  setup(props) {
    const isLoading = ref(false);
    const showAlert = ref(false);
    const alertMessage = ref('');
    const isSpecialityOpen = ref(false);
    const showSpecialityAlert = ref(false);
    const subAlertMessage = ref('');
    const formErrors = ref([]);
    
    const practices = ref('');
    const providertypes = ref('');
    const credentials = ref('');    
    const specialitys = ref('');
    const selectedPractice = ref('');
    const selectedProviderType = ref('');
    const selectedCredential = ref('');
    const selectedSpeciality = ref('');
    // const modules = ref('');
    // const selectedModules = ref('');
    const passSpecialityRowData = ref([]);
    const specialityDefs = ref([
      {
        headerName: 'Sr. No.',
        valueGetter: 'node.rowIndex + 1',
        initialWidth: 20,
      },
      { headerName: 'Speciality', field: 'speciality', filter: true },
      {
        headerName: 'Last Modified By',
          field: 'users.f_name',
          cellRenderer: params => {
            const row = params.data;
            return row && row.users && row.users.f_name ? `${row.users.f_name} ${row.users.l_name || ''}` : 'N/A';
          },
      },
      { headerName: 'Last Modified On', field: 'updated_at' },
      {
        headerName: 'Action',
        cellRenderer: params => {
          const link = document.createElement('div');
          const icon1 = document.createElement('i');
          const icon3 = document.createElement('i');

          icon1.classList.add('text-20', 'i-Pen-4');
          icon1.style.color = 'gray';

          if (params.data.status === 1) {
            icon3.classList.add('text-20', 'i-Yes');
            icon3.style.color = 'green';
          } else {
            icon3.classList.add('text-20', 'i-Close');
            icon3.style.color = 'red';
          }

          link.appendChild(icon1);
          link.appendChild(icon3);
          link.classList.add('ActionColumnClass');
          
          icon1.addEventListener('click', () => editSpecialityFunction(params.data.id));
          icon3.addEventListener('click', () => activeDeactiveFunction(params.data.id));

          return link;
        },
      }
    ]);

    const id = ref("");
    const formStartTime = ref("");
    const loading = ref(false);

    const fetchSpecialityList = async () => { //debugger;
      loading.value = true;
      const response = await fetch(`/org/org-providers-speciality-list`);
      if (!response.ok) {
        throw new Error('Failed to fetch list');
      }
      loading.value = false;
      const data = await response.json();
      // alert(data.data);
      console.log("test", data.data);
      passSpecialityRowData.value = data.data;
    };

    const add_speciality = async () => {
      isSpecialityOpen.value = true;
    };


    const closeSpecialityModal = () => {
      isSpecialityOpen.value = false;
    };

    const submitSpecialityForm = async () => {
      isLoading.value = true;
      const form = document.getElementById('speciality_form');
      const formData = new FormData(form);
      axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;
      try {
        formErrors.value = {};
        const response = await axios.post('/org/create-org-providerspeciality', formData);
        if (response.status === 200) {
          closeSpecialityModal();
          showSpecialityAlert.value = true;
          subAlertMessage.value = response.data.message;
          formStartTime.value = response.data.form_start_time;
          setTimeout(() => {
            showSpecialityAlert.value = false;
            form.reset();
          }, 3000);
          fetchSpecialityList(); // Refresh the list after saving
        }
      } catch (error) {
        if (error.response && error.response.status === 422) {
          formErrors.value = error.response.data.errors;
          setTimeout(() => {
            formErrors.value = {};
          }, 3000);
        }
      } finally {
        isLoading.value = false;
      }
    };  

    const editSpecialityFunction = id => { //debugger;
      isSpecialityOpen.value = true;
        if ($.isNumeric(id)) {
          axios({
            method: "GET",
            url: `/org/ajax/provider_speciality_populate/${id}/specialitypopulate`,
          }).then(response => {
            console.log('Response Data:', response.data);
            const speciality = response.data.EditProviderSpecialityForm.static;
            console.log(speciality);
            $("#id").val(speciality.id);
            $("#speciality").val(speciality.speciality);
          }).catch(error => {
            console.error('Error:', error);
          });
        } else {
            closeusersModal();
        }
    };

    const activeDeactiveFunction = id => {
      const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      axios.post(`/org/changeSpecialitystatus/${id}`, {}, { headers: { 'X-CSRF-TOKEN': csrfToken } })
        .then(response => {
          if (response.status === 200) {
            fetchSpecialityList();
            showSpecialityAlert.value = true;
            subAlertMessage.value = response.data.message;
            setTimeout(() => {
              showSpecialityAlert.value = false;
            }, 3000);
          }
        })
        .catch(error => {
          console.error(error);
        });
    };

    onBeforeMount(() => {
      fetchSpecialityList();
    });



    onMounted(() => {
      // fetchPractice();
      // fetchProvidertype();
      // fetchCredential();
      fetchSpeciality();
    });

    // const fetchPractice = async () => {
    //     try {
    //       const response = await axios.get(`/org/activePractices`);
    //       // practices.value = response.data;
    //       practices.value = response.data.map((practice) => {
    //         let location = practice.location ? ` ${practice.location}` : '';
    //         return {
    //           ...practice,
    //           displayName: `${practice.name}${location}`,
    //         };
    //       });
    //     } catch (error) {
    //       console.error('Error fetching Practices:', error);
    //     }
    // };

    // const fetchProvidertype = async () => {
    //     try {
    //       const response = await axios.get(`/org/activeProvidertype`);
    //       providertypes.value = response.data;
          
    //     } catch (error) {
    //       console.error('Error fetching Practices:', error);
    //     }
    // };

    // const fetchCredential = async () => {
    //     try {
    //       const response = await axios.get(`/org/activeSubPractices`);
    //       credentials.value = response.data;
          
    //     } catch (error) {
    //       console.error('Error fetching Practices:', error);
    //     }
    // };

    const fetchSpeciality = async () => {
        try {
          const response = await axios.get(`/org/activeSpeciality`);
          specialitys.value = response.data;
          
        } catch (error) {
          console.error('Error fetching Practices:', error);
        }
    };

    watch(showAlert, (newValue) => {
      showAlert.value = newValue;
    });

    return {
      isLoading,
      showAlert,
      alertMessage,
      isSpecialityOpen,
      showSpecialityAlert,
      subAlertMessage,
      formErrors,
      passSpecialityRowData,
      specialityDefs,
      add_speciality,
      closeSpecialityModal,
      submitSpecialityForm,
      fetchSpecialityList,
      id,
      // formStartTime,
      // fetchPractice,
      // practices,
      // providertypes,
      // credentials,
      specialitys,
      // selectedPractice,
      // selectedProviderType,
      // selectedCredential,
      selectedSpeciality,
      // selectedModules,
      // modules
    };
  },
};
</script>

<style scoped>
/* Add styles here */

</style>
