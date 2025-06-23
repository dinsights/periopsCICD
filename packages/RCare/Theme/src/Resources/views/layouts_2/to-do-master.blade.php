<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Add these meta tags for push notifications -->
    <meta name="push-notification-public-key" content="{{ config('services.webpush.public_key') }}">

    <!-- CSRF Token --> 
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('page-title') Periop Ortho</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico')}}">
    <link rel="stylesheet" href="{{ asset('assets/styles/external-css/fonts-googleapis.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/styles/external-css/select2.min.css') }}">
    <!--     <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" /> -->
    <link rel="stylesheet" href="{{asset('assets/styles/vendor/calendar/fullcalendar.min.css')}}">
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

    <link rel="stylesheet" href="{{ asset('assets/styles/vendor/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css') }}">
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>  -->
    <!-- <script src="{{asset('assets/js/vendor/jquery-3.3.1.min.js')}}"></script> -->

    {{-- page specific css --}}
    <!-- <link href="https://code.jquery.com/ui/1.10.2/themes/smoothness/jquery-ui.css" rel="Stylesheet" /> -->
    <link rel="Stylesheet" href="{{ asset('assets/styles/external-css/themes-smoothness-jquery-ui.css')}}">
    <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
    <audio id="notificationSound" src="{{ asset('assets/sounds/notification.mp3') }}" preload="auto"></audio>

    <script>
    // Check if service workers and push notifications are supported
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', async () => {
            try {
                // Register service worker
                const registration = await navigator.serviceWorker.register('/js/service-worker.js');
                console.log('Service Worker registered');

                // Check browser support
                const isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
                const isFirefox = navigator.userAgent.toLowerCase().indexOf('firefox') > -1;
                const isEdge = navigator.userAgent.toLowerCase().indexOf('edg') > -1;

                // Check current permission status
                const currentPermission = Notification.permission;
                
                if (currentPermission === 'denied') {
                    showPermissionBlockedMessage(isEdge);
                } else {
                    // Request notification permission
                    let permission;
                    if (isSafari) {
                        // Safari requires explicit user interaction
                        const button = document.createElement('button');
                        button.textContent = 'Enable Notifications';
                        button.style.cssText = `
                            position: fixed;
                            bottom: 20px;
                            right: 20px;
                            padding: 10px 20px;
                            background-color: #007bff;
                            color: white;
                            border: none;
                            border-radius: 5px;
                            cursor: pointer;
                            z-index: 1000;
                        `;
                        button.onclick = async () => {
                            try {
                                permission = await Notification.requestPermission();
                                if (permission === 'granted') {
                                    // Get the public VAPID key
                                    const publicKey = document.querySelector('meta[name="push-notification-public-key"]').content;
                                    
                                    // Subscribe to push notifications
                                    const subscription = await registration.pushManager.subscribe({
                                        userVisibleOnly: true,
                                        applicationServerKey: urlBase64ToUint8Array(publicKey)
                                    });

                                    // Send subscription to server
                                    const response = await fetch('/messaging/push-notifications/subscribe', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                            'Accept': 'application/json'
                                        },
                                        body: JSON.stringify({
                                            endpoint: subscription.endpoint,
                                            public_key: arrayBufferToBase64(subscription.getKey('p256dh')),
                                            auth_token: arrayBufferToBase64(subscription.getKey('auth')),
                                            content_encoding: 'aesgcm'
                                        })
                                    });

                                    if (!response.ok) {
                                        throw new Error(`HTTP error! status: ${response.status}`);
                                    }

                                    const result = await response.json();
                                    if (result.message === 'Subscription successful') {
                                        button.textContent = 'Notifications Enabled';
                                        button.disabled = true;
                                        button.style.backgroundColor = '#28a745';
                                        // Store the permission state in localStorage
                                        localStorage.setItem('notificationPermission', 'granted');
                                    } else {
                                        throw new Error('Subscription failed');
                                    }
                                } else if (permission === 'denied') {
                                    showPermissionBlockedMessage(isEdge);
                                    localStorage.setItem('notificationPermission', 'denied');
                                }
                            } catch (error) {
                                console.error('Error setting up notifications:', error);
                                button.textContent = 'Enable Notifications (Failed)';
                                button.style.backgroundColor = '#dc3545';
                                // Remove the button after 5 seconds
                                setTimeout(() => button.remove(), 5000);
                            }
                        };
                        document.body.appendChild(button);
                    } else {
                        // For other browsers, request permission directly
                        permission = await Notification.requestPermission();
                        if (permission === 'granted') {
                            try {
                                await subscribeToPush(registration);
                                localStorage.setItem('notificationPermission', 'granted');
                            } catch (error) {
                                console.error('Error subscribing to push notifications:', error);
                            }
                        } else if (permission === 'denied') {
                            showPermissionBlockedMessage(isEdge);
                            localStorage.setItem('notificationPermission', 'denied');
                        }
                    }
                }
            } catch (error) {
                console.error('Error setting up push notifications:', error);
            }
        });
    }

    // Function to show permission blocked message
    function showPermissionBlockedMessage(isEdge) {
        const messageDiv = document.createElement('div');
        messageDiv.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 15px 20px;
            background-color: #dc3545;
            color: white;
            border-radius: 5px;
            z-index: 1000;
            max-width: 400px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        `;

        let message;
        if (isEdge) {
            message = `
                <div style="margin-bottom: 10px;">
                    <strong>Step 1:</strong> Click the tune icon (⚙️) next to the URL in your address bar
                </div>
                <div style="margin-bottom: 10px;">
                    <strong>Step 2:</strong> Click "Page Info"
                </div>
                <div style="margin-bottom: 10px;">
                    <strong>Step 3:</strong> Find "Notifications" and change it to "Allow"
                </div>
                <div style="margin-bottom: 10px;">
                    <strong>Step 4:</strong> Refresh the page
                </div>
            `;
        } else {
            message = `
                <div style="margin-bottom: 10px;">
                    <strong>Step 1:</strong> Click the lock/info icon in the address bar
                </div>
                <div style="margin-bottom: 10px;">
                    <strong>Step 2:</strong> Find "Notifications" and change it to "Allow"
                </div>
                <div style="margin-bottom: 10px;">
                    <strong>Step 3:</strong> Refresh the page
                </div>
            `;
        }

        messageDiv.innerHTML = `
            <div style="margin-bottom: 10px; font-weight: bold; font-size: 1.1em;">Notification Permission Blocked</div>
            <div style="margin-bottom: 15px;">To enable notifications, follow these steps:</div>
            ${message}
            <div style="margin-top: 15px; display: flex; justify-content: space-between; align-items: center;">
                <button onclick="window.location.reload()" style="
                    background: #28a745;
                    color: white;
                    border: none;
                    padding: 8px 15px;
                    border-radius: 3px;
                    cursor: pointer;
                    margin-right: 10px;
                ">Refresh Page</button>
                <button onclick="this.parentElement.parentElement.remove()" style="
                    background: white;
                    color: #dc3545;
                    border: none;
                    padding: 8px 15px;
                    border-radius: 3px;
                    cursor: pointer;
                ">Dismiss</button>
            </div>
        `;

        document.body.appendChild(messageDiv);
    }

    // Function to subscribe to push notifications
    async function subscribeToPush(registration) {
        try {
            // Get the public VAPID key
            const publicKey = document.querySelector('meta[name="push-notification-public-key"]').content;
            
            // Subscribe to push notifications
            const subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(publicKey)
            });

            // Send subscription to server
            const response = await fetch('/messaging/push-notifications/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    endpoint: subscription.endpoint,
                    public_key: arrayBufferToBase64(subscription.getKey('p256dh')),
                    auth_token: arrayBufferToBase64(subscription.getKey('auth')),
                    content_encoding: 'aesgcm'
                })
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            if (result.message !== 'Subscription successful') {
                throw new Error('Subscription failed');
            }

            return true;
        } catch (error) {
            console.error('Error subscribing to push notifications:', error);
            throw error;
        }
    }

    // Utility functions for VAPID key conversion
    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/\-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    function arrayBufferToBase64(buffer) {
        const binary = String.fromCharCode.apply(null, new Uint8Array(buffer));
        return window.btoa(binary);
    }
</script>
    <audio id="notificationSound" src="{{ asset('assets/sounds/notification.mp3') }}" preload="auto"></audio>


    @yield('page-css')
    <style>
        .select2-container .select2-selection--single {
            height: 34px !important;
        }

        <head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta http-equiv="X-UA-Compatible" content="ie=edge">< !-- CSRF Token --><meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('page-title') PeriOp</title>
		 <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
		< !-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />--><link rel="stylesheet" href="{{asset('assets/styles/vendor/calendar/fullcalendar.min.css')}}">@yield('before-css') {
                {
                -- form wizard --
            }
        }

        <link rel="stylesheet" href="{{ asset('assets/styles/vendor/tsf-wizard.bundle.min.css') }}"> {
                {
                -- pickupdate --
            }
        }

        <link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.css') }}"><link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.date.css') }}"> {
                {
                -- theme css --
            }
        }

        <link id="gull-theme" rel="stylesheet" href="{{ asset('assets/styles/css/themes/lite-purple.min.css') }}"><link rel="stylesheet" href="{{ asset('assets/styles/vendor/perfect-scrollbar.css') }}">< !-- dropdown css -->
		{
                {
                -- page specific css --
            }
        }

      @yield('page-css') <style>.select2-container .select2-selection--single {
            height: 34px !important;
        }

        .select2-container--default .select2-selection--single {
            /* border: 1px solid #ccc !important;*/
            border-radius: 0px !important;
        }

        
        /* Notification Popup Styling */
        /* .notification-popup {
            display: none; 
            position: fixed;
            top: 89px; 
            right: 32px; 
            text-align: center;
            font-weight: bold;
            height: 44px;
            box-shadow: 0 1px 15px rgba(0, 0, 0, .04), 0 1px 6px rgba(0, 0, 0, .04);
            align-items: center;
            flex-wrap: wrap;
            justify-content: space-between;
            background: #fff;
            z-index: 100;
            min-width: 300px; */

            
            /* background: #69aac2; 054175 */
            /* color: white; */
            /* padding: 15px; */
            /* padding-top: 7px; */
            /* border-radius: 5px; */
            /* box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); */
            /* z-index: 1000; */
            /* min-width: 250px; */
        /* } */

        /* p.notification-msg{
            text-align: left;
            margin-top: 4px;
        } */
        /* Close Button */
        /* .close-btn {
            position: absolute;
            top: 9px;
            right: 10px;
            cursor: pointer;
            font-size: 16px;
        } */

        .notification-popup {
            display: none;
            position: fixed;
            top: 89px;
            right: 32px;
            /* text-align: center; */
            font-weight: bold;
            height: auto; /* Allow height to adjust based on content */
            max-height: 200px; /* Optional: to prevent it from getting too tall */
            overflow-y: auto; /* Allow scrolling if messages exceed max-height */
            box-shadow: 0 1px 15px rgba(0, 0, 0, .04), 0 1px 6px rgba(0, 0, 0, .04);
            align-items: center;
            flex-wrap: wrap;
            justify-content: space-between;
            background: #fff;
            z-index: 100;
            min-width: 300px;
            padding: 10px;
        }

        p.notification-msg {
            text-align: left;
            margin-top: 4px;
            padding: 4px 0;
        }

        .close-btn {
            position: absolute;
            top: 9px;
            right: 10px;
            cursor: pointer;
            font-size: 16px;
        }

        .notification-msg{
            padding-right: 26px;
        }

    </style>

</head>

<?php $themeMode = "";
$activemode = activeThemeMode(session()->get('userid'));
if (session()->get('darkmode') == '1' || $activemode == '1') {
    $themeMode = "dark-theme";
} ?>

<body class="text-start {{$themeMode}}">
    {{-- <!-- @vite(['resources/js/appInertia.js','resources/laravel/js/bootstrap.js','resources/laravel/js/form.js', 'resources/laravel/js/utility.js','resources/laravel/js/carePlanDevelopment.js', 'resources/laravel/js/ccmcpdcommonJS.js']) --> --}}

    <!-- <div id="app">        -->
    @php
    $layout = session('layout');
    @endphp
    <!-- Pre Loader Strat  -->
    <div class='loadscreen' id="preloader">
        <div class="loader "><!-- spinner-bubble spinner-bubble-primary -->
            <img src="{{'/images/loading.gif'}}" width="150" height="150">
        </div>
    </div>
    <!-- Pre Loader end  -->
    <div class="app-admin-wrap layout-sidebar-vertical sidebar-full">
       
        <!-- ============ end of header menu ============= -->
        @include('Theme::layouts_2.sidebar')
        <div class="switch-overlay"></div>
        <!-- ============ end of left sidebar ============= -->
        <!-- ============ Body content start ============= -->
        <div class="main-content-wrap  mobile-menu-content bg-off-white m-0 d-flex flex-column  flex-grow-1">
        @include('Theme::layouts_2.header-menu')
            <div class="main-content" style="padding-top: 1.5rem !important;">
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


    <!-- </div> -->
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
                    <button type="button" class="btn btn-default float-left" id="logout_no" data-dismiss="modal">No</button>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- LAModel Ended here -->

   


    {{-- common js --}}

    <script src="{{ asset('assets/js/common-bundle-script.js')}}"></script>
    <script defer src="{{asset('assets/js/laravel/iapp.js')}}"></script>

    <!--script src="{{  asset('assets/js/ckeditor.js')}}"></script--->
    <script src="https://cdn.ckeditor.com/4.14.0/basic/ckeditor.js"></script>
    {{-- page specific javascript --}}
    {{-- form.basic --}}
    <script src="{{asset('assets/js/form.basic.script.js')}}"></script>
    {{-- theme javascript --}}

    {{-- <script src="{{'assets/js/es5/script.js'}}"></script> --}}

    <script src="{{asset('assets/js/script.js')}}"></script>

    <script src="{{asset('assets/js/sidebar-horizontal.script.js')}}"></script>


    {{-- laravel js --}}

    <!-- <script src="{{asset('assets/js/laravel/additionalMethods.js')}}"></script> -->
    <script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>

    <!--<script src="{{asset('assets/js/datatables.script.js')}}"></script>-->
    <script src="{{asset('assets/js/vendor/dataTables.select.min.js')}}"></script>

    <script src="{{asset('assets/js/vendor/datatables/dataTables.editor.min.js')}}"></script>

    <!--  <script src="https://code.jquery.com/jquery-migrate-3.0.0.min.js"></script>  -->
    <script src="{{asset('assets/js/vendor/jquery-migrate-3.0.0.min.js')}}"></script>
    <!-- <script src="https://code.jquery.com/ui/1.10.2/jquery-ui.js" ></script> -->

    <script src="{{asset('assets/js/laravel/app.js')}}"></script>

    {{-- page specific javascript --}}

    <!--<script src="{{asset('assets/js/vendor/jquery.smartWizard.min.js')}}"></script>
            <script src="{{asset('assets/js/smart.wizard.script.js')}}"></script> -->
    <script src="{{asset('assets/js/vendor/parsley.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/tsf-wizard.bundle.min.js')}}"></script>
    <script src="{{asset('assets/js/customizer.script.js')}}"></script>



    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-notify/0.2.0/js/bootstrap-notify.js" ></script> -->
    <!-- dropdown js -->
    <!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>-->
    <!-- Latest compiled and minified JavaScript -->
    <!--  <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>   -->
    <!--  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script> 
              -->
    <script src="{{asset('assets/js/external-js/bootstrap-1.13.14-select.min.js')}}"></script>
    <script src="{{asset('assets/js/laravel/select2.min.js')}}"></script>
    <!-- (Optional) Latest compiled and minified JavaScript translation files
            <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/i18n/defaults-*.min.js"></script> -->

    <script>
        function devicesclear() {
            $("#devices_form input[name='device_id']").val('');
            $('#partner_id').val('');
            $('#partner_devices_id').val('');
            $(`form[name="devices_form"]`).find(".is-invalid").removeClass("is-invalid");
            $(`form[name="devices_form"]`).find(".invalid-feedback").html("");
        }

        function getDevice(id) {
            if (id.checked) {
                var y = id.id;
                var editor = CKEDITOR.instances['email_title_area'].getData();
                var data = editor + '<li>' + y + '</li>';
                CKEDITOR.instances['email_title_area'].setData(data);
            } else {
                var myTextArea = CKEDITOR.instances['email_title_area'].getData();
                var text = $.trim(myTextArea.replace('<li>' + id.id + '</li>', ""));
                CKEDITOR.instances['email_title_area'].setData(text);
            }
        }

        $("[name='partner_id']").on("change", function() {
            if ($(this).val() == '') {
                var partner_id = null;
                util.updatePartnerDevice(parseInt(partner_id), $("#partner_devices_id"));
            } else {
                util.updatePartnerDevice(parseInt($(this).val()), $("#partner_devices_id"));
            }
        });

        let notificationShown = false;
        let previousCount = 0;

        /* dsd */
        /* function setIntervalMCFunctionAgain() {
            var id = $("input[name='patient_id']").val();
            $.ajax({
                url: "/messaging/get-message-counts",
                type: 'GET',
                success: function(res) {
                    $(".message-notification").html('');
                    $(".message-notification").append(res.trim());
                    setTimeout(function() {
                        setIntervalMCFunction();
                    }, 10000);
                }
            });
        }

        function setIntervalMCFunction() {
            var id = $("input[name='patient_id']").val();
            $.ajax({
                url: "/messaging/get-message-counts",
                type: 'GET',
                success: function(res) {
                    $(".message-notification").html('');
                    $(".message-notification").append(res.trim());
                    setTimeout(function() {
                        setIntervalMCFunctionAgain();
                    }, 10000);
                }
            });
        } */

        let isMuted = false;

        function updateIcon() {
            const icon = document.getElementById('muteIcon');
            console.log("mute 1 unmute 0:",isMuted);
            icon.className = isMuted 
                ? 'nav-icon mr-2 i-Close'
                : 'nav-icon mr-2 i-Bell';
        }

        function fetchMuteStatusFromDB() {
            $.ajax({
                url: '/messaging/get-mute-status',
                type: 'GET',
                success: function (res) {
                    isMuted = res.notification_muted === 1;
                    updateIcon();
                },
                error: function () {
                    console.error("Failed to fetch mute status.");
                    isMuted = false;
                    updateIcon();
                }
            });
        }

        document.getElementById('muteToggleBtn').addEventListener('click', () => {
            isMuted = !isMuted;
            updateIcon();

            $.ajax({
                url: '/messaging/toggle-mute',
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    console.log('Updated mute status:', res.notification_muted);
                },
                error: function (err) {
                    console.error('Failed to save mute status', err);
                }
            });
        });

        updateIcon(); 

        function playNotificationSound() { 
            if (isMuted) return;

            const audio = document.getElementById('notificationSound');
            if (!audio) return;

            audio.muted = false;
            audio.volume = 0.5;

            audio.play().catch(function (error) {
                console.log("Sound play error:", error.message);
            });
        }

        function setIntervalMCFunctionAgain() { 
            $.ajax({
                url: "/messaging/get-message-counts",
                type: 'GET',
                success: function(res) {
                    let messageCount = res.messageCount;
                    let notifications = res.notifications; 
                    
                    $(".message-notification").html('');
                    $(".message-notification").append(messageCount); // Update UI with message count

                    if (window.location.pathname === '/messaging/message-log') {
                        return; // If we're on the message log page, skip showing the notification
                    } else{
                        // Only show the notification if notifyCount > 0 and it's not closed manually
                        $(".notification-msg").html(''); 

                        
                        // Only show the notification if there are new messages for any patient
                        notifications.forEach(function(notification) {
                            if (notification.notifyCount > 0 ) {
                                let notificationText;
                                let timestamp = new Date(notification.timestamp).toLocaleString();

                                notificationText = `${notification.notifyCount} new messages from ${notification.senderName}`;
                            
                                $(".notification-msg").append(
                                    `<p class="notification-item" 
                                        data-patientid="${notification.patientId}" 
                                        data-number="${notification.number}" 
                                        data-name="${notification.senderName}">
                                        ${notificationText} <br>
                                        <small>${timestamp}</small>
                                    </p>`
                                );

                                /* playNotificationSound(); */
                                if (notification.notifyCount > previousCount) {
                                    console.log("in if conditons:",previousCount);
                                    playNotificationSound();
                                }
                            }
                        });

                        if ($(".notification-msg").text().trim()) {
                            $("#notificationPopup").fadeIn();
                        }

                        // Update notificationShown to prevent showing the same notification
                        /* previousCount = notifications.reduce((sum, notification) => sum + notification.notifyCount, 0); */

                        // Fix: Ensure previousCount is calculated correctly
                        previousCount = Array.isArray(notifications) 
                            ? notifications.reduce((sum, notification) => sum + (notification.notifyCount || 0), 0)
                            : 0;

                        console.log(previousCount);
                    }

                    setTimeout(function() {
                        setIntervalMCFunctionAgain();
                    }, 10000);
                }
            });
        }

        function closeNotification() { //alert(notificationShown);
            $.ajax({
                url: "/messaging/update-message-notify-counts",
                type: 'POST',
                success: function(res) {
                    $("#notificationPopup").fadeOut();
                    notificationShown = true;
                }
            });
        }

        function setIntervalMCFunction() {
            var id = $("input[name='patient_id']").val();
            $.ajax({
                url: "/messaging/get-message-counts",
                type: 'GET',
                success: function(res) {

                    let messageCount = res.messageCount;
                    let notifications = res.notifications; // Array of notifications for each patient

                    $(".message-notification").html('');
                    $(".message-notification").append(messageCount); // Update UI with message count
                    
                    if (window.location.pathname === '/messaging/message-log') {
                        return; // If we're on the message log page, skip showing the notification
                    } else {
                        notifications.forEach(function(notification) {
                            // Ensure notification is not already shown for this patient and there are new messages
                            if (notification.notifyCount > previousCount) {
                                notificationShown = false;
                            }

                            // Only show the notification if notifyCount > 0 and it's not closed manually
                            if (notification.notifyCount > 0 && !notificationShown) {
                                let notificationText;
                                let timestamp = new Date(notification.timestamp).toLocaleString();

                                notificationText = `${notification.notifyCount} new messages from ${notification.senderName}`;
                            
                                $(".notification-msg").append(
                                    `<p class="notification-item" 
                                        data-patientid="${notification.patientId}" 
                                        data-number="${notification.number}" 
                                        data-name="${notification.senderName}">
                                        ${notificationText} <br>
                                        <small>${timestamp}<small>
                                    </p>`
                                );

                                playNotificationSound();
                            }
                            if ($(".notification-msg").text().trim()) {
                                $("#notificationPopup").fadeIn();
                            }
                        });
                    }

                    // Call the function again after 10 seconds
                    setTimeout(function() {
                        setIntervalMCFunctionAgain();
                    }, 10000);
                }
            });
        }


        /* $("#notificationPopup").on("click", function() {  */
        $(document).on("click", ".notification-item", function() {
            
            let patientId = $(this).data("patientid");
            let number = $(this).data("number");
            let name = $(this).data("name");
            closeNotification();
            /* window.location.href = "/messaging/message-log"; // Redirect to message log route */

            window.location.href = "/messaging/message-log?patientId=" + encodeURIComponent(patientId) + 
                           "&number=" + encodeURIComponent(number) + 
                           "&name=" + encodeURIComponent(name);
        });

        $(document).ready(function() { 
            fetchMuteStatusFromDB();

            /* const audio = document.getElementById('notificationSound');
             if (audio) {
                audio.play().then(() => {
                    audio.pause();
                    audio.currentTime = 0;
                    console.log("Audio context unlocked");
                }).catch((err) => {
                    console.log("Audio still blocked:", err.message);
                });
            } */
            localStorage.setItem("idleTime", 0);
            util.getSessionLogoutTimeWithPopupTime();
            var idleInterval = setInterval(checkTimeInterval, 1000); // 1 Seconds
            $(this).mousemove(function(e) {
                localStorage.setItem("idleTime", 0);
            });

            setIntervalMCFunction();

            var $body = $("body");

           
            CKEDITOR.replace('email_title_area');
            $('.select2').select2();
            $('.select2-container--default .select2-selection--single').attr('style', 'border-radius: 0.25rem !important');

            $(document).one('click keydown', function () {
                const audio = document.getElementById('notificationSound');
                if (audio) {
                    audio.play().then(() => {
                        audio.pause();
                        audio.currentTime = 0;
                        console.log("Audio context unlocked");
                    }).catch((err) => {
                        console.warn("Audio still blocked:", err.message);
                    });
                }
            });


        });
    


        /*********************************************************************************************************************************************** */
        

        function getCurrentTimeInCST() {
            const now = new Date();
            const options = { timeZone: 'America/Chicago', hour12: false };
            return now.toLocaleString('en-US', options);
        }
        function isWithinBusinessHours() {
            const currentTime = getCurrentTimeInCST().split(', ')[1]; // Extracts HH:mm:ss
            const businessStartTime = "{{ session('business_start_time') }}";
            const businessEndTime = "{{ session('business_end_time') }}";
            /* console.log("currentTime:", currentTime);
            console.log("businessStartTime:", businessStartTime);
            console.log("businessEndTime:", businessEndTime); */

            return currentTime >= businessStartTime && currentTime <= businessEndTime;
        }

        var checkTimeInterval = function timerIncrement() {
            var sessionIdleTime = parseInt(localStorage.getItem("idleTime"), 10) || 0;
            var showPopupTime = parseInt(localStorage.getItem("showPopupTime"), 10);
            var sessionTimeoutInSeconds = parseInt(localStorage.getItem("sessionTimeoutInSeconds"), 10);
            var systemDate = new Date(localStorage.getItem("systemDate"));
            
            document.getElementById('timeoutValue').innerText = sessionTimeoutInSeconds / 60;

            // Validate sessionTimeoutInSeconds and showPopupTime
            if (!sessionTimeoutInSeconds || sessionTimeoutInSeconds <= 0 || isNaN(sessionTimeoutInSeconds)) {
                sessionTimeoutInSeconds = 1800; // Default to 30 minutes
                localStorage.setItem("sessionTimeoutInSeconds", sessionTimeoutInSeconds);
            }
            if (!showPopupTime || showPopupTime <= 0 || isNaN(showPopupTime)) {
                showPopupTime = sessionTimeoutInSeconds - 10; // Default to 10 seconds before timeout
                localStorage.setItem("showPopupTime", showPopupTime);
            }

            var currentDate = new Date();
            var elapsedTimeInSeconds = Math.abs((currentDate - systemDate) / 1000);
            var idleTime = sessionIdleTime + (elapsedTimeInSeconds % 60);

            /* console.log("idleTime:", idleTime);
            console.log("showPopupTime:", showPopupTime);
            console.log("sessionTimeoutInSeconds:", sessionTimeoutInSeconds); */

            if (isWithinBusinessHours()) {
                // Reset idle time during business hours
                idleTime = 0;
                /* console.log("Within business hours. Idle time reset."); */
            } else {
                /* console.log("Not Within business hours. Idle time reset."); */
                if (idleTime >= showPopupTime) {
                    if (!$('#logout_modal').is(':visible')) {
                        $('#logout_modal').modal('show');
                    }

                    if (idleTime >= sessionTimeoutInSeconds) { 
                        if ($('#logout_modal').is(':visible')) {
                            $("#sign-out-btn")[0].click();
                            /* var base_url = window.location.origin;
                            window.location.href = base_url + '/rcare-login';
                            window.location.reload(); */
                        }
                    }
                }
            }

            localStorage.setItem("idleTime", idleTime.toString());
            localStorage.setItem("systemDate", currentDate.toString());
        };
        $("#logout_yes").click(function(e) {
            $("#sign-out-btn")[0].click();
        });

        $("#logout_no").click(function(e) {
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

        $(".ps-3").click(function() {
            if($(".app-admin-wrap.sidebar-full .sidebar-panel").hasClass("hidemenu")){
                $(".app-admin-wrap.sidebar-full .sidebar-panel").removeClass("hidemenu"); 
                $(".app-admin-wrap.sidebar-full .main-content-wrap").removeClass("hidemenu-wrap"); 
            }else{
                $(".app-admin-wrap.sidebar-full .sidebar-panel").addClass("hidemenu"); 
                $(".app-admin-wrap.sidebar-full .main-content-wrap").addClass("hidemenu-wrap"); 
            }
            
        });

        //******************************************************************************************************************************************************** */                
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var sessionLifetime = {{ config('session.lifetime') }}; // in minutes
        var warningTime = 1; // minutes before session expires to show warning

        var warningTimeout = (sessionLifetime - warningTime) * 60 * 1000;
        var logoutTimeout = sessionLifetime * 60 * 1000;
console.log('sessionLifetime',sessionLifetime);
console.log('warningTimeout',warningTimeout);
console.log('logoutTimeout',logoutTimeout);
        setTimeout(function () {
            if (confirm('Your session is about to expire. Click "OK" to extend your session or "Cancel" to log out.')) {
                // Extend session
                fetch('/keep-alive', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })
                    .then(response => {
                        if (response.ok) {
                            alert('Session extended.');
                            location.reload();
                        } else {
                            alert('Failed to extend session.');
                            window.location.href = '/login';
                        }
                    });
            } else {
                // Log out
                window.location.href = '/logout';
            }
        }, warningTimeout);

        setTimeout(function () {
            alert('Your session has expired.');
            window.location.href = '/login';
        }, logoutTimeout);
    });
</script>

    @yield('page-js')
    <script src="{{asset('assets/js/tooltip.script.js')}}"></script>
    @yield('bottom-js')
</body>

</html>