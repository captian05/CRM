<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\CustomField;

class CustomFieldController extends Controller
{
     public function index()
    {
        $fields = CustomField::all();
        return view('custom_fields.index', compact('fields'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_name' => 'required'
        ]);

        CustomField::create([
            'field_name' => $request->field_name,
            'field_type' => $request->field_type ?? 'text'
        ]);

        return back()->with('success','Custom Field Added');
    }
}
