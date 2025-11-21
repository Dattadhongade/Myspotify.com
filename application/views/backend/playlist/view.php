


    <style>

    .page_title{
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 40px;
        margin: 40px;
        color:#172b52;
    }

    .form-control, .form-select{
        border:1px solid black;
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
        margin-left: 250px;   /* when sidebar visible */
        transition: all 0.3s;
        position: relative;
        width: calc(100% - 250px);  /* auto adjust instead of fixed 82% */
    }

    .collap.expanded {
        margin-left: 0;
        width: 100%; /* full width when sidebar collapsed */
    }

    .content2 .box-body {
    width: 100%;
    max-width: 100%;
    /* overflow-x: auto;  Enables horizontal scrolling if needed 
    overflow-y: hidden;  */
}

.content2 .table {
    width: 100%;
    border-collapse: separate;
    border: 1px solid;
    table-layout: auto; /* Makes columns adapt to content size */
    word-wrap: break-word;
}
.content2 .table th,
.content2 .table td {
    white-space: nowrap; /* Prevents text from breaking */
    text-align: center;
    border: 1px solid;
}
.addbtn{
   margin: 40px 40px 20px 40px;
}

.alert{
    margin: auto;
    width: 50%;
}

</style>


	
<div class="content-wrapper mt-3 collap content1" id="collap">

	  <div class="container-full">
		<div class="content-header  ">
			<div class="d-flex align-items-center" style="margin-top:60px">
				<div class="me-auto page_title">
					<h4 class="page-title">All Playlists </h4>
					<a href="<?= base_url('Frontend/index'); ?>"><i class="bi bi-house-door"></i></a>
				</div>
                <div class="addbtn">
                <a href="<?php echo base_url(); ?>BackendController/createPlaylist" class="btn btn-md btn-primary " >Add playlist</a>
                </div>
			</div>
		</div>
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show hide " role="alert" id="flashAlert">
                    <?= $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php $this->session->unset_userdata('success');  ?>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show hide " role="alert" id="flashAlert">
                    <?= $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php $this->session->unset_userdata('success');  ?>
            <?php endif; ?>

		<section class="content2">
            <div class="box-body" style=" padding:20px;">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>Img</th>
                            <th>Title</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach($playlists as $row): ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td>
                                <?php if(!empty($row['img'])): ?>
                                    <img src="<?= base_url($row['img']); ?>" alt="Playlist Image" width="60" height="70">
                                <?php else: ?>
                                    <img src="<?= base_url('uploads/default.png'); ?>" alt="No Image" width="50">
                                <?php endif; ?>
                            </td>
                            <td><?= $row['title']; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['description']; ?></td>
                            <td>
                                <div>
                                    <a href="<?= base_url('BackendController/editPlaylist/'.$row['playlist_id']); ?>" class="btn btn-circle btn-success btn-xs">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= base_url('BackendController/deletePlaylist/'.$row['playlist_id']); ?>"  class="btn btn-circle btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this playlist?');">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </section>

    </div>
</div>



