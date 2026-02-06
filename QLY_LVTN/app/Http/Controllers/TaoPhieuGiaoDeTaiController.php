<?php

namespace App\Http\Controllers;

use App\Models\NhomSinhVien;
use App\Models\DeTai;
use App\Models\GiangVien;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;

class TaoPhieuGiaoDeTaiController extends Controller
{
    /**
     * Hiển thị form tạo phiếu giao đề tài
     */
    public function index()
    {
        try {
            // Lấy danh sách nhóm có đề tài để có thể chọn
            $nhoms = NhomSinhVien::with([
                'sinhViens',
                'deTai.giangVien',
            ])
                ->whereHas('deTai')
                ->whereHas('sinhViens')
                ->orderBy('ten_nhom')
                ->get();

            // Chuẩn bị dữ liệu cho JavaScript
            $nhomData = $nhoms->map(function($nhom) {
                $sv1 = $nhom->sinhViens ? $nhom->sinhViens->first() : null;
                $sv2 = ($nhom->sinhViens && $nhom->sinhViens->count() > 1) ? $nhom->sinhViens->skip(1)->first() : null;
                return [
                    'id' => $nhom->id,
                    'sv1' => $sv1 ? [
                        'id' => $sv1->id,
                        'hoten' => $sv1->hoten ?? '',
                        'mssv' => $sv1->mssv ?? '',
                        'lop' => $sv1->lop ?? '',
                    ] : null,
                    'sv2' => $sv2 ? [
                        'id' => $sv2->id,
                        'hoten' => $sv2->hoten ?? '',
                        'mssv' => $sv2->mssv ?? '',
                        'lop' => $sv2->lop ?? '',
                    ] : null,
                    'detai' => $nhom->deTai ? [
                        'id' => $nhom->deTai->id,
                        'ten_detai' => $nhom->deTai->ten_detai ?? '',
                        'mo_ta' => $nhom->deTai->mo_ta ?? '',
                    ] : null,
                    'gv' => ($nhom->deTai && $nhom->deTai->giangVien) ? [
                        'id' => $nhom->deTai->giangVien->id,
                        'hoten' => $nhom->deTai->giangVien->hoten ?? '',
                    ] : null,
                ];
            });

            return view('tao-phieu-giao-detai.index', compact('nhoms', 'nhomData'));
        } catch (\Exception $e) {
            // Nếu có lỗi, vẫn hiển thị form nhưng không có nhóm nào
            $nhoms = collect([]);
            $nhomData = collect([]);
            return view('tao-phieu-giao-detai.index', compact('nhoms', 'nhomData'))->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Xuất file Word phiếu giao đề tài
     */
    public function exportWord(Request $request)
    {
        // Kiểm tra ZipArchive extension trước khi xử lý
        if (!class_exists('ZipArchive')) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Lỗi: PHP extension ZipArchive chưa được bật. Vui lòng bật extension zip trong php.ini và restart server.');
        }

        $request->validate([
            'sv1_hoten' => 'required|string',
            'sv1_mssv' => 'required|string',
            'sv1_lop' => 'nullable|string',
            'sv2_hoten' => 'nullable|string',
            'sv2_mssv' => 'nullable|string',
            'sv2_lop' => 'nullable|string',
            'ten_detai' => 'required|string',
            'nhiem_vu' => 'required|string',
            'ho_so_tai_lieu' => 'nullable|string',
            'gv_hoten' => 'required|string',
            'ngay_giao' => 'nullable|string',
            'ngay_hoan_thanh' => 'nullable|string',
        ]);

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(13);

        $section = $phpWord->addSection([
            'marginTop' => 1440,
            'marginBottom' => 1440,
            'marginLeft' => 1440,
            'marginRight' => 1440,
        ]);

        // Header trái
        $headerStyle = ['bold' => true, 'size' => 12];
        $section->addText('BỘ GIÁO DỤC VÀ ĐÀO TẠO', $headerStyle);
        $section->addText('TRƯỜNG ĐẠI HỌC CÔNG NGHỆ SÀI GÒN', $headerStyle);
        $section->addText('TP. HỒ CHÍ MINH', ['size' => 11]);
        $section->addText('KHOA: Công Nghệ Thông Tin', $headerStyle);

        // Header phải
        $section->addText('CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM', $headerStyle, ['alignment' => Jc::RIGHT]);
        $section->addText('Độc lập – Tự do – Hạnh phúc', ['size' => 11], ['alignment' => Jc::RIGHT]);

        $section->addTextBreak(2);

        // Tiêu đề chính
        $titleStyle = ['bold' => true, 'size' => 16];
        $section->addText('NHIỆM VỤ BÀI THI TỐT NGHIỆP', $titleStyle, ['alignment' => Jc::CENTER]);
        $section->addText('(Sinh viên phải dán tờ này vào trang thứ nhất của Bản thuyết minh)', ['size' => 11, 'italic' => true], ['alignment' => Jc::CENTER]);
        $section->addTextBreak(2);

        // Họ và tên sinh viên
        $section->addText('HỌ VÀ TÊN:', ['bold' => true]);
        $section->addText('1/ ' . $request->sv1_hoten);
        if ($request->sv1_mssv) {
            $section->addText('   MSSV: ' . $request->sv1_mssv);
        }
        if ($request->sv1_lop) {
            $section->addText('   LỚP: ' . $request->sv1_lop);
        }
        
        if ($request->sv2_hoten) {
            $section->addText('2/ ' . $request->sv2_hoten);
            if ($request->sv2_mssv) {
                $section->addText('   MSSV: ' . $request->sv2_mssv);
            }
            if ($request->sv2_lop) {
                $section->addText('   LỚP: ' . $request->sv2_lop);
            }
        } else {
            $section->addText('2/');
        }

        $section->addTextBreak(1);

        // Ngành
        $section->addText('NGÀNH: Tin học', ['bold' => true]);
        $section->addTextBreak(1);

        // 1. Đề bài thi
        $section->addText('1. ĐỀ BÀI THI (THESIS TOPIC):', ['bold' => true]);
        $section->addText($request->ten_detai, ['bold' => true]);
        $section->addTextBreak(1);

        // 2. Nhiệm vụ yêu cầu
        $section->addText('2. NHIỆM VỤ YÊU CẦU VỀ NỘI DUNG VÀ SỐ LIỆU BAN ĐẦU (REQUIRED CONTENT AND INITIAL DATA):', ['bold' => true]);
        $nhiemVuLines = explode("\n", $request->nhiem_vu);
        foreach ($nhiemVuLines as $line) {
            if (trim($line)) {
                $section->addText('• ' . trim($line));
            }
        }
        $section->addTextBreak(1);

        // 3. Các hồ sơ và tài liệu
        $section->addText('3. CÁC HỒ SƠ VÀ TÀI LIỆU CUNG CẤP BAN ĐẦU (INITIAL DOCUMENTS AND MATERIALS PROVIDED):', ['bold' => true]);
        if ($request->ho_so_tai_lieu) {
            $hoSoLines = explode("\n", $request->ho_so_tai_lieu);
            foreach ($hoSoLines as $line) {
                if (trim($line)) {
                    $section->addText('• ' . trim($line));
                }
            }
        } else {
            $section->addText('-');
        }
        $section->addTextBreak(1);

        // 4. Ngày giao nhiệm vụ
        $section->addText('4. NGÀY GIAO NHIỆM VỤ BÀI THI (DATE OF THESIS ASSIGNMENT):', ['bold' => true]);
        if ($request->ngay_giao) {
            try {
                $dateObj = \DateTime::createFromFormat('Y-m-d', $request->ngay_giao);
                if ($dateObj) {
                    $section->addText($dateObj->format('d/m/Y'));
                } else {
                    $section->addText('');
                }
            } catch (\Exception $e) {
                $section->addText('');
            }
        } else {
            $section->addText('');
        }
        $section->addTextBreak(1);

        // 5. Ngày hoàn thành nhiệm vụ
        $section->addText('5. NGÀY HOÀN THÀNH NHIỆM VỤ (DATE OF COMPLETION):', ['bold' => true]);
        if ($request->ngay_hoan_thanh) {
            try {
                $dateObj = \DateTime::createFromFormat('Y-m-d', $request->ngay_hoan_thanh);
                if ($dateObj) {
                    $section->addText($dateObj->format('d/m/Y'));
                } else {
                    $section->addText('');
                }
            } catch (\Exception $e) {
                $section->addText('');
            }
        } else {
            $section->addText('');
        }
        $section->addTextBreak(1);

        // 6. Họ tên người hướng dẫn
        $section->addText('6. HỌ TÊN NGƯỜI HƯỚNG DẪN (SUPERVISOR\'S FULL NAME):', ['bold' => true]);
        
        // Tạo table để hiển thị người hướng dẫn và phần hướng dẫn cùng hàng
        $table = $section->addTable([
            'borderSize' => 0,
            'cellMargin' => 50,
        ]);
        
        $table->addRow();
        $cell1 = $table->addCell(6000);
        $cell1->addText('(1) ' . $request->gv_hoten);
        $cell1->addText('(2)');
        
        $cell2 = $table->addCell(4000);
        $cell2->addText('PHẦN HƯỚNG DẪN', ['bold' => true], ['alignment' => Jc::RIGHT]);
        $cell2->addText('Toàn bộ', [], ['alignment' => Jc::RIGHT]);
        
        $section->addTextBreak(1);

        // Footer
        $section->addTextBreak(2);
        
        // Footer trái
        $section->addText('Nội dung và yêu cầu của Bài thi Tốt nghiệp đã được thông qua Khoa.', ['size' => 11]);
        $section->addTextBreak(1);
        $section->addText('TRƯỞNG KHOA', ['bold' => true]);
        $section->addText('(Ký và ghi rõ họ tên)', ['size' => 10, 'italic' => true]);

        // Footer phải
        $ngayGiao = $request->ngay_giao;
        if ($ngayGiao) {
            try {
                $dateObj = \DateTime::createFromFormat('Y-m-d', $ngayGiao);
                if ($dateObj) {
                    $ngay = $dateObj->format('d');
                    $thang = $dateObj->format('m');
                    $nam = $dateObj->format('Y');
                    $section->addText('Tp. Hồ Chí Minh, ngày ' . $ngay . ' tháng ' . $thang . ' năm ' . $nam, [], ['alignment' => Jc::RIGHT]);
                } else {
                    $section->addText('Tp. Hồ Chí Minh, ngày ... tháng ... năm ...', [], ['alignment' => Jc::RIGHT]);
                }
            } catch (\Exception $e) {
                $section->addText('Tp. Hồ Chí Minh, ngày ... tháng ... năm ...', [], ['alignment' => Jc::RIGHT]);
            }
        } else {
            $section->addText('Tp. Hồ Chí Minh, ngày ... tháng ... năm ...', [], ['alignment' => Jc::RIGHT]);
        }
        $section->addTextBreak(1);
        $section->addText('NGƯỜI HƯỚNG DẪN CHÍNH', ['bold' => true], ['alignment' => Jc::RIGHT]);
        $section->addText('(Ký và ghi rõ họ tên)', ['size' => 10, 'italic' => true], ['alignment' => Jc::RIGHT]);
        $section->addTextBreak(2);
        $section->addText($request->gv_hoten, ['bold' => true], ['alignment' => Jc::RIGHT]);

        // Lưu file
        try {
            $filename = 'Phieu_Giao_De_Tai_' . date('Ymd_His') . '.docx';
            $tempFile = tempnam(sys_get_temp_dir(), 'phpword_');
            
            if (!$tempFile) {
                throw new \Exception('Không thể tạo file tạm thời.');
            }
            
            $writer = IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($tempFile);

            return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            // Xóa file tạm nếu có lỗi
            if (isset($tempFile) && file_exists($tempFile)) {
                @unlink($tempFile);
            }
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Lỗi khi xuất file Word: ' . $e->getMessage() . 
                    (strpos($e->getMessage(), 'ZipArchive') !== false ? 
                        ' Vui lòng bật PHP extension zip trong php.ini và restart server.' : ''));
        }
    }
}
