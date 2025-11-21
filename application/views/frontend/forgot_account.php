<!DOCTYPE html>
<html>
<head>
    <title>Reset Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Find Your Account</h4>
                </div>

                <div class="card-body">
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('BackendController/verify_account'); ?>" method="post">

                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" required placeholder="Enter your registered email">
                        <small class="text-danger"><?= form_error('email'); ?></small>

                        <button class="btn btn-primary mt-3 w-100">Continue</button>
                    </form>

                    <p class="mt-3 text-center">
                        <a href="<?= base_url('BackendController/login_view'); ?>">Back to Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
