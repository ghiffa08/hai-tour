<?php require __DIR__ . '/Layouts/header.php'; ?>
<?php require __DIR__ . '/Layouts/sidebar.php'; ?>

<div class="main-content">
<section class="section">
    <div class="section-header">
    <h1>Dashboard</h1>
    </div>

    <div class="row">
        <!-- Total Admin Card -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary">
                    <i class="fas fa-user"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Admin</h4>
                    </div>
                    <div class="card-body">
                        <?= $total_users ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Role Card -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-danger">
                    <i class="fas fa-user-tag"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Role</h4>
                    </div>
                    <div class="card-body">
                        <?= $total_roles ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Profile Card (Shortcut) -->
         <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning">
                    <i class="fas fa-id-card"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>My Profile</h4>
                    </div>
                    <div class="card-body">
                         <a href="/admin/profile" class="text-dark small">Edit Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
             <div class="card">
                <div class="card-header">
                    <h4>Welcome to HaiPHP Admin</h4>
                </div>
                <div class="card-body">
                    <p>You are logged in as <strong><?= $user_email ?></strong>.</p>
                    <p>Use the sidebar to manage users, roles, and system settings.</p>
                </div>
             </div>
        </div>
    </div>
</section>
</div>

<?php require __DIR__ . '/Layouts/footer.php'; ?>
