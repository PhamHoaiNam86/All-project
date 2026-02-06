@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-chart-line mr-2"></i>Dashboard
        </h1>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-bed text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Tổng số phòng</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_rooms'] }}</p>
                </div>
            </div>
            <div class="mt-4 text-sm">
                <span class="text-green-600">Trống: {{ $stats['available_rooms'] }}</span>
                <span class="text-orange-600 ml-4">Đã thuê: {{ $stats['occupied_rooms'] }}</span>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-calendar-check text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Tổng đơn đặt</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_bookings'] }}</p>
                </div>
            </div>
            <div class="mt-4 text-sm">
                <span class="text-yellow-600">Chờ xác nhận: {{ $stats['pending_bookings'] }}</span>
                <span class="text-green-600 ml-4">Đã xác nhận: {{ $stats['confirmed_bookings'] }}</span>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Tổng khách hàng</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_customers'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-money-bill-wave text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Doanh thu hôm nay</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['revenue_today'], 0, ',', '.') }} đ</p>
                    <p class="text-xs text-gray-500 mt-1">Tháng này: {{ number_format($stats['revenue_month'], 0, ',', '.') }} đ</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings & Upcoming Check-ins -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-clock mr-2"></i>Đơn đặt gần đây
                </h2>
            </div>
            <div class="p-6">
                @if($recentBookings->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentBookings as $booking)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-semibold text-gray-800">#{{ $booking->booking_number }}</p>
                                    <p class="text-sm text-gray-600">{{ $booking->customer->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $booking->check_in_date->format('d/m/Y') }} - {{ $booking->check_out_date->format('d/m/Y') }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($booking->status == 'confirmed') bg-green-100 text-green-800
                                    @elseif($booking->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($booking->status == 'cancelled') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    @if($booking->status == 'confirmed') Đã xác nhận
                                    @elseif($booking->status == 'pending') Chờ xác nhận
                                    @elseif($booking->status == 'cancelled') Đã hủy
                                    @else {{ ucfirst($booking->status) }}
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Chưa có đơn đặt nào</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-calendar-alt mr-2"></i>Đặt phòng sắp tới
                </h2>
            </div>
            <div class="p-6">
                @if($upcomingCheckIns->count() > 0)
                    <div class="space-y-4">
                        @foreach($upcomingCheckIns as $booking)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-semibold text-gray-800">#{{ $booking->booking_number }}</p>
                                    <p class="text-sm text-gray-600">{{ $booking->customer->name }}</p>
                                    <p class="text-xs text-gray-500">Ngày đến: {{ $booking->check_in_date->format('d/m/Y') }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                    {{ $booking->check_in_date->diffForHumans() }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Không có đặt phòng nào sắp tới</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection


