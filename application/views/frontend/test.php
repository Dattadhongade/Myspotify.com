hello 
    <?php if($this->session->flashdata('status')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('status'); ?>
                </div>
            <?php endif; ?>