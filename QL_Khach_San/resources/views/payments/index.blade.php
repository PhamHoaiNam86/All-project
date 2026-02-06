@extends('layouts.app')

@section('title', 'Quản lý Thanh toán')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800"><i class="fas fa-money-bill-wave mr-2"></i>Quản lý Thanh toán</h1>
    </div>

    <!-- Filter tabs -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <a href="{{ route('payments.index', ['filter' => 'unpaid']) }}" 
                   class="px-6 py-3 text-sm font-medium border-b-2 {{ (!request('filter') || request('filter') == 'unpaid') ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="fas fa-exclamation-circle mr-2"></i>Chưa thanh toán hết
                </a>
                <a href="{{ route('payments.index', ['filter' => 'paid']) }}" 
                   class="px-6 py-3 text-sm font-medium border-b-2 {{ request('filter') == 'paid' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="fas fa-check-circle mr-2"></i>Đã thanh toán hết
                </a>
                <a href="{{ route('payments.index', ['filter' => 'all']) }}" 
                   class="px-6 py-3 text-sm font-medium border-b-2 {{ request('filter') == 'all' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="fas fa-list mr-2"></i>Tất cả
                </a>
            </nav>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mã đặt</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Khách hàng</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ngày đến</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ngày đi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tổng tiền</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Đã thanh toán</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Còn lại</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        <a href="{{ route('bookings.show', $booking) }}" class="text-blue-600 hover:underline">
                            #{{ $booking->booking_number }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $booking->customer->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $booking->check_in_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $booking->check_out_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-semibold">{{ number_format($booking->total_amount, 0, ',', '.') }} đ</td>
                    <td class="px-6 py-4 text-sm text-green-600 font-semibold">{{ number_format($booking->paid_amount, 0, ',', '.') }} đ</td>
                    <td class="px-6 py-4 text-sm text-red-600 font-semibold">{{ number_format($booking->remaining_amount, 0, ',', '.') }} đ</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full
                            @if($booking->status == 'confirmed') bg-blue-100 text-blue-800
                            @elseif($booking->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status == 'cancelled') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            @if($booking->status == 'confirmed') Đã xác nhận
                            @elseif($booking->status == 'pending') Chờ xác nhận
                            @elseif($booking->status == 'cancelled') Đã hủy
                            @else {{ $booking->status }}
                            @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        @if($booking->remaining_amount > 0)
                        <a href="{{ route('payments.create', ['booking_id' => $booking->id]) }}" 
                           class="inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md text-sm">
                            <i class="fas fa-money-bill-wave mr-1"></i>Thanh toán
                        </a>
                        @else
                        <span class="text-gray-400 text-sm">Đã thanh toán đủ</span>
                        @endif
                        @if($booking->payments->count() > 0)
                        <a href="{{ route('bookings.show', $booking) }}" 
                           class="ml-2 text-blue-600 hover:text-blue-900 text-sm">
                            <i class="fas fa-list mr-1"></i>Lịch sử
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                        @if(request('filter') == 'paid')
                            Không có đơn đặt nào đã thanh toán hết
                        @elseif(request('filter') == 'all')
                            Chưa có đơn đặt nào
                        @else
                            Không có đơn đặt nào cần thanh toán
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="bg-gray-50 px-4 py-3 border-t">{{ $bookings->links() }}</div>
    </div>
</div>
@endsection
