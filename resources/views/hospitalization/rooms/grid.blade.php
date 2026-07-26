<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Visual Room Occupancy Matrix Grid</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @foreach($roomTypes as $type)
                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="flex justify-between items-center mb-4 border-b pb-2">
                        <div>
                            <h3 class="font-bold text-lg text-indigo-950">{{ $type->name }}</h3>
                            <div class="text-xs text-gray-500">{{ $type->description }} — Rate: ₹{{ number_format($type->per_day_rate, 2) }}/day</div>
                        </div>
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded font-bold text-xs">{{ $type->rooms->count() }} Rooms Total</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($type->rooms as $room)
                            <div class="p-4 rounded-xl border-2 transition shadow-sm
                                {{ $room->status === 'available' ? 'border-emerald-300 bg-emerald-50' : ($room->status === 'occupied' ? 'border-red-300 bg-red-50' : 'border-amber-300 bg-amber-50') }}">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-bold text-gray-900 text-base">{{ $room->room_number }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                        {{ $room->status === 'available' ? 'bg-emerald-200 text-emerald-800' : ($room->status === 'occupied' ? 'bg-red-200 text-red-800' : 'bg-amber-200 text-amber-800') }}">
                                        {{ $room->status }}
                                    </span>
                                </div>
                                <div class="text-xs text-gray-600 mb-2">Floor: {{ $room->floor }}</div>

                                @if($room->status === 'occupied' && $room->allocations->first())
                                    <div class="text-xs border-t pt-2 border-red-200 font-semibold text-red-900">
                                        Occupied by: {{ $room->allocations->first()->admission->patient->full_name ?? 'Inpatient' }}
                                    </div>
                                @elseif($room->status === 'available')
                                    <a href="{{ route('admissions.create', ['room_id' => $room->id]) }}" class="inline-block w-full text-center py-1 bg-emerald-600 text-white rounded text-xs font-bold hover:bg-emerald-700">Allocate Room</a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
