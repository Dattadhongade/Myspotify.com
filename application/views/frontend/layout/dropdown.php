         <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>              
                    
                    <?php if ($this->session->userdata('logged_in')): ?>
                        <div class="SupLogin">
                            <button class="btn-signup" style="margin-right: 10px;" onclick="window.location.href='<?= base_url('BackendController/register_view'); ?>'">Sign Up</button>

                            <button class="btn-login" 
                                style="background-color: white; width: 100px; border: none; padding: 10px; border-radius: 30px;font-weight: bold; font-size: 15px; margin-right: 10px; " onclick="window.location.href='<?= base_url('BackendController/login_view'); ?>'">
                                <span style=" color:black;">
                                    Log in
                                </span>
                            </button>
                        </div>
                    <?php else: ?>
                        <?php if ($this->session->userdata('role') == 'admin'): ?>
                            <div class="dropdown">
                                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                                        Welcome : <?= $this->session->userdata('first_name'); ?>
                                </button>
                                <!-- <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dropdownMenuButton2">
                                    <li><a class="dropdown-item active" href="<?php echo base_url(); ?>Frontend/viewSongs">Dashboard</a></li>
                                    <li>
                                        <a href="<?= base_url('BackendController/viewPlaylist'); ?>">Add Playlist</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo base_url(); ?>BackendController/viewSongs">Add songs</a>
                                    </li>
                                    <li>s
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="#">Logout</a></li>
                                </ul> -->
                            </div>
                    
                        <?php else: ?>                               
                            <div class="dropdown">
                                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                        Welcome : <?= $this->session->userdata('first_name'); ?>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <li><a class="dropdown-item" href="#">Add Playlist</a></li>
                                            
                                    <li><a class="dropdown-item" href="#">Logout</a></li>
                                 </ul>
                            </div>        
                        <?php endif; ?>
                    <?php endif; ?>