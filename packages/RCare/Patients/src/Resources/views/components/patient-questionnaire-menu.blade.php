<div class="col-lg-12 mb-3 mt-3">
    <div class="card grey-bg">
        <div class="card-body">
            <div class="form-row">
                <div class="col-md-12">
                    <ul class="list-group">

                        @forelse($groupedSchedulers as $dayTitle => $modules)
                            <li class="list-group-item">
                                <strong>{{ $dayTitle }}</strong>

                                <ul class="mt-2 ml-3">
                                    @foreach($modules as $module)
                                        @if($module->q_title)
                                            <li>
                                                <span class="badge badge-primary">📝 Questionnaire</span> 
                                                <strong>{{ $module->q_title }}</strong>
                                            </li>
                                        @endif

                                        @if($module->ct_title)
                                            <li>
                                                <span class="badge badge-info">📄 Content</span> 
                                                <strong>{{ $module->ct_title }}</strong>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No modules available.</li>
                        @endforelse

                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
