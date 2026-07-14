<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class AppointmentController extends Controller
{
   public function store(Request $request)
{
    $request->validate(
        [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:11',
            'service' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'date' => 'required|date',
         ],
         [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'service.required' => 'Please select a service.',
            'date.required' => 'Please select an appointment date.',
            'date.date' => 'Please enter a valid date.',
         ]
    
    );

    Appointment::create($request->all());

    return back()->with('success', 'Booked Successfully!');
} 
   
    public function admin()
{
    $appointments = Appointment::latest()->get();
    return view('admin.appointments', compact('appointments'));
}

    public function updateStatus(Request $request, $id)
{
    $appointment = Appointment::findOrFail($id);
    $appointment->status = $request->status;
    $appointment->save();

    return back()->with('success', 'Status updated.');
}

}

