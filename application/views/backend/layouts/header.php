<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MySpotify - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/responsive.css">
    <script src="<?= base_url('assets/js/script.js') ?>"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
   

    
    <style>
   
        body, html {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #343a40;
            position: fixed;
            top: 0;
            left: 0;
            transition: all 0.3s;
        }
        .sidebar h4{
            height: 55px;
        }
        .sidebar.collapsed {
            margin-left: -250px;
        }
    
        .sidebar .nav-link {
            color: #fff;
        }
        .sidebar .nav-link:hover {
            background: #495057;
        }
        .content {
            margin-left: 250px;
            padding: 10px;
            transition: all 0.3s;
        }
        .content.expanded {
            margin-left: 0;
        }
 
        .navbar {
            margin-left: 250px;
            transition: all 0.3s;
            height: 56px;
            position: fixed;
             top: 0;
            z-index: 1000;
        }
        .navbar.expanded {
            margin-left: 0;
        }
    </style>
</head>
<body>


    <nav class="navbar content navbar-expand-lg navbar-dark bg-black border-bottom border-secondary sticky-top transition-navbar fixed-top" id="navbar">
        <div class="container-fluid">
            <button class="btn btn-outline-primary" id="toggle-btn">☰</button>
            <a class="navbar-brand ms-3" href="#">My Dashboard</a>
        </div>
    </nav>

    <!-- Bootstrap Javascript -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</body>
</html>





