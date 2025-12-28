<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
<section class="section">
    <div class="section-header">
        <h1>Profile</h1>
        <div class="section-header-breadcrumb">
          <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
          <div class="breadcrumb-item">Profile</div>
        </div>
    </div>

    <div class="section-body">
    <h2 class="section-title">Hi, <?= $user['username'] ?>!</h2>
    <p class="section-lead">
        Change information about yourself on this page.
    </p>

    <div class="row mt-sm-4">
        <div class="col-12 col-md-12 col-lg-5">
        <div class="card profile-widget">
            <div class="profile-widget-header">
            <img alt="image" src="/stisla/assets/img/avatar/avatar-1.png" class="rounded-circle profile-widget-picture">
            <div class="profile-widget-items">
                <div class="profile-widget-item">
                <div class="profile-widget-item-label">Posts</div>
                <div class="profile-widget-item-value">187</div>
                </div>
                <div class="profile-widget-item">
                <div class="profile-widget-item-label">Followers</div>
                <div class="profile-widget-item-value">6,8K</div>
                </div>
            </div>
            </div>
            <div class="profile-widget-description">
            <div class="profile-widget-name"><?= $user['username'] ?> <div class="text-muted d-inline font-weight-normal"><div class="slash"></div> Web Developer</div></div>
            <?= $user['username'] ?> is a superhero name in <b>HaiPHP Framework</b>.
            </div>
        </div>
        </div>
        <div class="col-12 col-md-12 col-lg-7">
            <!-- Edit Profile Information -->
            <div class="card">
                <form id="profileInfoForm" method="POST" action="/admin/profile/update-info" class="needs-validation" novalidate="">
                <div class="card-header">
                    <h4>Edit Profile</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-6 col-12">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" value="<?= $user['username'] ?>" required="">
                            <div class="invalid-feedback">
                                Please fill in the username
                            </div>
                        </div>
                        <div class="form-group col-md-6 col-12">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" value="<?= $user['email'] ?>" required="">
                            <div class="invalid-feedback">
                                Please fill in the email
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button class="btn btn-primary">Save Info</button>
                </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="card">
                <form id="profilePasswordForm" method="POST" action="/admin/profile/update-password" class="needs-validation" novalidate="">
                <div class="card-header">
                    <h4>Change Password</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-12">
                             <label>Current Password</label>
                             <input type="password" class="form-control" name="current_password" required>
                        </div>
                        <div class="form-group col-md-6 col-12">
                             <label>New Password</label>
                             <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="form-group col-md-6 col-12">
                             <label>Confirm Password</label>
                             <input type="password" class="form-control" name="password_confirmation" required>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button class="btn btn-danger">Change Password</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>
</section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>

<script>
$('#profileInfoForm').submit(function(e) {
    e.preventDefault();
    let btn = $(this).find('button');
    let originalText = btn.text();
    btn.addClass('btn-progress').text('Saving...');
    
    $.ajax({
        url: $(this).attr('action'),
        type: 'POST',
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function(response) {
            btn.removeClass('btn-progress').text(originalText);
            if (response.status === 'success') {
                iziToast.success({ title: 'Success', message: response.message, position: 'topRight' });
            } else {
                iziToast.error({ title: 'Error', message: response.message, position: 'topRight' });
            }
        },
        error: function() {
            btn.removeClass('btn-progress').text(originalText);
            iziToast.error({ title: 'Error', message: 'Server Error', position: 'topRight' });
        }
    });
});

$('#profilePasswordForm').submit(function(e) {
    e.preventDefault();
    let btn = $(this).find('button');
    let originalText = btn.text();
    btn.addClass('btn-progress').text('Changing...');
    
    $.ajax({
        url: $(this).attr('action'),
        type: 'POST',
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function(response) {
            btn.removeClass('btn-progress').text(originalText);
            if (response.status === 'success') {
                iziToast.success({ title: 'Success', message: response.message, position: 'topRight' });
                $('#profilePasswordForm')[0].reset();
            } else {
                iziToast.error({ title: 'Error', message: response.message, position: 'topRight' });
            }
        },
        error: function() {
            btn.removeClass('btn-progress').text(originalText);
            iziToast.error({ title: 'Error', message: 'Server Error', position: 'topRight' });
        }
    });
});
</script>
