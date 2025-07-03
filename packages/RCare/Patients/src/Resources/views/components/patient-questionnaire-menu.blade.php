@foreach($patientSurgery_distinctDays as $day)
    @php
        $matched = $surgery_rec->filter(function($s) use ($day) {
            $surgeryDate = \Carbon\Carbon::parse($s->surgery_date);
            $expectedDate = $surgeryDate->copy()->subDays($day->day_before_surgery);
            return 
                (int)$s->day_before_surgery === (int)$day->day_before_surgery &&
                $expectedDate->isToday();
        })->unique(fn ($item) => $item->name . $item->surgery_date);
    @endphp

    @if($matched->isNotEmpty())
        <li class="list-group-item">
            <strong>{{ $day->day_before_surgery }} Day{{ $day->day_before_surgery == 1 ? '' : 's' }} Before Surgery</strong>
            <ul class="mt-2 ml-3">
                @foreach($matched as $surgery)
                    <li>
                        {{ \Carbon\Carbon::parse($surgery->surgery_date)->format('d M Y') }} -
                        <strong>{{ $surgery->name }}</strong>
                    </li>
                @endforeach
            </ul>
        </li>
    @endif
@endforeach
