<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Visual Room Occupancy Matrix Grid</h2>
                <p class="text-xs text-gray-500 mt-1">Real-time status overview across all ward categories and beds.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('rooms.index') }}" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-lg text-xs shadow flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    <span>Manage Rooms & Tariff</span>
                </a>
                <a href="{{ route('admissions.index') }}" class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white font-bold rounded-lg text-xs shadow flex items-center gap-1.5">
                    <span>Admissions List</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @foreach($roomTypes as $type)
                <div class="bg-white p-6 rounded-2xl shadow border border-slate-100">
                    <div class="flex justify-between items-center mb-4 border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="font-bold text-lg text-slate-900">{{ $type->name }}</h3>
                            <div class="text-xs text-slate-500">{{ $type->description }} — <span class="font-bold text-emerald-600">Rate: ₹{{ number_format($type->per_day_rate, 2) }}/day</span></div>
                        </div>
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-lg font-bold text-xs">{{ $type->rooms->count() }} Rooms Total</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($type->rooms as $room)
                            <div class="p-4 rounded-xl border-2 transition shadow-sm
                                {{ $room->status === 'available' ? 'border-emerald-300 bg-emerald-50' : ($room->status === 'occupied' ? 'border-rose-300 bg-rose-50' : 'border-amber-300 bg-amber-50') }}">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-bold text-slate-900 text-base">{{ $room->room_number }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase
                                        {{ $room->status === 'available' ? 'bg-emerald-200 text-emerald-900' : ($room->status === 'occupied' ? 'bg-rose-200 text-rose-900' : 'bg-amber-200 text-amber-900') }}">
                                        {{ $room->status }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-600 mb-2">Floor: {{ $room->floor }} | Capacity: {{ $room->capacity }} Bed(s)</div>

                                @if($room->status === 'occupied' && $room->allocations->first())
                                    <div class="text-xs border-t pt-2 border-rose-200 font-semibold text-rose-900 flex justify-between items-center">
                                        <span>Occupied by: {{ $room->allocations->first()->admission->patient->full_name ?? 'Inpatient' }}</span>
                                        @if($room->allocations->first()->admission)
                                            <a href="{{ route('admissions.show', $room->allocations->first()->admission->id) }}" class="text-[10px] text-purple-700 underline font-bold">View</a>
                                        @endif
                                    </div>
                                @elseif($room->status === 'available')
                                    <a href="{{ route('admissions.create', ['room_id' => $room->id]) }}" class="inline-block w-full text-center py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-bold hover:bg-emerald-700 shadow-sm transition">Allocate Room</a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
