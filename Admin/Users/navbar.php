<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Navbar + Sidebar Black Theme</title>
    <link rel="icon" type="image/png" href="assets/logo.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background-color: #f8f8f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #121212;
            overflow-x: hidden;
        }

        /* --- Navbar Styles --- */
        .navbar {
            background-color: #121212 !important;
            box-shadow: 0 2px 8px rgb(0 0 0 / 0.4);
            border-bottom: 1px solid #222;
            padding: 0.6rem 1.25rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1100;
        }

        .navbar .container-fluid {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: #0dcaf0 !important;
            letter-spacing: 1.2px;
            user-select: none;
            transition: color 0.3s ease;
        }

        .navbar-brand:hover {
            color: #38d9f9 !important;
            text-decoration: none;
        }

        .navbar-nav .nav-link {
            color: #ccc !important;
            font-weight: 500;
            font-size: 1rem;
            transition: color 0.3s ease;
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link:focus {
            color: #0dcaf0 !important;
            background-color: rgba(13, 202, 240, 0.1);
            text-decoration: none;
        }

        .navbar-toggler {
            border: none;
            background: none;
            filter: brightness(140%);
            transition: filter 0.3s ease;
            /* Toggler ko sirf bade screens par hide karein */
            display: none; 
        }

        .navbar-toggler:hover {
            filter: brightness(180%);
            cursor: pointer;
        }

        .navbar-toggler-icon {
            filter: invert(100%);
            width: 28px;
            height: 28px;
        }
        
        /* --- Sidebar Styles --- */
        #sidebar {
            position: fixed;
            top: 56px;
            left: 0;
            width: 220px;
            height: calc(100vh - 56px);
            background-color: #000;
            color: #eee;
            padding-top: 1.5rem;
            box-shadow: 3px 0 12px rgb(0 0 0 / 0.8);
            border-right: 1px solid #222;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            z-index: 1050;
            transition: transform 0.3s ease;
            transform: translateX(0); /* Default state for large screens */
        }

        #sidebar a {
            color: #eee;
            text-decoration: none;
            padding: 14px 25px;
            font-weight: 600;
            font-size: 1rem;
            border-left: 4px solid transparent;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            user-select: none;
            transition:
                background-color 0.3s ease,
                color 0.3s ease,
                border-color 0.3s ease,
                box-shadow 0.3s ease;
            border-radius: 0 6px 6px 0;
            box-shadow: inset 0 0 0 0 #0dcaf0;
        }

        #sidebar a:hover,
        #sidebar a:focus {
            background-color: #0dcaf0;
            color: #000 !important;
            border-left-color: #38d9f9;
            box-shadow: inset 5px 0 15px -2px #38d9f9;
            text-decoration: none;
            outline: none;
        }

        #sidebar a.active {
            background-color: #0a8db0;
            color: #fff !important;
            border-left-color: #0adcf0;
            box-shadow: inset 5px 0 15px -2px #0adcf0;
            font-weight: 700;
        }
        
        /* --- Main Content Styles --- */
        main {
            /* Default margin for large screens */
            margin-left: 220px;
            padding: 80px 20px 20px 20px;
            color: #121212;
            min-height: 100vh;
        }

        /* --- Responsive Media Query (Max-width: 768px for Small Screens) --- */
        @media (max-width: 768px) {
            
            /* Sidebar: Small screens par hide karein */
            #sidebar {
                transform: translateX(-100%); /* Screen se bahar */
                height: 100vh; /* Full viewport height */
                width: 260px; /* Sidebar ki width badha di takay accha dikhe */
                top: 0; /* Navbar ke neeche nahi, bilkul top se shuru */
                padding-top: 56px; /* Navbar jitni height ka gap de diya */
                box-shadow: 4px 0 15px rgb(0 0 0 / 0.9);
                border-right: 1px solid #222;
                border-bottom: none;
            }

            /* Sidebar: 'show' class lagne par display karein */
            #sidebar.show {
                transform: translateX(0);
            }
            
            /* Main Content: Sidebar ka margin hata dein */
            main {
                margin-left: 0; 
                padding-top: 80px; /* Navbar ka padding maintain rakha */
            }

            /* Navbar: Toggler button ko show karein */
            .navbar-toggler {
                display: block; 
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler me-3" type="button" id="sidebarToggle" aria-label="Toggle sidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <a class="navbar-brand" href="#">ADMIN</a>

            <a class="navbar-brand mx-auto text-center" href="#">CLOSET-LOOP</a>

            <div class="d-flex">
                <ul class="navbar-nav flex-row">
                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <nav id="sidebar" aria-label="Sidebar Navigation">
        <a href="../index.php">Dashboard</a>
        <a href="../Products/fetch.php">Products</a>
        <a href="../Categories/fetch.php">Categories</a>
        <a href="../Orders/fetch.php">Orders</a>
        <a href="../Feedbacks/fetch.php">Feedbacks</a>
        <a href="fetch.php">Users</a>
        <a href="../userproducts.php">Rent Outfits</a>
    </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle.addEventListener('click', () => {
            // 'show' class lagane se sidebar show/hide hoga
            sidebar.classList.toggle('show');
        });
        
        // Agar aap chahte hain ki sidebar par click karne se woh band ho jaye (sirf mobile view mein)
        document.querySelectorAll('#sidebar a').forEach(item => {
            item.addEventListener('click', () => {
                // Check karein ki screen choti hai (768px se kam)
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('show');
                }
            });
        });
    </script>
</body>

</html>