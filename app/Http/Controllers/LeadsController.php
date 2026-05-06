<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ContactMessage;

class LeadsController extends Controller
{
     public function index()
    {
        $leads = ContactMessage::latest()->get();
        return view('admin.settings.leads', compact('leads'));
    }


    public function destroy($id)
    {
        $lead = ContactMessage::findOrFail($id);
        $lead->delete();

        return response()->json(['success' => true]);
    }
}
