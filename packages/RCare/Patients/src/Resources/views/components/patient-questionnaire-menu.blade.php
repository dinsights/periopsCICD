<div class="col-lg-12 mb-3 mt-3">
    <div class="card grey-bg">
        <div class="card-body">
            <div class="form-row">
                <div class="col-md-12">
                    <ul class="list-group">
                       @foreach($patient_surgery as $index => $item)
                            <!-- @php
                                // Check if any template is pending for this scheduler item
                                $hasPending = false;
                                if(isset($questionnaireTemplates)) {
                                    foreach($questionnaireTemplates as $template) {
                                        if($template->submit_status == 0) {
                                            $hasPending = true;
                                            break;
                                        }
                                    }
                                }
                                $linkColor = $hasPending ? 'text-danger' : 'text-success'; // red for pending, green for complete
                            @endphp -->

                            <li class="list-group-item">
                                <!-- Toggle Button -->
                                <a data-toggle="collapse" href="#module-{{ $index }}"
                                role="button"
                                aria-expanded="false"
                                aria-controls="module-{{ $index }}"
                                class="{{ $linkColor }}">
                                    {{ $item->day_before_surgery }} Days -
                                    {{ $item->scheduler_type == 0 ? 'Pre Surgery' : 'Post Surgery' }}
                                </a>

                                <!-- Collapsible Content -->
                                <!-- <div class="collapse mt-2" id="module-{{ $index }}">
                                    @if(isset($questionnaireTemplates) && count($questionnaireTemplates) > 0)
                                        <ul class="list-group ml-3">
                                            @foreach($questionnaireTemplates as $template)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    Module title - {{ $template->content_title ?? 'Untitled Template' }}
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    Complete Status - {{ $template->submit_status == 0 ? 'Pending' : 'Complete' }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="ml-3 text-muted">No questionnaire templates found.</p>
                                    @endif
                                </div> -->
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
