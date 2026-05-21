<?php
// Xogta Dashboard-ka (Hadhow waxaad ka soo dhex waci kartaa Database/SQL)
$user_role = "Admin Officer";
$user_name = "Farhia Bulsho";

// Xogta Tirada (Stats)
$total_bookings  = 12;
$active_tours    = 4;
$total_guides    = 8;
$pending_orders  = 3;
$cancelled_trips = 1;
$total_revenue   = "$14,500";
?>
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulsho Tourism - Dashboard Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* 1. Guud iyo Midabada Dalxiiska (Teal & Coral Accent) */
        :root {
            --sidebar-bg: #0f1e1e; /* Teal madow oo aad u xarrago leh */
            --main-bg: #f4f7f6; /* Midabka dambe ee rasmiga ah */
            --accent-teal: #008080; /* Midabka weyn ee Bulsho Tourism */
            --accent-coral: #ff6f61; /* Midabka labaad */
            --accent-green: #10b981;
            --accent-red: #ef4444;
            --accent-purple: #8b5cf6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            display: flex;
            background-color: var(--main-bg);
            height: 100vh;
            overflow: hidden;
        }

        /* 2. Sidebar (Menu-ka Dhinaca) */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: #94a3b8;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 30px;
            border-bottom: 1px solid #233737;
        }

        .logo-section i {
            font-size: 28px;
            color: var(--accent-coral);
        }

        .logo-text h2 {
            font-size: 18px;
            color: white;
            font-weight: 700;
            line-height: 1.2;
        }

        .logo-text span {
            color: var(--accent-teal);
        }

        .menu-links {
            margin-top: 25px;
            flex-grow: 1;
        }

        .menu-links li {
            list-style: none;
            margin-bottom: 8px;
        }

        .menu-links a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 16px;
            color: #a4b3b6;
            text-decoration: none;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .menu-links li.active a, .menu-links a:hover {
            background: rgba(0, 128, 128, 0.2);
            color: white;
        }

        .menu-links li.active a i {
            color: var(--accent-coral);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 16px;
            color: #f1f5f9;
            text-decoration: none;
            background: #1e3333;
            border-radius: 10px;
            font-weight: 500;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: var(--accent-red);
        }

        /* 3. Main Content (Qaybta Dhexda) */
        .main-content {
            flex-grow: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .header-dash {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-title h1 {
            font-size: 26px;
            color: #0f172a;
            font-weight: 700;
        }

        .header-title p {
            font-size: 12px;
            color: var(--accent-teal);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .user-profile-top {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 8px 16px;
            border-radius: 30px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .user-profile-top i {
            font-size: 20px;
            color: var(--accent-teal);
        }

        .user-text h4 {
            font-size: 14px;
            color: #1e293b;
        }

        .user-text p {
            font-size: 11px;
            color: #94a3b8;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #008080 0%, #0f1e1e 100%);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 35px;
            box-shadow: 0 10px 25px -5px rgba(0, 128, 128, 0.1);
        }

        .welcome-banner h2 {
            font-size: 22px;
            margin-bottom: 6px;
        }

        .welcome-banner p {
            color: #cbd5e1;
            font-size: 14px;
        }

        /* 4. Cards Grid (Sanduuqyada Tirada) */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
            border: 1px solid #e2e8f0;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 128, 128, 0.08);
        }

        .card-info p {
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .card-info h3 {
            font-size: 32px;
            color: #0f172a;
            font-weight: 700;
        }

        .card-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        /* Midabada Dynamic-ga ah ee Card-kasta */
        .teal { background: rgba(0, 128, 128, 0.1); color: var(--accent-teal); }
        .coral { background: rgba(255, 111, 97, 0.1); color: var(--accent-coral); }
        .green { background: rgba(16, 185, 129, 0.1); color: var(--accent-green); }
        .red { background: rgba(239, 68, 68, 0.1); color: var(--accent-red); }
        .purple { background: rgba(139, 92, 246, 0.1); color: var(--accent-purple); }

    </style>
</head>
<body>

    <div class="sidebar">
        <div>
            <div class="logo-section">
                <i class="fa-solid fa-earth-africa"></i>
                <div class="logo-text">
                    <h2>Bulsho<span>Tourism</span></h2>
                    <small style="font-size: 10px; color: #64748b;">Travel & Explore</small>
                </div>
            </div>
            
            <ul class="menu-links">
                <li class="active"><a href="#"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
                <li><a href="#"><i class="fa-solid fa-map-location-dot"></i> Destinations</a></li>
                <li><a href="#"><i class="fa-solid fa-suitcase-rolling"></i> Bookings</a></li>
                <li><a href="#"><i class="fa-solid fa-users"></i> Tourists</a></li>
                <li><a href="#"><i class="fa-solid fa-user-tie"></i> Tour Guides</a></li>
                <li><a href="#"><i class="fa-solid fa-receipt"></i> Invoices</a></li>
                <li><a href="#"><i class="fa-solid fa-gear"></i> Settings</a></li>
            </ul>
        </div>

        <a href="#" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>

    <div class="main-content">
        <div class="header-dash">
            <div class="header-title">
                <p>Bulsho Tourism Agency System</p>
                <h1>Dashboard Overview</h1>
            </div>
            <div class="user-profile-top">
                <i class="fa-solid fa-user-ninja"></i>
                <div class="user-text">
                    <h4><?php echo $user_name; ?></h4>
                    <p><?php echo $user_role; ?></p>
                </div>
            </div>
        </div>

        <div class="welcome-banner">
            <h2>Ku soo dhowaad, <?php echo $user_name; ?>!</h2>
            <p>Xafiiska maamulka dalxiiska ee Bulsho Tourism. Hoos ka eeg dhaqdhaqaaqa iyo xogta safarada maanta.</p>
        </div>

        <div class="cards-grid">
            
            <div class="stat-card">
                <div class="card-info">
                    <p>Total Bookings</p>
                    <h3><?php echo $total_bookings; ?></h3>
                </div>
                <div class="card-icon teal">
                    <i class="fa-solid fa-suitcase-rolling"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="card-info">
                    <p>Active Tours</p>
                    <h3><?php echo $active_tours; ?></h3>
                </div>
                <div class="card-icon teal">
                    <i class="fa-solid fa-route"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="card-info">
                    <p>Tour Guides</p>
                    <h3><?php echo $total_guides; ?></h3>
                </div>
                <div class="card-icon green">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="card-info">
                    <p>Pending Requests</p>
                    <h3><?php echo $pending_orders; ?></h3>
                </div>
                <div class="card-icon coral">
                    <i class="fa-solid fa-hourglass-start"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="card-info">
                    <p>Total Revenue</p>
                    <h3><?php echo $total_revenue; ?></h3>
                </div>
                <div class="card-icon purple">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="card-info">
                    <p>Cancelled Trips</p>
                    <h3><?php echo $cancelled_trips; ?></h3>
                </div>
                <div class="card-icon red">
                    <i class="fa-solid fa-ban"></i>
                </div>
            </div>

        </div>
    </div>

</body>
</html>