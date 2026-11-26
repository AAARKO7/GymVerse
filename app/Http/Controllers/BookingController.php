<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class BookingController extends Controller
{
    // Submit a new booking from the homepage
    public function createBooking(Request $request)
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255'],
            'phone'      => ['required', 'string', 'max:50'],
            'message'    => ['nullable', 'string'],
            'service_id' => ['required', 'exists:services,id'],
        ]);

        Booking::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'message'    => $request->message,
            'status'     => 'pending',
            'user_id'    => Auth::id(),
            'service_id' => $request->service_id,
        ]);

        Alert::success('Booking Submitted', 'Your training session booking is pending review.');
        return redirect()->back();
    }

    // List all bookings in the admin dashboard
    public function viewBookingList()
    {
        // Load bookings along with their associated user and service
        $bookings = Booking::with(['user', 'service'])->latest()->get();
        return view('pages.admin-panel.bookings.list', compact('bookings'));
    }

    // Approve, reject, or reset booking status
    public function updateBookingStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'status' => $request->status,
        ]);

        Alert::success('Status Updated', 'The booking status was updated to ' . $request->status . '.');
        return redirect()->back();
    }

    // Delete a booking request
    public function deleteBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        Alert::success('Booking Deleted', 'The booking request was successfully deleted.');
        return redirect()->back();
    }
}
