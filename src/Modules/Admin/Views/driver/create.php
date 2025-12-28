<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Tambah Supir Baru</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/driverManagement">Drivers</a></div>
        <div class="breadcrumb-item">Tambah</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12 col-md-8">
          <div class="card">
            <div class="card-header">
              <h4>Form Akun Supir</h4>
            </div>
            <div class="card-body">
              <form action="/admin/driverManagement/store" method="POST">
                
                <div class="form-group">
                  <label>Nama Lengkap</label>
                  <input type="text" class="form-control" name="name" required placeholder="Budi Santoso">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email (Untuk Login)</label>
                            <input type="email" class="form-control" name="email" required placeholder="driver@example.com">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>No. Phone / WA</label>
                            <input type="text" class="form-control" name="phone" placeholder="0812...">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                  <label>Password</label>
                  <input type="password" class="form-control" name="password" required>
                  <small class="form-text text-muted">Password minimal 6 karakter.</small>
                </div>

                <div class="form-group text-right">
                  <a href="/admin/driverManagement" class="btn btn-secondary mr-2">Batal</a>
                  <button type="submit" class="btn btn-primary">Simpan Supir</button>
                </div>

              </form>
            </div>
          </div>
        </div>
        
        <div class="col-md-4">
             <div class="card card-info">
                <div class="card-header">
                    <h4><i class="fas fa-key"></i> Hak Akses</h4>
                </div>
                <div class="card-body">
                    <p>Akun yang dibuat di sini akan memiliki role <b>Driver</b>.</p>
                    <p>Mereka dapat login ke panel driver untuk melihat jadwal dan manifest penumpang.</p>
                </div>
            </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>
