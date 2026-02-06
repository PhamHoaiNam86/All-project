@extends('layouts.app')

@section('title', 'Nhập điểm bảo vệ LVTN')

@section('content')
<!-- Header đỏ -->
<div class="red-header">
    <h1 class="header-title">NHẬP ĐIỂM BẢO VỆ LVTN (50%)</h1>
    <a href="{{ route('nhap-diem-hoi-dong.export-excel') }}" class="btn-export">
        XUẤT ĐIỂM TỔNG KẾT (Excel)
    </a>
</div>

@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Bảng điểm -->
<div class="table-wrapper">
    <form method="POST" action="{{ route('nhap-diem-hoi-dong.store') }}" id="nhapDiemForm">
        @csrf
        <table class="score-table">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>MSSV</th>
                    <th>Họ tên</th>
                    <th>Đề tài</th>
                    <th>Điểm GV (Lan1)</th>
                    <th>Điểm bảo vệ (Lan2)</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sinhVienList as $sv)
                    <tr>
                        <td>{{ $sv['stt'] }}</td>
                        <td>{{ $sv['mssv'] }}</td>
                        <td>{{ $sv['hoten'] }}</td>
                        <td>{{ $sv['ten_detai'] }}</td>
                        <td class="diem-gv">{{ number_format($sv['diem_gv'], 2) }}</td>
                        <td>
                            <input 
                                type="number" 
                                name="diem_bao_ve[{{ $sv['detai_id'] }}_{{ $sv['sinhvien_id'] }}]" 
                                class="diem-bao-ve-input"
                                value="{{ $sv['diem_bao_ve'] > 0 ? number_format($sv['diem_bao_ve'], 2) : '' }}"
                                step="0.01"
                                min="0"
                                max="10"
                                oninput="calculateTotal(this)"
                            >
                        </td>
                        <td>{{ $sv['trang_thai'] ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Không có sinh viên nào có đề tài đã được gán vào hội đồng</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(count($sinhVienList) > 0)
            <div class="form-actions">
                <button type="submit" class="btn-save">Lưu điểm</button>
            </div>
        @endif
    </form>
</div>

<style>
    .red-header {
        background: #dc2626;
        color: #fff;
        padding: 20px 30px;
        margin-bottom: 20px;
        border-radius: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .header-title {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .btn-export {
        background: #16a34a;
        color: #fff;
        padding: 12px 24px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        transition: background 0.2s;
    }
    .btn-export:hover {
        background: #15803d;
    }
    .table-wrapper {
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    .score-table {
        width: 100%;
        border-collapse: collapse;
    }
    .score-table thead {
        background: #dc2626;
        color: #fff;
    }
    .score-table thead th {
        padding: 14px 16px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
    }
    .score-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }
    .score-table tbody tr:hover {
        background: #f9fafb;
    }
    .diem-gv {
        color: #2563eb;
        font-weight: 600;
        font-size: 15px;
    }
    .diem-bao-ve-input {
        width: 100px;
        padding: 6px 10px;
        border: 2px solid #93c5fd;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        color: #2563eb;
        text-align: center;
        background: #eff6ff;
    }
    .diem-bao-ve-input:focus {
        outline: none;
        border-color: #2563eb;
        background: #fff;
    }
    .form-actions {
        padding: 20px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
    }
    .btn-save {
        background: #2563eb;
        color: #fff;
        padding: 10px 24px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-save:hover {
        background: #1d4ed8;
    }
    .alert {
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 16px;
    }
    .alert-error {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }
    .text-center {
        text-align: center;
        color: #6b7280;
        padding: 40px !important;
    }
</style>

<script>
function calculateTotal(input) {
    // Có thể thêm logic tính toán tổng nếu cần
    // Hiện tại chỉ validate input
    const value = parseFloat(input.value);
    if (value < 0) {
        input.value = 0;
    }
    if (value > 10) {
        input.value = 10;
    }
}
</script>
@endsection

