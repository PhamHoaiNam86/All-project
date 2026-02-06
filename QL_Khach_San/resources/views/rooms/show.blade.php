@extends('layouts.app')

@section('title', 'Chi tiết phòng')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-bed mr-2"></i>Chi tiết phòng: {{ $room->room_number }}
        </h1>
        <div class="space-x-3">
            <a href="{{ route('rooms.edit', $room) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-edit mr-2"></i>Chỉnh sửa
            </a>
            <a href="{{ route('rooms.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-2"></i>Quay lại
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Số phòng</label>
                <p class="mt-1 text-lg text-gray-900">{{ $room->room_number }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tên phòng</label>
                <p class="mt-1 text-lg text-gray-900">{{ $room->name }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Loại phòng</label>
                <p class="mt-1 text-lg text-gray-900">{{ ucfirst($room->type) }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Giá mỗi đêm</label>
                <p class="mt-1 text-lg text-gray-900 font-semibold">{{ number_format($room->price_per_night, 0, ',', '.') }} đ</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Sức chứa</label>
                <p class="mt-1 text-lg text-gray-900">{{ $room->capacity }} người</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Trạng thái</label>
                <p class="mt-1">
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full
                        @if($room->status == 'available') bg-green-100 text-green-800
                        @elseif($room->status == 'occupied') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800
                        @endif">
                        @if($room->status == 'available') Trống
                        @elseif($room->status == 'occupied') Đã thuê
                        @else Bảo trì
                        @endif
                    </span>
                </p>
            </div>

            @if($room->description)
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Mô tả</label>
                <p class="mt-1 text-gray-900">{{ $room->description }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection



