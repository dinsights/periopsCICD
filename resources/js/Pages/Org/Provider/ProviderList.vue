<template>
  <LayoutComponent ref="layoutComponentRef">
    <div>
      <loading-spinner :isLoading="isLoading"></loading-spinner>
      <div class="breadcrusmb">
        <div class="row" style="margin-top: 10px">
          <div class="col-md-8"></div>
          <div class="form-group col-md-2"></div>
          <div class="form-group col-md-1">
            <div
              data-toggle="tooltip"
              id="basix-info-provider"
              title="Prvoder"
              class="mb-1 pr-4"
            >
              <a
                class="btn btn-info btn-sm provider"
                @click="add_provider"
                style="background-color: #27a7de; border: none"
                href="javascript:void(0)"
                id="addprovider"
              >
                ADD Provider
              </a>
              <div v-if="isProviderOpen" class="modal fade show">
                <loading-spinner
                  :isLoading="isProviderLoading"
                ></loading-spinner>
                <!-- <div class="modal-dialog"> -->
                <div
                  class="modal-dialog modal-lg"
                  style="width: 800px !important; margin-left: 280px"
                >
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title" id=" domain modelHeading">
                        Add Provider
                      </h4>
                      <button
                        type="button"
                        class="close"
                        @click="closeProviderModal"
                      >
                        ×
                      </button>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <!-- <div class="alert alert-success" :style="{ display: showProviderAlert ? 'block' : 'none' }">
                          <button type="button" class="close" data-dismiss="alert">x</button>
                          <strong>{{ subAlertMessage }}</strong>
                          <span id="text"></span>
                        </div> -->
                        <div class="col-md-12">
                          <form
                            id="provider_form"
                            name="provider_form"
                            @submit.prevent="submitProviderForm"
                          >
                            <input type="hidden" name="id" id="id" value="" />
                            <input
                              type="hidden"
                              name="userid"
                              id="userid"
                              value=""
                            />

                            <div class="row">
                              <div class="col-md-6 form-group mb-3">
                                <label for="practice"
                                  >Select Practice<span style="color: red"
                                    >*</span
                                  ></label
                                >
                                <select
                                  id="practice"
                                  name="practice_id"
                                  v-model="selectedPractice"
                                  class="form-control"
                                >
                                  <option value="">Select Practice</option>
                                  <option
                                    v-for="practice in practices"
                                    :key="practice.id"
                                    :value="practice.id"
                                  >
                                    {{ practice.name }}
                                  </option>
                                </select>
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.practice"
                                  style="display: block"
                                >
                                  {{ formErrors.practice[0] }}
                                </div>
                              </div>

                              <div class="col-md-6 form-group mb-3">
                                <label for="speciality"
                                  >Select Speciality<span style="color: red"
                                    >*</span
                                  ></label
                                >
                                <select
                                  id="speciality_id"
                                  name="speciality_id"
                                  v-model="selectedSpeciality"
                                  class="form-control"
                                >
                                  <option value="">Select Speciality</option>
                                  <option
                                    v-for="speciality in specialitys"
                                    :key="speciality.id"
                                    :value="speciality.id"
                                  >
                                    {{ speciality.speciality }}
                                  </option>
                                </select>
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.speciality"
                                  style="display: block"
                                >
                                  {{ formErrors.speciality[0] }}
                                </div>
                              </div>
                            </div>

                            <div class="row">
                              <div class="col-md-4 form-group mb-3">
                                <label for="FirstNameProvider"
                                  >First Name</label
                                >
                                <input
                                  type="text"
                                  name="f_name"
                                  id="f_name"
                                  class="form-control"
                                />
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.f_name"
                                  style="display: block"
                                >
                                  {{ formErrors.f_name[0] }}
                                </div>
                              </div>

                              <div class="col-md-4 form-group mb-3">
                                <label for="MiddleNameProvider"
                                  >Middle Name</label
                                >
                                <input
                                  type="text"
                                  name="m_name"
                                  id="m_name"
                                  class="form-control"
                                />
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.m_name"
                                  style="display: block"
                                >
                                  {{ formErrors.m_name[0] }}
                                </div>
                              </div>

                              <div class="col-md-4 form-group mb-3">
                                <label for="LastNameprovider">Last Name</label>
                                <input
                                  type="text"
                                  name="l_name"
                                  id="l_name"
                                  class="form-control"
                                />
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.l_name"
                                  style="display: block"
                                >
                                  {{ formErrors.l_name[0] }}
                                </div>
                              </div>
                            </div>

                            <div class="row">
                              <div class="col-md-4 form-group mb-3">
                                <label
                                  >Date of Birth<span class="error"
                                    >*</span
                                  ></label
                                >
                                <input
                                  type="date"
                                  name="dob"
                                  class="form-control"
                                  ref="dob"
                                  max="9999-12-31"
                                  min="1902-01-01"
                                />
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.dob"
                                  style="display: block"
                                >
                                  {{ formErrors.dob[0] }}
                                </div>
                              </div>

                              <div class="col-md-4 form-group mb-3">
                                <label for="gender"
                                  >Select Gender<span style="color: red"
                                    >*</span
                                  ></label
                                >
                                <select
                                  id="gender"
                                  name="gender"
                                  class="form-control"
                                >
                                  <option value="">Select Gender</option>
                                  <option value="0">Male</option>
                                  <option value="1">Female</option>
                                </select>
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.gender"
                                  style="display: block"
                                >
                                  {{ formErrors.gender[0] }}
                                </div>
                              </div>

                              <div class="col-md-4 form-group mb-3">
                                <label for="city">City</label>
                                <input
                                  type="text"
                                  name="city"
                                  id="city"
                                  class="form-control"
                                />
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.city"
                                  style="display: block"
                                >
                                  {{ formErrors.city[0] }}
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-6 form-group mb-3">
                                <label for="licenese_number"
                                  >Licenese Number</label
                                >
                                <input
                                  type="text"
                                  name="licenese_number"
                                  id="licenese_number"
                                  class="form-control"
                                />
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.licenese_number"
                                  style="display: block"
                                >
                                  {{ formErrors.licenese_number[0] }}
                                </div>
                              </div>

                              <div class="col-md-6 form-group mb-3">
                                <label for="qualification">Qualification</label>
                                <input
                                  type="text"
                                  name="qualification"
                                  id="qualification"
                                  class="form-control"
                                />
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.qualification"
                                  style="display: block"
                                >
                                  {{ formErrors.qualification[0] }}
                                </div>
                              </div>

                              <div class="col-md-4 form-group mb-3">
                                <label for="number">Country Code</label>
                                <select
                                  id="country_code"
                                  name="country_code"
                                  v-model="selectedCountryCode"
                                  class="form-control"
                                >
                                  <option value="">Select Country Code</option>
                                  <option
                                    v-for="countrycode in countrycodes"
                                    :key="countrycode.countries_isd_code"
                                    :value="countrycode.countries_isd_code"
                                  >
                                    {{ countrycode.countries_name }} ({{
                                      countrycode.countries_iso_code
                                    }}) +{{ countrycode.countries_isd_code }}
                                  </option>
                                </select>
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.country_code"
                                  style="display: block"
                                >
                                  {{ formErrors.country_code[0] }}
                                </div>
                              </div>

                              <div class="col-md-4 form-group mb-3">
                                <label for="number">Phone Number</label>
                                <input
                                  type="tel"
                                  name="phone"
                                  id="phone"
                                  class="form-control"
                                />
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.phone"
                                  style="display: block"
                                >
                                  {{ formErrors.phone[0] }}
                                </div>
                              </div>

                              <div class="col-md-4 form-group mb-3">
                                <label for="email">Email</label>
                                <input
                                  type="email"
                                  name="email"
                                  id="email"
                                  class="form-control"
                                />
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.email"
                                  style="display: block"
                                >
                                  {{ formErrors.email[0] }}
                                </div>
                              </div>
                            </div>

                            <div class="row">
                              <div class="col-md-12 form-group mb-3">
                                <label for="address">Address</label>
                                <input
                                  type="text"
                                  name="address"
                                  id="address"
                                  class="form-control"
                                />
                                <div
                                  class="invalid-feedback"
                                  v-if="formErrors.address"
                                  style="display: block"
                                >
                                  {{ formErrors.address[0] }}
                                </div>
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
                            <button
                              type="submit"
                              class="btn btn-primary float-right ml-2"
                              @click="submitProviderForm"
                            >
                              Save
                            </button>
                            <button
                              type="button"
                              class="btn btn-default"
                              @click="closeProviderModal"
                            >
                              Close
                            </button>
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
      <div id="success"></div>
      <div
        class="alert alert-success"
        :style="{ display: showProviderAlert ? 'block' : 'none' }"
      >
        <button type="button" class="close" data-dismiss="alert">x</button>
        <strong>{{ subAlertMessage }}</strong>
        <span id="text"></span>
      </div>
      <div class="row mb-4">
        <div class="col-md-12 mb-4">
          <div class="card text-left">
            <div class="card-body">
              <AgGridTable
                :rowData="passProviderRowData"
                :columnDefs="ProviderDefs"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </LayoutComponent>
  <Head>
    <title>{{ title }}</title>
    <meta name="description" content="Provider" />
  </Head>
</template>

<script>
import {
  ref,
  watch,
  onBeforeMount,
  onMounted,
  AgGridTable,
} from "../../commonImports";
import axios from "axios";

export default {
  components: {
    AgGridTable,
  },
  props: {
    countrycode: Array,
  },
  setup(props) {
    const isLoading = ref(false);
    const showAlert = ref(false);
    const alertMessage = ref("");
    const isProviderOpen = ref(false);
    const showProviderAlert = ref(false);
    const subAlertMessage = ref("");
    const formErrors = ref([]);

    const practices = ref("");
    const specialitys = ref("");
    const countrycodes = ref([]);
    const selectedCountryCode = ref("");
    const selectedPractice = ref("");
    const selectedSpeciality = ref("");
    const gender = ref("");
    const selectedGender = ref("");
    const passProviderRowData = ref([]);
    const ProviderDefs = ref([
      {
        headerName: "Sr. No.",
        valueGetter: "node.rowIndex + 1",
        initialWidth: 20,
      },
      {
        headerName: "Provider",
        valueGetter: (params) => {
          const firstName = params.data.f_name;
          const lastName = params.data.l_name;
          return firstName && firstName !== "NULL"
            ? `${firstName} ${lastName || ""}`
            : "";
        },
      },
      { headerName: "Practice", field: "practices", filter: true },
      { headerName: "Dob", field: "dob", filter: true },
      { headerName: "Gender", field: "gender", filter: true },
      {
        headerName: "Speciality",
        valueGetter: (params) => {
          const data = params.data.speciality;
          return data && data !== "NULL" ? data : "";
        },
        filter: true,
        sortable: false,
      },
      { headerName: "Phone Number", field: "phone", filter: true },
      { headerName: "Email ID", field: "email", filter: true },
      { headerName: "Address", field: "address", filter: true },
      {
        headerName: "Action",
        cellRenderer: (params) => {
          const link = document.createElement("div");
          const icon1 = document.createElement("i");
          const icon3 = document.createElement("i");
          icon1.classList.add("text-20", "i-Pen-4");
          icon1.style.color = "gray";

          if (params.data.is_active === 1) {
            icon3.classList.add("text-20", "i-Yes");
            icon3.style.color = "green";
          } else {
            icon3.classList.add("text-20", "i-Close");
            icon3.style.color = "red";
          }

          link.appendChild(icon1);
          link.appendChild(icon3);
          link.classList.add("ActionColumnClass");

          icon1.addEventListener("click", () =>
            editProviderFunction(params.data.id)
          );
          icon3.addEventListener("click", () =>
            activeDeactiveFunction(params.data.id)
          );

          return link;
        },
      },
    ]);

    const id = ref("");
    const loading = ref(false);

    const fetchProviderList = async () => {
      loading.value = true;
      const response = await fetch(`/org/org-providers-list`);
      if (!response.ok) {
        throw new Error("Failed to fetch list");
      }
      loading.value = false;
      const data = await response.json();
      // alert(data.data);
      console.log("test", data.data);
      passProviderRowData.value = data.data;
    };

    const fetchCountryCode = async () => {
      try {
        const response = await fetch("/patients/countryCode");
        if (!response.ok) {
          throw new Error("Failed to fetch countryCode");
        }
        const data = await response.json();
        countrycodes.value = data;
      } catch (error) {
        console.error("Error fetching countryCode:", error);
      }
    };
    const add_provider = async () => {
      isProviderOpen.value = true;
    };

    const closeProviderModal = () => {
      isProviderOpen.value = false;
    };

    const submitProviderForm = async () => {
      isLoading.value = true;
      const form = document.getElementById("provider_form");
      const formData = new FormData(form);
      axios.defaults.headers.common["X-CSRF-TOKEN"] = document.querySelector(
        'meta[name="csrf-token"]'
      ).content;
      try {
        formErrors.value = {};
        const response = await axios.post("/org/create-org-provider", formData);
        if (response.status === 200) {
          closeProviderModal();
          showProviderAlert.value = true;
          subAlertMessage.value = response.data.message;
          setTimeout(() => {
            showProviderAlert.value = false;
            form.reset();
          }, 3000);
          fetchProviderList(); // Refresh the list after saving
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

    const editProviderFunction = (id) => {
      //debugger;
      isProviderOpen.value = true;
      if ($.isNumeric(id)) {
        axios({
          method: "GET",
          url: `/org/ajax/provider_populate/${id}/providerpopulate`,
        })
          .then((response) => {
            console.log("Response Data:", response.data);
            const provider = response.data.EditProviderForm[0];
            console.log(provider);
            $("#id").val(provider.id);
            $("#userid").val(provider.uid);
            $("#phone").val(provider.number);
            $("#address").val(provider.address);
            $("#email").val(provider.email);
            $("#city").val(provider.city);
            $("#f_name").val(provider.f_name);
            $("#l_name").val(provider.l_name);
            $("#m_name").val(provider.m_name);
            $("#licenese_number").val(provider.licenese_number);
            $("#qualification").val(provider.qualification);
            selectedPractice.value = provider.practice_id;
            selectedSpeciality.value = provider.speciality_id;
            selectedGender.value = provider.gender;
            selectedCountryCode.value = provider.country_code;
            $("#speciality_id").val(provider.speciality_id).trigger("change");
            $("#practice").val(provider.practice_id).trigger("change");
            $("#gender").val(provider.gender).trigger("change");
            $("#country_code").val(provider.country_code).trigger("change");
          })
          .catch((error) => {
            console.error("Error:", error);
          });
      } else {
        closeusersModal();
      }
    };

    const activeDeactiveFunction = (id) => {
      const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
      axios
        .post(
          `/org/changeProviderstatus/${id}`,
          {},
          { headers: { "X-CSRF-TOKEN": csrfToken } }
        )
        .then((response) => {
          if (response.status === 200) {
            fetchProviderList();
            showProviderAlert.value = true;
            subAlertMessage.value = response.data.message;
            setTimeout(() => {
              showProviderAlert.value = false;
            }, 3000);
          }
        })
        .catch((error) => {
          console.error(error);
        });
    };

    onBeforeMount(() => {
      fetchProviderList();
      fetchCountryCode();
    });

    onMounted(() => {
      fetchPractice();
      // fetchProvidertype();
      // fetchCredential();
      fetchSpeciality();
    });

    const fetchPractice = async () => {
      try {
        const response = await axios.get(`/org/activePractices`);
        // practices.value = response.data;
        practices.value = response.data.map((practice) => {
          let location = practice.location ? ` ${practice.location}` : "";
          return {
            ...practice,
            displayName: `${practice.name}${location}`,
          };
        });
      } catch (error) {
        console.error("Error fetching Practices:", error);
      }
    };

    const fetchSpeciality = async () => {
      try {
        const response = await axios.get(`/org/activeSpeciality`);
        specialitys.value = response.data;
      } catch (error) {
        console.error("Error fetching Practices:", error);
      }
    };

    watch(showAlert, (newValue) => {
      showAlert.value = newValue;
    });

    watch(
      () => props.countrycode,
      (newcountrycodes) => {
        countrycodes.value = newcountrycodes;

        console.log(props.countrycode);
      }
    );

    return {
      isLoading,
      showAlert,
      alertMessage,
      isProviderOpen,
      showProviderAlert,
      subAlertMessage,
      formErrors,
      passProviderRowData,
      ProviderDefs,
      add_provider,
      closeProviderModal,
      submitProviderForm,
      fetchProviderList,
      fetchCountryCode,
      id,
      fetchPractice,
      practices,
      specialitys,
      countrycodes,
      selectedPractice,
      selectedSpeciality,
      selectedCountryCode,
      selectedGender,
      gender,
    };
  },
};
</script>

<style scoped>
/* Add styles here */

.checkbox-group {
  display: flex;
  flex-wrap: wrap;
  gap: 10px; /* Adjust spacing between checkboxes */
}

.checkbox-item {
  display: flex;
  align-items: center;
  gap: 5px; /* Adjust spacing between checkbox and label */
}
</style>
