<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{6,30}$/'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'message' => ['nullable', 'string', 'max:1000'],
            'website' => ['prohibited'],
        ]);

        Booking::create($data);

        return redirect()->back(fallback: '/')
            ->withFragment('booking')
            ->with('booking_sent', true);
    }
}
