<?php

namespace App\Http\Controllers;

use App\Models\DeTai;
use App\Models\NhomSinhVien;
use App\Models\GiangVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PhanCongDeTaiController extends Controller
{
    /**
     * Hiển thị trang phân công đề tài cho nhóm
     */
    public function index()
    {
        // Lấy danh sách nhóm sinh viên với thông tin đề tài
        // Chỉ lấy nhóm có thành viên và chưa được phân công đề tài
        $nhomSinhViens = NhomSinhVien::with(['deTai', 'truongNhom', 'sinhViens'])
            ->whereHas('sinhViens') // Chỉ lấy nhóm có thành viên
            ->whereDoesntHave('deTai') // Chỉ lấy nhóm chưa có đề tài
            ->get();

        // Lấy tất cả nhóm để hiển thị trong bảng danh sách (bao gồm cả nhóm đã có đề tài)
        $allNhomSinhViens = NhomSinhVien::with(['deTai', 'truongNhom', 'sinhViens'])
            ->whereHas('sinhViens') // Chỉ lấy nhóm có thành viên
            ->get();

        // Tạo map để hiển thị đề tài hiện tại trong form
        $nhomDeTaiMap = [];
        foreach ($allNhomSinhViens as $nhom) {
            if ($nhom->deTai) {
                $nhomDeTaiMap[$nhom->id] = $nhom->deTai->ten_detai;
            }
        }

        return view('phancong-detai.index', [
            'nhomSinhViens' => $allNhomSinhViens, // Tất cả nhóm có thành viên cho select (để có thể sửa đề tài)
            'allNhomSinhViens' => $allNhomSinhViens, // Tất cả nhóm có thành viên cho bảng
            'nhomDeTaiMap' => $nhomDeTaiMap
        ]);
    }

    /**
     * Hiển thị form phân công đề tài cho nhóm cụ thể
     */
    public function create($nhomId)
    {
        $nhom = NhomSinhVien::with(['sinhViens', 'truongNhom', 'deTai'])->findOrFail($nhomId);
        
        // Kiểm tra nhóm đã có đề tài chưa
        if ($nhom->deTai) {
            return redirect()
                ->route('phancong-detai.index')
                ->with('error', 'Nhóm này đã được phân công đề tài!');
        }

        // Lấy danh sách đề tài còn trống
        $user = Auth::user();
        $query = DeTai::query()
            ->with('giangVien')
            ->whereNull('nhom_sinhvien_id');

        // Nếu là giảng viên, chỉ hiển thị đề tài của mình
        if ($user->vaitro === 'gvhd' || $user->vaitro === 'giangvien') {
            $giangVien = GiangVien::where('nguoidung_id', $user->id)->first();
            if ($giangVien) {
                $query->where('giangvien_id', $giangVien->id);
            }
        }

        $deTais = $query->orderBy('ten_detai')->get();

        return view('phancong-detai.create', compact('nhom', 'deTais'));
    }

    /**
     * API tìm kiếm đề tài theo tên
     */
    public function searchDeTai(Request $request)
    {
        $keyword = $request->input('q', '');
        $user = Auth::user();
        
        $query = DeTai::query()
            ->with('giangVien')
            ->whereNull('nhom_sinhvien_id'); // Chỉ lấy đề tài chưa được phân công

        // Nếu là giảng viên, chỉ hiển thị đề tài của mình
        if ($user->vaitro === 'gvhd' || $user->vaitro === 'giangvien') {
            $giangVien = GiangVien::where('nguoidung_id', $user->id)->first();
            if ($giangVien) {
                $query->where('giangvien_id', $giangVien->id);
            }
        }

        // Tìm kiếm theo tên
        if ($keyword) {
            $query->where('ten_detai', 'LIKE', '%' . $keyword . '%');
        }

        $deTais = $query->limit(10)->get();

        return response()->json([
            'success' => true,
            'data' => $deTais->map(function ($deTai) {
                return [
                    'id' => $deTai->id,
                    'ten_detai' => $deTai->ten_detai,
                    'mo_ta' => $deTai->mo_ta,
                    'giangvien' => $deTai->giangVien ? $deTai->giangVien->hoten : 'Chưa có',
                    'loai' => $deTai->loai,
                ];
            })
        ]);
    }

    /**
     * Lưu phân công đề tài đơn giản (chỉ cần chọn nhóm và nhập tên)
     */
    public function storeSimple(Request $request)
    {
        // Debug: Log request data
        Log::info('PhanCongDeTai storeSimple - Request data:', $request->all());
        
        // Validate - Laravel tự động redirect nếu fail
        $request->validate([
            'nhom_id' => 'required|exists:nhom_sinhvien,id',
            'ten_detai' => 'required|string|max:255',
        ], [
            'nhom_id.required' => 'Vui lòng chọn nhóm!',
            'nhom_id.exists' => 'Nhóm không tồn tại!',
            'ten_detai.required' => 'Vui lòng nhập tên đề tài!',
            'ten_detai.max' => 'Tên đề tài không được vượt quá 255 ký tự!',
        ]);
        
        Log::info('Validation passed');

        try {
            DB::beginTransaction();
            
            Log::info('Starting transaction');

            $nhom = NhomSinhVien::with('sinhViens')->findOrFail($request->nhom_id);
            Log::info('Found nhom:', ['id' => $nhom->id, 'ten_nhom' => $nhom->ten_nhom]);

            // Kiểm tra nhóm có thành viên không
            if ($nhom->sinhViens->isEmpty()) {
                DB::rollBack();
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Nhóm này chưa có thành viên! Vui lòng thêm thành viên vào nhóm trước khi phân công đề tài.');
            }

            // Kiểm tra nhóm đã có đề tài chưa
            $existingDeTai = DeTai::where('nhom_sinhvien_id', $nhom->id)->first();
            
            if ($existingDeTai) {
                // Nếu nhóm đã có đề tài, cập nhật tên đề tài
                Log::info('Nhóm đã có đề tài, cập nhật:', ['detai_id' => $existingDeTai->id]);
                $existingDeTai->ten_detai = $request->ten_detai;
                $existingDeTai->mo_ta = 'Đề tài được cập nhật từ form phân công';
                $existingDeTai->save();
                
                Log::info('DeTai updated successfully:', ['id' => $existingDeTai->id]);
            } else {
                // Nếu nhóm chưa có đề tài, tạo mới
                Log::info('Nhóm chưa có đề tài, tạo mới...');
                
                // Lấy giảng viên từ user hiện tại hoặc lấy giảng viên đầu tiên
                $user = Auth::user();
                Log::info('Current user:', ['id' => $user->id, 'vaitro' => $user->vaitro]);
                
                $giangVienId = null;
                
                if ($user->vaitro === 'gvhd' || $user->vaitro === 'giangvien') {
                    $giangVien = GiangVien::where('nguoidung_id', $user->id)->first();
                    if ($giangVien) {
                        $giangVienId = $giangVien->id;
                        Log::info('Found giang vien from user:', ['id' => $giangVienId]);
                    }
                }
                
                // Nếu không có giảng viên từ user, lấy giảng viên đầu tiên
                if (!$giangVienId) {
                    $firstGiangVien = GiangVien::first();
                    if ($firstGiangVien) {
                        $giangVienId = $firstGiangVien->id;
                        Log::info('Using first giang vien:', ['id' => $giangVienId]);
                    } else {
                        DB::rollBack();
                        Log::error('No giang vien found in system');
                        throw new \Exception('Không tìm thấy giảng viên nào trong hệ thống!');
                    }
                }

                // Tạo đề tài mới
                $deTaiData = [
                    'ten_detai' => $request->ten_detai,
                    'mo_ta' => 'Đề tài được tạo từ form phân công',
                    'giangvien_id' => $giangVienId,
                    'loai' => 'nhom',
                    'nhom_sinhvien_id' => $nhom->id,
                ];
                
                Log::info('Creating DeTai with data:', $deTaiData);
                
                $deTai = DeTai::create($deTaiData);
                
                Log::info('DeTai created successfully:', ['id' => $deTai->id]);
            }

            DB::commit();

            $message = isset($existingDeTai) && $existingDeTai ? 'Cập nhật đề tài thành công!' : 'Phân công đề tài thành công!';

            return redirect()
                ->route('phancong-detai.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lỗi phân công đề tài: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Lưu phân công đề tài cho nhóm
     */
    public function store(Request $request)
    {
        $request->validate([
            'nhom_sinhvien_id' => 'required|exists:nhom_sinhvien,id',
            'detai_id' => 'required|exists:detai,id',
        ]);

        try {
            DB::beginTransaction();

            $nhom = NhomSinhVien::findOrFail($request->nhom_sinhvien_id);
            $deTai = DeTai::findOrFail($request->detai_id);

            // Kiểm tra nhóm đã có đề tài chưa
            if ($nhom->deTai) {
                return redirect()
                    ->route('phancong-detai.index')
                    ->with('error', 'Nhóm này đã được phân công đề tài!');
            }

            // Kiểm tra đề tài đã được phân cho nhóm khác chưa
            if ($deTai->nhom_sinhvien_id) {
                return redirect()
                    ->back()
                    ->with('error', 'Đề tài này đã được phân cho nhóm khác!');
            }

            // Cập nhật đề tài
            $deTai->nhom_sinhvien_id = $nhom->id;
            $deTai->save();

            DB::commit();

            return redirect()
                ->route('phancong-detai.index')
                ->with('success', 'Phân công đề tài thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Hủy phân công đề tài
     */
    public function destroy($nhomId)
    {
        try {
            $nhom = NhomSinhVien::with('deTai')->findOrFail($nhomId);
            
            if (!$nhom->deTai) {
                return redirect()
                    ->route('phancong-detai.index')
                    ->with('error', 'Nhóm này chưa được phân công đề tài!');
            }

            $deTai = $nhom->deTai;
            $deTai->nhom_sinhvien_id = null;
            $deTai->save();

            return redirect()
                ->route('phancong-detai.index')
                ->with('success', 'Đã hủy phân công đề tài!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Hiển thị danh sách đề tài (cho giảng viên tạo đề tài mới)
     */
    public function danhSachDeTai()
    {
        $user = Auth::user();
        
        $query = DeTai::query()->with(['giangVien', 'nhomSinhVien']);

        // Nếu là giảng viên, chỉ hiển thị đề tài của mình
        if ($user->vaitro === 'gvhd' || $user->vaitro === 'giangvien') {
            $giangVien = GiangVien::where('nguoidung_id', $user->id)->first();
            if ($giangVien) {
                $query->where('giangvien_id', $giangVien->id);
            }
        }

        $deTais = $query->orderByDesc('created_at')->get();

        return view('phancong-detai.danh-sach', compact('deTais'));
    }

    /**
     * Hiển thị form tạo đề tài mới
     */
    public function createDeTai()
    {
        $giangViens = GiangVien::orderBy('hoten')->get();
        return view('phancong-detai.create-detai', compact('giangViens'));
    }

    /**
     * Lưu đề tài mới
     */
    public function storeDeTai(Request $request)
    {
        $request->validate([
            'ten_detai' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'giangvien_id' => 'required|exists:giangvien,id',
            'loai' => 'required|in:ca_nhan,nhom',
        ]);

        try {
            DeTai::create([
                'ten_detai' => $request->ten_detai,
                'mo_ta' => $request->mo_ta,
                'giangvien_id' => $request->giangvien_id,
                'loai' => $request->loai,
            ]);

            return redirect()
                ->route('phancong-detai.danh-sach')
                ->with('success', 'Tạo đề tài mới thành công!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}

