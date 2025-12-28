<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Manifest Penumpang</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/shuttle">Shuttle</a></div>
        <div class="breadcrumb-item">Manifest</div>
      </div>
    </div>

    <div class="section-body">
      <div class="invoice">
        <div class="invoice-print">
          <div class="row">
            <div class="col-lg-12">
              <div class="invoice-title">
                <h2><?= $schedule['origin'] ?> &rarr; <?= $schedule['destination'] ?></h2>
                <div class="invoice-number">Order #<?= $schedule['id'] ?></div>
              </div>
              <hr>
              <div class="row">
                <div class="col-md-6">
                  <address>
                    <strong>Detail Perjalanan:</strong><br>
                    Tanggal: <?= date('d F Y', strtotime($schedule['departure_time'])) ?><br>
                    Jam: <?= date('H:i', strtotime($schedule['departure_time'])) ?> WIB<br>
                    Kendaraan: <?= $schedule['vehicle_type'] ?> (<?= $schedule['plate_number'] ?>)<br>
                    Driver: Siap
                  </address>
                </div>
                <div class="col-md-6 text-md-right">
                  <address>
                    <strong>Operator:</strong><br>
                    HAITOUR Shuttle Corp.<br>
                    Jl. Soekarno Hatta No 123<br>
                    Bandung, Indonesia
                  </address>
                </div>
              </div>
            </div>
          </div>

          <div class="row mt-4">
            <div class="col-md-12">
              <div class="section-title">Daftar Penumpang</div>
              <div class="table-responsive">
                <table class="table table-striped table-hover table-md">
                  <tr>
                    <th data-width="40">Kursi</th>
                    <th>Nama Penumpang</th>
                    <th>Kontak</th>
                    <th class="text-center">Kode Booking</th>
                    <th class="text-center">Status Pembayaran</th>
                    <th class="text-right">Harga</th>
                  </tr>
                  <?php if(empty($passengers)): ?>
                    <tr><td colspan="6" class="text-center">Belum ada penumpang.</td></tr>
                  <?php else: ?>
                    <?php foreach($passengers as $p): ?>
                    <tr>
                      <td><div class="badge badge-primary"><?= $p['seat_number'] ?></div></td>
                      <td><?= $p['customer_name'] ?></td>
                      <td>
                          <div><?= $p['customer_phone'] ?></div>
                          <div class="text-small text-muted"><?= $p['customer_email'] ?></div>
                      </td>
                      <td class="text-center font-weight-bold"><?= $p['booking_code'] ?></td>
                      <td class="text-center">
                          <?php if($p['payment_status'] == 'paid'): ?>
                            <div class="badge badge-success">Lunas</div>
                          <?php else: ?>
                            <div class="badge badge-warning">Pending</div>
                          <?php endif; ?>
                      </td>
                      <td class="text-right">IDR <?= number_format($p['seat_price'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </table>
              </div>
              <div class="row mt-4">
                <div class="col-lg-8">
                  <div class="section-title">Catatan</div>
                  <p class="section-lead">Pastikan memeriksa identitas penumpang sebelum keberangkatan.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <hr>
        <div class="text-md-right">
          <button class="btn btn-warning btn-icon icon-left" onclick="window.print()"><i class="fas fa-print"></i> Print Manifest</button>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>
