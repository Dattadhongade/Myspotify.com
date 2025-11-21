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
    <script>const baseURL = '<?= base_url(); ?>';</script>
    <script src="<?= base_url('assets/js/script.js?v=2'); ?>" defer></script>
</head>

<body>

    <div class="section">
        <div class="left-section">
            <div class="left-header">
                <header class="your-library flex">

                    <!-- Back button (hidden on desktop) -->


                    <h4>Your Library</h4>

                    <!-- Plus button (visible on mobile) -->
                    <button id="plus-btn" class="invert mobile-btn">
                        <img src="<?= base_url(); ?>assets/icons/plus.svg" alt="Add">
                    </button>
                    <button id="backMobile" class="invert mobile-btn" style="display:none;">←</button>

                </header>
            </div>



            <div class="play-section scroll-container" id="songList">
                <p style="text-align:center;color:#b3b3b3;">Select a playlist to view songs...</p>
            </div>

            <div class="left-footer">
                <footer class="f3">
                    <div class="sec-footer">
                        <div class="f-data">
                            <span>Legal</span>
                            <span>Safety & Privacy Center</span>
                            <span>Privacy Policy</span>
                            <span>Cookies</span>
                            <span>About Ads</span>
                            <span>Accessibility</span>
                        </div>

                        <div class="cookies"><span>Cookies</span></div>

                        <div class="eng-btn">
                            <button>
                                <span>
                                    <img class="invert" src="<?php echo base_url();?>assets/icons/globle.svg" alt="global">
                                </span>
                                English
                            </button>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <!-- ============ RIGHT SECTION (USER PLAYLISTS) ================== -->
        <div class="right-section">
            <div class="spotifyPlaylists">
                <h1>Spotify Playlists</h1>

                <!-- DYNAMIC USER PLAYLISTS -->
                <div class="cardContainer">
                    <?php if (!empty($playlists)): ?>
                        <?php foreach ($playlists as $value): ?>
                            <div class="card" data-playlist-id="<?= $value->playlist_id ?>">
                                <img src="<?= base_url($value->img); ?>" alt="">
                                <span><?= htmlspecialchars($value->title); ?></span>
                                <p><?= htmlspecialchars($value->name); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color:#b3b3b3;margin-left:10px;">No playlists found.</p>
                    <?php endif; ?>
                </div>

            </div>

            <!-- ========== PLAYER BAR ========== -->
            <div class="playbar">
                <div class="seekbar">
                    <div class="circle"></div>
                </div>
                <div class="abovebar">
                    <div class="songinfo"></div>

                    <div class="songbuttons">
                        <img width="35" id="previous" src="<?php echo base_url();?>assets/icons/prevsong.svg" alt="previous">
                        <img width="35" id="play" src="<?php echo base_url();?>assets/icons/play.svg" alt="play">
                        <img width="35" id="next" src="<?php echo base_url();?>assets/icons/nextsong.svg" alt="next">
                    </div>

                    <div class="timevol">
                        <div class="songtime"></div>
                        <div class="volume">
                            <img width="25" src="<?php echo base_url();?>assets/icons/volume.svg" alt="">
                            <div class="range"><input type="range"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
<script>
    const likedPlaylistId = <?= $liked_playlist_id ?>;
</script>


</html>
