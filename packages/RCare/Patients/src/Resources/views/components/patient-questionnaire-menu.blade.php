<div class="scroll-container" style="max-height: 600px; overflow-y: auto;">
    <ul class="list-group">
        {{-- Loop through day groups --}}
        @forelse($filteredSchedulers as $dayTitle => $modules)
            @php 
                // Slugify title to use as element ID
                $id = \Illuminate\Support\Str::slug($dayTitle, '_'); 
            @endphp

            <li class="list-group-item">
                <div class="d-flex justify-content-between align-items-center" style="cursor:pointer;" onclick="toggleSection('{{ $id }}')">
                    {{-- Day heading --}}
                    <strong>{{ $dayTitle }}</strong>
                    <span>
                        <!-- <span class="badge badge-secondary">{{ count($modules) }}</span> -->
                        <span class="toggle-icon ml-2" id="icon-{{ $id }}">➕</span>
                    </span>
                </div>

                <div id="section-{{ $id }}" class="mt-2" style="display: none;">
                    @foreach($modules as $scheduler)
                        <div class="card mt-3">
                            <div class="card-body">

                                <!-- <p><strong>Scheduler ID:</strong> {{ $scheduler->id }}</p> -->
                                <!-- <p><strong>Type:</strong> {{ $scheduler->scheduler_type == 0 ? 'Before Surgery' : 'After Surgery' }}</p> -->
                                <!-- <p><strong>Day Offset:</strong> {{ $scheduler->day_before_surgery }} day(s)</p> -->

                                {{-- ------------------ Questionnaire ------------------ --}}
                                @if($scheduler->q_title)
                                    <p> 
                                        <strong>
                                            {{-- Link to questionnaire --}}
                                            <a href="{{ isset($scheduler->questionnaire_token) ? url('questionnaire/' . $scheduler->questionnaire_token) : '#' }}"
                                               target="_blank" class="ml-2">
                                                {{ $scheduler->q_title }}
                                            </a>
                                        </strong> 
                                        <!-- <b> - 📝 Questionnaire</b><br> -->

                                        @if(!is_null($scheduler->submit_status))
                                            @if($scheduler->submit_status == 1)
                                                <span class="text-success">✅</span> <!--Completed -->
                                                @if($scheduler->submit_time)
                                                    <span class="text-muted ml-1">
                                                        ({{ \Carbon\Carbon::parse($scheduler->submit_time)->format('d M Y h:i A') }})
                                                    </span>
                                                @endif
                                            @else
                                                <!-- <span class="text-danger">❌ Pending</span> -->
                                            @endif
                                        @else
                                            <!-- <span style="color: #ffc107;">❌ Not Attempted</span> -->
                                        @endif
                                    </p>
                                @endif

                                {{-- ------------------ Content ------------------ --}}
                                @if($scheduler->ct_title && $scheduler->ct_uploaded_file) 
                                    <p>
                                        <strong>
                                            {{-- Link to content file --}}
                                            <a href="{{ url('uploaded-doc-file/' . $scheduler->ct_uploaded_file . '/' . ($scheduler->token ?? '')) }}" 
                                               target="_blank" class="ml-2">
                                                {{ $scheduler->ct_title }}
                                            </a>
                                        </strong>
                                        <!-- <b> - 📄 Content</b> -->
                                    </p>
                                @endif

                                {{-- ------------------ Read Status ------------------ --}}
                                @if($scheduler->is_read == true)
                                    <span class="text-success">✅</span> <!--Completed -->
                                @endif
                                {{-- @end  → improper syntax, removed --}}

                                {{-- ------------------ Template Info (Optional / Commented) ------------------ --}}
                                <!-- @if($scheduler->tc_template_id)
                                    <p><strong>Clinic Template:</strong>  ({{ $scheduler->clinic_name ?? 'N/A' }})</p>  
                                    {{ $scheduler->tc_template_id }}
                                @endif
                                @if($scheduler->tp_template_id)
                                    <p><strong>Physician Template:</strong> ({{ $scheduler->provider_name ?? 'N/A' }})</p>
                                    {{ $scheduler->tp_template_id }}
                                @endif
                                @if($scheduler->ts_template_id)
                                    <p><strong>Surgery Template:</strong> ({{ $scheduler->surgery_name ?? 'N/A' }})</p>
                                     {{ $scheduler->ts_template_id }} 
                                @endif -->
                            </div>
                        </div>
                    @endforeach
                </div>
            </li>
        @empty
            <li class="list-group-item text-muted">No schedules available.</li>
        @endforelse
    </ul>
</div>

{{-- Expand/Collapse toggle --}}
<script>
    function toggleSection(id) {
        const section = document.getElementById('section-' + id);
        const icon = document.getElementById('icon-' + id);

        if (section.style.display === 'none') {
            section.style.display = 'block';
            icon.textContent = '➖'; // Show collapse icon
        } else {
            section.style.display = 'none';
            icon.textContent = '➕'; // Show expand icon
        }
    }
</script>
