<?php

namespace App\Http\Controllers;

use App\Models\Meeting; // <-- เพิ่ม Model
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    // แสดงรายการข้อมูลทั้งหมด
    public function index()
    {
        $meetings = Meeting::latest()->paginate(5);
        return view('meetings.index', compact('meetings'));
    }

    // แสดงฟอร์มสำหรับสร้างข้อมูลใหม่
    public function create()
    {
        return view('meetings.create');
    }

    // จัดเก็บข้อมูลที่สร้างใหม่
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'email' => 'required|email',
            'room_number' => 'required',
        ]);

        Meeting::create($request->all());

        return redirect()->route('meetings.index')
                         ->with('success','Meeting created successfully.');
    }

    // แสดงข้อมูลเดียว
    public function show(Meeting $meeting)
    {
        return view('meetings.show', compact('meeting'));
    }

    // แสดงฟอร์มสำหรับแก้ไขข้อมูล
    public function edit(Meeting $meeting)
    {
        return view('meetings.edit', compact('meeting'));
    }

    // อัปเดตข้อมูลในฐานข้อมูล
    public function update(Request $request, Meeting $meeting)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'email' => 'required|email',
            'room_number' => 'required',
        ]);

        $meeting->update($request->all());

        return redirect()->route('meetings.index')
                         ->with('success','Meeting updated successfully');
    }

    // ลบข้อมูล
    public function destroy(Meeting $meeting)
    {
        $meeting->delete();

        return redirect()->route('meetings.index')
                         ->with('success','Meeting deleted successfully');
    }
}