<div class="col-lg-12 mb-3 mt-3">
    <div class="card grey-bg">
        <div class="card-body">
            <div class="form-row">
                <div class="col-md-12">
                    <ul class="list-group">
                        @foreach($scheduler as $index => $item)
                            <li class="list-group-item">
                                <!-- Toggle Button -->
                                <a data-toggle="collapse" href="#module-{{ $index }}" role="button" aria-expanded="false" aria-controls="module-{{ $index }}">
                                    {{ $item->day_before_surgery }} Days - 
                                    {{ $item->scheduler_type == 0 ? 'Pre Surgery' : 'Post Surgery' }}
                                </a>

                                <!-- Collapsible Content -->
                                <div class="collapse mt-2" id="module-{{ $index }}">
                                    <ul class="list-group ml-3">
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                
                                            </li>
                                    </ul>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
