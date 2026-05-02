<?php
session_start();
include 'db_connect.php';

// Only allow admin
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

// Check if user is admin
$uid    = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT role FROM users WHERE id='$uid'");
$user   = mysqli_fetch_assoc($result);

if ($user['role'] !== 'admin') {
    die("<h2 style='color:red; text-align:center; margin-top:50px;'>
         ⛔ Access Denied! Admins Only.</h2>");
}

// Fetch all users
$users    = mysqli_query($conn, "SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
$u_count  = mysqli_num_rows($users);

// Fetch all contact messages
$contacts  = mysqli_query($conn, "SELECT * FROM contacts ORDER BY created_at DESC");
$c_count   = mysqli_num_rows($contacts);

// Handle delete user
if (isset($_GET['delete_user'])) {
    $did = (int)$_GET['delete_user'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$did AND role != 'admin'");
    header('Location: admin.php');
    exit;
}

// Handle delete message
if (isset($_GET['delete_msg'])) {
    $mid = (int)$_GET['delete_msg'];
    mysqli_query($conn, "DELETE FROM contacts WHERE id=$mid");
    header('Location: admin.php');
    exit;
}

// Re-fetch after possible delete
$users    = mysqli_query($conn, "SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
$contacts = mysqli_query($conn, "SELECT * FROM contacts ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ace Studio - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: 250px; height: 100vh;
            background: linear-gradient(180deg, #1a1a2e, #16213e);
            color: white; padding: 30px 20px;
            display: flex; flex-direction: column; gap: 10px;
        }
        .sidebar h2 { font-size: 22px; margin-bottom: 30px; color: #667eea; letter-spacing: 1px; }
        .sidebar a {
            color: #b0bec5; text-decoration: none;
            padding: 12px 15px; border-radius: 8px;
            font-size: 14px; font-weight: 500;
            transition: all 0.3s;
        }
        .sidebar a:hover, .sidebar a.active { background: #667eea; color: white; }
        .sidebar .logout { margin-top: auto; color: #ff6b6b; }
        .sidebar .logout:hover { background: rgba(255,107,107,0.2); }

        /* Main content */
        .main { margin-left: 250px; padding: 30px; }

        /* Top bar */
        .topbar {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 30px;
        }
        .topbar h1 { font-size: 24px; color: #1a1a2e; }
        .topbar span { color: #667eea; font-weight: 600; }

        /* Stats cards */
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .card {
            background: white; padding: 25px; border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            display: flex; align-items: center; gap: 20px;
        }
        .card .icon {
            width: 60px; height: 60px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px;
        }
        .card .icon.blue  { background: rgba(102,126,234,0.15); }
        .card .icon.green { background: rgba(46,213,115,0.15); }
        .card .icon.red   { background: rgba(255,107,107,0.15); }
        .card h3 { font-size: 28px; color: #1a1a2e; }
        .card p  { font-size: 13px; color: #7a8fa6; }

        /* Tables */
        .section { background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .section h2 { font-size: 18px; color: #1a1a2e; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f0f2f5; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 12px 15px; text-align: left; font-size: 12px; color: #7a8fa6; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 12px 15px; border-bottom: 1px solid #f0f2f5; font-size: 13px; color: #4a5568; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8fafc; }

        /* Badges */
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge.admin { background: rgba(102,126,234,0.15); color: #667eea; }
        .badge.user  { background: rgba(46,213,115,0.15);  color: #2ed573; }

        /* Delete button */
        .btn-delete {
            background: rgba(255,107,107,0.1); color: #ff6b6b;
            border: none; padding: 6px 12px; border-radius: 6px;
            font-size: 12px; cursor: pointer; font-weight: 600;
            text-decoration: none; transition: all 0.3s;
        }
        .btn-delete:hover { background: #ff6b6b; color: white; }

        /* Empty state */
        .empty { text-align: center; padding: 40px; color: #b0bec5; font-size: 14px; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>⚡ ACE ADMIN</h2>
    <a href="admin.php" class="active">📊 Dashboard</a>
    <a href="index.html">🌐 View Website</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="main">

    <!-- Top Bar -->
    <div class="topbar">
        <h1>Admin Dashboard</h1>
        <span>👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
    </div>

    <!-- Stats Cards -->
    <div class="stats">
        <div class="card">
            <div class="icon blue">👥</div>
            <div>
                <h3><?= $u_count ?></h3>
                <p>Total Users</p>
            </div>
        </div>
        <div class="card">
            <div class="icon green">✉️</div>
            <div>
                <h3><?= $c_count ?></h3>
                <p>Contact Messages</p>
            </div>
        </div>
        <div class="card">
            <div class="icon red">🌐</div>
            <div>
                <h3>ACE</h3>
                <p>Studio Website</p>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="section">
        <h2>👥 Registered Users</h2>
        <?php if ($u_count > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while ($row = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><strong><?= htmlspecialchars($row['username']) ?></strong></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><span class="badge <?= $row['role'] ?>"><?= strtoupper($row['role']) ?></span></td>
                    <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                    <td>
                        <?php if ($row['role'] !== 'admin'): ?>
                        <a href="admin.php?delete_user=<?= $row['id'] ?>"
                           class="btn-delete"
                           onclick="return confirm('Delete this user?')">🗑 Delete</a>
                        <?php else: ?>
                        <span style="color:#b0bec5; font-size:12px;">Protected</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty">No users registered yet.</div>
        <?php endif; ?>
    </div>

    <!-- Contact Messages Table -->
    <div class="section">
        <h2>✉️ Contact Messages</h2>
        <?php if ($c_count > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while ($row = mysqli_fetch_assoc($contacts)): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone'] ?? '-') ?></td>
                    <td><?= htmlspecialchars(substr($row['message'], 0, 50)) ?>...</td>
                    <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                    <td>
                        <a href="admin.php?delete_msg=<?= $row['id'] ?>"
                           class="btn-delete"
                           onclick="return confirm('Delete this message?')">🗑 Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty">No contact messages yet.</div>
        <?php endif; ?>
    </div>

</div>
</body>
</html>