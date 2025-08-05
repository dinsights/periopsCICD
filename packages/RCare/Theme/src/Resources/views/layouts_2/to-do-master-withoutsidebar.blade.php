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