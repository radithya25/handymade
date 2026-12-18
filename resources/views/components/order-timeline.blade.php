@props(['trackings'])

@if ($trackings->isEmpty())
    <p class="text-sm text-gray-500">Belum ada riwayat.</p>
@else
    <ol class="relative border-l border-gray-300 ml-2 space-y-4">
        @foreach ($trackings as $tracking)
            <li class="relative ml-4">
                <span class="absolute -left-[22px] top-1.5 h-3 w-3 rounded-full {{ $loop->first ? 'bg-orange-600' : 'bg-gray-300' }}"></span>
                <p class="text-xs text-gray-500">{{ $tracking->occurred_at->format('d M Y H:i') }}</p>
                <p class="text-sm {{ $loop->first ? 'font-semibold' : '' }}">{{ $tracking->description }}</p>
                @if ($tracking->location)
                    <p class="text-xs text-gray-500">{{ $tracking->location }}</p>
                @endif
            </li>
        @endforeach
    </ol>
@endif