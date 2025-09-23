<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCV;
use App\Models\CV;
use Illuminate\Http\Request;

class CVController extends Controller
{
    public function index(Request $request)
    {
        return view('cv.index');
    }

    public function store(StoreCV $request)
    {
        $cv = new CV();
        $cv->name = $request->name;
        $cv->email = $request->email;
        $cv->phone = $request->phone;
        $cv->position = $request->position;
        $cv->message = $request->message;
        $cv->submit_date = date('Y-m-d');

        if ($request->hasFile('attachment_file')) {
            $attachment_file = $request->file('attachment_file');
            $path = $attachment_file->store('public/cv');
            $file_name = basename($path);
            $cv->attachment_file = asset('storage/cv/' . $file_name);
        }


        $cv->save();
        return redirect()->back()->with('success', 'Thanks for your application.');
    }
}
