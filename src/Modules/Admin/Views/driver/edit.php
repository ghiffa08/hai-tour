<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Edit Supir</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/driverManagement">Drivers</a></div>
        <div class="breadcrumb-item">Edit</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12 col-md-8">
          <div class="card">
            <div class="card-header">
              <h4>Edit Data Supir</h4>
            </div>
            <div class="card-body">
              <form action="/admin/driverManagement/update/<?= $driver['id'] ?>" method="POST">
                
                <div class="form-group">
                  <label>Nama Lengkap</label>
                  <input type="text" class="form-control" name="name" required value="<?= htmlspecialchars($driver['name']) ?>">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email (Untuk Login)</label>
                            <input type="email" class="form-control" name="email" required value="<?= htmlspecialchars($driver['email']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>No. Phone / WA</label>
                            <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($driver['phone'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Status Akun</label>
                    <select class="form-control" name="status">
                        <option value="1" <?= $driver['status'] == 1 ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= $driver['status'] == 0 ? 'selected' : '' ?>>Inactive (Banned)</option>
                    </select>
                </div>

                <div class="form-group">
                  <label>Password Baru (Opsional)</label>
                  <input type="password" class="form-control" name="password">
                  <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                </div>

                <div class="form-group text-right">
                  <a href="/admin/driverManagement" class="btn btn-secondary mr-2">Batal</a>
                  <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>

              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>
