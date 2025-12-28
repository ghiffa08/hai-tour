<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Tambah Rute Baru</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/routes">Routes</a></div>
        <div class="breadcrumb-item">Tambah</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12 col-md-8">
          <div class="card">
            <div class="card-header">
              <h4>Form Data Rute</h4>
            </div>
            <div class="card-body">
              <form action="/admin/routes/store" method="POST">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Origin (Titik Asal)</label>
                            <select class="form-control" name="origin" required>
                                <option value="">Pilih Origin Point</option>
                                <?php foreach($points as $p): ?>
                                    <option value="<?= htmlspecialchars($p['name']) ?>"><?= htmlspecialchars($p['name']) ?> (<?= $p['city_code'] ?>)</option>
                                <?php endforeach; ?>
                                <option disabled>--- Manual Input (Jika Point belum ada) ---</option>
                            </select>
                            <small class="form-text text-muted">Pastikan Point sudah terdaftar di menu "Points"</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Destination (Titik Tujuan)</label>
                            <select class="form-control" name="destination" required>
                                <option value="">Pilih Destination Point</option>
                                <?php foreach($points as $p): ?>
                                    <option value="<?= htmlspecialchars($p['name']) ?>"><?= htmlspecialchars($p['name']) ?> (<?= $p['city_code'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Harga Dasar (IDR)</label>
                        <input type="number" class="form-control" name="base_price" required min="1000">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Estimasi Durasi (Menit)</label>
                        <input type="number" class="form-control" name="estimated_duration" required placeholder="Contoh: 180">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Jarak (KM)</label>
                        <input type="number" step="0.1" class="form-control" name="distance_km" required placeholder="Contoh: 140.5">
                        </div>
                    </div>
                </div>

                <div class="form-group text-right">
                  <a href="/admin/routes" class="btn btn-secondary mr-2">Batal</a>
                  <button type="submit" class="btn btn-primary">Simpan Rute</button>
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
