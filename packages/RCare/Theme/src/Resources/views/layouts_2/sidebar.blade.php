<?php 
    // $menu = App\Models\Menus::where('parent','=',0)->orderBy('sequence','asc')->get(); 

    // $menu = DB::table('rcare_menu_master')->where('parent', '=', '0')
    // ->where('status', '=', '1')
    // ->whereIn('service_id',function($query){$query->select('service_id')->from('rcare_role_services')->where('role_id', '=','35')
    // ->where('crud', 'LIKE', '%r%');
    // })
    // ->orderBy('sequence','asc')->get();

   // $menu = mainMenus();
    
?>

<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico')}}">
<style>
.menubadge {
    display: inline-flex;          /* flex inside span */
    justify-content: center;       /* center horizontally */
    align-items: center;           /* center vertically */
    border-radius: 20px;
    border: 2px solid #fff;
    width: 20px;
    height: 20px;
    background-color: #e40c0c;
    margin-left: 6px;              /* tighter spacing */
    font-size: 10px;
    font-family: Roboto, sans-serif;
    font-weight: 700;
    color: #fff;
}

</style>
<?php
if (Session::get('user_type') == 1) {
    $menu = mainMenus();
    $submenu = subMenus();
    $subsubmenu = "";
} else {
    $menu = orgmainMenus();
    $submenu = orgsubMenus();
    $subsubmenu = orgsubsubMenus();
    $vendorCount = AddvendorRequestCount();
}
?>

<!--=============== Left side End ================-->

<div class="sidebar-panel">
    <div class="gull-brand pe-3 text-center mt-4 mb-2 d-flex justify-content-center align-items-center">
    <img class="ps-3" src="{{asset('assets/images/logo.png')}}" alt="">
        <!-- <span class=" item-name text-20 text-primary font-weight-700">GULL</span> -->
        <div class="sidebar-compact-switch ms-auto"><span></span></div>
        
    </div>
    
    <!-- user -->
    <div class="scroll-nav ps" data-perfect-scrollbar="" data-suppress-scroll-x="true">
        <div class="side-nav">
            <div class="main-menu">
                <ul class="metismenu" id="menu">
                 <!-- <p class="main-menu-title text-muted ms-3 font-weight-700 text-13 mt-4 mb-2">UI Elements</p> -->
                @foreach($menu as $mvalues)
                <?php if (($mvalues['menu_url'] == '#') && ($mvalues['parent'] == '0')) { 
                    $cls = "has-arrow";
                    $url = '#';
                    $style = "display:none";
                }else{
                    $cls = "";
                    $url = url('').'/'.$mvalues['menu_url'];
                    $style = "";
                }?>  
                    <li class="Ul_li--hover">
                        <a class="{{ $cls }}"  style="{{ $style }}" href="{{ $url }}" aria-expanded="false">
                            <i class="{{$mvalues['icon']}} text-20 me-2 text-muted"></i>
                            <span class="item-name  text-muted"> {{$mvalues['menu']}} </span> 
                        </a>
                        <ul class="mm-collapse">
                        @foreach($submenu as $smvalue)
                        <?php if ($mvalues['id'] == $smvalue['parent']) {
                                        if ($smvalue['menu_url'] == '#') {
                                            $class_name = 'has-arrow';
                                            $link = '#';
                                        } else {
                                            $class_name = '';
                                            $link = url('') . '/' . $smvalue['menu_url'];
                                        } ?>
                            <li class="item-name">
                                <a class="{{ $class_name }}" href="{{ $link }}">
                                    <i class="nav-icon {{$smvalue['icon']}}" style="color:rgba(17, 24, 39, .75)"></i>
                                    <span class="item-name text-muted d-flex align-items-center">
                                    <span>{{ $smvalue['menu'] }}</span>
                                    @if(strtolower($smvalue['menu']) == 'vendors')
                                         <span class="menubadge vendor-notification">{{ $vendorCount }}</span>
                                    @endif
                                </span>
                                </a>
                                <?php if ((in_array($smvalue['id'], array_column($subsubmenu, 'parent')))) { ?>
                                    <ul class="mm-collapse mm-show" style="">
                                    <?php foreach ($subsubmenu as $ssmenu) {
                                            if (($mvalues['id'] == $smvalue['parent']) && ($smvalue['id'] == $ssmenu['parent'])) { ?>
                                            <li class="item-name">
                                                <a class="" href="{{ url('').'/'.$ssmenu['menu_url']}}">
                                                    <i class="nav-icon {{$ssmenu['icon']}}" style="color:rgba(17, 24, 39, .75)"></i>
                                                    <span class="item-name text-muted">{{$ssmenu['menu']}}</span>
                                                </a>
                                            </li>
                                    <?php }
                                        } ?>
                                    </ul>
                                <?php } ?>
                            </li>
                            <?php  } ?>
                        @endforeach
                        </ul>
                    </li>
                @endforeach
                </ul>
            </div>
        </div>
    <div class="ps__rail-x" style="left: 0px; bottom: 0px;"><div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div></div><div class="ps__rail-y" style="top: 0px; right: 0px;"><div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div></div><div class="ps__rail-x" style="left: 0px; bottom: 0px;"><div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div></div><div class="ps__rail-y" style="top: 0px; right: 0px;"><div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div></div><div class="ps__rail-x" style="left: 0px; bottom: 0px;"><div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div></div><div class="ps__rail-y" style="top: 0px; right: 0px;"><div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div></div></div>

    <!-- side-nav-close -->
</div>