<div class="col-lg-12 mb-3 mt-3">
    <div class="card grey-bg">
        <div class="card-body">
            <div class="form-row">
                <div class="col-md-12">
                    <!-- <ul>
                        <li>10 Days</li>
                        <li>14 Days</li>
                        <li>20 Days
                            <ul>
                                <li>Sub Modules</li>
                            </ul>
                        </li>
                    </ul> -->
                    <ul>
                        @foreach($scheduler as $item)
                        <li> Menus
                            <ul>
                                <li>{{ $item->day_before_surgery }} Days</li>
                            </ul>
                        </li>
                        @endforeach

                        <li>SubMenus</li>
                        
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
