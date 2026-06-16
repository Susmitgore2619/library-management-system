<?php
include('db.php');

$totalBooks = 0;
$availableBooks = 0;
$issuedBooks = 0;

$totalResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books");
if ($totalResult) {
    $totalBooks = (int) mysqli_fetch_assoc($totalResult)['total'];
}

$availableResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books WHERE status='Available'");
if ($availableResult) {
    $availableBooks = (int) mysqli_fetch_assoc($availableResult)['total'];
}

$issuedResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books WHERE status='Issued'");
if ($issuedResult) {
    $issuedBooks = (int) mysqli_fetch_assoc($issuedResult)['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Book Management System</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            padding: 24px 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: linear-gradient(135deg, #60a5fa, #2563eb);
            display: grid;
            place-items: center;
            color: white;
            font-size: 22px;
            font-weight: bold;
        }

        .brand h2 {
            margin: 0;
            font-size: 20px;
            line-height: 1.1;
            color: #1e3a8a;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .nav a {
            text-decoration: none;
            color: #334155;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .nav a:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .nav a.active {
            background: #2563eb;
            color: #fff;
        }

        .main {
            flex: 1;
            padding: 28px;
        }

        .topbar {
            background: #ffffff;
            border-radius: 22px;
            padding: 26px 28px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            margin-bottom: 24px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 34px;
            color: #1e3a8a;
        }

        .topbar p {
            margin: 8px 0 0;
            color: #64748b;
            font-size: 15px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
            border: 1px solid #eef2f7;
        }

        .stat-title {
            font-size: 15px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 40px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
        }

        .stat-sub {
            margin-top: 8px;
            font-size: 14px;
            color: #94a3b8;
        }

        .quick-actions {
            background: #ffffff;
            border-radius: 22px;
            padding: 26px 28px 30px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .section-title {
            margin: 0 0 6px;
            font-size: 24px;
            color: #1e293b;
        }

        .section-subtitle {
            margin: 0 0 20px;
            color: #64748b;
            font-size: 15px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }

        .action-card {
            display: block;
            text-decoration: none;
            border-radius: 18px;
            padding: 18px 14px;
            text-align: center;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .action-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }

        .action-icon {
            width: 54px;
            height: 54px;
            margin: 0 auto 12px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-size: 24px;
            font-weight: bold;
            color: #ffffff;
        }

        .blue { background: linear-gradient(135deg, #60a5fa, #2563eb); }
        .green { background: linear-gradient(135deg, #4ade80, #16a34a); }
        .purple { background: linear-gradient(135deg, #c084fc, #7c3aed); }
        .orange { background: linear-gradient(135deg, #fdba74, #f97316); }
        .teal { background: linear-gradient(135deg, #5eead4, #0f766e); }

        .action-card span {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: #334155;
        }

        .footer {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
            color: #94a3b8;
        }

        @media (max-width: 1100px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e5e7eb;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .actions-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .main {
                padding: 16px;
            }

            .topbar, .quick-actions {
                padding: 20px;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }

            .topbar h1 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">📚</div>
                <h2>Library<br>Management</h2>
            </div>

            <nav class="nav">
                <a class="active" href="index.php">Dashboard</a>
                <a href="add_book.php">Add Book</a>
                <a href="view_books.php">View Books</a>
                <a href="search_book.php">Search Book</a>
                <a href="issue_book.php">Issue Book</a>
                <a href="return_book.php">Return Book</a>
            </nav>
        </aside>

        <main class="main">
            <section class="topbar">
                <h1>Welcome to Library Management System</h1>
                <p>Manage books, track availability, and handle issue/return operations from one place.</p>
            </section>

            <section class="stats">
                <div class="stat-card">
                    <div class="stat-title">Total Books</div>
                    <div class="stat-value"><?php echo $totalBooks; ?></div>
                    <div class="stat-sub">All books in the library</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Available Books</div>
                    <div class="stat-value"><?php echo $availableBooks; ?></div>
                    <div class="stat-sub">Ready to be issued</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Issued Books</div>
                    <div class="stat-value"><?php echo $issuedBooks; ?></div>
                    <div class="stat-sub">Currently on loan</div>
                </div>
            </section>

            <section class="quick-actions">
                <h2 class="section-title">Quick Actions</h2>
                <p class="section-subtitle">Choose an option below to get started.</p>

                <div class="actions-grid">
                    <a class="action-card" href="add_book.php">
                        <div class="action-icon blue">＋</div>
                        <span>Add Book</span>
                    </a>

                    <a class="action-card" href="view_books.php">
                        <div class="action-icon green">📖</div>
                        <span>View Books</span>
                    </a>

                    <a class="action-card" href="search_book.php">
                        <div class="action-icon purple">🔍</div>
                        <span>Search Book</span>
                    </a>

                    <a class="action-card" href="issue_book.php">
                        <div class="action-icon orange">⬇</div>
                        <span>Issue Book</span>
                    </a>

                    <a class="action-card" href="return_book.php">
                        <div class="action-icon teal">⬆</div>
                        <span>Return Book</span>
                    </a>
                </div>

                <div class="footer">
                    © 2026 Library Management System
                </div>
            </section>
        </main>
    </div>
</body>
</html>