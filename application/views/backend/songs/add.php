<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <?= $error; ?>
<?php endif; ?>

<style>
    .page_title{
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 40px;
        margin: 75px 75px 0px 75px;
        color:#172b52;
    }
    .form-control, .form-select{
        border:1px solid black;
    }
    .page_title a{
        font-size: 25px;
        color: rgb(23 43 82);
    }
    .img{ margin:0; }
    label{ color:#172b52; }
    .collap {
        margin-left: 250px;
        transition: all 0.3s;
        position: relative;
    }
    .collap.expanded {
        margin-left: 0;
    }
</style>

<div class="content-wrapper mt-3 collap content1" id="collap">

    <div class="container-full">

        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto page_title">
                    <h4 class="page-title">Add songs to Playlist</h4>
                    <a href=""><i class="bi bi-house-door"></i></a>
                </div>
            </div>
        </div>

        <section class="content2">

            <form class="row g-3"
                  style="margin: 50px 75px 0px 75px;"
                  autocomplete="off"
                  action="<?php echo base_url(); ?>BackendController/addSongs"
                  method="post"
                  enctype="multipart/form-data">

                <!-- SELECT PLAYLIST -->
                <div class="col-md-6">
                    <label class="form-label"><h4>Select Playlist</h4></label>

                    <select name="playlist_id" class="form-select" required="">
                        <?php if (!empty($playlists)): ?>
                            <?php foreach ($playlists as $pl): ?>
                                <option value="<?= $pl['playlist_id'] ?>">
                                    <?= htmlspecialchars($pl['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="">No playlists available</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="title" class="form-label"><h4>Title</h4></label>
                    <input type="text" name="title" id="title" class="form-control"
                           placeholder="Enter Title" />
                    <span class="text-danger"><?php echo form_error('title') ?></span>
                </div>

                <div class="col-md-6">
                    <label for="name" class="form-label"><h4>Artist</h4></label>
                    <input type="text" name="name" id="name" class="form-control"
                           placeholder="Enter Artist Name" />
                    <span class="text-danger"><?php echo form_error('name') ?></span>
                </div>

                <div class="col-md-6">
                    <label class="form-label"><h4>Movie Name</h4></label>
                    <input type="text" name="moviename" id="moviename" class="form-control"
                           placeholder="Enter Movie Name" required />
                    <span class="text-danger"><?php echo form_error('moviename') ?></span>
                </div>

                <div class="col-md-6">
                    <label class="form-label"><h4>Audio File (mp3/wav/ogg)</h4></label>
                    <input type="file" class="form-control" name="audio"
                           accept=".mp3,.wav,.ogg" required>
                    <span class="text-danger"><?php echo form_error('audio') ?></span>
                </div>

                <div class="col-md-6">
                    <label for="description" class="form-label"><h4>Description</h4></label>
                    <textarea name="description" id="description" class="form-control"
                              placeholder="Enter Description" required><?php echo set_value('description'); ?></textarea>
                    <span class="text-danger"><?php echo form_error('description') ?></span>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Upload Song</button>
                </div>

            </form>

        </section>
    </div>
</div>
