<div class="card">
    <div class="card-header">
        <h4>Health Questionnaire</h4>
    </div>
    
        <div class="card-body">
            @if(empty($questionnaire) || empty($responses))
                <div class="alert alert-warning">
                    No questionnaire responses found.
                </div>
            @else

                @foreach($questionnaire['question'] as $qIndex => $qData)

                    @php
                        $questionText = $qData['qs']['q'] ?? 'Question';
                        $response = $responses[$qIndex] ?? [];
                    @endphp

                    <div class="border rounded p-3 mb-4">

                        {{-- QUESTION --}}
                        <h6 class="font-weight-bold text-dark">
                            Q{{ $qIndex }}. {{ $questionText }}
                        </h6>

                        {{-- MAIN ANSWER --}}
                        @if(isset($response['answer']))
                            <p class="mb-1">
                                <strong>Answer:</strong>
                                @if(is_array($response['answer']))
                                    {{ implode(', ', $response['answer']) }}
                                @else
                                    {{ $response['answer'] }}
                                @endif
                            </p>
                        @else
                            <p class="text-muted mb-1">No answer provided</p>
                        @endif

                        {{-- FOLLOW-UP --}}
                        @if(isset($response['sub']))
                            <p class="mb-1 ml-3">
                                <strong>Follow-up:</strong>
                                @if(is_array($response['sub']))
                                    {{ implode(', ', $response['sub']) }}
                                @else
                                    {{ $response['sub'] }}
                                @endif
                            </p>
                        @endif

                        {{-- NESTED --}}
                        @if(isset($response['nested']))
                            <p class="mb-1 ml-4">
                                <strong>Nested Answer:</strong> {{ $response['nested'] }}
                            </p>
                        @endif

                        {{-- OTHER TEXT --}}
                        @if(!empty($response['other_text']))
                            <p class="mb-1 ml-3 text-muted">
                                <strong>Other:</strong> {{ $response['other_text'] }}
                            </p>
                        @endif

                        {{-- SUB OTHER --}}
                        @if(!empty($response['sub_other'])) 
                            <p class="mb-1 ml-4 text-muted">
                                <strong>Details:</strong> {{ $response['sub_other'] }}
                            </p>
                        @endif

                    </div>

                @endforeach

            @endif

        </div>
</div> 