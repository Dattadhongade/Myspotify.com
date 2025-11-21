
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css?v=2'); ?>">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/utility.css">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/responsive.css">
    
    <title>MySpotify</title>

    <link rel="icon" type="image/png" href="<?php echo base_url();?>assets/icons/favicon32.b64ecc03.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    
</head>
<header class="main-header nav flex">
        <div class=" f1 flex"></div>
        <!-- logo and home icons  -->
        <img class="invert logo" src="<?php echo base_url();?>assets/icons/logo.svg" alt="logo">
        <div class="mobile-search-icon" style="display:none;">
            <img class="invert" src="<?php echo base_url();?>assets/icons/search.svg">
        </div>

        <div class="f2 flex">
            <img class="invert home" src="<?php echo base_url();?>assets/icons/home.svg" alt="Home">

            <!-- Search bar section -->
            <div class="search_bar flex ">
                <img class="search_icon invert" src="<?php echo base_url();?>assets/icons/search.svg" alt="search">
                <input aria-label="What do you want to play?" data-top-bar-search="true" type="search"
                    spellcheck="false" name="search" id="search" placeholder="What do you want to play? " tabindex="0">

                <div class="search_input_icons flex">
                    <div>
                        <button class="btn">
                            <span>
                                <img class="invert close" src="<?php echo base_url();?>assets/icons/close.svg" alt="">
                            </span>
                        </button>
                    </div>
                    <div>
                        <button id="browse">
                            <span>
                                <img class="invert " src="<?php echo base_url();?>assets/icons/s2icon.svg" alt="">
                            </span>
                        </button>
                    </div>
                </div>
            </div> <!-- search bar finnished here  -->
        </div>
        </div>

        <div>
            <!-- Promotion and support section   -->
            <div class="flex">
                <div class="promo_buttons">
                    <button class="btn hideonmobile"><a href="<?= base_url('BackendController/viewPlaylist'); ?>">Create Playlist</a></button>
                    <button class="btn hideonmobile"><a href="<?= base_url('BackendController/viewSongs'); ?>">Add Songs to Playlist</a></button>

                </div><!-- Promotion and support section finish here    -->

                <!-- loginn signup and install buttons  -->
                <div class="salogin flex">
                    <?php if (!$this->session->userdata('logged_in')): ?>
                        <!-- User NOT logged in: Show Sign Up and Login -->
                        <div class="SupLogin">
                            <button class="btn-signup" style="margin-right: 10px;" onclick="window.location.href='<?= base_url('BackendController/register_view'); ?>'">Sign Up</button>

                            <button class="btn-login" 
                                style="background-color: white; width: 100px; border: none; padding: 10px; border-radius: 30px;font-weight: bold; font-size: 15px; margin-right: 10px;" 
                                onclick="window.location.href='<?= base_url('BackendController/login_view'); ?>'">
                                <span style=" color:black;">Log in</span>
                            </button>
                        </div>
                    <?php else: ?>
                        <?php if ($this->session->userdata('role') == 'admin'): ?>
                            <!-- Admin Menu -->
                            <div class="dropdown hideonmobile"> 
                                <button class="no-hover hideonmobile" type="button" id="dropdownMenuButton1">
                                    Welcome : <?= $this->session->userdata('first_name'); ?>
                                    <!-- <i class="bi bi-chevron-down"></i> -->
                                </button>
                                <!-- <ul class="dropdown-menu1 " id="menu">
                                    <li><a class="dropdown-item active" href="#">Dashboard</a></li>
                                    <li><a class="dropdown-item" href="#">Add Playlist</a></li>
                                    <li><a class="dropdown-item" href="#">Add songs</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?= base_url('BackendController/logout')?>">Logout</a></li>
                                </ul> -->
                            </div>
                        <?php else: ?>
                            <!-- Normal User Menu -->
                            <div class="dropdown">
                                <button class="no-hover" type="button" id="dropdownMenuButton1">
                                    Welcome : <?= $this->session->userdata('first_name'); ?>
                                    <!-- <i class="bi bi-chevron-down"></i> -->
                                </button>
                                <!-- <ul class="dropdown-menu" id="menu">
                                    <li><a class="dropdown-item" href="#">Add Playlist</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('BackendController/logout')?>">Logout</a></li>
                                </ul> -->
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <div class="install_app flex">
                        <button class="btn-login" 
                                style="background-color: white; width: 100px; border: none; padding: 10px; border-radius: 30px;font-weight: bold; font-size: 15px; margin-right: 10px; " 
                                onclick="window.location.href='<?= base_url('BackendController/login_view'); ?>'">
                                <span style=" color:black;">Log Out</span>
                            </button>
                    </div>
                    

                </div>
            </div>
        </div>

    </header> <!-- nav bar finished here-->

  <script>document.addEventListener('DOMContentLoaded', () => {
    const dropdownBtn = document.getElementById('dropdownMenuButton1');
    const dropdownMenu = document.getElementById('menu');

    if (dropdownBtn && dropdownMenu) {
        dropdownBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdownMenu.style.display =
                dropdownMenu.style.display === 'block' ? 'none' : 'block';
        });

        document.addEventListener('click', (e) => {
            if (!dropdownMenu.contains(e.target) && e.target !== dropdownBtn) {
                dropdownMenu.style.display = 'none';
            }
        });
    }
});
</script>

<script src="<?php echo base_url();?>assets/js/script.js?v=2"></script>