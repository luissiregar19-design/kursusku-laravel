<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('daftar', ['courses' => Course::where('status', 'open')->get()]);
    }

    public function store(Request $r)
    {
        $old = Participant::where('email', $r->email)->first();

        $data = $r->validate([
            'course_id' => 'required|exists:courses,id',
            'name'      => 'required|max:100',
            'email'     => 'required|email|max:120',
            'phone'     => 'required|max:20',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (Course::findOrFail($data['course_id'])->status !== 'open') {
            return back()->withErrors(['course_id' => 'Course sudah ditutup'])->withInput();
        }

        if ($old && Enrollment::where('participant_id', $old->id)->where('course_id', $data['course_id'])->exists()) {
            return back()->withErrors(['email' => 'Sudah terdaftar di course ini'])->withInput();
        }

        $p = $old ?? Participant::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'username' => Str::before($data['email'],'@').rand(100, 999),
            'phone'    => $data['phone'],
            'password' => Hash::make(Str::random(16)),
            'photo'    => $r->file('photo')?->store('participants', 'public'),
        ]);
        $p = $old ?? Participant::create([
    'name'     => $data['name'],
    'email'    => $data['email'],
    'username' => Str::before($data['email'], '@').rand(100, 999),
    'phone'    => $data['phone'],
    'password' => Hash::make(Str::random(16)),
    'photo'    => $r->file('photo')?->store('participants', 'public'),
]);

if ($old && $r->hasFile('photo')) {
    $old->update(['photo' => $r->file('photo')->store('participants', 'public')]);
}

Enrollment::create(['participant_id' => $p->id, 'course_id' => $data['course_id']]);

        Enrollment::create(['participant_id' => $p->id, 'course_id' => $data['course_id']]);

        return back()->with('success', 'Pendaftaran berhasil');
    }
}