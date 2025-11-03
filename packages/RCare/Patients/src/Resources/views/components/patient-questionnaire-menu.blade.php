<div class="scroll-container" style="max-height: 600px; overflow-y: auto;">
    <ul class="list-group">
        @forelse($filteredSchedulers ?? [] as $dayTitle => $modules)
            @php 
                $id = \Illuminate\Support\Str::slug($dayTitle, '_'); 
            @endphp

            <li class="list-group-item">
                <div class="d-flex justify-content-between align-items-center" style="cursor:pointer;" onclick="toggleSection('{{ $id }}')">
                    <strong>{{ $dayTitle }}</strong>
                    <span>
                        <span class="toggle-icon ml-2" id="icon-{{ $id }}">➕</span>
                    </span>
                </div>

                <div id="section-{{ $id }}" class="mt-2" style="display: none;">
                    @foreach($modules as $scheduler)

                        @php
                            $hasQuestionnaire = !empty($scheduler->q_title);
                            $hasContent = !empty($scheduler->ct_title) && !empty($scheduler->ct_uploaded_file);
                        @endphp

                        @if($hasQuestionnaire || $hasContent)
                            <div class="card mt-3">
                                <div class="card-body">

                                    {{-- ------------------ Questionnaire ------------------ --}}
                                    @if($hasQuestionnaire)
                                        <p>
                                            <strong>
                                                <a href="{{ isset($scheduler->questionnaire_token) ? url('questionnaire/' . $scheduler->questionnaire_token) : '#' }}"
                                                   target="_blank" class="ml-2" style="color: #ffc107;">
                                                    {{ $scheduler->q_title }}
                                                </a>
                                            </strong> 
                                            @if(!is_null($scheduler->submit_status))
                                                @if($scheduler->submit_status == 1)
                                                    <span class="text-success">✅</span>
                                                @endif
                                            @endif
                                        </p>
                                    @endif

                                    {{-- ------------------ Content ------------------ --}}
                                    @if($hasContent)
                                        <p>
                                            <strong>
                                                <a href="{{ url('uploaded-doc-file/' . $scheduler->ct_uploaded_file . '/' . ($scheduler->token ?? '')) }}" 
                                                   target="_blank" class="ml-2" style="color:rgba(255, 127, 7, 0.91);">
                                                    {{ $scheduler->ct_title }}
                                                </a>
                                            </strong>
                                            @if($scheduler->is_read == true)
                                                <span class="text-success">✅</span>
                                            @endif
                                        </p>
                                    @endif

                                </div>
                            </div>
                        @endif

                    @endforeach
                </div>
            </li>
        @empty
            <li class="list-group-item text-muted">No schedules available.</li>
        @endforelse
    </ul>
</div>

<script>
    function toggleSection(id) {
        const section = document.getElementById('section-' + id);
        const icon = document.getElementById('icon-' + id);

        if (section.style.display === 'none') {
            section.style.display = 'block';
            icon.textContent = '➖';
        } else {
            section.style.display = 'none';
            icon.textContent = '➕';
        }
    }
</script>
