@extends('layouts.app')

@section('title', 'Chi tiết Thanh toán')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-money-bill-wave mr-2"></i>Chi tiết Thanh toán: #{{ $payment->payment_number }}
        </h1>
        <a href="{{ route('bookings.show', $payment->booking) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
            <i class="fas fa-arrow-left mr-2"></i>Quay lại
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">Thông tin thanh toán</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Mã thanh toán</label>
                <p class="mt-1 text-lg font-semibold text-gray-900">#{{ $payment->payment_number }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Trạng thái</label>
                <p class="mt-1">
                    <span class="px-3 py-1 inline-flex text-sm rounded-full
                        @if($payment->status == 'completed') bg-green-100 text-green-800
                        @elseif($payment->status == 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ ucfirst($payment->status) }}
                    </span>
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Số tiền</label>
                <p class="mt-1 text-lg font-bold text-gray-900">{{ number_format($payment->amount, 0, ',', '.') }} đ</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Phương thức thanh toán</label>
                <p class="mt-1 text-gray-900">
                    @if($payment->payment_method == 'cash') Tiền mặt
                    @elseif($payment->payment_method == 'bank_transfer') Chuyển khoản
                    @elseif($payment->payment_method == 'credit_card') Thẻ tín dụng
                    @else Khác
                    @endif
                </p>
            </div>
            @if($payment->paid_at)
            <div>
                <label class="block text-sm font-medium text-gray-700">Ngày thanh toán</label>
                <p class="mt-1 text-gray-900">{{ $payment->paid_at->format('d/m/Y H:i') }}</p>
            </div>
            @endif
            @if($payment->creator)
            <div>
                <label class="block text-sm font-medium text-gray-700">Người tạo</label>
                <p class="mt-1 text-gray-900">{{ $payment->creator->name }}</p>
            </div>
            @endif
            @if($payment->notes)
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Ghi chú</label>
                <p class="mt-1 text-gray-900">{{ $payment->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Thông tin đơn đặt</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Mã đơn</label>
                <p class="mt-1 text-gray-900">
                    <a href="{{ route('bookings.show', $payment->booking) }}" class="text-blue-600 hover:underline">
                        #{{ $payment->booking->booking_number }}
                    </a>
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Khách hàng</label>
                <p class="mt-1 text-gray-900">{{ $payment->booking->customer->name }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tổng tiền đơn</label>
                <p class="mt-1 text-gray-900 font-semibold">{{ number_format($payment->booking->total_amount, 0, ',', '.') }} đ</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Đã thanh toán</label>
                <p class="mt-1 text-gray-900 font-semibold text-green-600">{{ number_format($payment->booking->paid_amount, 0, ',', '.') }} đ</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Còn lại</label>
                <p class="mt-1 text-gray-900 font-semibold text-red-600">{{ number_format($payment->booking->remaining_amount, 0, ',', '.') }} đ</p>
            </div>
        </div>
    </div>
</div>
@endsection



