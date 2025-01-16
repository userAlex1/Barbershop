<header id="header" class="header-section">
    <div class="container">
        <nav class="navbar">
            <a href="#" class="navbar-brand">
                <img src="Design/images/barbershop_logo.png" alt="Barbershop Logo">
            </a>
            <div class="d-flex menu-wrap align-items-center main-menu-container">
                <div class="mainmenu" id="mainmenu">
                    <ul class="nav">
                        <li><a href="./#home-section">HOME</a></li>
                        <li><a href="./#about">ABOUT</a></li>
                        <li><a href="./#services">SERVICES</a></li>
                        <li><a href="./#gallery">GALLERY</a></li>
                        <li><a href="./#pricing">PRICING</a></li>
                        <li><a href="./#contact-us">CONTACT</a></li>
                    </ul>
                </div>
                <div class="header-btn" style="margin-left:10px">
                    <a href="appointment.php" class="menu-btn">Make Appointment</a>
                </div>
                <div class="header-btn" style="margin-left:5px">
                    <a href="login.php" class="menu-btn">LOGIN</a>
                </div>

                <!-- Circle and Dropdown Menu for Logged In User -->
                <?php if (isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) == 'appointment.php'): ?>
                    <div class="profile-circle" style="margin-left:5px; position: relative;">
                        <div class="circle" onclick="toggleDropdown()">
                            <?php 
                            // Display the first letter of the email or initials
                            echo strtoupper(substr($_SESSION['email'], 0, 1)); 
                            ?>
                        </div>
                        <div class="dropdown" id="dropdown-menu">
                            <p><?php echo strtoupper(substr($_SESSION['email'], 0, 1)); ?></p>
                            <a href="logout.php">LOGOUT</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <a class="mob-menu-toggle">
                <i class="fa fa-bars"></i>
            </a>
        </nav>
    </div>
</header>

<div class="header-height" style="height: 0px;"></div>

<style>
    .profile-circle {
        display: inline-block;
    }

    .circle {
        width: 40px;
        height: 40px;
        background-color: #FFFAF0; /* Circle color */
        color: white;
        border-radius: 50%; /* Make it circular */
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        font-size: 18px;
        font-weight: bold;
        position: relative; /* For positioning the dropdown */
    }

    .dropdown {
        display: none; /* Hidden by default */
        position: absolute; /* Position it below the circle */
        background-color: #fff; /* Background color */
        border: 1px solid #ccc; /* Border for dropdown */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        min-width: 100px; /* Minimum width of dropdown */
        z-index: 1; /* Stack it on top */
        text-align: center;
        border-radius: 5px; /* Slightly round the corners */
        top: 45px; /* Position below the circle */
        left: 0; /* Align it with the circle */
    }

    .dropdown p {
        margin: 5px 0;
        font-weight: bold;
    }

    .dropdown a {
        display: block;
        padding: 10px 0;
        color: #333; /* Text color */
        text-decoration: none; /* No underline */
    }

    .dropdown a:hover {
        background-color: #f1f1f1; /* Highlight on hover */
    }
</style>

<script>
    function toggleDropdown() {
        var dropdown = document.getElementById("dropdown-menu");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
        if (!event.target.matches('.circle')) {
            var dropdown = document.getElementById("dropdown-menu");
            if (dropdown.style.display === "block") {
                dropdown.style.display = "none";
            }
        }
    }
</script>

<!-- Mobile Navigation -->
<div class="header-height" style="height: 80px;"></div>

<div id="menu_mobile" class="menu-mobile-menu-container">
    <ul class="mob-menu-top">
        <li class="menu-header">
            <a href="#">MENU</a>
        </li>
        <li style="display: inline-block;">
            <a class="mob-close-toggle" style="cursor: pointer;width: 75px;">
                <i class="fas fa-times" style="color: white;"></i>
            </a>
        </li>
    </ul>
    <div class="menu-tab-div">
        <ul id="mobile-menu" class="menu">
            <li>
                <a href="index.php#home-section" class="a-mob-menu">HOME</a>
            </li>
            <li>
                <a href="index.php#about" class="a-mob-menu">About Us</a>
            </li>
            <li>
                <a href="index.php#services" class="a-mob-menu">Services</a>
            </li>
            <li>
                <a href="appointment.php" class="a-mob-menu">Book Now</a>
            </li>
            <li>
                <a href="index.php#gallery" class="a-mob-menu">GALLERY</a>
            </li>
            <li>
                <a href="index.php#pricing" class="a-mob-menu">PRICING</a>
            </li>
            <li>
                <a href="index.php#contact-us" class="a-mob-menu">Contact US</a>
            </li>
        </ul>
    </div>
</div>
