<div class="col-lg-12 mb-3 mt-3">
    <div class="card grey-bg">
        <div class="card-body">
            <h5 class="mb-3">Days Before Surgery</h5>
            <ul class="list-group">
                @forelse($patientSurgery_distinctDays as $day)
                    @php
                        $matchedSchedules = $surgery_rec->where('day_before_surgery', $day->day_before_surgery);
                    @endphp

                    <li class="list-group-item">
                        <strong>{{ $day->day_before_surgery }} Day{{ $day->day_before_surgery == 1 ? '' : 's' }} Pre Surgery</strong>
                        
                        <div><strong>Surgery Name:</strong> {{ $day->name ?? 'N/A' }}</div>
                        <div><strong>Date:</strong> {{ $day->surgery_date ?? 'N/A' }}</div> 

                        @if($matchedSchedules->count())
                            <ul class="mt-2 ml-3">
                                @foreach($matchedSchedules as $item)
                                    <li>
                                        <div><strong>Type:</strong> {{ $item->template_type ?? 'N/A' }}</div>
                                        <div><strong>Time:</strong> {{ $item->time_of_execution ?? 'N/A' }}</div>
                                        <div><strong>Comments:</strong> {{ $item->comments ?? 'No comments' }}</div>
                                        <div><strong>Status:</strong> {{ $item->scheduler_status == 1 ? 'Active' : 'Inactive' }}</div>
                                    </li>
                                    @if(!$loop->last)
                                        <hr>
                                    @endif
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted mt-2">No schedule found for this day.</p>
                        @endif
                    </li>
                @empty
                    <li class="list-group-item text-muted">No records found.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
