<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        // Hiển thị danh sách bookings để thanh toán
        $query = Booking::with(['customer', 'payments']);

        // Mặc định chỉ hiển thị bookings chưa thanh toán hết
        if (!$request->filled('filter') || $request->filter === 'unpaid') {
            $query->where('remaining_amount', '>', 0);
        } elseif ($request->filter === 'all') {
            // Hiển thị tất cả bookings
        } elseif ($request->filter === 'paid') {
            $query->where('remaining_amount', '<=', 0);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('payments.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        // Bắt buộc phải có booking_id
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        $booking = Booking::with(['customer', 'bookingRooms.room', 'bookingServices.service'])
            ->findOrFail($request->booking_id);

        return view('payments.create', compact('booking'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,credit_card,other',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $booking = Booking::findOrFail($validated['booking_id']);

            if ($validated['amount'] > $booking->remaining_amount) {
                return back()->withInput()->withErrors(['amount' => 'Số tiền thanh toán không được vượt quá số tiền còn lại.']);
            }

            $payment = Payment::create([
                'booking_id' => $validated['booking_id'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'status' => 'completed',
                'paid_at' => now(),
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $booking->paid_amount += $validated['amount'];
            $booking->remaining_amount -= $validated['amount'];
            $booking->save();

            DB::commit();

            return redirect()->route('payments.index')->with('success', 'Thanh toán thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Có lỗi xảy ra: ' . $e->getMessage()]);
        }
    }

    public function show(Payment $payment)
    {
        $payment->load(['booking.customer', 'creator']);
        return view('payments.show', compact('payment'));
    }
}
