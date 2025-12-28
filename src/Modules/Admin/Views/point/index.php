<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Manajemen Lokasi Shuttle</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item">Points</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Daftar Official Point</h4>
              <div class="card-header-action">
                <a href="/admin/points/create" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Lokasi</a>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped">
                  <thead>                                 
                    <tr>
                      <th>#</th>
                      <th>Nama Point</th>
                      <th>Wilayah</th>
                      <th>Alamat Lengkap</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>                                 
                    <?php $i = 1; foreach($points as $p): ?>
                    <tr>
                      <td><?= $i++ ?></td>
                      <td class="font-weight-bold"><?= htmlspecialchars($p['name']) ?></td>
                      <td>
                        <div class="text-sm">Prov: <?= $p['province_code'] ?></div>
                        <div class="text-sm">Kota: <?= $p['city_code'] ?></div>
                        <div class="text-sm">Kec: <?= $p['district_code'] ?></div>
                      </td>
                      <td><?= htmlspecialchars($p['full_address']) ?></td>
                      <td>
                        <a href="/admin/points/delete/<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus lokasi ini?')"><i class="fas fa-trash"></i></a>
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
