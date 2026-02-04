@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Add Contact</h3>

    <form id="contactForm" enctype="multipart/form-data">
        @csrf

        <input class="form-control mb-2" name="name" placeholder="Name" required>
        <input class="form-control mb-2" name="email" placeholder="Email">
        <input class="form-control mb-2" name="phone" placeholder="Phone">

        <label>Gender</label><br>
        <input type="radio" name="gender" value="male"> Male
        <input type="radio" name="gender" value="female"> Female
        <br><br>

        <label>Profile Image</label>
        <input type="file" name="profile_image" class="form-control mb-2">

        <label>Document</label>
        <input type="file" name="document" class="form-control mb-2">

        <h5>Custom Fields</h5>
        @foreach($customFields as $field)
            <label>{{ $field->field_name }}</label>
            <input type="text" 
                   name="custom_fields[{{ $field->id }}]" 
                   class="form-control mb-2">
        @endforeach

        <button class="btn btn-primary">Save</button>
    </form>
</div>

<script>
$('#contactForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        url: "{{ route('contacts.store') }}",
        method: "POST",
        data: new FormData(this),
        processData:false,
        contentType:false,
        success: function(){
            alert('Saved Successfully');
            window.location.href = "{{ route('contacts.index') }}";
        }
    });
});
</script>
@endsection
