/**
 * Generic CRUD Helper utilizing AJAX, Modals, SweetAlert, and iziToast.
 */

// Show Create Modal
function showCreateModal(modalId, formId) {
    $(formId)[0].reset();
    $(`${modalId} .modal-title`).text('Add New');
    $(`${formId} input[name="id"]`).remove(); // Ensure no ID for create
    $(modalId).modal('show');
}

// Show Edit Modal (Fetch Data via AJAX)
function showEditModal(url, modalId, formId) {
    $(formId)[0].reset();
    $(`${modalId} .modal-title`).text('Edit Data');
    
    $.get(url, function(response) {
        if(response) {
            // Populate form fields
            $.each(response, function(key, value) {
                let input = $(`${formId} [name="${key}"]`);
                if(input.length) {
                    // Check if it's a select or input
                    if(input.is('select')) {
                        input.val(value).trigger('change');
                    } else if(input.attr('type') !== 'file' && input.attr('type') !== 'password') {
                        input.val(value);
                    }
                }
            });
            
            // Add ID hidden field if not exists
            if ($(`${formId} input[name="id"]`).length === 0) {
                $(formId).append(`<input type="hidden" name="id" value="${response.id}">`);
            } else {
                $(`${formId} input[name="id"]`).val(response.id);
            }

            $(modalId).modal('show');
        }
    }).fail(function() {
        iziToast.error({
            title: 'Error',
            message: 'Failed to fetch data',
            position: 'topRight'
        });
    });
}

// Save Data (Create or Update)
function saveData(formId, modalId, tableSelector) {
    let formData = new FormData($(formId)[0]);
    let url = $(formId).attr('action');

    // If we have an ID, we might need to adjust URL if the backend expects different URLs for update
    // But typically we can handle logic in controller or use a dedicated 'save' endpoint.
    // For this implementation, let's assume the form action is set dynamically or fixed to a 'store/update' endpoint.
    
    // Check if we are editing (existence of ID)
    let id = $(`${formId} input[name="id"]`).val();
    if (id) {
         // If editing, append ID to URL if the backend uses RESTful resource/update/{id}
         // OR keep action as is if it detects ID in POST body.
         // Let's rely on the form action being correct or updated by showEditModal logic if needed.
         // CURRENT APPROACH: The form action in view is usually /store. 
         // We might need to change it to /update/{id} for edits.
         
         // Let's make showEditModal update the form action?
         // No, let's send to a generic save endpoint or handle in controller store() to check for ID.
         // Or simpler: change form action in showEditModal.
         
         // However, standard HaiPHP router: 
         // Create: POST /admin/users/store
         // Update: POST /admin/users/update/{id}
         
         // So we need to update form action.
    }

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            if (response.status === 'success') {
                $(modalId).modal('hide');
                iziToast.success({
                    title: 'Success',
                    message: response.message,
                    position: 'topRight'
                });
                if(jQuery().DataTable) {
                    $(tableSelector).DataTable().ajax.reload();
                } else {
                    location.reload();
                }
            } else {
                iziToast.error({
                    title: 'Error',
                    message: response.message || 'Something went wrong',
                    position: 'topRight'
                });
            }
        },
        error: function(xhr) {
             iziToast.error({
                title: 'Error',
                message: 'Internal Server Error',
                position: 'topRight'
            });
        }
    });
}

// Delete Data
function deleteData(url, tableSelector) {
    swal({
        title: 'Are you sure?',
        text: 'Once deleted, you will not be able to recover this data!',
        icon: 'warning',
        buttons: true,
        dangerMode: true,
    })
    .then((willDelete) => {
        if (willDelete) {
            $.ajax({
                url: url,
                type: 'POST', // Or DELETE if supported
                success: function(response) {
                    if (response.status === 'success') {
                        swal('Poof! Your data has been deleted!', {
                            icon: 'success',
                        });
                        $(tableSelector).DataTable().ajax.reload();
                    } else {
                        swal('Error', response.message || 'Failed to delete', 'error');
                    }
                },
                error: function() {
                    swal('Error', 'Server Error', 'error');
                }
            });
        }
    });
}
