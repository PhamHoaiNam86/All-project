@extends('layouts.app')

@section('title', 'Quản lý Đặt phòng')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800"><i class="fas fa-calendar-check mr-2"></i>Quản lý Đặt phòng</h1>
        <a href="{{ route('bookings.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-2"></i>Đặt phòng
        </a>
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($bookings as $booking)
                <tr>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $booking->booking_number }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $booking->customer->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $booking->check_in_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $booking->check_out_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-semibold">{{ number_format($booking->total_amount, 0, ',', '.') }} đ</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full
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
                    </td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <a href="{{ route('bookings.show', $booking) }}" class="text-blue-600 hover:text-blue-900"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">Chưa có đơn đặt nào</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="bg-gray-50 px-4 py-3 border-t">{{ $bookings->links() }}</div>
    </div>
</div>
@endsection

