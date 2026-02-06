@extends('layouts.app')

@section('title', 'Chi tiết Dịch vụ')

@section('content')
<div class="max-w-2xl mx-auto py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800"><i class="fas fa-concierge-bell mr-2"></i>Chi tiết Dịch vụ</h1>
        <div class="space-x-3">
            <a href="{{ route('services.edit', $service) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-edit mr-2"></i>Chỉnh sửa
            </a>
            <a href="{{ route('services.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-2"></i>Quay lại
            </a>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Tên dịch vụ</label>
                <p class="mt-1 text-lg text-gray-900">{{ $service->name }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Giá</label>
                <p class="mt-1 text-lg text-gray-900 font-semibold">{{ number_format($service->price, 0, ',', '.') }} đ</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Loại</label>
                <p class="mt-1 text-lg text-gray-900">
                    @if($service->type == 'one_time') Một lần
                    @elseif($service->type == 'per_day') Theo ngày
                    @else Theo giờ
                    @endif
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Trạng thái</label>
                <p class="mt-1">
                    <span class="px-3 py-1 inline-flex text-sm rounded-full {{ $service->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $service->is_active ? 'Hoạt động' : 'Tạm ngưng' }}
                    </span>
                </p>
            </div>
            @if($service->description)
            <div>
                <label class="block text-sm font-medium text-gray-700">Mô tả</label>
                <p class="mt-1 text-gray-900">{{ $service->description }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection



