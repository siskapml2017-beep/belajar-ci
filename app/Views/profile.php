<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<section class="section profile">
  <div class="row">
    <div class="col-xl-12">

      <div class="card">
        <div class="card-body pt-4">

          <!-- Title -->
          <h5 class="card-title">Profile Information</h5>

          <!-- Profile Info -->
          <div class="row mb-3 align-items-center">
            <div class="col-lg-3 col-md-4 fw-bold text-primary">Username</div>
            <div class="col-lg-9 col-md-8 d-flex align-items-center gap-2">
              <span><?= esc($username) ?></span>

              <?php if (strtolower($role) == 'admin') : ?>
                <span class="badge bg-danger rounded-pill px-3">
                  <?= esc($role) ?>
                </span>
              <?php else : ?>
                <span class="badge bg-primary rounded-pill px-3">
                  <?= esc($role) ?>
                </span>
              <?php endif; ?>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-lg-3 col-md-4 fw-bold text-primary">Email</div>
            <div class="col-lg-9 col-md-8 text-primary">
              <?= esc($email) ?>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-lg-3 col-md-4 fw-bold text-primary">Login Time</div>
            <div class="col-lg-9 col-md-8">
              <?= esc($loginTime) ?>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-lg-3 col-md-4 fw-bold text-primary">Status</div>
            <div class="col-lg-9 col-md-8">

              <?php if ($isLoggedIn) : ?>
                <span class="badge bg-success rounded-pill px-3 py-2">
                  <i class="bi bi-check-circle me-1"></i> Sudah Login
                </span>
              <?php else : ?>
                <span class="badge bg-danger rounded-pill px-3 py-2">
                  <i class="bi bi-x-circle me-1"></i> Tidak Aktif
                </span>
              <?php endif; ?>

            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<?= $this->endSection() ?>