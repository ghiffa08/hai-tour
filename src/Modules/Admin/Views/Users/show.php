<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
<section class="section">
    <div class="section-header">
    <h1><?= $title ?></h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/users">Users</a></div>
        <div class="breadcrumb-item">Detail</div>
    </div>
    </div>

    <div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4>User Information</h4>
        </div>
        <div class="card-body">
            <div class="form-group row mb-4">
                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Username</label>
                <div class="col-sm-12 col-md-7">
                    <input type="text" class="form-control" value="<?= $user['username'] ?>" readonly>
                </div>
            </div>
            <div class="form-group row mb-4">
                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Email</label>
                <div class="col-sm-12 col-md-7">
                    <input type="text" class="form-control" value="<?= $user['email'] ?>" readonly>
                </div>
            </div>
            <div class="form-group row mb-4">
                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Role</label>
                <div class="col-sm-12 col-md-7">
                    <input type="text" class="form-control" value="<?= $user['role_name'] ?>" readonly>
                </div>
            </div>
            <div class="form-group row mb-4">
                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Registered At</label>
                <div class="col-sm-12 col-md-7">
                    <input type="text" class="form-control" value="<?= $user['created_at'] ?? '-' ?>" readonly>
                </div>
            </div>
            <div class="form-group row mb-4">
                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                <div class="col-sm-12 col-md-7">
                    <a href="/admin/users" class="btn btn-secondary">Back</a>
                    <a href="/admin/users/edit/<?= $user['id'] ?>" class="btn btn-warning">Edit</a>
                    <?php if($user['id'] != ($_SESSION['user_id'] ?? 0)): ?>
                        <a href="/admin/users/delete/<?= $user['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>
