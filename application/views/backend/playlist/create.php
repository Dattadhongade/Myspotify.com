<style>
    .page_title {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 40px;
        margin: 75px 75px 0px 75px;
        color: #172b52;
    }

    .page_title a {
        font-size: 25px;
        color: rgb(23 43 82);
    }

    .form-control, .form-select {
        border: 1px solid black;
    }

    .img {
        margin: 0;
    }

    label {
        color: #172b52;
    }

    .collap {
        margin-left: 250px;
        transition: all 0.3s;
        position: relative;
    }

    .collap.expanded {
        margin-left: 0;
    }
</style>

<div class="content-wrapper mt-5 collap content1" id="collap">
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto page_title">
                    <h4 class="page-title">Create New Playlist</h4>
                    <a href=""><i class="bi bi-house-door"></i></a>
                </div>
            </div>
        </div>

        <section class="content2">
            <!-- Display Upload Error if any -->
            <?php if (isset($upload_error)): ?>
                <div class="alert alert-danger" style="margin: 20px 75px;">
                    <?php echo $upload_error; ?>
                </div>
            <?php endif; ?>

            <form class="row g-3" style="margin: 50px 75px 0px 75px;" autocomplete="off" action="<?php echo base_url('BackendController/createPlaylist'); ?>" method="post" enctype="multipart/form-data">
                <div class="col-md-6">
                    <label for="title" class="form-label"><h4>Title</h4></label>
                    <input type="text" name="title" id="title" class="form-control" value="<?php echo set_value('title'); ?>" placeholder="Enter Title" />
                    <span class="text-danger"><?php echo form_error('title'); ?></span>
                </div>

                <div class="col-md-6">
                    <label for="name" class="form-label"><h4>Name</h4></label>
                    <input type="text" name="name" id="name" class="form-control" value="<?php echo set_value('name'); ?>" placeholder="Enter Name" />
                    <span class="text-danger"><?php echo form_error('name'); ?></span>
                </div>

                <div class="col-md-6">
                    <label for="inputGroupFile02" class="form-label"><h4>Image</h4></label>
                    <input type="file" class="form-control" name="img" id="inputGroupFile02" accept=".png,.jpg,.jpeg">
                    <!-- No form_error here because image validation handled separately -->
                </div>

                <div class="col-md-6">
                    <label for="description" class="form-label"><h4>Description</h4></label>
                    <textarea name="description" id="description" class="form-control" placeholder="Enter description"><?php echo set_value('description'); ?></textarea>
                    <span class="text-danger"><?php echo form_error('description'); ?></span>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </section>
    </div>
</div>
