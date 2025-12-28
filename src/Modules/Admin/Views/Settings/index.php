<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
<section class="section">
    <div class="section-header">
    <h1>General Settings</h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item">Settings</div>
    </div>
    </div>

    <div class="section-body">
    <h2 class="section-title">All Settings</h2>
    <p class="section-lead">
        Adjust basic system configuration.
    </p>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <form id="settingsForm" method="POST" action="/admin/settings/update">
                <div class="card-header">
                    <h4>Site Configuration</h4>
                </div>
                <div class="card-body">
                    <div class="form-group row mb-4">
                        <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Site Title</label>
                        <div class="col-sm-12 col-md-7">
                            <input type="text" class="form-control" name="site_title" value="<?= $settings['site_title'] ?? '' ?>">
                        </div>
                    </div>
                    <!-- Future: Image Upload for Logo -->
                    <div class="form-group row mb-4">
                        <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Site Logo URL</label>
                        <div class="col-sm-12 col-md-7">
                            <input type="text" class="form-control" name="site_logo" value="<?= $settings['site_logo'] ?? '' ?>">
                            <small class="form-text text-muted">Path to logo relative to public, e.g. /assets/img/logo.png</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-whitesmoke text-md-right">
                    <button class="btn btn-primary" id="save-btn">Save Changes</button>
                    <button class="btn btn-secondary" type="button">Reset</button>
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
$('#settingsForm').submit(function(e) {
    e.preventDefault();
    let btn = $('#save-btn');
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
</script>
