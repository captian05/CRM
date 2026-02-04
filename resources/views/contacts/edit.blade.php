@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Contact </h3>

    <form id="editForm">
        @csrf
        @method('PUT')

        {{-- Basic Fields --}}
        <label>Name</label>
        <input class="form-control mb-2" name="name" value="{{ $contact->name }}">

        <label>Email</label>
        <input class="form-control mb-2" name="email" value="{{ $contact->email }}">

        <label>Phone</label>
        <input class="form-control mb-4" name="phone" value="{{ $contact->phone }}">

        {{-- Custom Fields --}}
        <h5>Custom Fields</h5>

            @foreach($customFields as $field)

    <label>{{ $field->field_name }}</label>

    @php
        $values = $contact->customValues
            ->where('custom_field_id', $field->id);
    @endphp

    @foreach($values as $value)
        <input type="text"
               class="form-control mb-1"
               value="{{ $value->value }}"
               readonly>

        @if($value->merged_from_contact_id)
            <small class="text-warning">
                Merged from contact #{{ $value->merged_from_contact_id }}
            </small>
        @endif
    @endforeach

    <br>

@endforeach




        <button class="btn btn-primary mt-3">Update</button>
    </form>
</div>

<script>
$('#editForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        url: "{{ route('contacts.update',$contact->id) }}",
        method: "POST",
        data: $(this).serialize(),
        success: function(){
            alert('Updated');
            window.location.href = "{{ route('contacts.index') }}";
        }
    });
});
</script>
@endsection
