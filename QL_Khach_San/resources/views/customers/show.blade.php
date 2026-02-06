@extends('layouts.app')

@section('title', 'Chi tiết Khách hàng')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-user mr-2"></i>Chi tiết Khách hàng
        </h1>
        <div class="space-x-3">
            <a href="{{ route('customers.edit', $customer) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-edit mr-2"></i>Chỉnh sửa
            </a>
            <a href="{{ route('customers.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-2"></i>Quay lại
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">Thông tin khách hàng</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Tên</label>
                <p class="mt-1 text-lg text-gray-900">{{ $customer->name }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <p class="mt-1 text-lg text-gray-900">{{ $customer->email ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Số điện thoại</label>
                <p class="mt-1 text-lg text-gray-900">{{ $customer->phone }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">CMND/CCCD</label>
                <p class="mt-1 text-lg text-gray-900">{{ $customer->identification_number ?? '-' }}</p>
            </div>
            @if($customer->date_of_birth)
            <div>
                <label class="block text-sm font-medium text-gray-700">Ngày sinh</label>
                <p class="mt-1 text-lg text-gray-900">{{ $customer->date_of_birth->format('d/m/Y') }}</p>
            </div>
            @endif
            @if($customer->gender)
            <div>
                <label class="block text-sm font-medium text-gray-700">Giới tính</label>
                <p class="mt-1 text-lg text-gray-900">
                    @if($customer->gender == 'male') Nam
                    @elseif($customer->gender == 'female') Nữ
                    @else Khác
                    @endif
                </p>
            </div>
            @endif
            @if($customer->address)
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Địa chỉ</label>
                <p class="mt-1 text-gray-900">{{ $customer->address }}</p>
            </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Lịch sử đặt phòng</h2>
        @if($customer->bookings->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mã đặt</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ngày đến</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ngày đi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tổng tiền</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($customer->bookings as $booking)
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $booking->booking_number }}</td>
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
                                <a href="{{ route('bookings.show', $booking) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">Khách hàng này chưa có đơn đặt nào</p>
        @endif
    </div>
</div>
@endsection


