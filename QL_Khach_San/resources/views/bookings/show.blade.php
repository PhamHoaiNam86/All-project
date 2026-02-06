@extends('layouts.app')

@section('title', 'Chi tiết Đặt phòng')

@section('content')
<div class="max-w-6xl mx-auto py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-calendar-check mr-2"></i>Chi tiết Đặt phòng: #{{ $booking->booking_number }}
        </h1>
        <div class="space-x-3">
            <a href="{{ route('bookings.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-2"></i>Quay lại
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Thông tin đơn đặt</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Mã đơn</label>
                        <p class="mt-1 text-lg font-semibold text-gray-900">#{{ $booking->booking_number }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Trạng thái</label>
                        <p class="mt-1">
                            <span class="px-3 py-1 inline-flex text-sm rounded-full
                                @if($booking->status == 'confirmed') bg-green-100 text-green-800
                                @elseif($booking->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($booking->status == 'cancelled') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                @if($booking->status == 'confirmed') Đã xác nhận
                                @elseif($booking->status == 'pending') Chờ xác nhận
                                @elseif($booking->status == 'cancelled') Đã hủy
                                @else {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                @endif
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ngày đến</label>
                        <p class="mt-1 text-gray-900">{{ $booking->check_in_date->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ngày đi</label>
                        <p class="mt-1 text-gray-900">{{ $booking->check_out_date->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Số đêm</label>
                        <p class="mt-1 text-gray-900">{{ $booking->calculateNights() }} đêm</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Số khách</label>
                        <p class="mt-1 text-gray-900">{{ $booking->number_of_guests }} người</p>
                    </div>
                </div>
                @if($booking->special_requests)
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">Yêu cầu đặc biệt</label>
                    <p class="mt-1 text-gray-900">{{ $booking->special_requests }}</p>
                </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Thông tin khách hàng</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tên</label>
                        <p class="mt-1 text-gray-900">{{ $booking->customer->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SĐT</label>
                        <p class="mt-1 text-gray-900">{{ $booking->customer->phone }}</p>
                    </div>
                    @if($booking->customer->email)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <p class="mt-1 text-gray-900">{{ $booking->customer->email }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Danh sách phòng</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Số phòng</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Giá/đêm</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Số đêm</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($booking->bookingRooms as $bookingRoom)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $bookingRoom->room->room_number }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ number_format($bookingRoom->price_per_night, 0, ',', '.') }} đ</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $bookingRoom->nights }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 font-semibold text-right">{{ number_format($bookingRoom->subtotal, 0, ',', '.') }} đ</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($booking->bookingServices->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Dịch vụ</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dịch vụ</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Đơn giá</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Số lượng</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($booking->bookingServices as $bookingService)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $bookingService->service->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ number_format($bookingService->price, 0, ',', '.') }} đ</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $bookingService->quantity }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 font-semibold text-right">{{ number_format($bookingService->subtotal, 0, ',', '.') }} đ</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Tổng thanh toán</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tổng tiền:</span>
                        <span class="font-semibold text-lg">{{ number_format($booking->total_amount, 0, ',', '.') }} đ</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Đã thanh toán:</span>
                        <span class="font-semibold text-green-600">{{ number_format($booking->paid_amount, 0, ',', '.') }} đ</span>
                    </div>
                    <div class="border-t pt-3 flex justify-between">
                        <span class="text-gray-900 font-bold">Còn lại:</span>
                        <span class="font-bold text-xl text-red-600">{{ number_format($booking->remaining_amount, 0, ',', '.') }} đ</span>
                    </div>
                </div>
                @if($booking->remaining_amount > 0)
                <a href="{{ route('payments.create', ['booking_id' => $booking->id]) }}" class="mt-4 block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">
                    <i class="fas fa-money-bill-wave mr-2"></i>Thêm thanh toán
                </a>
                @endif
            </div>

            @if($booking->payments->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Lịch sử thanh toán</h2>
                <div class="space-y-3">
                    @foreach($booking->payments as $payment)
                    <div class="border-b pb-3">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium">#{{ $payment->payment_number }}</span>
                            <span class="text-sm font-semibold">{{ number_format($payment->amount, 0, ',', '.') }} đ</span>
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }} - 
                            {{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : '-' }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

