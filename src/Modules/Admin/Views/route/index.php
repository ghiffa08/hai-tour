<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Manajemen Rute Perjalanan</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item">Routes</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Daftar Rute (Trayek)</h4>
              <div class="card-header-action">
                <a href="/admin/routes/create" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Rute Baru</a>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped">
                  <thead>                                 
                    <tr>
                      <th>#</th>
                      <th>Origin (Asal)</th>
                      <th>Destination (Tujuan)</th>
                      <th>Durasi (Menit)</th>
                      <th>Jarak (KM)</th>
                      <th>Harga Dasar</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>                                 
                    <?php $i = 1; foreach($routes as $r): ?>
                    <tr>
                      <td><?= $i++ ?></td>
                      <td class="font-weight-bold text-primary"><?= htmlspecialchars($r['origin']) ?></td>
                      <td class="font-weight-bold text-success"><?= htmlspecialchars($r['destination']) ?></td>
                      <td><?= htmlspecialchars($r['estimated_duration']) ?> min</td>
                      <td><?= htmlspecialchars($r['distance_km']) ?> km</td>
                      <td>Rp <?= number_format($r['base_price'], 0, ',', '.') ?></td>
                      <td>
                        <a href="/admin/routes/delete/<?= $r['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus rute ini?')"><i class="fas fa-trash"></i></a>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>
