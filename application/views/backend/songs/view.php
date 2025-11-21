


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


    /* Table css */
    /* .table{
        border: 1px solid;
    } */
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
					<h4 class="page-title">All Songs </h4>
					<a href="<?= base_url('Frontend/index'); ?>"><i class="bi bi-house-door"></i></a>
				</div>
                <div class="addbtn">
                <a href="<?php echo base_url(); ?>BackendController/addSongs" class="btn btn-md btn-primary " >Add Songs</a>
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
            <div class="box-body" style="padding:20px;">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>Img</th>
                            <th>Title</th>
                            <th>Artist</th>
                            <th>Movie Name</th>
                            <th>Audio File</th>
                            <th>Playlist Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($songs)): ?>
                            <?php $i = 1; foreach ($songs as $song): ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td>
                                     <?php if (!empty($song['playlist_img'])): ?>
                                        <img src="<?= base_url($song['playlist_img']); ?>" 
                                            alt="cover" width="60" height="60" 
                                            style="object-fit:cover; border-radius:8px;">
                                    <?php else: ?>
                                        <img src="<?= base_url('uploads/default-playlist.png'); ?>" 
                                            alt="cover" width="60" height="60" 
                                            style="object-fit:cover; border-radius:8px;">
                                    <?php endif; ?>

                                    </td>
                                    <td><?= htmlspecialchars($song['title']); ?></td>
                                    <td><?= htmlspecialchars($song['artist']); ?></td>
                                    <td><?= htmlspecialchars($song['moviename']); ?></td>
                                    <td>
                                        <?php if (!empty($song['audio'])): ?>
                                            <audio controls style="width:180px;">
                                                <source src="<?= base_url($song['audio']); ?>" type="audio/mpeg">
                                                Your browser does not support the audio element.
                                            </audio>
                                        <?php else: ?>
                                            <span class="text-danger">No Audio</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($song['playlist_name']); ?></td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="<?= base_url('BackendController/editSongs/'.$song['song_id']); ?>" 
                                            class="btn btn-circle btn-success btn-xs">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="<?= base_url('BackendController/deleteSong/'.$song['song_id']); ?>" 
                                            class="btn btn-circle btn-danger btn-xs" 
                                            onclick="return confirm('Are you sure you want to delete this song?');">
                                                <i class="bi bi-trash3-fill"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No songs uploaded yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>


    </div>
</div>



