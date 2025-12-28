<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Riwayat Transaksi</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item">Transaksi</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Semua Booking</h4>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                  <thead>                                 
                    <tr>
                      <th>Create Date</th>
                      <th>Kode</th>
                      <th>Pelanggan</th>
                      <th>Rute</th>
                      <th>Total</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>                                 
                    <?php foreach($bookings as $b): ?>
                    <tr>
                      <td><?= date('d/m/Y H:i', strtotime($b['created_at'])) ?></td>
                      <td class="font-weight-bold text-primary"><?= $b['booking_code'] ?></td>
                      <td>
                        <?= $b['customer_name'] ?><br>
                        <span class="text-xs text-muted"><?= $b['customer_phone'] ?></span>
                      </td>
                      <td><?= $b['origin'] ?> &rarr; <?= $b['destination'] ?></td>
                      <td>IDR <?= number_format($b['total_price'], 0, ',', '.') ?></td>
                      <td>
                        <?php if($b['status'] == 'confirmed'): ?>
                            <div class="badge badge-success">Confirmed</div>
                        <?php elseif($b['status'] == 'pending'): ?>
                            <div class="badge badge-warning">Pending</div>
                        <?php else: ?>
                            <div class="badge badge-danger"><?= $b['status'] ?></div>
                        <?php endif; ?>
                      </td>
                      <td>
                        <a href="/admin/booking/show/<?= $b['id'] ?>" class="btn btn-primary btn-sm">Detail</a>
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
