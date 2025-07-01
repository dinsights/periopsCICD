<div class="side-content-wrap">
    <div class="sidebar-left open rtl-ps-none" data-perfect-scrollbar data-suppress-scroll-x="true">
        <ul class="navigation-left">
            <li class="nav-item {{ request()->is('dashboard/*') ? 'active' : '' }} {{ request()->is('large-compact-sidebar/dashboard/*') ? 'active' : '' }}"
                data-item="dashboard">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Bar-Chart"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
                <div class="triangle"></div>
            </li>
            <li class="nav-item {{ request()->is('uikits/*') ? 'active' : '' }}" data-item="uikits">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Library"></i>
                    <span class="nav-text">UI kits</span>
                </a>
                <div class="triangle"></div>
            </li>
            <li class="nav-item {{ request()->is('extrakits/*') ? 'active' : '' }}" data-item="extrakits">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Suitcase"></i>
                    <span class="nav-text">Extra kits</span>
                </a>
                <div class="triangle"></div>
            </li>
            <li class="nav-item {{ request()->is('apps/*') ? 'active' : '' }}" data-item="apps">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Computer-Secure"></i>
                    <span class="nav-text">Apps</span>
                </a>
                <div class="triangle"></div>
            </li>


            <li class="nav-item {{ request()->is('forms/*') ? 'active' : '' }}" data-item="forms">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-File-Clipboard-File--Text"></i>
                    <span class="nav-text">Forms</span>
                </a>
                <div class="triangle"></div>
            </li>

            <li class="nav-item {{ request()->is('charts/*') ? 'active' : '' }}" data-item="charts">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Bar-Chart-5"></i>
                    <span class="nav-text">Charts</span>
                </a>
                <div class="triangle"></div>
            </li>


            <li class="nav-item {{ request()->is('datatables/*') ? 'active' : '' }}">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-File-Horizontal-Text"></i>
                    <span class="nav-text">Datatables</span>
                </a>
                <div class="triangle"></div>
            </li>
            <li class="nav-item {{ request()->is('sessions/*') ? 'active' : '' }}" data-item="sessions">
                <a class="nav-item-hold" href="/test.html">
                    <i class="nav-icon i-Administrator"></i>
                    <span class="nav-text">Sessions</span>
                </a>
                <div class="triangle"></div>
            </li>
            <li class="nav-item {{ request()->is('others/*') ? 'active' : '' }}" data-item="others">
                <a class="nav-item-hold" href="">
                    <i class="nav-icon i-Double-Tap"></i>
                    <span class="nav-text">Others</span>
                </a>
                <div class="triangle"></div>
            </li>
            <li class="nav-item">
                <a class="nav-item-hold" href="http://demos.ui-lib.com/gull-html-doc/" target="_blank">
                    <i class="nav-icon i-Safe-Box1"></i>
                    <span class="nav-text">Doc</span>
                </a>
                <div class="triangle"></div>
            </li>
        </ul>
    </div>

    <div class="sidebar-left-secondary rtl-ps-none" data-perfect-scrollbar data-suppress-scroll-x="true">
        <i class="sidebar-close i-Close" (click)="toggelSidebar()"></i>
        <header>
            <div class="logo">
                <img src="{{asset('assets/images/logo-text.png')}}" alt="">
            </div>
        </header>
        <!-- Submenu Dashboards -->
        <div class="submenu-area" data-parent="dashboard">
            <header>
                <h6>Dashboards</h6>
                <p>Lorem ipsum dolor sit.</p>
            </header>
            <ul class="childNav" data-parent="dashboard">
                <li class="nav-item ">
                    <a class="{{ Route::currentRouteName()=='dashboard_version_1' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-Clock-3"></i>
                        <span class="item-name">Version 1</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#"
                        class="{{ Route::currentRouteName()=='dashboard_version_2' ? 'open' : '' }}">
                        <i class="nav-icon i-Clock-4"></i>
                        <span class="item-name">Version 2</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='dashboard_version_3' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-Over-Time"></i>
                        <span class="item-name">Version 3</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='dashboard_version_4' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-Clock"></i>
                        <span class="item-name">Version 4</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="submenu-area" data-parent="forms">
            <header>
                <h6>Forms</h6>
                <p>Lorem ipsum dolor sit.</p>
            </header>
            <ul class="childNav" data-parent="forms">

                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='forms-basic' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-File-Clipboard-Text--Image"></i>
                        <span class="item-name">Basic Elements</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='basic-action-bar' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-File-Clipboard-Text--Image"></i>
                        <span class="item-name">Basic action bar </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='form-layouts' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-Split-Vertical"></i>
                        <span class="item-name">Form Layouts</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='multi-column-forms' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-Split-Vertical"></i>
                        <span class="item-name">Multi column forms</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='form-input-group' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-Receipt-4"></i>
                        <span class="item-name">Input Groups</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='form-validation' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-Close-Window"></i>
                        <span class="item-name">Form Validation</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='smartWizard' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-Width-Window"></i>
                        <span class="item-name">Smart Wizard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='tagInput' ? 'open' : '' }}" href="#">
                        <i class="nav-icon i-Tag-2"></i>
                        <span class="item-name">Tag Input</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='form-editor' ? 'open' : '' }}"
                        href="#">
                        <i class="nav-icon i-Pen-2"></i>
                        <span class="item-name">Rich Editor</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="submenu-area" data-parent="charts">
            <header>
                <h6>Charts</h6>
                <p>Lists of useable charts</p>
            </header>
            <ul class="childNav" data-parent="charts">
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='echarts' ? 'open' : '' }}" href="#"
                        title='charts'>
                        <i class="nav-icon i-Bar-Chart-2"></i>
                        <span class="item-name">echarts</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='chartjs' ? 'open' : '' }}" href="#">
                        <i class="nav-icon i-File-Clipboard-Text--Image"></i>
                        <span class="item-name">ChartJs</span>
                    </a>
                </li>



                <li class="nav-item dropdown-sidemenu">
                    <a>
                        <i class="nav-icon i-File-Clipboard-Text--Image"></i>
                        <span class="item-name">Apex Charts</span>
                        <i class="dd-arrow i-Arrow-Down"></i>
                    </a>
                    <ul class="submenu">
                        <li><a class="{{ Route::currentRouteName()=='apexAreaCharts' ? 'open' : '' }}"
                                href="#">Area Charts</a></li>
                        <li><a class="{{ Route::currentRouteName()=='apexBarCharts' ? 'open' : '' }}"
                                href="#">Bar Charts</a></li>
                        <li><a class="{{ Route::currentRouteName()=='apexBubbleCharts' ? 'open' : '' }}"
                                href="#">Bubble Charts</a></li>
                        <li><a class="{{ Route::currentRouteName()=='apexColumnCharts' ? 'open' : '' }}"
                                href="#">Column Charts</a></li>
                        <li><a class="{{ Route::currentRouteName()=='apexCandleStickCharts' ? 'open' : '' }}"
                                href="#">CandleStick Charts</a></li>
                        <li><a class="{{ Route::currentRouteName()=='apexLineCharts' ? 'open' : '' }}"
                                href="#">Line Charts</a></li>
                        <li><a class="{{ Route::currentRouteName()=='apexMixCharts' ? 'open' : '' }}"
                                href="#">Mix Charts</a></li>
                        <li><a class="{{ Route::currentRouteName()=='apexPieDonutCharts' ? 'open' : '' }}"
                                href="#">PieDonut Charts</a></li>
                        <li><a class="{{ Route::currentRouteName()=='apexRadarCharts' ? 'open' : '' }}"
                                href="#">Radar Charts</a></li>
                        

                    </ul>
                </li>


            </ul>
        </div>

        <div class="submenu-area" data-parent="apps">
            <header>
                <h6>Apps</h6>
                <p>Lorem ipsum dolor sit.</p>
            </header>
            <ul class="childNav" data-parent="apps">

                <li class="nav-item dropdown-sidemenu">
                    <a>
                        <i class="nav-icon i-Receipt"></i>
                        <span class="item-name">Task Manager <span
                                class=" ml-2 badge badge-pill badge-danger">New</span></span>
                        <i class="dd-arrow i-Arrow-Down"></i>
                    </a>
                    <ul class="submenu">
                        <li>
                            <a class="{{ Route::currentRouteName()=='task-manager' ? 'open' : '' }}"
                                href="#">
                                <i class="nav-icon i-Receipt"></i>
                                <span class="item-name">Task manager</span>
                            </a>
                        </li>
                        <li>
                            <a class="{{ Route::currentRouteName()=='task-manager-list' ? 'open' : '' }}"
                                href="#">
                                <i class="nav-icon i-Receipt-4"></i>
                                <span class="item-name">Task manager list</span>
                            </a>
                        </li>
                        <li>
                            <a class="{{ Route::currentRouteName()=='toDo' ? 'open' : '' }}" href="#">
                                <i class="nav-icon i-Receipt-4"></i>
                                <span class="item-name">Minimal ToDo</span>
                            </a>
                        </li>
                        <li></li>
                    </ul>
                </li>

                <li class="nav-item dropdown-sidemenu">
                    <a>
                        <i class="nav-icon i-Cash-Register"></i>
                        <span class="item-name">Ecommerce <span
                                class=" ml-2 badge badge-pill badge-danger">New</span></span>
                        <i class="dd-arrow i-Arrow-Down"></i>
                    </a>
                    <ul class="submenu">
                        <li>
                            <a class="{{ Route::currentRouteName()=='ecommerce-products' ? 'open' : '' }}"
                                href="#">
                                <i class="nav-icon i-Shop-2"></i>
                                <span class="item-name">Products</span>
                            </a>
                        </li>


                        
                    </ul>
                </li>

                <li class="nav-item dropdown-sidemenu">
                    <a>
                        <i class="nav-icon i-Business-ManWoman"></i>
                        <span class="item-name">Contacts<span
                                class=" ml-2 badge badge-pill badge-danger">New</span></span>
                        <i class="dd-arrow i-Arrow-Down"></i>
                    </a>
                    <ul class="submenu">

                        <li>
                            <a class="{{ Route::currentRouteName()=='contact-list-table' ? 'open' : '' }}"
                                href="#">
                                <i class="nav-icon i-Business-Mens"></i>
                                <span class="item-name">Contact Table
                                    {{-- <span  class="ml-2 badge badge-pill badge-danger">New</span> --}}
                                </span>
                            </a>
                        </li>
                        <li>
                            <a class="{{ Route::currentRouteName()=='contacts-lists' ? 'open' : '' }}"
                                href="#">
                                <i class="nav-icon i-Business-Mens"></i>
                                <span class="item-name">Contact Lists</span>
                            </a>
                        </li>
                        <li>
                            <a class="{{ Route::currentRouteName()=='contacts-grid' ? 'open' : '' }}"
                                href="#">
                                <i class="nav-icon i-Conference"></i>
                                <span class="item-name">Contact Grid</span>
                            </a>
                        </li>
                        <li>
                            <a class="{{ Route::currentRouteName()=='contact-details' ? 'open' : '' }}"
                                href="#">
                                <i class="nav-icon i-Find-User"></i>
                                <span class="item-name">Contact Details</span>
                            </a>
                        </li>



                    </ul>
                </li>
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='invoice' ? 'open' : '' }}" href="#">
                        <i class="nav-icon i-Add-File"></i>
                        <span class="item-name">Invoice</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='inbox' ? 'open' : '' }}" href="#">
                        <i class="nav-icon i-Email"></i>
                        <span class="item-name">Inbox</span>
                    </a>
                </li>
                
                
            </ul>
        </div>
        <div class="submenu-area" data-parent="extrakits">
            <header>
                <h6>Extra Kits</h6>
                <p>Lorem ipsum dolor sit.</p>
            </header>
            <ul class="childNav" data-parent="extrakits">
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='dropDown' ? 'open' : '' }}" href="#">
                        <i class="nav-icon i-Arrow-Down-in-Circle"></i>
                        <span class="item-name">Dropdown</span>
                    </a>
                </li>

                
            </ul>
        </div>
        <div class="submenu-area" data-parent="uikits">
            <header>
                <h6>UI Kits</h6>
                <p>Lorem ipsum dolor sit.</p>
            </header>
            <ul class="childNav" data-parent="uikits">
                <li class="nav-item">
                    <a class="{{ Route::currentRouteName()=='alerts' ? 'open' : '' }}" href="#">
                        <i class="nav-icon i-Bell1"></i>
                        <span class="item-name">Alerts</span>
                    </a>
                </li>
                
            </ul>
        </div>
        <div class="submenu-area" data-parent="sessions">
            <header>
                <h6>Session Pages</h6>
                <p>Lorem ipsum dolor sit.</p>
            </header>
            <ul class="childNav" data-parent="sessions">
                
            </ul>
        </div>
        <div class="submenu-area" data-parent="others">
            <header>
                <h6>Pages</h6>
                <p>Lorem ipsum dolor sit.</p>
            </header>
            <ul class="childNav" data-parent="others">
                
            </ul>
        </div>
    </div>
    <div class="sidebar-overlay"></div>
</div>
<!--=============== Left side End ================-->