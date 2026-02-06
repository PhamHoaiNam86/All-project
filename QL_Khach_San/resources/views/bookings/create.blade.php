@extends('layouts.app')

@section('title', 'Đặt phòng')

@section('content')
<div class="max-w-6xl mx-auto py-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        <i class="fas fa-calendar-plus mr-2"></i>Đặt phòng
    </h1>

    <form method="POST" action="{{ route('bookings.store') }}" id="bookingForm">
        @csrf
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">Thông tin khách hàng</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="customer_id" class="block text-sm font-medium text-gray-700">Khách hàng *</label>
                    <select name="customer_id" id="customer_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Chọn khách hàng</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }} - {{ $customer->phone }}</option>
                        @endforeach
                    </select>
                    @error('customer_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="number_of_guests" class="block text-sm font-medium text-gray-700">Số khách *</label>
                    <input type="number" name="number_of_guests" id="number_of_guests" value="{{ old('number_of_guests') }}" min="1" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('number_of_guests') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="check_in_date" class="block text-sm font-medium text-gray-700">Ngày đến *</label>
                    <input type="date" name="check_in_date" id="check_in_date" value="{{ old('check_in_date') }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('check_in_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="check_out_date" class="block text-sm font-medium text-gray-700">Ngày đi *</label>
                    <input type="date" name="check_out_date" id="check_out_date" value="{{ old('check_out_date') }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('check_out_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="special_requests" class="block text-sm font-medium text-gray-700">Yêu cầu đặc biệt</label>
                    <textarea name="special_requests" id="special_requests" rows="3"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('special_requests') }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">Chọn phòng *</h2>
            @error('rooms') <p class="text-red-600 mb-4">{{ $message }}</p> @enderror
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="roomsContainer">
                @foreach($rooms as $room)
                <div class="border rounded-lg p-4 hover:border-blue-500 cursor-pointer room-item"
                     data-room-id="{{ $room->id }}"
                     data-price="{{ $room->price_per_night }}">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="font-bold text-lg">{{ $room->room_number }}</h3>
                            <p class="text-gray-600">{{ $room->name }}</p>
                            <p class="text-sm text-gray-500 mt-1">Loại: {{ $room->type }}</p>
                            <p class="text-sm text-gray-500">Sức chứa: {{ $room->capacity }} người</p>
                            <p class="text-blue-600 font-semibold mt-2">{{ number_format($room->price_per_night, 0, ',', '.') }} đ/đêm</p>
                        </div>
                        <input type="checkbox" name="rooms[{{ $room->id }}][room_id]" value="{{ $room->id }}"
                               class="room-checkbox mt-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    </div>
                </div>
                @endforeach
            </div>
            @if($rooms->isEmpty())
                <p class="text-gray-500 text-center py-4">Không có phòng trống</p>
            @endif
        </div>

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">Chọn dịch vụ (tùy chọn)</h2>
            <div class="space-y-4" id="servicesContainer">
                @foreach($services as $service)
                <div class="flex items-center justify-between border rounded-lg p-4">
                    <div class="flex-1">
                        <h3 class="font-semibold">{{ $service->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $service->description }}</p>
                        <p class="text-blue-600 font-semibold mt-1">
                            {{ number_format($service->price, 0, ',', '.') }} đ
                            @if($service->type == 'per_day') / ngày
                            @elseif($service->type == 'per_hour') / giờ
                            @endif
                        </p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <input type="hidden" name="services[{{ $service->id }}][service_id]" value="{{ $service->id }}">
                        <label class="text-sm text-gray-700">Số lượng:</label>
                        <input type="number" name="services[{{ $service->id }}][quantity]" value="0" min="0"
                               class="w-20 rounded-md border-gray-300 shadow-sm text-center">
                    </div>
                </div>
                @endforeach
            </div>
            @if($services->isEmpty())
                <p class="text-gray-500 text-center py-4">Không có dịch vụ nào</p>
            @endif
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('bookings.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                Hủy
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-save mr-2"></i>Đặt phòng
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Highlight selected rooms
    document.querySelectorAll('.room-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const roomItem = this.closest('.room-item');
            if (this.checked) {
                roomItem.classList.add('border-blue-500', 'bg-blue-50');
            } else {
                roomItem.classList.remove('border-blue-500', 'bg-blue-50');
            }
        });
    });

    // Room item click to toggle checkbox
    document.querySelectorAll('.room-item').forEach(item => {
        item.addEventListener('click', function(e) {
            if (e.target.type !== 'checkbox') {
                const checkbox = this.querySelector('.room-checkbox');
                checkbox.checked = !checkbox.checked;
                checkbox.dispatchEvent(new Event('change'));
            }
        });
    });

    // Set minimum date to today for check-in
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('check_in_date').setAttribute('min', today);
    
    // Update check-out minimum date when check-in changes
    document.getElementById('check_in_date').addEventListener('change', function() {
        const checkOutDate = document.getElementById('check_out_date');
        const checkInDate = this.value;
        if (checkInDate) {
            const nextDay = new Date(checkInDate);
            nextDay.setDate(nextDay.getDate() + 1);
            checkOutDate.setAttribute('min', nextDay.toISOString().split('T')[0]);
        }
    });
});
</script>
@endsection
