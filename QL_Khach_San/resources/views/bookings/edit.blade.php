@extends('layouts.app')

@section('title', 'Chỉnh sửa Đặt phòng')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        <i class="fas fa-edit mr-2"></i>Chỉnh sửa Đặt phòng: #{{ $booking->booking_number }}
    </h1>

    <form method="POST" action="{{ route('bookings.update', $booking) }}">
        @csrf
        @method('PUT')
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">Thông tin đặt phòng</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="check_in_date" class="block text-sm font-medium text-gray-700">Ngày đến *</label>
                    <input type="date" name="check_in_date" id="check_in_date" 
                           value="{{ old('check_in_date', $booking->check_in_date->format('Y-m-d')) }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('check_in_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="check_out_date" class="block text-sm font-medium text-gray-700">Ngày đi *</label>
                    <input type="date" name="check_out_date" id="check_out_date" 
                           value="{{ old('check_out_date', $booking->check_out_date->format('Y-m-d')) }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('check_out_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="number_of_guests" class="block text-sm font-medium text-gray-700">Số khách *</label>
                    <input type="number" name="number_of_guests" id="number_of_guests" 
                           value="{{ old('number_of_guests', $booking->number_of_guests) }}" min="1" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('number_of_guests') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Trạng thái *</label>
                    <select name="status" id="status" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                        <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                        <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                    @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="special_requests" class="block text-sm font-medium text-gray-700">Yêu cầu đặc biệt</label>
                    <textarea name="special_requests" id="special_requests" rows="3"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('special_requests', $booking->special_requests) }}</textarea>
                    @error('special_requests') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <p class="text-sm text-blue-800">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Lưu ý:</strong> Không thể chỉnh sửa khách hàng, phòng và dịch vụ sau khi đã tạo đơn đặt. 
                Vui lòng xóa và tạo lại đơn đặt nếu cần thay đổi.
            </p>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('bookings.show', $booking) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                Hủy
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-save mr-2"></i>Cập nhật
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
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


