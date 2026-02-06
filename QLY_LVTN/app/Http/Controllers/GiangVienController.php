<?php

namespace App\Http\Controllers;

use App\Models\GiangVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GiangVienController extends Controller
{
    /**
     * Hiển thị danh sách giảng viên
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');

        try {
            // Query để lấy danh sách giảng viên
            $query = DB::table('giangvien');

            // Tìm kiếm theo tên hoặc mã giảng viên
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('hoten', 'like', "%{$search}%")
                      ->orWhere('magv', 'like', "%{$search}%");
                });
            }

            $giangViens = $query->orderBy('magv')->get();

            // Thêm vai trò mặc định (có thể lấy từ bảng khác nếu có)
            foreach ($giangViens as $gv) {
                // Giả sử vai trò là "huongdan" mặc định, có thể lấy từ bảng nguoidung hoặc bảng khác
                $gv->vaitro = 'huongdan'; // Có thể query từ bảng nguoidung nếu có liên kết
            }

            return view('giangvien.index', compact('giangViens', 'search'));
        } catch (\Exception $e) {
            // Nếu có lỗi, trả về view với mảng rỗng
            \Log::error('Error loading giangvien: ' . $e->getMessage());
            $giangViens = collect([]);
            return view('giangvien.index', compact('giangViens', 'search'))->with('error', 'Có lỗi xảy ra khi tải dữ liệu: ' . $e->getMessage());
        }
    }

    /**
     * Hiển thị form thêm giảng viên
     */
    public function create()
    {
        return view('giangvien.create');
    }

    /**
     * Lưu giảng viên mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'magv' => 'required|string|max:20|unique:giangvien,magv',
            'hoten' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'sdt' => 'nullable|string|max:20',
            'bo_mon' => 'nullable|string|max:100',
        ]);

        GiangVien::create([
            'magv' => $request->magv,
            'hoten' => $request->hoten,
            'email' => $request->email,
            'sdt' => $request->sdt,
            'bo_mon' => $request->bo_mon,
        ]);

        return redirect()->route('giangvien.index')->with('success', 'Thêm giảng viên thành công!');
    }

    /**
     * Hiển thị form sửa giảng viên
     */
    public function edit($id)
    {
        $giangVien = GiangVien::findOrFail($id);
        return view('giangvien.edit', compact('giangVien'));
    }

    /**
     * Cập nhật giảng viên
     */
    public function update(Request $request, $id)
    {
        $giangVien = GiangVien::findOrFail($id);

        $request->validate([
            'magv' => 'required|string|max:20|unique:giangvien,magv,' . $id,
            'hoten' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'sdt' => 'nullable|string|max:20',
            'bo_mon' => 'nullable|string|max:100',
        ]);

        $giangVien->update([
            'magv' => $request->magv,
            'hoten' => $request->hoten,
            'email' => $request->email,
            'sdt' => $request->sdt,
            'bo_mon' => $request->bo_mon,
        ]);

        return redirect()->route('giangvien.index')->with('success', 'Cập nhật giảng viên thành công!');
    }

    /**
     * Xóa giảng viên
     */
    public function destroy($id)
    {
        $giangVien = GiangVien::findOrFail($id);
        $giangVien->delete();

        return redirect()->route('giangvien.index')->with('success', 'Xóa giảng viên thành công!');
    }
}

