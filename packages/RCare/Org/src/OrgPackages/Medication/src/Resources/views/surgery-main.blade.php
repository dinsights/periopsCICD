@extends('Theme::layouts_2.to-do-master')
@section('main-content')
<div class="row mb-4" id="call-sub-steps">
    <div class="col-md-12">
        <div class="card12"> 
            <div class="row ">
                <div class="col-md-12 ">
                    <div class="card text-left">
                        <div class="card-body" >
                            <!-- <h4 class="card-title mb-3">Surgery</h4> -->
                            <ul class="nav nav-tabs" id="myIconTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="provider-icon-tab" data-toggle="tab" href="#provider" role="tab" aria-controls="provider" aria-selected="true"><i class="nav-icon color-icon i-Hospital mr-1"></i>Surgery</a>
                                </li>
                                
                                <li class="nav-item"> 
                                    <a class="nav-link" id="categorys-icon-tab" data-toggle="tab" href="#categorys" role="tab" aria-controls="categorys" aria-selected="false"><i class="nav-icon color-icon i-First-Aid mr-1"></i>Category</a>
                                </li>

                                <li class="nav-item"> 
                                    <a class="nav-link" id="sub-category-icon-tab" data-toggle="tab" href="#sub-category" role="tab" aria-controls="sub-category" aria-selected="false"><i class="nav-icon color-icon i-Medicine mr-1"></i>Sub Category</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myIconTabContent">
                                <div class="tab-pane show active" id="provider" role="tabpanel" aria-labelledby="provider-icon-tab">
                                    @include('Medication::surgery-list')
                                </div>
                                
                                <div class="tab-pane " id="categorys" role="tabpanel" aria-labelledby="categorys-icon-tab">
                                    @include('Medication::category-list')
                                </div>

                                <div class="tab-pane " id="sub-category" role="tabpanel" aria-labelledby="sub-category-icon-tab">
                                    @include('Medication::sub-category-list')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="app"></div>
@endsection
@section('page-js')
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/datatables.script.js')}}"></script>
<script type="text/javascript">
</script>
@endsection
