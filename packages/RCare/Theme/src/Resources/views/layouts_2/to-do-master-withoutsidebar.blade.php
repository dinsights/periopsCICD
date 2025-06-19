<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('page-title')PeriOps</title>
        <link rel="stylesheet" href="{{ asset('assets/styles/external-css/fonts-googleapis.css')}}">
        <link rel="stylesheet" href="{{ asset('assets/styles/external-css/select2.min.css') }}">
        @yield('before-css')
        {{-- form wizard --}}
            <link rel="stylesheet" href="{{ asset('assets/styles/vendor/tsf-wizard.bundle.min.css') }}">
        {{-- pickupdate --}}
        <link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.date.css') }}">
        {{-- theme css --}}
        <link id="gull-theme" rel="stylesheet" href="{{ asset(mix('assets/styles/css/themes/lite-purple.min.css')) }}">
        <link rel="stylesheet" href="{{ asset('assets/styles/vendor/perfect-scrollbar.css') }}">
        <!-- dropdown css -->
        <link rel="stylesheet" href="{{ asset('assets/styles/vendor/perfect-scrollbar.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/styles/vendor/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css') }}"> 
        <script src="{{asset('assets/js/vendor/jquery-3.3.1.min.js')}}"></script> 
        {{-- page specific css --}}
        <link  rel="Stylesheet" href="{{ asset('assets/styles/external-css/themes-smoothness-jquery-ui.css')}}">
        
        <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
        
        @yield('page-css')
        <style>
            .select2-container .select2-selection--single {
                height: 34px !important;
            }

            .select2-container--default .select2-selection--single {
            /* border: 1px solid #ccc !important;*/
                border-radius: 0px !important;
            }

            textarea.noscrollbars {
                overflow: hidden;
                width: 400px; /** This is via your example. */
            } 
        </style>
        <script src="https://cdn.ckeditor.com/4.14.0/basic/ckeditor.js"></script> 
    </head>


    <body class="layout_2 text-left"> 
            
            <!-- Pre Loader Strat  -->
                <div class='loadscreen' id="preloader">
                    <div class="loader spinner-bubble spinner-bubble-primary">
                    </div>
                </div>
            <!-- Pre Loader end  -->
            <div class="app-admin-wrap layout-horizontal-bar clearfix">
                <!-- ============ Body content start ============= -->
                <div class="main-content-wrap  d-flex flex-column">
                    <div class="main-content">
                        @yield('main-content')
                    </div>
                    <!-- include('Theme::layouts_2.header-menu') -->
                        <?php 
                        $module_id =8;
                        $patient_id = $patient[0]->pid;
                        $step_id=0;
                        $componentId=0;
                        // $temp_id;
                        // dd($temp_id);
                        ?>
                        <div class="card text-left">   
                            <div class="card-body">
                                <div class="row">
                                    <!-- Left side menu -->
                                    @if (!empty($scheduler) && $scheduler instanceof \Illuminate\Support\Collection && $scheduler->isNotEmpty())
                                        <div class="col-md-3">
                                            @include('Patients::components.patient-questionnaire-menu')
                                        </div>
                                        
                                        <!-- Right side content -->
                                        <div class="col-md-9">
                                    
                                    @else
                                        
                                        <!-- Right abc side content -->
                                        <div class="col-md-12">
                                    @endif

                                        @include('Patients::components.patient-basic-info')

                                        <div class="alert alert-success general_success" id="success-alert" style="display: none;">
                                            <button type="button" class="close" data-dismiss="alert">x</button>
                                            <strong>Questionnaire saved successfully! </strong><span id="text"></span>
                                        </div>

                                        <div class="col-lg-12 mb-3"> 
                                            {{-- Optional debug line --}}
                                            {{-- <?php //dd($temp_id); ?> --}}
                                            {!! getDecisionTreeByQuestionId($temp_id, $module_id, $patient_id, $step_id, $componentId, $token) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    
                    <!-- include('Theme::layouts_2.footer') -->
                </div>
                <!-- ============ Body content End ============= -->
            </div>
         <div id ="app"></div>

        {{-- common js --}}
       
        <script src="{{  asset('assets/js/common-bundle-script.js')}}"></script>
       
         {{-- page specific javascript --}}
        {{-- form.basic --}}
        <script src="{{asset('assets/js/form.basic.script.js')}}"></script>
        {{-- theme javascript --}}
        
        {{-- <script src="{{mix('assets/js/es5/script.js')}}"></script> --}}
      
        <script src="{{asset('assets/js/script.js')}}"></script>
        
        <script src="{{asset('assets/js/sidebar-horizontal.script.js')}}"></script>
       
        <script defer src="{{asset('assets/js/laravel/iapp.js')}}"></script>
        {{-- laravel js --}}
       <script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
         <script src="{{asset('assets/js/vendor/dataTables.select.min.js')}}"></script>
          
         <script src="{{asset('assets/js/vendor/datatables/dataTables.editor.min.js')}}"></script>
     
         <script src="{{asset(mix('assets/js/vendor/jquery-migrate-3.0.0.min.js'))}}"></script>
        
       
        <script src="{{asset(mix('assets/js/laravel/app.js'))}}"></script>
        <script src="{{asset(mix('assets/js/laravel/patientEnrollment.js'))}}"></script>
        {{-- page specific javascript --}}
            <!-- form WIZARD -->
            <script src="{{asset('assets/js/vendor/parsley.min.js')}}"></script>  
            <script src="{{asset('assets/js/vendor/tsf-wizard.bundle.min.js')}}"></script> 
            <script src="{{asset(mix('assets/js/customizer.script.js'))}}"></script>
            <script src="{{asset('assets/js/external-js/bootstrap-1.13.14-select.min.js')}}"></script>
            <script src="{{asset('assets/js/laravel/select2.min.js')}}"></script>
            <script>
                CKEDITOR.replace( 'email_title_area');
                $('.select2').select2();
                $('.select2-container--default .select2-selection--single').attr('style', 'border-radius: 0.25rem !important');
                $(document).ready(function () { 
                   
                });

                $(document).ready(function(){ 
                    $('#RenderGeneralQuestion0').click();
                });

            </script>

 
        @yield('page-js')
        <script src="{{asset('assets/js/tooltip.script.js')}}"></script>
        @yield('bottom-js')
    </body>
</html>