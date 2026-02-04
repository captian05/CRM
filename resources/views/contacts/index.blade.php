@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Contacts</h3>

    <!-- Filter -->
    <div class="row mb-3">
        <div class="col">
            <input type="text" id="name" class="form-control" placeholder="Name">
        </div>
        <div class="col">
            <input type="text" id="email" class="form-control" placeholder="Email">
        </div>
        <div class="col">
            <select id="gender" class="form-control">
                <option value="">Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>
        </div>
        <div class="col">
            <button class="btn btn-primary" onclick="loadContacts()">Search</button>
        </div>
    </div>

    <a href="{{ route('contacts.create') }}" class="btn btn-success mb-2">+ Add Contact</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Action</th>
            </tr>
        </thead>
        <tbody id="contactTable"></tbody>
    </table>
</div>

@include('contacts.merge-modal')

<script>
function loadContacts(){
    $.get("{{ route('contacts.index') }}",{
        name: $('#name').val(),
        email: $('#email').val(),
        gender: $('#gender').val()
    },function(data){
        let rows = '';
        data.forEach(c=>{
            rows += `
                <tr>
                    <td>${c.name}</td>
                    <td>${c.email ?? ''}</td>
                    <td>${c.phone ?? ''}</td>
                    <td>${c.gender ?? ''}</td>
                    <td>
                        <a href="/contacts/${c.id}/edit" 
                        class="btn btn-primary btn-sm">Edit</a>

                        <button class="btn btn-danger btn-sm"
                            onclick="deleteContact(${c.id})">Delete</button>

                        <button class="btn btn-warning btn-sm"
                            onclick="openMerge(${c.id})">Merge</button>
                    </td>
                </tr>`;
        });
        $('#contactTable').html(rows);
    });
}
function deleteContact(id) {
    if (!confirm('Are you sure you want to delete this contact?')) return;

    $.ajax({
        url: '/contacts/' + id,
        type: 'DELETE',
        success: function () {
            loadContacts();
        }
    });
}

loadContacts();
</script>
@endsection
