@extends('layouts.app')

@section('title', 'Báo cáo Thống kê')

@section('content')
<div class="py-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6"><i class="fas fa-chart-bar mr-2"></i>Báo cáo Thống kê</h1>
    
    <!-- Filter form -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('reports.index') }}" class="flex gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Từ ngày</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-md border-gray-300">
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Đến ngày</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-md border-gray-300">
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-search mr-2"></i>Xem báo cáo
            </button>
        </form>
    </div>

    <!-- Doanh thu theo tháng -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold"><i class="fas fa-calendar-alt mr-2"></i>Doanh thu theo tháng</h2>
            <form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="start_date" value="{{ $startDate }}">
                <input type="hidden" name="end_date" value="{{ $endDate }}">
                <label class="text-sm font-medium text-gray-700">Năm:</label>
                <select name="year" onchange="this.form.submit()" class="rounded-md border-gray-300">
                    @for($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tháng</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Số giao dịch</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tổng doanh thu</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        $months = ['', 'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 
                                  'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
                        $revenueMap = $revenueByMonth->keyBy('month');
                        $totalYearRevenue = 0;
                    @endphp
                    @for($m = 1; $m <= 12; $m++)
                        @php
                            $monthData = $revenueMap->get($m);
                            $total = $monthData ? (float)$monthData->total : 0;
                            $count = $monthData ? $monthData->count : 0;
                            $totalYearRevenue += $total;
                        @endphp
                        <tr class="{{ $total > 0 ? 'hover:bg-gray-50' : 'bg-gray-50 opacity-60' }}">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $months[$m] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                                {{ $count }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-right {{ $total > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                {{ number_format($total, 0, ',', '.') }} đ
                            </td>
                        </tr>
                    @endfor
                    <tr class="bg-blue-50 font-bold">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                            Tổng cộng năm {{ $year }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                            {{ $revenueByMonth->sum('count') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-blue-600 text-right">
                            {{ number_format($totalYearRevenue, 0, ',', '.') }} đ
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Báo cáo chi tiết theo khoảng thời gian -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4"><i class="fas fa-calendar-day mr-2"></i>Doanh thu theo ngày</h2>
            <div class="space-y-2 max-h-96 overflow-y-auto">
                @forelse($revenue as $rev)
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">{{ \Carbon\Carbon::parse($rev->date)->format('d/m/Y') }}</span>
                    <span class="font-semibold text-green-600">{{ number_format($rev->total, 0, ',', '.') }} đ</span>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Không có dữ liệu</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4"><i class="fas fa-list-alt mr-2"></i>Đơn đặt theo trạng thái</h2>
            <div class="space-y-2">
                @forelse($bookingsByStatus as $status)
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">
                        @if($status->status == 'confirmed') Đã xác nhận
                        @elseif($status->status == 'pending') Chờ xác nhận
                        @elseif($status->status == 'cancelled') Đã hủy
                        @else {{ ucfirst(str_replace('_', ' ', $status->status)) }}
                        @endif
                    </span>
                    <span class="font-semibold">{{ $status->count }}</span>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Không có dữ liệu</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Doanh thu theo phương thức thanh toán -->
    @if($revenueByMethod->count() > 0)
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4"><i class="fas fa-money-bill-wave mr-2"></i>Doanh thu theo phương thức thanh toán</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phương thức</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Số giao dịch</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tổng tiền</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($revenueByMethod as $method)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            @if($method->payment_method == 'cash') Tiền mặt
                            @elseif($method->payment_method == 'bank_transfer') Chuyển khoản
                            @elseif($method->payment_method == 'credit_card') Thẻ tín dụng
                            @else Khác
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                            {{ $method->count }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600 text-right">
                            {{ number_format($method->total, 0, ',', '.') }} đ
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
