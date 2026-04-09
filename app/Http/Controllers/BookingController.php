<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['room', 'customer', 'payment'])->latest()->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $rooms = Room::where('available', true)->orderBy('number')->get();

        return view('bookings.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'string', 'max:50'],
        ]);

        $room = Room::findOrFail($data['room_id']);

        $checkIn = Carbon::parse($data['check_in']);
        $checkOut = Carbon::parse($data['check_out']);
        $totalNights = $checkIn->diffInDays($checkOut);
        $totalPrice = $room->price_per_night * max(1, $totalNights);

        DB::transaction(function () use ($data, $room, $totalPrice) {
            $customer = Customer::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                ]
            );

            $booking = Booking::create([
                'room_id' => $room->id,
                'customer_id' => $customer->id,
                'check_in' => $data['check_in'],
                'check_out' => $data['check_out'],
                'guests' => $data['guests'],
                'total_price' => $totalPrice,
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $totalPrice,
                'method' => $data['payment_method'],
                'status' => 'Paid',
                'paid_at' => now(),
            ]);

            $room->update(['available' => false]);
        });

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }
}
