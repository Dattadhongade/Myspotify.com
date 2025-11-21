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
                <div class="card-header bg-success text-white text-center">
                    <h4>Reset Username & Password</h4>
                </div>

                <div class="card-body">

                    <form action="<?= base_url('BackendController/save_reset_account'); ?>" method="post">

                        <input type="hidden" name="email" value="<?= $email; ?>">

                        <label>New Username</label>
                        <input type="text" name="username" class="form-control" required placeholder="Enter new username">

                        <label class="mt-3">New Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Enter new password">

                        <button class="btn btn-success mt-3 w-100">Update Account</button>
                    </form>

                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
