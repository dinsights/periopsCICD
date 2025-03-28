<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Periop Ortho</title> 
          <!--  andy22nov21 --> 
           

       <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico')}}">
           <link rel="stylesheet" href="{{ asset('assets/styles/external-css/fonts-googleapis.css')}}">
        <link rel="stylesheet" href="{{ asset('assets/styles/external-css/select2.min.css') }}">
        @yield('before-css')
        {{-- form wizard --}}
            <link rel="stylesheet" href="{{asset('assets/styles/vendor/smart.wizard/smart_wizard.min.css')}}">
          <!--   <link rel="stylesheet" href="{{asset('assets/styles/vendor/smart.wizard/smart_wizard_theme_arrows.min.css')}}">
            <link rel="stylesheet" href="{{asset('assets/styles/vendor/smart.wizard/smart_wizard_theme_circles.min.css')}}">
            <link rel="stylesheet" href="{{asset('assets/styles/vendor/smart.wizard/smart_wizard_theme_dots.min.css')}}"> -->
             {{-- pickupdate --}}
             <link rel="stylesheet" href="{{asset('assets/styles/vendor/pickadate/classic.css')}}">
             <link rel="stylesheet" href="{{asset('assets/styles/vendor/pickadate/classic.date.css')}}">
        {{-- theme css --}}
        <link id="gull-theme" rel="stylesheet" href="{{  asset('assets/styles/css/themes/lite-purple.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/styles/vendor/perfect-scrollbar.css')}}">
        <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script> -->
         <script src="{{asset('assets/js/vendor/jquery-3.3.1.min.js')}}"></script> 
        {{-- page specific css --}}
        @yield('page-css')
        <style>
            .select2-container .select2-selection--single {
                height: 34px !important;
            }

            .select2-container--default .select2-selection--single {
            /* border: 1px solid #ccc !important;*/
                border-radius: 0px !important;
            }
        </style>
    </head>
    <?php $themeMode = "";
    if(session()->get('darkmode') == '1'){
        $themeMode = "dark-theme";
    } ?>
    <body class="layout_2 text-left {{$themeMode}}">
        <div id="">
            @php
                $layout = session('layout');
            @endphp
            <!-- Pre Loader Strat  -->
                <div class='loadscreen' id="preloader">
                    <div class="loader spinner-bubble spinner-bubble-primary">
                    </div>
                </div>
            <!-- Pre Loader end  -->
            <div class="app-admin-wrap layout-sidebar-vertical sidebar-full">
            @include('Theme::layouts_2.sidebar')
            <!-- ============ end of header menu ============= -->
            
            <!-- ============ end of left sidebar ============= -->
            <!-- ============ Body content start ============= -->
             <div class="main-content-wrap  mobile-menu-content bg-off-white m-0 d-flex flex-column  flex-grow-1">
            @include('Theme::layouts_2.header-menu')
                <div class="main-content .pt-4" style="padding-top: 1.5rem !important;">
                    @yield('main-content')
                </div>
                @include('Theme::layouts_2.footer')
            </div>
            <!-- ============ Body content End ============= -->
        </div>
        <!--=============== End app-admin-wrap ================-->

        <!-- ============ Search UI Start ============= -->
        {{-- @include('Theme::layouts_2.search') --}}
        <!-- ============ Search UI End ============= -->
        
        <!-- ============ Horizontal Layout End ============= -->
        <!-- LAModel Started here -->
        <div class="modal fade" id="logout_modal" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Logout Alert</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <!-- <label>Do you want to logout?</label> -->
                        <label>You have been inactive for more than <span id="timeoutValue"></span> minutes. Do you want to logout?</label>
                    </div> 
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary float-right" id="logout_yes" data-dismiss="modal">Yes</button>
                        <button type="button" class="btn btn-default float-left" id="logout_no" data-dismiss="modal" >No</button>
                    </div>
                </div>
            </div> 
        </div> 
        <!-- LAModel Ended here -->
    </div>
<div id="app"></div>
        {{-- common js --}}
        <script src="{{  asset('assets/js/common-bundle-script.js')}}"></script>
       
        {{-- page specific javascript --}}
        {{-- form.basic --}}
        <script src="{{asset('assets/js/form.basic.script.js')}}"></script>
        {{-- theme javascript --}}
        {{-- <script src="{{mix('assets/js/es5/script.js')}}"></script> --}}
        <script src="{{asset('assets/js/script.js')}}"></script>
        <script src="{{asset('assets/js/sidebar-horizontal.script.js')}}"></script>

        {{-- laravel js --}}
         <script src="{{asset(mix('assets/js/laravel/app.js'))}}"></script>

        {{-- page specific javascript --}}
        <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script> -->
        <script src="{{asset('assets/js/laravel/select2.min.js')}}"></script>
        <script>
            // var idleTime = 0;
            $('.select2').select2();
            $('.select2-container--default .select2-selection--single').attr('style', 'border-radius: 0.25rem !important');
            $(document).ready(function () {
                var $body = $("body");
                // Dark version
                $("#dark-checkbox").change(function() {
                    if (this.checked) {
                        $body.addClass("dark-theme");
                        var ch = 1;
                    } else {
                        $body.removeClass("dark-theme");
                        var ch = 0;
                    }
                    $.ajax({ 
                            method: "get",
                            url: "/org/ajax/theme-dark",
                            data: {darkmode: ch}
                        });
                });

            });

            $(document).ready(function () {
                util.getSessionLogoutTimeWithPopupTime();
                var idleInterval = setInterval(checkTimeInterval, 1000); // 1 Seconds
                $(this).mousemove(function(e) {
                    // idleTime = 0;
                    localStorage.setItem("idleTime", 0);
                });

                $(this).keypress(function(e){
                    // idleTime = 0;
                    localStorage.setItem("idleTime", 0);
                });
            });

            function parseCSTTimeToUTC(timeString) {
                var [hours, minutes, seconds] = timeString.split(':').map(Number);
                var date = new Date();
                date.setUTCHours(hours + 6, minutes, seconds || 0, 0); // CST is UTC-6
                return date;
            }

            var checkTimeInterval = function timerIncrement() {
            sessionIdleTime = localStorage.getItem("idleTime");
            var showPopupTime = localStorage.getItem("showPopupTime"); //changes by ashvini
            var sessionTimeoutInSeconds = localStorage.getItem("sessionTimeoutInSeconds"); //changes by ashvini
            if (!sessionTimeoutInSeconds || sessionTimeoutInSeconds <= 0 || isNaN(sessionTimeoutInSeconds)) {
                sessionTimeoutInSeconds = 1800; // 30 minutes
                showPopupTime = 1790;
                localStorage.setItem("sessionTimeoutInSeconds", sessionTimeoutInSeconds);
                localStorage.setItem("showPopupTime", showPopupTime);
            }
            var systemDate = localStorage.getItem("systemDate");
            var currentDate = new Date();
            var res = Math.abs(Date.parse(currentDate) - Date.parse(systemDate)) / 1000;
            var idleTime = parseInt(sessionIdleTime) + (res % 60);
            var businessStartTime = "{{ session('business_start_time') }}";
            var businessEndTime = "{{ session('business_end_time') }}";
            var businessStartUTC = parseCSTTimeToUTC(businessStartTime);
            var businessEndUTC = parseCSTTimeToUTC(businessEndTime);
            console.log("idleTime-"+idleTime);
            console.log("showPopupTime-"+showPopupTime);
            console.log("sessionTimeoutInSeconds-"+sessionTimeoutInSeconds);
            console.log("businessStartTime session-"+businessStartTime);
            console.log("businessEndTime session-"+businessEndTime);
            console.log("businessStart converted-"+businessStartUTC);
            console.log("businessEnd converted-"+businessEndUTC);
            var currentUTC = new Date(Date.UTC(
                currentDate.getUTCFullYear(),
                currentDate.getUTCMonth(),
                currentDate.getUTCDate(),
                currentDate.getUTCHours(),
                currentDate.getUTCMinutes(),
                currentDate.getUTCSeconds()
            ));

            if (currentUTC >= businessStartUTC && currentUTC <= businessEndUTC) {
                // Reset idle time during business hours
                idleTime = 0;
                console.log("Within business hours. Idle time reset.");
            } else {
                    if (idleTime >= showPopupTime) {
                        document.getElementById("timeoutValue").innerText = sessionTimeoutInSeconds / 60;
                        var visiblemodal = $('#logout_modal').is(':visible');
                        if (visiblemodal) {
                            console.log('visiblemodal');
                        } else {
                            $('#logout_modal').modal('show');
                        }

                        if (idleTime >= sessionTimeoutInSeconds) {
                            var visiblemodal = $('#logout_modal').is(':visible');
                            if (visiblemodal) {
                                $("#sign-out-btn")[0].click();
                                var base_url = window.location.origin;
                                window.location.href = base_url + '/rcare-login';
                                window.location.reload();
                            }
                        }
                    }
                }
            localStorage.setItem("idleTime", idleTime);
            localStorage.setItem("systemDate", currentDate);
        }

            $("#logout_yes").click(function (e) { 
                $( "#sign-out-btn" )[0].click();
            }); 

            $("#logout_no").click(function (e) {    
                $('#logout_modal').modal('hide'); 
            }); 

            $(".menu-toggle").click(function() {
            if($(".app-admin-wrap.sidebar-full .sidebar-panel").hasClass("hidemenu")){
                $(".app-admin-wrap.sidebar-full .sidebar-panel").removeClass("hidemenu"); 
                $(".app-admin-wrap.sidebar-full .main-content-wrap").removeClass("hidemenu-wrap"); 
            }else{
                $(".app-admin-wrap.sidebar-full .sidebar-panel").addClass("hidemenu"); 
                $(".app-admin-wrap.sidebar-full .main-content-wrap").addClass("hidemenu-wrap"); 
            }
            
        });
        
        </script>  
        @yield('page-js')
            <!-- form WIZARD -->
            <script src="{{asset('assets/js/vendor/jquery.smartWizard.min.js')}}"></script>
            <script src="{{asset('assets/js/smart.wizard.script.js')}}"></script>
            <script src="{{asset('assets/js/customizer.script.js')}}"></script>
            <script src="{{asset('assets/js/tooltip.script.js')}}"></script>
            <script type="text/javascript">
                // util.totalTimeSpentByCM();
            </script>
        @yield('bottom-js')
    </body>
</html>