<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Manajemen Kendaraan</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item">Kendaraan</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Daftar Armada</h4>
              <div class="card-header-action">
                <a href="/admin/vehicles/create" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</a>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped">
                  <thead>                                 
                    <tr>
                      <th>#</th>
                      <th>Plat Nomor</th>
                      <th>Tipe</th>
                      <th>Kapasitas</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>                                 
                    <?php $i = 1; foreach($vehicles as $v): ?>
                    <tr>
                      <td><?= $i++ ?></td>
                      <td class="font-weight-bold"><?= htmlspecialchars($v['plate_number']) ?></td>
                      <td><?= htmlspecialchars($v['type']) ?></td>
                      <td><?= $v['capacity'] ?> Seat</td>
                      <td>
                        <?php if($v['status'] == 'active'): ?>
                            <div class="badge badge-success">Active</div>
                        <?php else: ?>
                            <div class="badge badge-danger"><?= $v['status'] ?></div>
                        <?php endif; ?>
                      </td>
                      <td>
                        <a href="/admin/vehicles/edit/<?= $v['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <a href="/admin/vehicles/delete/<?= $v['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kendaraan ini?')"><i class="fas fa-trash"></i></a>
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
