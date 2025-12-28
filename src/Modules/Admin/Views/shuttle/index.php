<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Manajemen Jadwal Shuttle</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item">Shuttle</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Daftar Jadwal (7 Hari Kedepan)</h4>
              <div class="card-header-action">
                <a href="/admin/shuttle/create" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Jadwal</a>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                  <thead>                                 
                    <tr>
                      <th class="text-center">#</th>
                      <th>Waktu Keberangkatan</th>
                      <th>Rute</th>
                      <th>Kendaraan</th>
                      <th>Kursi</th>
                      <th>Harga</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>                                 
                    <?php $i = 1; foreach($schedules as $s): ?>
                    <tr>
                      <td><?= $i++ ?></td>
                      <td>
                        <div class="font-weight-bold text-primary"><?= date('d M Y', strtotime($s['departure_time'])) ?></div>
                        <div class="small"><?= date('H:i', strtotime($s['departure_time'])) ?> WIB</div>
                      </td>
                      <td>
                        <div class="badge badge-light"><?= $s['origin'] ?> <i class="fas fa-arrow-right mx-1"></i> <?= $s['destination'] ?></div>
                      </td>
                      <td>
                        <div><?= $s['vehicle_type'] ?></div>
                        <div class="text-muted small"><?= $s['plate_number'] ?></div>
                      </td>
                      <td>
                        <div class="progress" data-height="4" data-toggle="tooltip" title="<?= $s['booked_seats'] ?> dari <?= $s['capacity'] ?> Terisi">
                          <?php $percent = ($s['booked_seats'] / $s['capacity']) * 100; ?>
                          <div class="progress-bar bg-success" data-width="<?= $percent ?>%"></div>
                        </div>
                        <div class="text-xs mt-1 text-center font-weight-bold"><?= $s['booked_seats'] ?> / <?= $s['capacity'] ?></div>
                      </td>
                      <td>IDR <?= number_format($s['price'], 0, ',', '.') ?></td>
                      <td>
                        <div class="badge badge-info"><?= $s['status'] ?></div>
                      </td>
                      <td>
                        <a href="/admin/shuttle/manifest/<?= $s['id'] ?>" class="btn btn-dark btn-sm"><i class="fas fa-list-alt"></i> Manifest</a>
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
