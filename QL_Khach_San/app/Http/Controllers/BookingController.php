<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('customer');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            })->orWhere('booking_number', 'like', "%{$search}%");
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $rooms = Room::where('status', 'available')->orderBy('room_number')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();
        return view('bookings.create', compact('customers', 'rooms', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'number_of_guests' => 'required|integer|min:1',
            'rooms' => 'required|array|min:1',
            'rooms.*.room_id' => 'required|exists:rooms,id',
            'services' => 'nullable|array',
            'services.*.service_id' => 'required_with:services|exists:services,id',
            'services.*.quantity' => 'nullable|integer|min:0',
            'special_requests' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $checkIn = \Carbon\Carbon::parse($validated['check_in_date']);
            $checkOut = \Carbon\Carbon::parse($validated['check_out_date']);
            $nights = $checkIn->diffInDays($checkOut);

            $totalAmount = 0;

            // Calculate room costs
            $roomCosts = [];
            foreach ($validated['rooms'] as $roomData) {
                $room = Room::findOrFail($roomData['room_id']);
                $subtotal = $room->price_per_night * $nights;
                $totalAmount += $subtotal;
                $roomCosts[] = [
                    'room_id' => $room->id,
                    'price_per_night' => $room->price_per_night,
                    'nights' => $nights,
                    'subtotal' => $subtotal,
                ];

                // Update room status
                $room->update(['status' => 'occupied']);
            }

            // Calculate service costs
            $serviceCosts = [];
            if (isset($validated['services'])) {
                foreach ($validated['services'] as $serviceData) {
                    $quantity = (int) ($serviceData['quantity'] ?? 0);
                    // Chỉ thêm dịch vụ nếu quantity > 0
                    if ($quantity > 0) {
                        $service = Service::findOrFail($serviceData['service_id']);
                        $multiplier = $service->type === 'per_day' ? $nights : 1;
                        $subtotal = $service->price * $quantity * $multiplier;
                        $totalAmount += $subtotal;
                        $serviceCosts[] = [
                            'service_id' => $service->id,
                            'quantity' => $quantity,
                            'price' => $service->price,
                            'subtotal' => $subtotal,
                        ];
                    }
                }
            }

            $booking = Booking::create([
                'customer_id' => $validated['customer_id'],
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'number_of_guests' => $validated['number_of_guests'],
                'status' => 'confirmed',
                'total_amount' => $totalAmount,
                'remaining_amount' => $totalAmount,
                'special_requests' => $validated['special_requests'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($roomCosts as $roomCost) {
                $booking->bookingRooms()->create($roomCost);
            }

            foreach ($serviceCosts as $serviceCost) {
                $booking->bookingServices()->create($serviceCost);
            }

            DB::commit();

            return redirect()->route('bookings.show', $booking)->with('success', 'Đơn đặt phòng đã được tạo thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Có lỗi xảy ra: ' . $e->getMessage()]);
        }
    }

    public function show(Booking $booking)
    {
        $booking->load(['customer', 'bookingRooms.room', 'bookingServices.service', 'payments']);
        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        if ($booking->status === 'cancelled') {
            return redirect()->route('bookings.show', $booking)->withErrors(['error' => 'Không thể chỉnh sửa đơn đặt đã hủy.']);
        }

        $customers = Customer::orderBy('name')->get();
        return view('bookings.edit', compact('booking', 'customers'));
    }

    public function update(Request $request, Booking $booking)
    {
        if ($booking->status === 'cancelled') {
            return redirect()->route('bookings.show', $booking)->withErrors(['error' => 'Không thể cập nhật đơn đặt đã hủy.']);
        }

        $validated = $request->validate([
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'number_of_guests' => 'required|integer|min:1',
            'status' => 'required|in:pending,confirmed,cancelled',
            'special_requests' => 'nullable|string',
        ]);

        $booking->update($validated);

        return redirect()->route('bookings.show', $booking)->with('success', 'Đơn đặt phòng đã được cập nhật thành công!');
    }

    public function destroy(Booking $booking)
    {
        if ($booking->status === 'cancelled') {
            return back()->withErrors(['error' => 'Không thể xóa đơn đặt đã hủy.']);
        }

        DB::beginTransaction();
        try {
            // Release rooms
            foreach ($booking->bookingRooms as $bookingRoom) {
                $room = $bookingRoom->room;
                $room->update(['status' => 'available']);
            }

            $booking->delete();

            DB::commit();

            return redirect()->route('bookings.index')->with('success', 'Đơn đặt phòng đã được xóa thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Có lỗi xảy ra: ' . $e->getMessage()]);
        }
    }
}
