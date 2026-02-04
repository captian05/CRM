<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\CustomField;
use App\Models\ContactCustomFieldValue;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        // AJAX request → return JSON
        if ($request->ajax()) {

            $query = Contact::where('is_merged', false);

            if ($request->name) {
                $query->where('name','like','%'.$request->name.'%');
            }

            if ($request->email) {
                $query->where('email','like','%'.$request->email.'%');
            }

            if ($request->gender) {
                $query->where('gender',$request->gender);
            }

            return response()->json($query->get());
        }

        // Normal page load → return Blade
        $contacts = Contact::where('is_merged', false)->get();

        return view('contacts.index', compact('contacts'));
    }


       // CREATE PAGE
    public function create()
    {
        $customFields = CustomField::all();
        return view('contacts.create', compact('customFields'));
    }

    // STORE
    public function store(Request $request)
    {
        $contact = Contact::create($request->only(
            'name','email','phone','gender'
        ));

        // Profile Image
        if ($request->hasFile('profile_image')) {
            $contact->profile_image = $request->file('profile_image')
                ->store('profiles','public');
            $contact->save();
        }

        // Document
        if ($request->hasFile('document')) {
            $contact->document = $request->file('document')
                ->store('documents','public');
            $contact->save();
        }

        // Custom Fields
        foreach ($request->custom_fields ?? [] as $fieldId => $value) {
            ContactCustomFieldValue::create([
                'contact_id' => $contact->id,
                'custom_field_id' => $fieldId,
                'value' => $value
            ]);
        }

        return response()->json(['success'=>true]);
    }

    // EDIT PAGE
    public function edit(Contact $contact)
    {
        $contact->load('customValues.customField');
        $customFields = CustomField::all();
        $mergedValues = $contact->customValues
        ->whereNotNull('merged_from_contact_id');
       // echo "<pre>";print_r($mergedValues);exit;
        return view('contacts.edit', compact('contact','customFields','mergedValues'));
    }

    // UPDATE
    public function update(Request $request, Contact $contact)
    {
        $contact->update($request->only(
            'name','email','phone','gender'
        ));

        return response()->json(['success'=>true]);
    }

    // DELETE
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return response()->json(['success'=>true]);
    }
    
   public function merge(Request $request)
    {
        $request->validate([
            'master_id' => 'required|different:secondary_id',
            'secondary_id' => 'required'
        ]);

        DB::transaction(function () use ($request) {

            $masterId = $request->master_id;
            $secondaryId = $request->secondary_id;

            // Fetch custom field values
            $masterValues = ContactCustomFieldValue::where('contact_id', $masterId)
                ->get()
                ->keyBy('custom_field_id');

            $secondaryValues = ContactCustomFieldValue::where('contact_id', $secondaryId)
                ->get();

            foreach ($secondaryValues as $secValue) {

                // CASE 1: Master DOES NOT have this custom field
                if (!isset($masterValues[$secValue->custom_field_id])) {

                    ContactCustomFieldValue::create([
                        'contact_id' => $masterId,
                        'custom_field_id' => $secValue->custom_field_id,
                        'value' => $secValue->value,
                        'merged_from_contact_id' => $secondaryId // optional but recommended
                    ]);

                }
                // CASE 2: BOTH have same custom field
                else {

                    $masterValue = $masterValues[$secValue->custom_field_id];

                    // If values are different → preserve secondary value
                    if ($masterValue->value !== $secValue->value) {

                        ContactCustomFieldValue::create([
                            'contact_id' => $masterId,
                            'custom_field_id' => $secValue->custom_field_id,
                            'value' => $secValue->value,
                            'merged_from_contact_id' => $secondaryId
                        ]);
                    }
                }
            }

            // Mark secondary contact as merged (DO NOT DELETE)
            Contact::where('id', $secondaryId)->update([
                'is_merged' => 1,
                'merged_into' => $masterId
            ]);
        });

        return response()->json(['success' => true]);
    }

}


