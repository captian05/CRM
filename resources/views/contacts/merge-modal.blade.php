<div class="modal fade" id="mergeModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Merge Contacts</h5>
            </div>

            <div class="modal-body">
                <input type="hidden" id="secondary_id">

                <label>Select Master Contact</label>
                <select id="master_id" class="form-control">
                    <option value="">-- Select Master --</option>
                </select>

                <small class="text-muted mt-2 d-block">
                    Secondary contact will be merged into master contact.
                </small>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" onclick="mergeContacts()">Confirm Merge</button>
            </div>

        </div>
    </div>
</div>

<script>
function openMerge(secondaryId) {

    $('#secondary_id').val(secondaryId);
    $('#master_id').html('<option value="">Loading...</option>');

    $.get('/contacts', function (contacts) {

        let options = '<option value="">-- Select Master --</option>';

        contacts.forEach(c => {
            if (c.id != secondaryId) {
                options += `<option value="${c.id}">${c.name}</option>`;
            }
        });

        $('#master_id').html(options);
        $('#mergeModal').modal('show');
    });
}

function mergeContacts() {

    let masterId = $('#master_id').val();
    let secondaryId = $('#secondary_id').val();

    if (!masterId) {
        alert('Please select a master contact');
        return;
    }

    if (!confirm('Are you sure you want to merge these contacts?')) return;

    $.post("{{ route('contacts.merge') }}", {
        _token: "{{ csrf_token() }}",
        master_id: masterId,
        secondary_id: secondaryId
    }, function () {

        alert('Contacts merged successfully');
        $('#mergeModal').modal('hide');
        loadContacts();
    });
}

</script>
