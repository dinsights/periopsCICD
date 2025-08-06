    <div class=" main-header bg-white d-flex justify-content-between p-2">
        <!--div class="logo">
            <img src="{{asset('assets/images/logo.png')}}" alt="">
        </div-->
        <!-- Notification Popup -->
        <div id="notificationPopup" class="notification-popup  bg-white justify-content-between p-2">
            <span class="close-btn" onclick="closeNotification()">&times;</span>
            <div  class="notification-msg"></div >
        </div>
        <div class="d-flex align-items-center">
        <div class="menu-toggle mobile-menu-icon">
            <div></div> 
            <div></div>
            <div>
            </div>
        </div>
            <a href="{{ route('patients.list') }}"> <img src="{{'/images/home.png'}}" class="home-icon d-sm-inline-block" alt="" aria-expanded="false" height='27'></a>
            <div class="form-row" style="color: #fff; background-color: transparent; font-weight: bold;">
            </div>
        </div>
        
        <div class="header-part-right">
            <!-- Full screen toggle -->
            <a href="{{ route('message.log') }}"> <em class="nav-icon mr-2 i-Envelope" style="color:#69aac2 !important;">
            <mark class="message-notification">0</mark></em></a>
            <button id="muteToggleBtn" style="background: #fff; border: none;">
                <em id="muteIcon" class="nav-icon mr-2 i-Bell" style="color:#69aac2 !important;"></em>
            </button>
            <em class="i-Full-Screen header-icon text-muted d-sm-inline-block" id="fullscreen" data-fullscreen></em>
            <!-- User avatar dropdown -->
            <div class="dropdown">
                <div class="user col align-self-end">
                    @if((Session('profile_img') != NULL) && !empty(Session('profile_img')) && file_exists('/images/usersRcare/'.Session('profile_img')))
                    <img src="{{'/images/usersRcare/'.(Session('profile_img'))}}" id="userDropdown" alt="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    @else
                    <img src="{{asset('assets/images/faces/avatar.png')}}" id="userDropdown" alt="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    @endif

                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                        <div class="dropdown-header">
                            <em class="i-Lock-User mr-1" style="color:#69aac2 !important;"></em> <?php echo Session::get('f_name') . ' ' . Session::get('l_name'); ?>
                        </div>
                        <!-- <em class="i-Over-Time" style="color: #3f829a;padding-left: 23px;"></em><span class="cmtotaltimespent" data-toggle="tooltip" data-placement="right" title="" data-original-title="Total Time spent/Total No. of patients" style="margin-left: 8px; "></span> -->
                        <a class="dropdown-item" href="{{route('logout')}}" id="sign-out-btn"><b style="color:#69aac2 !important;" >Sign out</b></a> 
                        <!-- @if( (Session('parentrole') != NULL) && !empty(Session('parentrole')) && (Session('role') != '6'))
                        <a href="#" title="Login As Parentdeveloper">
                            <button type="button" id="loginasparentdeveloper" class="btn btn-primary" onclick="util.loginAction('<?php echo Session::get('parentuserid') ?>')">
                                Login As ParentDeveloper</button></a>
                        @endif -->

                        <!-- <label class="checkbox checkbox-primary" style="margin-left: 19px;">
                            <input type="checkbox" name="test" id="dark-checkbox" <?php if ($themeMode == 'dark-theme') { echo "checked";} ?>>
                            <span>Enable Dark Mode</span>
                            <span class="checkmark"></span>
                        </label> -->
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- header top menu end -->