<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Tambah Jadwal Baru</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/shuttle">Shuttle</a></div>
        <div class="breadcrumb-item">Create</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12 col-md-8 col-lg-8">
          <div class="card">
            <div class="card-header">
              <h4>Form Jadwal Perjalanan</h4>
            </div>
            <div class="card-body">
              <form action="/admin/shuttle/store" method="POST">
                
                <div class="form-group">
                  <label>Pilih Rute</label>
                  <select class="form-control select2" name="route_id">
                    <?php foreach($routes as $r): ?>
                        <option value="<?= $r['id'] ?>"><?= $r['origin'] ?> &rarr; <?= $r['destination'] ?> (Base: IDR <?= number_format($r['base_price']) ?>)</option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Tanggal Keberangkatan</label>
                      <input type="date" class="form-control" name="date" required min="<?= date('Y-m-d') ?>">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Jam Keberangkatan</label>
                      <input type="time" class="form-control" name="time" required>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label>Armada / Kendaraan</label>
                  <select class="form-control" name="vehicle_id">
                    <?php foreach($vehicles as $v): ?>
                        <option value="<?= $v['id'] ?>"><?= $v['plate_number'] ?> - <?= $v['type'] ?> (<?= $v['capacity'] ?> Seats)</option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="form-group">
                  <label>Harga Tiket (IDR)</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">Rp</div>
                    </div>
                    <input type="number" class="form-control" name="price" value="120000" required>
                  </div>
                </div>

                <div class="form-group text-right">
                  <a href="/admin/shuttle" class="btn btn-secondary mr-2">Batal</a>
                  <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                </div>

              </form>
            </div>
          </div>
        </div>
        
        <div class="col-12 col-md-4">
             <div class="card card-hero">
                <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-bus"></i>
                </div>
                <h4>Info Armada</h4>
                <div class="card-description">Pastikan memilih armada yang statusnya Active dan siap jalan.</div>
                </div>
            </div>
        </div>

      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>
