<?php

namespace App\Http\Controllers;

use App\Models\ChamDiemHuongDan;
use App\Models\DeTai;
use App\Models\GiangVien;
use App\Models\NhomSinhVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Html;
use PhpOffice\PhpWord\Style\Font;
use PhpOffice\PhpWord\Style\Table;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Font as SpreadsheetFont;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChamDiemHuongDanController extends Controller
{
    /**
     * Tìm giảng viên theo user (tự động liên kết hoặc tạo mới nếu cần)
     */
    private function getGiangVienForUser($user)
    {
        // Tìm qua nguoidung_id
        $gv = GiangVien::where('nguoidung_id', $user->id)->first();
        
        if ($gv) {
            return $gv;
        }
        
        // Nếu không tìm thấy, thử tìm qua email và tự động liên kết
        if ($user->email) {
            $gv = GiangVien::where('email', $user->email)
                ->whereNull('nguoidung_id')
                ->first();
            
            if ($gv) {
                // Tự động liên kết
                $gv->nguoidung_id = $user->id;
                $gv->save();
                \Log::info('ChamDiemHuongDanController - Tự động liên kết giảng viên', [
                    'user_id' => $user->id,
                    'giangvien_id' => $gv->id,
                    'email' => $user->email,
                ]);
                return $gv;
            }
        }
        
        // Nếu user có vai trò là giảng viên hoặc admin nhưng chưa có giảng viên, tự động tạo mới
        if (in_array($user->vaitro ?? '', ['gvhd', 'giangvien', 'admin'])) {
            // Tạo mã giảng viên duy nhất
            $magv = 'GV' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
            $counter = 1;
            while (GiangVien::where('magv', $magv)->exists()) {
                $magv = 'GV' . str_pad($user->id, 4, '0', STR_PAD_LEFT) . '_' . $counter;
                $counter++;
            }
            
            // Tạo giảng viên mới dựa trên thông tin user
            $gv = GiangVien::create([
                'nguoidung_id' => $user->id,
                'magv' => $magv,
                'hoten' => $user->hoten ?? $user->name ?? 'Giảng viên ' . $user->id,
                'email' => $user->email,
                'sdt' => $user->sdt ?? null,
                'bo_mon' => 'CNTT', // Mặc định
            ]);
            
            \Log::info('ChamDiemHuongDanController - Tự động tạo giảng viên mới', [
                'user_id' => $user->id,
                'vaitro' => $user->vaitro,
                'giangvien_id' => $gv->id,
                'magv' => $magv,
                'email' => $user->email,
            ]);
            
            return $gv;
        }
        
        return null;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $gv = $this->getGiangVienForUser($user);

        // Lấy tất cả nhóm để hiển thị trong dropdown
        $allNhomSinhViens = NhomSinhVien::with([
            'sinhViens',
            'deTai.giangVien',
            'theoDoiTienDo',
        ])
            ->when($gv && $user->vaitro !== 'admin', function ($q) use ($gv) {
                // Nếu không phải admin, chỉ hiển thị nhóm mà giảng viên này hướng dẫn
                $q->whereHas('deTai', function ($qq) use ($gv) {
                    $qq->where('giangvien_id', $gv->id);
                });
            })
            ->when($user->vaitro === 'admin', function ($q) {
                // Nếu là admin, chỉ hiển thị nhóm có đề tài
                $q->whereHas('deTai');
            })
            ->whereHas('sinhViens') // Chỉ hiển thị nhóm có thành viên
            ->whereDoesntHave('theoDoiTienDo', function($query) {
                $query->where('quyet_dinh', 'tam_dung');
            })
            ->orderBy('ten_nhom')
            ->get();

        // Nhóm được chọn (nếu có)
        $selectedNhomId = $request->get('nhom_id');
        $selectedNhom = null;
        $chamDiems = collect([]);

        if ($selectedNhomId) {
            $selectedNhom = $allNhomSinhViens->firstWhere('id', $selectedNhomId);
            if ($selectedNhom && $gv) {
                $chamDiems = ChamDiemHuongDan::where('giangvien_id', $gv->id)
                    ->where('detai_id', $selectedNhom->deTai->id ?? 0)
                    ->get()
                    ->groupBy('sinhvien_id');
            }
        }

        return view('cham-diem-hd.index', compact('allNhomSinhViens', 'selectedNhom', 'chamDiems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'detai_id' => 'required|exists:detai,id',
            'sinhvien_ids' => 'required|array',
            'sinhvien_ids.*' => 'exists:sinhvien,id',
            'phan_tich' => 'array',
            'thiet_ke' => 'array',
            'hien_thuc' => 'array',
            'bao_cao' => 'array',
        ]);

        $user = Auth::user();
        $gv = $this->getGiangVienForUser($user);
        
        if (!$gv) {
            \Log::warning('ChamDiemHuongDanController@store - Không tìm thấy giảng viên', [
                'user_id' => $user->id,
                'user_email' => $user->email ?? null,
                'vaitro' => $user->vaitro ?? null,
            ]);
            return back()->with('error', 'Không tìm thấy thông tin giảng viên! Vui lòng liên hệ quản trị viên để liên kết tài khoản với giảng viên.');
        }

        DB::beginTransaction();
        try {
            // Lấy detai_id từ request hoặc từ nhóm đầu tiên
            $detaiId = $request->detai_id;
            
            foreach ($request->sinhvien_ids as $svId) {
                // Nhập điểm theo thang 2.5 (max 2.5 mỗi phần)
                $ptThang25 = (float) ($request->phan_tich[$svId] ?? 0);
                $tkThang25 = (float) ($request->thiet_ke[$svId] ?? 0);
                $htThang25 = (float) ($request->hien_thuc[$svId] ?? 0);
                $bcThang25 = (float) ($request->bao_cao[$svId] ?? 0);
                
                // Chuyển từ thang 2.5 sang % (0-25% mỗi phần) để lưu vào DB
                $pt = ($ptThang25 / 2.5) * 25;
                $tk = ($tkThang25 / 2.5) * 25;
                $ht = ($htThang25 / 2.5) * 25;
                $bc = ($bcThang25 / 2.5) * 25;

                // Tổng % = tổng các phần % (pt + tk + ht + bc)
                $tong = $pt + $tk + $ht + $bc;
                
                if ($tong > 100) {
                    $tong = 100;
                }
                
                // Điểm chấm = tổng % x 0.1
                $diem10 = round($tong * 0.1, 2);

                ChamDiemHuongDan::updateOrCreate(
                    [
                        'detai_id' => $detaiId,
                        'sinhvien_id' => $svId,
                        'giangvien_id' => $gv->id,
                    ],
                    [
                        'phan_tich' => $pt,
                        'thiet_ke' => $tk,
                        'hien_thuc' => $ht,
                        'bao_cao' => $bc,
                        'tong_phan_tram' => $tong,
                        'diem_10' => $diem10,
                        'ghi_chu' => $request->ghi_chu[$svId] ?? null,
                        'noi_dung_dieu_chinh' => $request->noi_dung_dieu_chinh ?? null,
                        'nhan_xet_tong_quat' => $request->nhan_xet_tong_quat ?? null,
                        'thuyet_minh' => $request->thuyet_minh ?? null,
                        'uu_diem' => $request->uu_diem ?? null,
                        'thieu_sot' => $request->thieu_sot ?? null,
                        'cau_hoi' => $request->cau_hoi ?? null,
                        'de_nghi' => $request->de_nghi ?? null,
                    ]
                );
            }

            DB::commit();
            return back()->with('success', 'Lưu điểm thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    /**
     * Xuất phiếu chấm điểm Word
     */
    public function exportWord($nhomId)
    {
        try {
            $nhom = NhomSinhVien::with([
                'sinhViens',
                'deTai.giangVien',
                'theoDoiTienDo',
            ])->findOrFail($nhomId);

            $user = Auth::user();
            $gv = $this->getGiangVienForUser($user);

            if (!$gv || !$nhom->deTai) {
                return back()->with('error', 'Nhóm này chưa có đề tài!');
            }

            // Kiểm tra quyền: Admin có thể xuất cho tất cả nhóm, giảng viên chỉ xuất cho nhóm mình hướng dẫn
            if ($user->vaitro !== 'admin' && $nhom->deTai->giangvien_id != $gv->id) {
                return back()->with('error', 'Bạn không có quyền xuất phiếu chấm điểm cho nhóm này!');
            }

            // Lấy điểm đã chấm
            $chamDiems = ChamDiemHuongDan::where('giangvien_id', $gv->id)
                ->where('detai_id', $nhom->deTai->id)
                ->get()
                ->keyBy('sinhvien_id');

            $phpWord = new PhpWord();
            $phpWord->setDefaultFontName('Times New Roman');
            $phpWord->setDefaultFontSize(13);

            $section = $phpWord->addSection([
                'marginTop' => 1440,
                'marginBottom' => 1440,
                'marginLeft' => 1440,
                'marginRight' => 1440,
            ]);

            // Header trang 1
            $headerStyle = ['bold' => true, 'size' => 12];
            $section->addText('Mẫu 01.01', ['size' => 10], ['alignment' => Jc::RIGHT]);
            $section->addTextBreak(1);

            // Header trái
            $section->addText('BỘ GIÁO DỤC VÀ ĐÀO TẠO', $headerStyle);
            $section->addText('TRƯỜNG ĐẠI HỌC CÔNG NGHỆ SÀI GÒN', $headerStyle);
            $section->addText('KHOA: CÔNG NGHỆ THÔNG TIN', $headerStyle);

            // Header phải
            $section->addText('CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM', $headerStyle, ['alignment' => Jc::RIGHT]);
            $section->addText('Độc lập – Tự do – Hạnh phúc', ['size' => 11], ['alignment' => Jc::RIGHT]);

            $section->addTextBreak(2);

            // Tiêu đề chính
            $titleStyle = ['bold' => true, 'size' => 16];
            $section->addText('PHIẾU CHẤM ĐỒ ÁN/KHÓA LUẬN TỐT NGHIỆP', $titleStyle, ['alignment' => Jc::CENTER]);
            $section->addText('dành cho Giảng viên hướng dẫn chấm điểm', ['size' => 13, 'italic' => true], ['alignment' => Jc::CENTER]);
            $section->addTextBreak(2);

            // 1. Nhóm sinh viên
            $section->addText('1. Nhóm sinh viên thực hiện đề tài:', ['bold' => true]);
            
            $table = $section->addTable([
                'borderSize' => 6,
                'borderColor' => '000000',
                'cellMargin' => 50,
            ]);
            
            // Header table
            $table->addRow();
            $table->addCell(1000)->addText('Số', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(4000)->addText('Họ tên sinh viên', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText('MSSV', ['bold' => true], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText('Lớp', ['bold' => true], ['alignment' => Jc::CENTER]);

            // Dữ liệu sinh viên
            $stt = 1;
            foreach ($nhom->sinhViens as $sv) {
                $table->addRow();
                $table->addCell(1000)->addText(str_pad($stt++, 2, '0', STR_PAD_LEFT), [], ['alignment' => Jc::CENTER]);
                $table->addCell(4000)->addText($sv->hoten, ['bold' => true]);
                $table->addCell(2000)->addText($sv->mssv, [], ['alignment' => Jc::CENTER]);
                $table->addCell(2000)->addText($sv->lop ?? '-', [], ['alignment' => Jc::CENTER]);
            }

            $section->addTextBreak(1);

            // 2. Tên đề tài
            $section->addText('2. Tên đề tài:', ['bold' => true]);
            $section->addText($nhom->deTai->ten_detai ?? 'Chưa có đề tài', ['bold' => true]);
            $section->addTextBreak(1);

            // 3. Họ tên giảng viên hướng dẫn
            $section->addText('3. Họ tên giảng viên hướng dẫn:', ['bold' => true]);
            $section->addText($nhom->deTai->giangVien->hoten ?? '-', ['bold' => true]);
            $section->addTextBreak(1);

            // 4. Nhận xét tổng quát
            $section->addText('4. Nhận xét tổng quát về bản thuyết minh:', ['bold' => true]);
            $section->addText('Thực hiện đúng định dạng (format) quy định về nội dung; số chương; số trang; trích dẫn tài liệu tham khảo; trình bày bảng biểu, hình vẽ; cách ghi tên bảng biểu, hình vẽ.');
            $section->addText('☐ Đạt    ☐ Không đạt');
            $section->addText('Yêu cầu điều chỉnh, thay đổi, bổ sung (nếu có):');
            $section->addTextBreak(1);

            // 5. Ưu điểm
            $section->addText('5. Những ưu điểm chính của đồ án/khóa luận tốt nghiệp:', ['bold' => true]);
            $section->addText('• Có các chức năng chính trong một website TMDT');
            $section->addText('• Giao diện khá thuận lợi cho người sử dụng');
            $section->addTextBreak(1);

            // 6. Thiếu sót
            $section->addText('6. Những thiếu sót chính của đồ án/khóa luận tốt nghiệp:', ['bold' => true]);
            $section->addText('• Các chức năng chưa linh hoạt');
            $section->addText('• Thiếu các chức năng quan trọng như:.......');
            $section->addText('• Các chương trình khuyến mãi cần phong phú hơn');
            $section->addTextBreak(1);

            // Trang 2
            $section2 = $phpWord->addSection([
                'marginTop' => 1440,
                'marginBottom' => 1440,
                'marginLeft' => 1440,
                'marginRight' => 1440,
            ]);

            // 7. Bảng chấm điểm
            $section2->addText('7. Giảng viên hướng dẫn chấm điểm quyền đồ án/khóa luận tốt nghiệp theo các mục sau:', ['bold' => true]);
            $section2->addTextBreak(1);

            $scoreTable = $section2->addTable([
                'borderSize' => 6,
                'borderColor' => '000000',
                'cellMargin' => 50,
            ]);

            // Header bảng điểm
            $scoreTable->addRow();
            $scoreTable->addCell(3000)->addText('Nội dung, tiêu chí đánh giá', ['bold' => true], ['alignment' => Jc::CENTER]);
            $scoreTable->addCell(1500)->addText('Thang điểm', ['bold' => true], ['alignment' => Jc::CENTER]);
            
            $svIndex = 1;
            foreach ($nhom->sinhViens as $sv) {
                $scoreTable->addCell(1500)->addText('Điểm đánh giá SV ' . str_pad($svIndex++, 2, '0', STR_PAD_LEFT), ['bold' => true], ['alignment' => Jc::CENTER]);
            }
            $scoreTable->addCell(2000)->addText('Ghi chú', ['bold' => true], ['alignment' => Jc::CENTER]);

            // Các tiêu chí
            $criteria = [
                'Phân tích vấn đề' => 'phan_tich',
                'Thiết kế vấn đề' => 'thiet_ke',
                'Hiện thực vấn đề' => 'hien_thuc',
                'Kiểm tra sản phẩm' => 'bao_cao', // Sửa label để khớp với mẫu
            ];

            foreach ($criteria as $label => $field) {
                $scoreTable->addRow();
                $scoreTable->addCell(3000)->addText($label);
                $scoreTable->addCell(1500)->addText('2.5', [], ['alignment' => Jc::CENTER]);
                
                foreach ($nhom->sinhViens as $sv) {
                    $diem = isset($chamDiems[$sv->id]) ? $chamDiems[$sv->id]->$field : 0;
                    // Chuyển từ % (0-25) sang điểm (0-2.5)
                    $diemThang25 = ($diem / 25) * 2.5;
                    $scoreTable->addCell(1500)->addText(number_format($diemThang25, 1), [], ['alignment' => Jc::CENTER]);
                }
                $scoreTable->addCell(2000)->addText('');
            }

            // Tổng cộng
            $scoreTable->addRow();
            $scoreTable->addCell(3000)->addText('Tổng cộng', ['bold' => true]);
            $scoreTable->addCell(1500)->addText('100%', ['bold' => true], ['alignment' => Jc::CENTER]);
            
            foreach ($nhom->sinhViens as $sv) {
                $tong = isset($chamDiems[$sv->id]) ? $chamDiems[$sv->id]->tong_phan_tram : 0;
                $scoreTable->addCell(1500)->addText(number_format($tong, 1) . '%', ['bold' => true], ['alignment' => Jc::CENTER]);
            }
            $scoreTable->addCell(2000)->addText('');

            // Điểm chấm thang 10
            $scoreTable->addRow();
            $scoreTable->addCell(3000)->addText('Điểm chấm (thang điểm 10)', ['bold' => true]);
            $scoreTable->addCell(1500)->addText('10 điểm', ['bold' => true], ['alignment' => Jc::CENTER]);
            
            foreach ($nhom->sinhViens as $sv) {
                $diem10 = isset($chamDiems[$sv->id]) ? $chamDiems[$sv->id]->diem_10 : 0;
                $scoreTable->addCell(1500)->addText(number_format($diem10, 1), ['bold' => true], ['alignment' => Jc::CENTER]);
            }
            $scoreTable->addCell(2000)->addText('');

            $section2->addTextBreak(2);

            // 8. Câu hỏi
            $section2->addText('8. Các câu hỏi dành cho sinh viên trả lời trước Hội đồng bảo vệ tốt nghiệp (nếu có, tối đa 02 câu/sinh viên):', ['bold' => true]);
            $section2->addText('Nội dung:');
            $section2->addTextBreak(3);

            // 9. Đánh giá chung
            $section2->addText('9. Giảng viên hướng dẫn cho điểm đánh giá chung và đề nghị cho sinh viên được, hay không được bảo vệ trước Hội đồng bảo vệ tốt nghiệp:', ['bold' => true]);
            
            $evalTable = $section2->addTable([
                'borderSize' => 6,
                'borderColor' => '000000',
                'cellMargin' => 50,
            ]);

            $evalTable->addRow();
            $evalTable->addCell(3000)->addText('Họ tên sinh viên', ['bold' => true], ['alignment' => Jc::CENTER]);
            $evalTable->addCell(2000)->addText('Điểm đánh giá (Thang điểm 10)', ['bold' => true], ['alignment' => Jc::CENTER]);
            $evalTable->addCell(4000)->addText('Đề nghị của giảng viên cho sinh viên v/v bảo vệ trước hội đồng', ['bold' => true], ['alignment' => Jc::CENTER]);

            foreach ($nhom->sinhViens as $sv) {
                $evalTable->addRow();
                $evalTable->addCell(3000)->addText($sv->hoten . ' (MSSV: ' . $sv->mssv . ')');
                $diem10 = isset($chamDiems[$sv->id]) ? $chamDiems[$sv->id]->diem_10 : 0;
                $evalTable->addCell(2000)->addText(number_format($diem10, 1), [], ['alignment' => Jc::CENTER]);
                $evalTable->addCell(4000)->addText('☐ Được bảo vệ    ☐ Không được bảo vệ    ☐ Bổ sung/hiệu chỉnh để được bảo vệ');
            }

            $section2->addTextBreak(3);

            // Chữ ký
            $section2->addText('Tp. Hồ Chí Minh, ngày ' . date('d') . ' tháng ' . date('m') . ' năm ' . date('Y'), [], ['alignment' => Jc::RIGHT]);
            $section2->addTextBreak(2);
            $section2->addText('Giảng viên hướng dẫn', ['bold' => true], ['alignment' => Jc::RIGHT]);
            $section2->addTextBreak(3);
            $section2->addText($nhom->deTai->giangVien->hoten ?? '', ['bold' => true], ['alignment' => Jc::RIGHT]);

            // Lưu file
            $filename = 'Phieu_Cham_Diem_' . $nhom->ten_nhom . '_' . date('Ymd') . '.docx';
            $tempFile = tempnam(sys_get_temp_dir(), 'phpword_');
            
            try {
                if (!class_exists('ZipArchive')) {
                    throw new \Exception('PHP extension ZipArchive chưa được cài đặt. Vui lòng bật extension này trong php.ini và khởi động lại web server.');
                }
                
                $writer = IOFactory::createWriter($phpWord, 'Word2007');
                $writer->save($tempFile);

                return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
            } catch (\Exception $e) {
                if (file_exists($tempFile)) {
                    @unlink($tempFile);
                }
                throw $e;
            }

        } catch (\Exception $e) {
            \Log::error('ChamDiemHuongDanController@exportWord - Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Lỗi xuất file: ' . $e->getMessage());
        }
    }

    /**
     * Xuất Excel danh sách sinh viên - GVHD - GVPB
     */
    public function exportExcel(): StreamedResponse
    {
        $user = Auth::user();
        $gv = $this->getGiangVienForUser($user);

        // Lấy tất cả đề tài mà GV này hướng dẫn
        $query = DeTai::with([
            'nhomSinhVien.sinhViens',
            'giangVien',
            'giangVienPhanBien',
        ])
            ->whereNotNull('nhom_sinhvien_id')
            ->whereHas('nhomSinhVien.sinhViens');

        if ($gv) {
            $query->where('giangvien_id', $gv->id);
        }

        $deTais = $query->orderBy('ten_detai')->get();

        // Tạo Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Tiêu đề chính (màu đỏ)
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'DANH SÁCH SINH VIÊN - GIÁO VIÊN HƯỚNG DẪN- GIÁO VIÊN PHẢN BIỆN - THU QUYỀN LVTN');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('FF0000');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Subtitle (màu tím)
        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', 'ĐẠI HỌC 2025 VÀ KHÓA CŨ LÀM LẠI (ĐỢT 1_THÁNG 4');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12)->getColor()->setRGB('800080');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension(2)->setRowHeight(20);

        // Ngành (màu đen)
        $sheet->mergeCells('A3:H3');
        $sheet->setCellValue('A3', 'NGÀNH : CÔNG NGHỆ THÔNG TIN');
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension(3)->setRowHeight(20);

        // Header row 4
        $sheet->setCellValue('A4', 'STT');
        $sheet->setCellValue('B4', 'MSSV');
        $sheet->setCellValue('C4', 'Họ và tên SV');
        $sheet->setCellValue('D4', 'Lớp');
        $sheet->setCellValue('E4', 'Tên đề tài' . "\n" . '(GVHD nhập)');
        $sheet->setCellValue('F4', '');
        $sheet->setCellValue('G4', 'GVHD');
        $sheet->setCellValue('H4', 'GVPB');

        // Format header rows (màu vàng và xanh lá)
        $yellowStyle = [
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFFF00'], // Màu vàng
            ],
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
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

        $greenStyle = [
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '90EE90'], // Màu xanh lá nhạt
            ],
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ];

        // Merge các cells header
        $sheet->mergeCells('A4:A5');
        $sheet->mergeCells('B4:B5');
        $sheet->mergeCells('C4:C5');
        $sheet->mergeCells('D4:D5');
        $sheet->mergeCells('E4:E5');
        $sheet->mergeCells('F4:F5');
        $sheet->mergeCells('G4:G5');
        $sheet->mergeCells('H4:H5');

        // Áp dụng màu vàng cho A, B, C, D, G, H
        $sheet->getStyle('A4')->applyFromArray($yellowStyle);
        $sheet->getStyle('B4')->applyFromArray($yellowStyle);
        $sheet->getStyle('C4')->applyFromArray($yellowStyle);
        $sheet->getStyle('D4')->applyFromArray($yellowStyle);
        $sheet->getStyle('G4')->applyFromArray($yellowStyle);
        $sheet->getStyle('H4')->applyFromArray($yellowStyle);

        // Áp dụng màu xanh lá cho E
        $sheet->getStyle('E4')->applyFromArray($greenStyle);
        $sheet->getStyle('E4')->getAlignment()->setWrapText(true);

        $sheet->getRowDimension(4)->setRowHeight(25);
        $sheet->getRowDimension(5)->setRowHeight(25);

        // Dữ liệu
        $row = 6;
        $stt = 1;
        foreach ($deTais as $deTai) {
            if (!$deTai->nhomSinhVien || $deTai->nhomSinhVien->sinhViens->isEmpty()) {
                continue;
            }

            foreach ($deTai->nhomSinhVien->sinhViens as $sv) {
                $sheet->setCellValue('A' . $row, $stt++);
                $sheet->setCellValue('B' . $row, $sv->mssv ?? '-');
                $sheet->setCellValue('C' . $row, $sv->hoten ?? '-');
                $sheet->setCellValue('D' . $row, $sv->lop ?? '-');
                $sheet->setCellValue('E' . $row, $deTai->ten_detai ?? '-');
                $sheet->setCellValue('F' . $row, ''); // Cột trống
                $sheet->setCellValue('G' . $row, $deTai->giangVien ? $deTai->giangVien->hoten : '-');
                $sheet->setCellValue('H' . $row, $deTai->giangVienPhanBien ? $deTai->giangVienPhanBien->hoten : '-');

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
                $sheet->getStyle('A' . $row . ':H' . $row)->applyFromArray($dataStyle);
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $row++;
            }
        }

        // Auto width columns
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(12);
        $sheet->getColumnDimension('C')->setWidth(25);
        $sheet->getColumnDimension('D')->setWidth(12);
        $sheet->getColumnDimension('E')->setWidth(40);
        $sheet->getColumnDimension('F')->setWidth(5);
        $sheet->getColumnDimension('G')->setWidth(20);
        $sheet->getColumnDimension('H')->setWidth(20);

        // Writer
        $writer = new Xlsx($spreadsheet);
        
        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'Danh_Sach_SV_GVHD_GVPB.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}




