@php
    $collected = $record->total_collected ?? 0;
    $target = $record->target_amount ?? 1;

    $percentage = min(($collected / $target) * 100, 100);
@endphp

<div class="space-y-1">
    <div class="w-full bg-gray-200 rounded-full h-3">
        <div 
            class="h-3 rounded-full"
            style="width: {{ $percentage }}%;
                   background-color:
                   {{ $percentage < 30 ? '#ef4444' :
                      ($percentage < 70 ? '#f59e0b' : '#10b981') }}"
        ></div>
    </div>

    <div class="text-xs text-gray-600">
        {{ number_format($percentage, 0) }}%
    </div>
</div>
