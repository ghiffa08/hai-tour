<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
<section class="section">
    <div class="section-header">
    <h1><?= $title ?></h1>
    <div class="section-header-breadcrumb">
        <a href="javascript:void(0)" onclick="createUser()" class="btn btn-primary">Add New</a>
    </div>
    </div>

    <div class="section-body">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="table-users">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th>Avatar</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th style="width: 15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
</section>
</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="userModalLabel">Add New User</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="userForm" action="/admin/users/store" method="POST" enctype="multipart/form-data">
          <div class="modal-body">
              <input type="hidden" name="id">
              
              <div class="row">
                  <div class="col-md-6 form-group">
                      <label>First Name</label>
                      <input type="text" name="first_name" class="form-control" required>
                  </div>
                  <div class="col-md-6 form-group">
                      <label>Last Name</label>
                      <input type="text" name="last_name" class="form-control" required>
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-6 form-group">
                      <label>Username</label>
                      <input type="text" name="username" class="form-control" required>
                  </div>
                  <div class="col-md-6 form-group">
                      <label>Email</label>
                      <input type="email" name="email" class="form-control" required>
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-6 form-group">
                      <label>Role</label>
                      <select name="role_id" class="form-control" required>
                          <?php foreach($roles as $role): ?>
                              <option value="<?= $role['id'] ?>"><?= $role['name'] ?></option>
                          <?php endforeach; ?>
                      </select>
                  </div>
                   <div class="col-md-6 form-group">
                      <label>Status</label>
                      <select name="status" class="form-control">
                          <option value="1">Active</option>
                          <option value="0">Inactive</option>
                      </select>
                  </div>
              </div>
              
              <div class="form-group">
                  <label>Password</label>
                  <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password if editing">
              </div>

              <div class="form-group">
                  <label>Avatar</label>
                  <input type="file" name="avatar" class="form-control">
                  <small class="text-muted">Allowed types: jpg, png, jpeg</small>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>

<script>
$(document).ready(function() {
    initDataTable('#table-users', '/admin/users/data', [
        { 
            data: null, 
            orderable: false, 
            searchable: false,
            render: function (data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            }
        },
        { 
            data: 'avatar',
            render: function(data) {
                return data ? `<img src="${data}" class="rounded-circle" width="35" data-toggle="tooltip" title="Avatar">` : '-';
            }
        },
        { 
            data: 'first_name',
            render: function(data, type, row) {
                return (row.first_name || '') + ' ' + (row.last_name || '');
            }
        },
        { data: 'email' },
        { 
            data: 'role_name', 
            name: 'role_id',
            render: function(data) {
                return `<span class="badge badge-primary">${data}</span>`;
            }
        },
        { 
            data: 'status', 
            render: function(data) {
                return data == 1 ? '<div class="badge badge-success">Active</div>' : '<div class="badge badge-danger">Inactive</div>';
            }
        },
        { data: 'action', orderable: false, searchable: false }
    ]);
    
    // Create Button
    $('.btn-primary').on('click', function(e) {
        // Build a proper Add New button trigger if not using the default one
    });
});

function createUser() {
    $('#userForm').attr('action', '/admin/users/store');
    showCreateModal('#userModal', '#userForm');
}

function editUser(id) {
    // Dynamic update URL: /admin/users/update/{id}
    // But crud.js saveData sends to form action. 
    // We update form action here.
    $('#userForm').attr('action', '/admin/users/update/' + id);
    showEditModal('/admin/users/find/' + id, '#userModal', '#userForm');
}

function deleteUser(id) {
    deleteData('/admin/users/delete/' + id, '#table-users');
}

$('#userForm').submit(function(e) {
    e.preventDefault();
    saveData('#userForm', '#userModal', '#table-users');
});
</script>
