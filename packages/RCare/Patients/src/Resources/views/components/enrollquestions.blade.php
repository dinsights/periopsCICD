<div class="card">
    <div class="card-header">
        <h4>Health Questionnaire</h4>
    </div>

    @php
        $questionTexts = [
            1 => 'Do you have high blood pressure?',
            2 => 'Have you been diagnosed with any heart conditions?',
            3 => 'Have you had any cardiac or vascular procedures within the last 3 years?',
            4 => 'Have you had any of the following in the last 2 years?',
            5 => 'Do you have diabetes?',
            6 => 'Do you have any of the following breathing conditions?',
            7 => 'Do you have kidney disease (i.e., Dialysis)?',
            8 => 'Do you have liver disease (i.e.; Hepatitis C, Liver cirrhosis, Liver failure)?',
            9 => 'Do you have any of the following?',
            10 => 'Do you currently use any nicotine products?',
            11 => 'Are you currently taking a blood thinner? (i.e., Aspirin, Xarelto, Coumadin, Plavix, Savaysa, Lovenox, Brilinta, Eliquis, Arixtra, Fragmin, Effient, Pradaxa)',
            12 => 'Are you currently taking immunosuppressive or biologic medications?',
            13 => 'Do you have history of chronic pain requiring pain management?',
            14 => 'Have you ever had elective outpatient orthopedic surgery?',
            15 => 'Have you ever experienced problems with anesthesia during a prior surgery?',
        ];

        $ans = $responses ?? [];
        $yn = fn($v) => $v ?: '—';
    @endphp

    <div class="card-body">

        {{-- Q1–Q15 --}}
        @for($i=1;$i<=15;$i++)
            @php
                $q = $ans['q'.$i] ?? [];
                $a = $q['answer'] ?? null;
                $subs = $q['sub_answers'] ?? [];
                $other = $q['other_text'] ?? null;

                $hasData =
                    (!empty($a) && !(is_array($a) && count($a) == 0)) ||
                    (!empty($subs)) ||
                    (!empty($other));
            @endphp

            @if($hasData)
                <div class="mb-3">
                    {{-- ✅ QUESTION TEXT --}}
                    <b>{{ $i }}. {{ $questionTexts[$i] ?? '' }}</b><br>

                    {{-- main answer --}}
                    @if(is_array($a) && count($a))
                        @foreach($a as $v)
                            <div>• {{ $v }}</div>
                        @endforeach
                    @else
                        <div>• {{ $yn($a) }}</div>
                    @endif
                    {{-- sub answers --}}
                    @if(!empty($subs))
                        <div class="text-muted">

                            {{-- 🔥 SPECIAL HANDLING FOR Q5 --}}
                            @if($i == 5)

                                @php
                                    $control = $subs[0] ?? null;
                                    $glp1 = $subs[1] ?? null;
                                @endphp

                                @if($control)
                                    <div><b>Diabetes control:</b> {{ $control }}</div>
                                @endif

                                @if($glp1)
                                    <div><b>GLP-1 medication:</b> {{ $glp1 }}</div>
                                @endif

                            {{-- 🔥 SPECIAL HANDLING FOR Q7 --}}
                            @elseif($i == 7)

                                @php
                                    $dialysis = $subs[0] ?? null;
                                @endphp

                                @if($dialysis)
                                    <div><b>Are you on dialysis?</b> {{ $dialysis }}</div>
                                @endif

                            @else

                                {{-- normal questions --}}
                                @foreach($subs as $s)
                                    <div>• {{ $s }}</div>
                                @endforeach

                            @endif

                        </div>
                    @endif 
                </div>
            @endif
        @endfor

    </div>
</div>