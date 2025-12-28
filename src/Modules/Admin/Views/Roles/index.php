<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
<section class="section">
    <div class="section-header">
    <h1><?= $title ?></h1>
    <div class="section-header-breadcrumb">
        <a href="javascript:void(0)" onclick="createRole()" class="btn btn-primary">Add New</a>
    </div>
    </div>

    <div class="section-body">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="table-roles">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th>Name</th>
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

<!-- Role Modal -->
<div class="modal fade" id="roleModal" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="roleModalLabel">Add New Role</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="roleForm" action="/admin/roles/store" method="POST">
          <div class="modal-body">
              <input type="hidden" name="id">
              <div class="form-group">
                  <label>Name</label>
                  <input type="text" name="name" class="form-control" required>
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
    initDataTable('#table-roles', '/admin/roles/data', [
        { 
            data: null, 
            orderable: false, 
            searchable: false,
            render: function (data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            }
        },
        { data: 'name' },
        { data: 'action', orderable: false, searchable: false }
    ]);
});

function createRole() {
    $('#roleForm').attr('action', '/admin/roles/store');
    showCreateModal('#roleModal', '#roleForm');
}

function editRole(id) {
    $('#roleForm').attr('action', '/admin/roles/update/' + id);
    showEditModal('/admin/roles/find/' + id, '#roleModal', '#roleForm');
}

function deleteRole(id) {
    deleteData('/admin/roles/delete/' + id, '#table-roles');
}

$('#roleForm').submit(function(e) {
    e.preventDefault();
    saveData('#roleForm', '#roleModal', '#table-roles');
});
</script>
