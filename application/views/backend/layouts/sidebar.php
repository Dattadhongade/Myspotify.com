<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bootstrap Offcanvas Sidebar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
  .transition-navbar {
    transition: margin-left 0.3s ease;
}

</style>
<body>
 


<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Sidebar Menu</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="nav flex-column">
      <li class="nav-item"><a href="#" class="nav-link">Home</a></li>
      <li class="nav-item"><a href="#" class="nav-link">Profile</a></li>
      <li class="nav-item"><a href="#" class="nav-link">Settings</a></li>
    </ul>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> -->


<div class="sidebar bg-dark " id="sidebar">
    <h4 class="text-white mb-4 p-3 bg-black ">🎵 MySpotify</h4>
    <ul class="nav flex-column p-3">
      <li class="nav-item"><a href="<?= base_url('Frontend/new')?>" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="<?= base_url('BackendController/viewPlaylist')?>" class="nav-link">Playlists</a></li>
        <li class="nav-item"><a href="<?= base_url('BackendController/viewSongs')?>" class="nav-link">Songs</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Users</a></li>
    </ul>
</div>