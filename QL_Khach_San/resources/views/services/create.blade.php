@extends('layouts.app')

@section('title', 'Thêm Dịch vụ')

@section('content')
<div class="max-w-2xl mx-auto py-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6"><i class="fas fa-plus mr-2"></i>Thêm Dịch vụ mới</h1>
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('services.store') }}">
            @csrf
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Tên dịch vụ *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700">Giá (VNĐ) *</label>
                    <input type="number" name="price" id="price" value="{{ old('price') }}" min="0" step="1000" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Loại *</label>
                    <select name="type" id="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="one_time" {{ old('type') == 'one_time' ? 'selected' : '' }}>Một lần</option>
                        <option value="per_day" {{ old('type') == 'per_day' ? 'selected' : '' }}>Theo ngày</option>
                        <option value="per_hour" {{ old('type') == 'per_hour' ? 'selected' : '' }}>Theo giờ</option>
                    </select>
                    @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Mô tả</label>
                    <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description') }}</textarea>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                           class="rounded border-gray-300">
                    <label for="is_active" class="ml-2 text-sm text-gray-700">Kích hoạt dịch vụ</label>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('services.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">Hủy</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-save mr-2"></i>Lưu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection



