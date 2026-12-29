<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Service;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function create()
    {
        $services = Service::where('is_active', true)->get();

        return view('booking.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'owner_name' => 'required|string|max:255',
            'owner_phone' => 'required|string|max:30',
            'owner_email' => 'nullable|email|max:255',

            'pet_name' => 'required|string|max:255',
            'pet_type' => 'required|in:Dog,Cat,Bird,Other',

            'service_id' => [
                'required',
                Rule::exists('services', 'id')
                    ->where('is_active', true),
            ],

            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            $pet = Pet::create([
                'user_id' => null,
                'name' => $validated['pet_name'],
                'type' => $validated['pet_type'],
            ]);

            Appointment::create([
                'pet_id' => $pet->id,
                'service_id' => $validated['service_id'],
                'owner_name' => $validated['owner_name'],
                'owner_phone' => $validated['owner_phone'],
                'owner_email' => $validated['owner_email'] ?? null,
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('booking.create')
            ->with('success', 'Your appointment has been submitted successfully!');
    }
}