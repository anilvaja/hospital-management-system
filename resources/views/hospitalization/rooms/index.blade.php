<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Room Management & Tariff Rates</h2>
                <p class="text-xs text-gray-500 mt-1">Manage physical rooms, wards, categories, and per-day stay pricing.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('rooms.grid') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg text-xs shadow flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>Occupancy Matrix Grid</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="{ showTypeModal: false, showRoomModal: false, editType: null, editRoom: null }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Metrics Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl shadow border border-slate-100 flex items-center gap-4">
                    <div class="p-3 bg-blue-100 text-blue-700 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Total Rooms</div>
                        <div class="text-2xl font-black text-slate-900">{{ $rooms->total() }}</div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow border border-slate-100 flex items-center gap-4">
                    <div class="p-3 bg-emerald-100 text-emerald-700 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Available</div>
                        <div class="text-2xl font-black text-emerald-600">{{ $rooms->where('status', 'available')->count() }}</div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow border border-slate-100 flex items-center gap-4">
                    <div class="p-3 bg-rose-100 text-rose-700 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Occupied</div>
                        <div class="text-2xl font-black text-rose-600">{{ $rooms->where('status', 'occupied')->count() }}</div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow border border-slate-100 flex items-center gap-4">
                    <div class="p-3 bg-amber-100 text-amber-700 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Maintenance</div>
                        <div class="text-2xl font-black text-amber-600">{{ $rooms->where('status', 'maintenance')->count() }}</div>
                    </div>
                </div>
            </div>

            <!-- Two-Column Section: Room Categories & Room List -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left Column: Room Categories & Rates -->
                <div class="bg-white p-6 rounded-2xl shadow border border-slate-100 space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Room Categories & Tariff</h3>
                            <p class="text-[11px] text-slate-500">Per-day billing rates</p>
                        </div>
                        <button @click="editType = null; showTypeModal = true" class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-lg text-xs transition">
                            + Category
                        </button>
                    </div>

                    <div class="space-y-3">
                        @foreach($roomTypes as $type)
                            <div class="p-3.5 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 transition flex justify-between items-start">
                                <div>
                                    <div class="font-bold text-sm text-slate-900">{{ $type->name }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $type->description ?: 'No description provided' }}</div>
                                    <div class="mt-2 text-xs font-semibold text-slate-600">
                                        Total Rooms: <span class="font-bold text-slate-900">{{ $type->rooms_count }}</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-base font-black text-emerald-600">₹{{ number_format($type->per_day_rate, 2) }}</div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase">Per Day</div>
                                    <button @click="editType = {{ json_encode($type) }}; showTypeModal = true" class="mt-2 text-xs text-indigo-600 hover:text-indigo-800 font-bold">Edit</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right Column: Physical Rooms List -->
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow border border-slate-100 space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Physical Room Inventory</h3>
                            <p class="text-[11px] text-slate-500">Manage individual room status and capacity</p>
                        </div>
                        <button @click="editRoom = null; showRoomModal = true" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs shadow transition">
                            + Add Room
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-600">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                                <tr>
                                    <th class="p-3">Room No.</th>
                                    <th class="p-3">Category</th>
                                    <th class="p-3">Floor</th>
                                    <th class="p-3">Capacity</th>
                                    <th class="p-3">Rate / Day</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($rooms as $room)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="p-3 font-bold text-slate-900">{{ $room->room_number }}</td>
                                        <td class="p-3 font-medium text-slate-700">{{ $room->roomType->name ?? 'N/A' }}</td>
                                        <td class="p-3 text-slate-500">{{ $room->floor }}</td>
                                        <td class="p-3 font-semibold">{{ $room->capacity }} Bed(s)</td>
                                        <td class="p-3 font-bold text-emerald-600">₹{{ number_format($room->roomType->per_day_rate ?? 0, 2) }}</td>
                                        <td class="p-3">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide
                                                {{ $room->status === 'available' ? 'bg-emerald-100 text-emerald-800' : ($room->status === 'occupied' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                                {{ $room->status }}
                                            </span>
                                        </td>
                                        <td class="p-3 text-right">
                                            <button @click="editRoom = {{ json_encode($room) }}; showRoomModal = true" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold rounded text-xs transition">
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="p-6 text-center text-slate-400">No rooms added yet. Click "+ Add Room" to create one.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $rooms->links() }}
                    </div>
                </div>
            </div>

            <!-- Modal: Create/Edit Room Type -->
            <div x-show="showTypeModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-cloak>
                <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                    <h3 class="font-bold text-slate-900 text-lg" x-text="editType ? 'Edit Room Category' : 'Create Room Category'"></h3>
                    
                    <form method="POST" :action="editType ? '{{ url('/hospitalization/room-types') }}/' + editType.id : '{{ route('room-types.store') }}'" class="space-y-4 text-xs">
                        @csrf
                        <template x-if="editType">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Category Name *</label>
                            <input type="text" name="name" :value="editType ? editType.name : ''" required class="w-full rounded-xl border-slate-200 text-xs">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Per Day Rate (₹) *</label>
                            <input type="number" step="0.01" name="per_day_rate" :value="editType ? editType.per_day_rate : ''" required class="w-full rounded-xl border-slate-200 text-xs">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Description</label>
                            <textarea name="description" rows="3" x-text="editType ? editType.description : ''" class="w-full rounded-xl border-slate-200 text-xs" placeholder="Facilities, AC/Non-AC, nursing care inclusion..."></textarea>
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="showTypeModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow" x-text="editType ? 'Update Category' : 'Create Category'"></button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal: Create/Edit Room -->
            <div x-show="showRoomModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-cloak>
                <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                    <h3 class="font-bold text-slate-900 text-lg" x-text="editRoom ? 'Edit Physical Room' : 'Add New Room'"></h3>

                    <form method="POST" :action="editRoom ? '{{ url('/hospitalization/rooms') }}/' + editRoom.id : '{{ route('rooms.store') }}'" class="space-y-4 text-xs">
                        @csrf
                        <template x-if="editRoom">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Room Category *</label>
                            <select name="room_type_id" required class="w-full rounded-xl border-slate-200 text-xs">
                                <option value="">Select Category</option>
                                @foreach($roomTypes as $t)
                                    <option value="{{ $t->id }}" :selected="editRoom && editRoom.room_type_id == {{ $t->id }}">{{ $t->name }} (₹{{ number_format($t->per_day_rate, 2) }}/day)</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Room Number *</label>
                                <input type="text" name="room_number" :value="editRoom ? editRoom.room_number : ''" required placeholder="e.g. 101, ICU-2" class="w-full rounded-xl border-slate-200 text-xs">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Floor *</label>
                                <input type="text" name="floor" :value="editRoom ? editRoom.floor : '1st Floor'" required class="w-full rounded-xl border-slate-200 text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Capacity (Beds) *</label>
                                <input type="number" name="capacity" :value="editRoom ? editRoom.capacity : 1" min="1" required class="w-full rounded-xl border-slate-200 text-xs">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Status *</label>
                                <select name="status" required class="w-full rounded-xl border-slate-200 text-xs">
                                    <option value="available" :selected="editRoom && editRoom.status == 'available'">Available</option>
                                    <option value="occupied" :selected="editRoom && editRoom.status == 'occupied'">Occupied</option>
                                    <option value="maintenance" :selected="editRoom && editRoom.status == 'maintenance'">Maintenance</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="showRoomModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow" x-text="editRoom ? 'Update Room' : 'Add Room'"></button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
