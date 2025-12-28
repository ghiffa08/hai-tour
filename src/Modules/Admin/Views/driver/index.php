<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Manajemen Supir</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item">Drivers</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Daftar Supir</h4>
              <div class="card-header-action">
                <a href="/admin/driverManagement/create" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Supir</a>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped">
                  <thead>                                 
                    <tr>
                      <th>#</th>
                      <th>Nama Lengkap</th>
                      <th>Email Login</th>
                      <th>No. Telepon</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>                                 
                    <?php $i = 1; foreach($drivers as $d): ?>
                    <tr>
                      <td><?= $i++ ?></td>
                      <td class="font-weight-bold"><?= htmlspecialchars($d['name']) ?></td>
                      <td><?= htmlspecialchars($d['email']) ?></td>
                      <td><?= htmlspecialchars($d['phone'] ?? '-') ?></td>
                      <td>
                        <?php if($d['status']): ?>
                            <div class="badge badge-success">Active</div>
                        <?php else: ?>
                            <div class="badge badge-danger">Inactive</div>
                        <?php endif; ?>
                      </td>
                      <td>
                        <a href="/admin/driverManagement/edit/<?= $d['id'] ?>" class="btn btn-warning btn-sm mr-1"><i class="fas fa-edit"></i></a>
                        <a href="/admin/driverManagement/delete/<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus driver ini? Profle akun akan hilang.')"><i class="fas fa-trash"></i></a>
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
