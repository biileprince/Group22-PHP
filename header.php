<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="./styles.css">
    <style>
        /* Container for the demo section */
        .popup-container {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 20px;
            background-color: #f4f4f4;
            margin: 0;
        }

        .popup-heading {
            color: #444;
            margin-bottom: 20px;
        }


        .popup-btn {
            padding: 10px 20px;
            margin: 10px;
            font-size: 16px;
            background-color: #007BFF;
            border: none;
            color: #fff;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .popup-btn:hover {
            background-color: #0056b3;
        }

        /* Result area style */
        .popup-result {
            margin-top: 20px;
            font-size: 18px;
            color: #555;
        }
    </style>
</head>


<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-brand">Group 22</div>
        <ul class="navbar-nav">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
        <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
    </nav>

    <!-- Mobile Sidebar -->
    <aside class="sidebar">
        <button class="sidebar-close" onclick="toggleSidebar()">×</button>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>

            <li>
                <a href="about.php">About Us</a>
            </li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>