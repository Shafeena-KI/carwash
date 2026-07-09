<!DOCTYPE html>
<html>

<head>

    <title>U Turn Carwash Dashboard</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
        }

        .navbar-custom {
            width: 100%;
            background: #f1f5f9;
            padding: 8px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            height: 70px;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 30px;
            font-weight: 700;
            color: #2563eb;
        }

        .u-text {
            color: red;
        }

        .logo img {
            width: 120px;
            height: auto;
        }

        .profile-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            transition: 0.3s;
            margin-right: 10px;
        }

        .profile-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.08);
        }

        .profile-btn i {
            color: #252323;
            font-size: 25px;
        }

        .dropdown-menu {
            border-radius: 15px;
            padding: 10px 0;
            min-width: 220px;
        }

        .dropdown-item {
            padding: 12px 20px;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.3s;
        }

        .dropdown-item:hover {
            background: #f1f5f9;
        }

        .dropdown-item i {
            font-size: 18px;
        }



        .container {
            max-width: 1400px;
            margin: auto;
            padding: 40px 20px;
        }

        .welcome-box {
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            color: #fff;
            padding: 50px;
            border-radius: 25px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .welcome-box h1 {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .welcome-box p {
            font-size: 20px;
            line-height: 1.8;
            max-width: 900px;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #fff;
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-8px);
        }

        .stat-card h2 {
            font-size: 45px;
            color: #0ea5e9;
            margin-bottom: 10px;
        }

        .stat-card p {
            color: #475569;
            font-size: 18px;
            font-weight: 500;
        }

        .reviews-section {
            background: #fff;
            border-radius: 25px;
            padding: 35px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .section-header h2 {
            font-size: 32px;
            color: #0f172a;
        }

        .search-box {
            width: 320px;
            padding: 14px 18px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            font-size: 15px;
            outline: none;
        }

        .filter-select {
            padding: 14px 18px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            font-size: 15px;
            outline: none;
            margin-left: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: #0ea5e9;
            color: #fff;
        }

        table th {
            padding: 18px;
            text-align: left;
            font-size: 16px;
        }

        table td {
            padding: 18px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            font-size: 15px;
        }

        table tbody tr:hover {
            background: #f8fafc;
        }

        .rating-badge {
            padding: 8px 16px;
            border-radius: 30px;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
        }

        .excellent {
            background: #22c55e;
        }

        .verygood {
            background: #84cc16;
        }

        .good {
            background: #eab308;
        }

        .poor {
            background: #f97316;
        }

        .bad {
            background: #ef4444;
        }

        @media(max-width:768px) {

            .navbar-custom {
                padding: 15px 20px;
            }

            .logo {
                font-size: 22px;
            }


            .welcome-box {
                padding: 35px 25px;
            }

            .welcome-box h1 {
                font-size: 32px;
            }

            .welcome-box p {
                font-size: 16px;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-box {
                width: 100%;
            }

            table {
                display: block;
                overflow-x: auto;
            }

        }
    </style>

</head>

<body>

    <div class="navbar-custom">

        <div class="logo">
            <span class="u-text">U</span> Turn
            <img src="<?= base_url('uploads/image-logo.png') ?>" alt="U Turn Carwash Logo">
        </div>
        <div class="dropdown">

            <a class="profile-btn" href="#" role="button" data-bs-toggle="dropdown">

                <i class="bi bi-person-circle"></i>

            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                <li>

                    <a class="dropdown-item" href="#">

                        <i class="bi bi-person"></i>

                        Admin Profile

                    </a>

                </li>
                <li>

                    <a class="dropdown-item" href="<?= site_url('admin/manage-admins') ?>">

                        <i class="bi bi-people"></i>

                        Manage Admins

                    </a>

                </li>

                <li>

                    <a class="dropdown-item" href="#">

                        <i class="bi bi-gear"></i>

                        Settings

                    </a>

                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>

                    <a class="dropdown-item text-danger" href="<?= site_url('admin') ?>">

                        <i class="bi bi-box-arrow-right"></i>

                        Logout

                    </a>

                </li>

            </ul>

        </div>

    </div>

    <div class="container">

        <div class="welcome-box">

            <h1>
                Welcome to U Turn Carwash Dashboard 👋
            </h1>

            <p>
                Monitor customer satisfaction, analyze service quality,
                and manage customer feedback professionally.
                This dashboard helps you track reviews and improve
                customer experience effectively.
            </p>

        </div>

        <div class="stats-container">

            <div class="stat-card">

                <h2>
                    <?= count($reviews) ?>
                </h2>

                <p>Total Customer Reviews</p>

            </div>

            <div class="stat-card">

                <h2>⭐</h2>

                <p>Customer Satisfaction Tracking</p>

            </div>

            <div class="stat-card">

                <h2>🚘</h2>

                <p>Professional Carwash Feedback System</p>

            </div>

        </div>

        <div class="reviews-section">

            <div class="section-header">

                <h2>
                    Customer Overall Reviews
                </h2>

                <div>

                    <input type="text" id="searchInput" class="search-box" placeholder="Search Mobile or Comment...">

                    <select id="filterRating" class="filter-select">

                        <option value="">All Ratings</option>

                        <option value="Excellent">Excellent</option>

                        <option value="Very Good">Very Good</option>

                        <option value="Good">Good</option>

                        <option value="Poor">Poor</option>

                        <option value="Bad">Very Bad</option>

                    </select>

                </div>

            </div>

            <table id="reviewTable">

                <thead>

                    <tr>

                        <th>Mobile Number</th>

                        <th>Rating</th>

                        <th>Customer Comment</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($reviews as $row) { ?>

                        <tr>

                            <td>
                                <?= $row['mobile'] ?>
                            </td>

                            <td>

                                <span class="rating-badge 
                        <?= strtolower(str_replace(' ', '', $row['rating'])) ?>">

                                    <?= $row['rating'] ?>

                                </span>

                            </td>

                            <td>
                                <?= $row['comment'] ?>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        const searchInput = document.getElementById('searchInput');

        const filterRating = document.getElementById('filterRating');

        const rows = document.querySelectorAll('#reviewTable tbody tr');

        function filterTable() {
            let search = searchInput.value.toLowerCase();

            let rating = filterRating.value.toLowerCase();

            rows.forEach(row => {

                let mobile = row.cells[0].innerText.toLowerCase();

                let ratingText = row.cells[1].innerText.toLowerCase();

                let comment = row.cells[2].innerText.toLowerCase();

                let matchSearch =
                    mobile.includes(search) ||
                    comment.includes(search);

                let matchRating =
                    rating === '' ||
                    ratingText.includes(rating);

                if (matchSearch && matchRating) {
                    row.style.display = '';
                }
                else {
                    row.style.display = 'none';
                }

            });
        }

        searchInput.addEventListener('keyup', filterTable);

        filterRating.addEventListener('change', filterTable);

    </script>

</body>

</html>