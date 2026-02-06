<?php

namespace App\Http\Controllers;

use App\Models\NhapDiemBaoVe;
use App\Models\ChamDiemHuongDan;
use App\Models\ChamDiemPhanBien;
use App\Models\DeTai;
use App\Models\HoiDong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Font;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NhapDiemHoiDongController extends Controller
{
    /**
     * Hiển thị danh sách sinh viên và điểm
     */
    public function index()
    {
        // Lấy tất cả đề tài đã được gán vào hội đồng
        $deTais = DeTai::with([
            'nhomSinhVien.sinhViens',
            'hoiDong',
            'giangVien',
        ])
            ->whereNotNull('hoi_dong_id')
            ->whereNotNull('nhom_sinhvien_id')
            ->orderBy('ten_detai')
            ->get();

        // Lấy điểm đã nhập
        $nhapDiems = NhapDiemBaoVe::all()->keyBy(function($item) {
            return $item->detai_id . '_' . $item->sinhvien_id;
        });

        // Lấy điểm GVHD và GVPB để tính điểm GV
        $diemGVHDs = ChamDiemHuongDan::all()->groupBy(function($item) {
            return $item->detai_id . '_' . $item->sinhvien_id;
        });

        $diemGVPBs = ChamDiemPhanBien::all()->groupBy(function($item) {
            return $item->detai_id . '_' . $item->sinhvien_id;
        });

        // Chuẩn bị dữ liệu cho view
        $sinhVienList = [];
        foreach ($deTais as $deTai) {
            if (!$deTai->nhomSinhVien || $deTai->nhomSinhVien->sinhViens->isEmpty()) {
                continue;
            }

            foreach ($deTai->nhomSinhVien->sinhViens as $sv) {
                $key = $deTai->id . '_' . $sv->id;
                
                // Tính điểm GV = (GVHD*0.2 + GVPB*0.2)
                $diemGVHD = $diemGVHDs->get($key)?->first()?->diem_10 ?? 0;
                $diemGVPB = $diemGVPBs->get($key)?->first()?->diem_10 ?? 0;
                $diemGV = ($diemGVHD * 0.2) + ($diemGVPB * 0.2);

                // Lấy điểm bảo vệ đã nhập (nếu có)
                $nhapDiem = $nhapDiems->get($key);
                $diemBaoVe = $nhapDiem ? $nhapDiem->diem_bao_ve : 0;
                $diemTong = $nhapDiem ? $nhapDiem->diem_tong : 0;

                $sinhVienList[] = [
                    'stt' => count($sinhVienList) + 1,
                    'mssv' => $sv->mssv,
                    'hoten' => $sv->hoten,
                    'detai_id' => $deTai->id,
                    'sinhvien_id' => $sv->id,
                    'ten_detai' => $deTai->ten_detai,
                    'diem_gv' => $diemGV,
                    'diem_bao_ve' => $diemBaoVe,
                    'diem_tong' => $diemTong,
                    'trang_thai' => $nhapDiem ? $nhapDiem->trang_thai : null,
                ];
            }
        }

        return view('nhap-diem-hoi-dong.index', compact('sinhVienList'));
    }

    /**
     * Lưu điểm bảo vệ
     */
    public function store(Request $request)
    {
        $request->validate([
            'diem_bao_ve' => 'nullable|array',
            'diem_bao_ve.*' => 'nullable|numeric|min:0|max:10',
        ]);

        DB::beginTransaction();
        try {
            // Lấy điểm GVHD và GVPB để tính điểm GV
            $diemGVHDs = ChamDiemHuongDan::all()->groupBy(function($item) {
                return $item->detai_id . '_' . $item->sinhvien_id;
            });

            $diemGVPBs = ChamDiemPhanBien::all()->groupBy(function($item) {
                return $item->detai_id . '_' . $item->sinhvien_id;
            });

            $diemBaoVeData = $request->diem_bao_ve ?? [];
            $hasData = false;

            foreach ($diemBaoVeData as $key => $diemBaoVe) {
                if ($diemBaoVe === null || $diemBaoVe === '') {
                    continue;
                }

                // Parse key: detai_id_sinhvien_id
                $parts = explode('_', $key);
                if (count($parts) !== 2) {
                    continue;
                }

                $detaiId = $parts[0];
                $sinhvienId = $parts[1];
                $diemBaoVe = (float) $diemBaoVe;

                // Tính điểm GV = (GVHD*0.2 + GVPB*0.2)
                $keyDiem = $detaiId . '_' . $sinhvienId;
                $diemGVHD = $diemGVHDs->get($keyDiem)?->first()?->diem_10 ?? 0;
                $diemGVPB = $diemGVPBs->get($keyDiem)?->first()?->diem_10 ?? 0;
                $diemGV = ($diemGVHD * 0.2) + ($diemGVPB * 0.2);

                // Tính điểm tổng = diem_gv + (diem_bao_ve * 0.6)
                $diemTong = $diemGV + ($diemBaoVe * 0.6);

                NhapDiemBaoVe::updateOrCreate(
                    [
                        'detai_id' => $detaiId,
                        'sinhvien_id' => $sinhvienId,
                    ],
                    [
                        'diem_bao_ve' => $diemBaoVe,
                        'diem_gv' => round($diemGV, 2),
                        'diem_tong' => round($diemTong, 2),
                    ]
                );
                $hasData = true;
            }

            if (!$hasData) {
                return redirect()
                    ->back()
                    ->with('error', 'Vui lòng nhập ít nhất một điểm bảo vệ!');
            }

            DB::commit();
            return redirect()
                ->route('nhap-diem-hoi-dong.index')
                ->with('success', 'Lưu điểm bảo vệ thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    /**
     * Xuất Excel điểm tổng kết
     */
    public function exportExcel(): StreamedResponse
    {
        // Lấy tất cả đề tài đã được gán vào hội đồng
        $deTais = DeTai::with([
            'nhomSinhVien.sinhViens',
            'hoiDong',
            'giangVien',
            'giangVienPhanBien',
        ])
            ->whereNotNull('hoi_dong_id')
            ->whereNotNull('nhom_sinhvien_id')
            ->orderBy('ten_detai')
            ->get();

        // Lấy điểm đã nhập
        $nhapDiems = NhapDiemBaoVe::all()->keyBy(function($item) {
            return $item->detai_id . '_' . $item->sinhvien_id;
        });

        // Lấy điểm GVHD và GVPB
        $diemGVHDs = ChamDiemHuongDan::all()->groupBy(function($item) {
            return $item->detai_id . '_' . $item->sinhvien_id;
        });

        $diemGVPBs = ChamDiemPhanBien::all()->groupBy(function($item) {
            return $item->detai_id . '_' . $item->sinhvien_id;
        });

        // Tạo Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Tiêu đề
        $sheet->mergeCells('D1:G1');
        $sheet->setCellValue('D1', 'BẢNG ĐIỂM TỔNG KẾT ĐỒ ÁN TỐT NGHIỆP');
        $sheet->getStyle('D1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('D1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('D2:G2');
        $sheet->setCellValue('D2', 'KHOA CÔNG NGHỆ THÔNG TIN NĂM HỌC 2024-2025');
        $sheet->getStyle('D2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('D2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header row
        $headers = [
            'A6' => 'STT',
            'B6' => 'MSSV',
            'C6' => 'Họ và tên',
            'D6' => 'Đề tài',
            'E6' => 'GV Hướng dẫn',
            'F6' => 'GV Phản biện',
            'G6' => 'Hội đồng',
            'H6' => 'Điểm GV',
            'I6' => 'Điểm Hội đồng',
            'J6' => 'Điểm TB',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Format header row
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1F4E78'], // Màu xanh đậm
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A6:J6')->applyFromArray($headerStyle);
        $sheet->getRowDimension(6)->setRowHeight(25);

        // Dữ liệu
        $row = 7;
        $stt = 1;
        foreach ($deTais as $deTai) {
            if (!$deTai->nhomSinhVien || $deTai->nhomSinhVien->sinhViens->isEmpty()) {
                continue;
            }

            foreach ($deTai->nhomSinhVien->sinhViens as $sv) {
                $key = $deTai->id . '_' . $sv->id;
                
                // Tính điểm GV = (GVHD*0.2 + GVPB*0.2)
                $diemGVHD = $diemGVHDs->get($key)?->first()?->diem_10 ?? 0;
                $diemGVPB = $diemGVPBs->get($key)?->first()?->diem_10 ?? 0;
                $diemGV = ($diemGVHD * 0.2) + ($diemGVPB * 0.2);

                // Lấy điểm bảo vệ (Điểm Hội đồng)
                $nhapDiem = $nhapDiems->get($key);
                $diemHoiDong = $nhapDiem ? $nhapDiem->diem_bao_ve : 0;

                // Tính Điểm TB = (Điểm GV + Điểm Hội đồng) / 2
                $diemTB = ($diemGV + $diemHoiDong) / 2;

                $sheet->setCellValue('A' . $row, $stt++);
                $sheet->setCellValue('B' . $row, $sv->mssv ?? '-');
                $sheet->setCellValue('C' . $row, $sv->hoten ?? '-');
                $sheet->setCellValue('D' . $row, $deTai->ten_detai ?? '-');
                $sheet->setCellValue('E' . $row, $deTai->giangVien ? $deTai->giangVien->hoten : '-');
                $sheet->setCellValue('F' . $row, $deTai->giangVienPhanBien ? $deTai->giangVienPhanBien->hoten : '-');
                $sheet->setCellValue('G' . $row, $deTai->hoiDong ? $deTai->hoiDong->ten_hoi_dong : '-');
                $sheet->setCellValue('H' . $row, number_format($diemGV, 2));
                $sheet->setCellValue('I' . $row, $diemHoiDong > 0 ? number_format($diemHoiDong, 2) : '-');
                $sheet->setCellValue('J' . $row, $diemHoiDong > 0 ? number_format($diemTB, 2) : '-');

                // Format data row
                $dataStyle = [
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ];
                $sheet->getStyle('A' . $row . ':J' . $row)->applyFromArray($dataStyle);
                
                // Màu nền xanh nhạt cho hàng dữ liệu
                if ($row % 2 == 1) {
                    $sheet->getStyle('A' . $row . ':J' . $row)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('E8F5E9');
                }

                // Căn giữa cho STT và điểm số
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('H' . $row . ':J' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $row++;
            }
        }

        // Auto width columns
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(12);
        $sheet->getColumnDimension('C')->setWidth(25);
        $sheet->getColumnDimension('D')->setWidth(40);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(20);
        $sheet->getColumnDimension('G')->setWidth(20);
        $sheet->getColumnDimension('H')->setWidth(12);
        $sheet->getColumnDimension('I')->setWidth(15);
        $sheet->getColumnDimension('J')->setWidth(12);

        // Writer
        $writer = new Xlsx($spreadsheet);
        
        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'Bang_Diem_Tong_Ket_DATN.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
