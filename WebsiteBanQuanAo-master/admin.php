<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .main-content {
            flex: 1;
            padding: 30px;
        }

        .main-content h1 {
            margin: 0 0 20px 0;
            font-size: 1.5rem;
            color: #333;
        }

        .main-content .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .main-content .stats .stat-box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #e0e0e0;
            flex: 1;
            text-align: center;
        }

        .main-content .stat-box i {
            font-size: 2rem;
            color: #2196f3;
            margin-bottom: 10px;
        }

        .main-content .stat-box .number {
            font-size: 2rem;
            font-weight: bold;
        }

        .main-content .stat-box .desc {
            color: #888;
            font-size: 1rem;
        }

        .main-content .chart {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #e0e0e0;
            margin-bottom: 30px;
        }

        .progress-cards {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }

        .progress-card {
            background: #fff;
            border-radius: 10px;
            flex: 1;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px #e0e0e0;
        }

        .progress-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 6px solid #2196f3;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px auto;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .progress-card.comments .progress-circle {
            border-color: #4caf50;
        }

        .progress-card.users .progress-circle {
            border-color: #ffc107;
        }

        .progress-card.visitors .progress-circle {
            border-color: #00bcd4;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <div class="container">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <nav class="breadcrumb"><a href="maincustomer.php">Trang chủ</a> / Hồ sơ</nav>
            <div class="header">
                <h1>Dashboard</h1>
            </div>
            <div class="stats">
                <div class="stat-box">
                    <i class="fa fa-shopping-cart"></i>
                    <div class="number">150</div>
                    <div class="desc">TOTAL ORDERS</div>
                </div>
                <div class="stat-box">
                    <i class="fa fa-comments"></i>
                    <div class="number">54</div>
                    <div class="desc">COMMENTS</div>
                </div>
                <div class="stat-box">
                    <i class="fas fa-chart-line"></i>
                    <div class="number">$36.00</div>
                    <div class="desc">REVENUE GENERATED</div>
                </div>
            </div>
            <div class="chart">
                <h3>Site Traffic Overview</h3>
                <!-- Bạn có thể nhúng chart JS ở đây -->




            </div>
            <div class="progress-cards">
                <div class="progress-card comments">
                    <div class="progress-circle" data-percentage="75">
                        <span>75%</span>
                    </div>
                    <div class="label">Comments</div>
                </div>
                <div class="progress-card users">
                    <div class="progress-circle" data-percentage="50">
                        <span>50%</span>
                    </div>
                    <div class="label">Users</div>
                </div>
                <div class="progress-card visitors">
                    <div class="progress-circle" data-percentage="30">
                        <span>30%</span>
                    </div>
                    <div class="label">Visitors</div>
                </div>
            </div>
        </div>
</body>

</html>