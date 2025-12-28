<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Detail Transaksi</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/booking">Transaksi</a></div>
        <div class="breadcrumb-item">Detail</div>
      </div>
    </div>

    <div class="section-body">
      <div class="invoice">
        <div class="invoice-print">
          <div class="row">
            <div class="col-lg-12">
              <div class="invoice-title">
                <h2>Invoice</h2>
                <div class="invoice-number">Order #<?= $booking['booking_code'] ?></div>
              </div>
              <hr>
              <div class="row">
                <div class="col-md-6">
                  <address>
                    <strong>Ditagihkan Kepada:</strong><br>
                    <?= $booking['customer_name'] ?><br>
                    <?= $booking['customer_email'] ?><br>
                    <?= $booking['customer_phone'] ?>
                  </address>
                </div>
                <div class="col-md-6 text-md-right">
                  <address>
                    <strong>Status Pembayaran:</strong><br>
                    <?php if($booking['payment_status'] == 'paid'): ?>
                        <h4 class="text-success">PAID</h4>
                    <?php else: ?>
                         <h4 class="text-warning">UNPAID</h4>
                    <?php endif; ?>
                  </address>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                   <address>
                    <strong>Detail Perjalanan:</strong><br>
                    Rute: <?= $booking['schedule']['origin'] ?> &rarr; <?= $booking['schedule']['destination'] ?><br>
                    Berangkat: <?= date('d F Y, H:i', strtotime($booking['schedule']['departure_time'])) ?><br>
                    Kursi: <?= implode(', ', $booking['seats']) ?>
                  </address>
                </div>
              </div>
            </div>
          </div>

          <div class="row mt-4">
            <div class="col-md-12">
              <div class="table-responsive">
                <table class="table table-striped table-hover table-md">
                  <tr>
                    <th data-width="40">#</th>
                    <th>Item</th>
                    <th class="text-center">Kuantitas</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Total</th>
                  </tr>
                  <tr>
                    <td>1</td>
                    <td>Tiket Shuttle (<?= count($booking['seats']) ?> Kursi)</td>
                    <td class="text-center">1</td>
                    <td class="text-right">IDR <?= number_format($booking['total_price'], 0, ',', '.') ?></td>
                    <td class="text-right">IDR <?= number_format($booking['total_price'], 0, ',', '.') ?></td>
                  </tr>
                </table>
              </div>
              <div class="row mt-4">
                <div class="col-lg-8">
                  <p class="section-lead">Invoice ini resmi diterbitkan oleh sistem HAITOUR.</p>
                </div>
                <div class="col-lg-4 text-right">
                  <hr class="mt-2 mb-2">
                  <div class="invoice-detail-item">
                    <div class="invoice-detail-name">Total</div>
                    <div class="invoice-detail-value invoice-detail-value-lg">IDR <?= number_format($booking['total_price'], 0, ',', '.') ?></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <hr>
        <div class="text-md-right">
            <?php if ($booking['status'] == 'pending'): ?>
                <a href="/admin/booking/cancel/<?= $booking['id'] ?>" class="btn btn-danger btn-icon icon-left" onclick="return confirm('Batalkan pesanan ini?')"><i class="fas fa-times"></i> Cancel</a>
                <a href="/admin/booking/verify/<?= $booking['id'] ?>" class="btn btn-primary btn-icon icon-left" onclick="return confirm('Konfirmasi pembayaran?')"><i class="fas fa-check"></i> Konfirmasi Bayar</a>
            <?php else: ?>
                 <button class="btn btn-secondary" disabled>Status: <?= $booking['status'] ?></button>
            <?php endif; ?>
            <button class="btn btn-warning btn-icon icon-left ml-2" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>
