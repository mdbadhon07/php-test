
    <nav class="navbar navbar-expand-sm bg-info">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">User Management System</a>
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" href="#"><?php echo $_SESSION['name']; ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout-exc.php">LogOut</a>
                </li>
            </ul>
        </div>
    </nav>
