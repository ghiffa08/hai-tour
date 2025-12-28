<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
<section class="section">
    <div class="section-header">
    <h1><?= $title ?></h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/roles">Roles</a></div>
        <div class="breadcrumb-item">Detail</div>
    </div>
    </div>

    <div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4>Role Information</h4>
        </div>
        <div class="card-body">
            <div class="form-group row mb-4">
                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">ID</label>
                <div class="col-sm-12 col-md-7">
                    <input type="text" class="form-control" value="<?= $role['id'] ?>" readonly>
                </div>
            </div>
            <div class="form-group row mb-4">
                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Name</label>
                <div class="col-sm-12 col-md-7">
                    <input type="text" class="form-control" value="<?= $role['name'] ?>" readonly>
                </div>
            </div>
            <div class="form-group row mb-4">
                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Created At</label>
                <div class="col-sm-12 col-md-7">
                    <input type="text" class="form-control" value="<?= $role['created_at'] ?? '-' ?>" readonly>
                </div>
            </div>
            <div class="form-group row mb-4">
                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                <div class="col-sm-12 col-md-7">
                    <a href="/admin/roles" class="btn btn-secondary">Back</a>
                    <a href="/admin/roles/edit/<?= $role['id'] ?>" class="btn btn-warning">Edit</a>
                    <a href="/admin/roles/delete/<?= $role['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this role?')">Delete</a>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>
