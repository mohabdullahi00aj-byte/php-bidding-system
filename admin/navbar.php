<style>
    .collapse a {
        text-indent: 10px;
    }

    #sidebar {
        transition: margin 0.3s ease;
    }

    #sidebar.hidden {
        margin-left: -250px; /* Adjust this value to the width of your sidebar */
    }

    #toggle-btn {
        position: fixed;
        top: 10px;
        left: 10px;
        z-index: 9999;
        background-color: #007bff;
        color: white;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
    }

    .icon-field {
        margin-right: 10px;
    }
</style>

<div id="toggle-btn">
    <i class="fa fa-bars"></i>
</div>

<nav id="sidebar" class="mx-lt-5 bg-dark">
    <div class="sidebar-list">
        <a href="index.php?page=home" class="nav-item nav-home">
            <span class="icon-field"><i class="fa fa-home"></i></span> Home
        </a>
        <a href="index.php?page=categories" class="nav-item nav-categories">
            <span class="icon-field"><i class="fa fa-list"></i></span> Categories
        </a>
        <a href="index.php?page=products" class="nav-item nav-products">
            <span class="icon-field"><i class="fa fa-th-list"></i></span> Products
        </a>
        <a href="index.php?page=bids" class="nav-item nav-bids">
            <span class="icon-field"><i class="fa fa-money-bill-alt"></i></span> Bids
        </a>
        <?php if ($_SESSION['login_type'] == 1): ?>
            <a href="index.php?page=users" class="nav-item nav-users">
                <span class="icon-field"><i class="fa fa-users"></i></span> Users
            </a>
            <a href="index.php?page=site_settings" class="nav-item nav-site_settings">
                <span class="icon-field"><i class="fa fa-cogs"></i></span> System Settings
            </a>
        <?php endif; ?>
    </div>
</nav>
<script>
    document.getElementById('toggle-btn').addEventListener('click', function() {
        var sidebar = document.getElementById('sidebar');
        if (sidebar.classList.contains('hidden')) {
            sidebar.classList.remove('hidden');
        } else {
            sidebar.classList.add('hidden');
        }
    });

    // Highlight the active page
    $('.nav-<?php echo isset($_GET['page']) ? $_GET['page'] : '' ?>').addClass('active');
</script>
