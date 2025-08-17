<nav class="navbar navbar-expand-lg bg-success navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand fs-3 fw-bold" href="#">Administrator</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link <?=$p1?>" href="index.php?page=dashboard">
          Home
        </a>
        <a class="nav-link <?=$p2?>" href="index.php?page=maintenance_list">
          List Maintenance
        </a>
        <a class="nav-link <?=$p3?>" href="index.php?page=data_pelanggan">Data Pelanggan</a>
        <a class="nav-link <?=$p4?>" href="index.php?page=data_teknisi">Data Teknisi</a>
      </div>
    </div>
  </div>
</nav>