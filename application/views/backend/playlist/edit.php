

  <style>

    .page_title{
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 40px;
        margin: 75px 75px 0px 75px;
        color:#172b52;
    }

    .page_title a{
        font-size: 25px;
        color: rgb(23 43 82);
    }
    .form-control{
        border:1px solid black;
    }
    .img{
        margin:0;

    }
    label{
        color:#172b52;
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

		<div class="content-header  ">
			<div class="d-flex align-items-center">
				<div class="me-auto page_title">
					<h4 class="page-title">Edit <?php echo htmlspecialchars($playlist['title']); ?> Playlist</h4>

					<a href="<?php echo base_url(); ?>BackendController/viewPlaylist"><i class="bi bi-arrow-left-square-fill"></i></a>
				</div>
				
			</div>
		</div>	


		<section class="content2">


            <form class="row g-3" style="margin: 50px 75px 0px 75px;" autocomplete="off" action="<?php echo base_url('BackendController/editPlaylist/' . $playlist['playlist_id']); ?>"  method="post" enctype="multipart/form-data">
                <div class="col-md-6">
                    <label for="title" class="form-label"><h4>Title</h4></label>
                    <input type="text" name="title" id="title" class="form-control" autocomplete="off" placeholder="Enter Title" value="<?php echo $playlist['title']; ?>" />
                    <span class="text-danger"><?php echo form_error('title') ?></span>
                </div>

                <div class="col-md-6">
                    <label for="name" class="form-label " ><h4>Name</h4></label>
                    <input type="text" name="name" id="name" class="form-control" autocomplete="name" placeholder="Enter Name" value="<?php echo $playlist['name']; ?>"/>
                    <span class="text-danger"><?php echo form_error('name') ?></span>
                </div>
                <div class="col-md-6">
                   <div class="form-group">
                        <?php if (!empty($playlist['img'])): ?>
                            <div style="margin-top:10px;">
                                <label>Current Image:</label><br>
                                <img src="<?php echo base_url($playlist['img']); ?>" alt="Current Image" style="max-width:150px; max-height:150px;">
                            </div>
                        <?php endif; ?>
                        <label for="inputGroupFile02" class="form-label mb-0"><h4>Image</h4></label>
                        <input type="file" class="form-control" name="img" id="inputGroupFile02" accept=".png,.jpg,.jpeg">
                        <span class="text-danger"><?php echo form_error('img'); ?></span>    
                    </div>
                </div>

                <div class="col-md-6">                                      
                    <div class="form-group">
                        <label for="description" class="form-label mb-0"><h4>Description</h4></label>
                        <textarea name="description" id="description" class="form-control" placeholder="Enter description"><?php echo htmlspecialchars($playlist['description']); ?></textarea>

                        <span class="text-danger"><?php echo form_error('description') ?></span>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>  
		</section>
    </div>
