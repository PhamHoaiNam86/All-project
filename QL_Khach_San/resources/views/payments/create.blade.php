@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-money-bill-wave mr-2"></i>Thanh toán
        </h1>
        <a href="{{ route('payments.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
            <i class="fas fa-arrow-left mr-2"></i>Quay lại
        </a>
    </div>

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
        <h3 class="font-semibold text-blue-900 mb-4 text-lg">Thông tin đơn đặt</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <span class="text-gray-600">Mã đơn:</span>
                <span class="font-semibold ml-2">#{{ $booking->booking_number }}</span>
            </div>
            <div>
                <span class="text-gray-600">Khách hàng:</span>
                <span class="font-semibold ml-2">{{ $booking->customer->name }}</span>
            </div>
            <div>
                <span class="text-gray-600">Ngày đến:</span>
                <span class="font-semibold ml-2">{{ $booking->check_in_date->format('d/m/Y') }}</span>
            </div>
            <div>
                <span class="text-gray-600">Ngày đi:</span>
                <span class="font-semibold ml-2">{{ $booking->check_out_date->format('d/m/Y') }}</span>
            </div>
            <div>
                <span class="text-gray-600">Tổng tiền:</span>
                <span class="font-semibold ml-2 text-lg">{{ number_format($booking->total_amount, 0, ',', '.') }} đ</span>
            </div>
            <div>
                <span class="text-gray-600">Đã thanh toán:</span>
                <span class="font-semibold ml-2 text-green-600">{{ number_format($booking->paid_amount, 0, ',', '.') }} đ</span>
            </div>
            <div class="col-span-2 border-t border-blue-300 pt-3">
                <span class="text-gray-600 text-lg">Còn lại phải thanh toán:</span>
                <span class="font-bold ml-2 text-red-600 text-2xl">{{ number_format($booking->remaining_amount, 0, ',', '.') }} đ</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            <input type="hidden" name="booking_id" value="{{ $booking->id }}">

            <div class="space-y-6">
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                        Số tiền thanh toán (VNĐ) *
                    </label>
                    <input type="number" name="amount" id="amount" 
                           value="{{ old('amount', $booking->remaining_amount) }}" 
                           min="1" max="{{ $booking->remaining_amount }}" step="1" required
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-lg py-3">
                    @error('amount') 
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                    @enderror
                    <p class="mt-2 text-sm text-gray-600">
                        Số tiền còn lại phải thanh toán: <span class="font-semibold text-red-600">{{ number_format($booking->remaining_amount, 0, ',', '.') }} đ</span>
                    </p>
                </div>

                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">
                        Phương thức thanh toán *
                    </label>
                    <select name="payment_method" id="payment_method" required
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3">
                        <option value="cash" {{ old('payment_method', 'cash') == 'cash' ? 'selected' : '' }}>Tiền mặt</option>
                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Chuyển khoản</option>
                        <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Thẻ tín dụng</option>
                        <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Khác</option>
                    </select>
                    @error('payment_method') 
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Ghi chú</label>
                    <textarea name="notes" id="notes" rows="3"
                              class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                              placeholder="Nhập ghi chú (nếu có)...">{{ old('notes') }}</textarea>
                    @error('notes') 
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p> 
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-3 pt-6 border-t">
                <a href="{{ route('payments.index') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded">
                    Hủy
                </a>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded text-lg">
                    <i class="fas fa-check mr-2"></i>Xác nhận thanh toán
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

