<template>
    <LayoutComponent ref="layoutComponentRef">
      <div>
        <loading-spinner :isLoading="isLoading"></loading-spinner>
        <div class="breadcrusmb">
          <div class="row" style="margin-top: 10px">
            <div class="col-md-12">
              <div class="card-body">
                <h4 class="card-title mb-3">Provider</h4>
                <ul class="nav nav-tabs" id="myIconTab" role="tablist">
                <li class="nav-item">
                  <a class="nav-link" :class="{ active: activeTab === 'provider' }" @click="switchTab('provider')" href="#">
                    <i class="nav-icon color-icon i-Telephone mr-1"></i>Provider
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" :class="{ active: activeTab === 'speciality' }" @click="switchTab('speciality')" href="#">
                    <i class="nav-icon color-icon i-Gears mr-1"></i>Speciality
                  </a>
                </li>
                </ul>
                <div class="tab-content" id="myIconTabContent">
                    <div v-if="activeTab === 'provider'" class="tab-pane show active">
                        <ProviderList />
                    </div>
                    <div v-if="activeTab === 'speciality'" class="tab-pane show active">
                    <Speciality />
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="separator-breadcrumb border-top"></div>
        
      </div>
    </LayoutComponent>
    <Head>
      <title>{{ title }}</title>
      <meta name="description" content="Menu" />
    </Head>
  </template>
  
  <script>
  import {ref, watch, onBeforeMount, onMounted ,AgGridTable } from '../../commonImports';
  import ProviderList from './ProviderList.vue'
  import Speciality from './Speciality.vue';
  
  export default {
    components: {
      AgGridTable,
      ProviderList,
      Speciality
    },
    props: {
    },
   

    data() {
      return {
        activeTab: 'provider'
      };
    },
    mounted() {
    },
    methods: {
      switchTab(tab) {
        this.activeTab = tab; 
        console.log('Active Tab:', this.activeTab); 
      },
    }
  };

  
  </script>
  
  <style scoped>
  /* Add styles here */
  </style>
  