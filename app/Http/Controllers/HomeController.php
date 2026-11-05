<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Gallery;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class HomeController extends Controller
{
    public function details_room($id)
    {
        $room = Room::findOrFail($id);

        return view('home.details_room', compact('room'));
    }

    public function add_booking(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required',
            'startDate' => 'required|date|after_or_equal:today',
            'endDate' => 'required|date|after:startDate',
        ]);

        $room = Room::findOrFail($id);

        $startDate = Carbon::parse($request->startDate);
        $endDate = Carbon::parse($request->endDate);

        // Check whether the room is already booked for these dates
        $isBooked = Booking::where('room_id', $room->id)
            ->where('start_date', '<', $endDate->toDateString())
            ->where('end_date', '>', $startDate->toDateString())
            ->exists();

        if ($isBooked) {
            return redirect()->back()->withInput()->with('message', 'Room is already booked, try a different date.');
        }

        $nights = $startDate->diffInDays($endDate);

        $totalPrice = $nights * $room->price;

        $booking = Booking::create([
            'room_id' => $room->id,
            'room_title' => $room->room_title,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'start_date' => $request->startDate,
            'end_date' => $request->endDate,
            'price_per_night' => $room->price,
            'total_price' => $totalPrice,
        ]);

        return redirect()->route('booking.confirmation', $booking->id);
    }

    public function bookingConfirmation($id)
    {
        $booking = Booking::findOrFail($id);

        return view('home.booking_confirmation', compact('booking'));
    }

    public function downloadBookingPdf($id)
    {
        $booking = Booking::findOrFail($id);

        $pdf = Pdf::loadView('home.booking_pdf', compact('booking'));

        return $pdf->download('booking-' . $booking->id . '.pdf');
    }

    public function contact(Request $request)
    {
        $contact = new Contact;
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->message = $request->message;
        $contact->save();
        return redirect()->back()->with('message', 'Message Sent Successfully.');
    }

    public function our_room(){
    $room = Room::all();
    return view('home.our_room', compact('room'));
}

public function hotel_gallery(){
    $gallery = Gallery::all();
    return view('home.hotel_gallery', compact('gallery'));
}

public function contact_us(){
    return view('home.contact_us');
}


}
