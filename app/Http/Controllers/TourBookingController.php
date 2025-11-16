<?php

namespace App\Http\Controllers;

use App\Models\TourBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CustomBookingMail;
use Illuminate\Support\Facades\Auth;

class TourBookingController extends Controller
{

    public function index(Request $request)
    {
        $query = TourBooking::query();

        if ($request->has('q')) {
            $query->where('name', 'like', "%{$request->q}%");
        }

        return inertia('Booking/Index', [
            'query' => $query->orderBy('id', 'desc')->paginate(),
        ]);
    }
    
    public function destroy(TourBooking $booking)
    {
        $booking->delete();
    
        $this->bookings = TourBooking::all();
        session()->flash('message', ['type' => 'success', 'message' => 'Booking telah dihapus']);
        return redirect()->route('booking.index');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|max:255',
            'email' => 'required|email|max:255',
            'participants' => 'required|integer',
            'meeting_point' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'date' => 'required|date',
            'days' => 'required|integer',
            'tour_type' => 'required|string',

        ]);

        $booking = TourBooking::create($request->all());
        Mail::to('basukisph@gmail.com')->send(new CustomBookingMail($booking));

        // Untuk kirim email ke admin
        // Mail::send('emails.tour-booking', ['booking' => $booking], function ($message) {
        //     $message->to('basukisph@gmail.com')->subject('Pemesanan Custom Tour Baru');
        // });

        return back()->with('status', 'Pengajuan Booking Custom Tour Anda Sukses!');
    }
}
