
<?php
$name = "Lê Tùng Dương";
$major = "Công nghệ thông tin";
$school = "Đại học Thủ đô Hà Nội";
$year = "Sinh viên năm nhất";

$projects = [
    [
        "name" => "Quản lý thuê xe",
        "technology" => "Java Swing, SQL Server",
        "description" => "Phần mềm quản lý thông tin xe, khách hàng, hợp đồng thuê xe và báo cáo doanh thu."
    ],
    [
        "name" => "Website bán hàng",
        "technology" => "HTML, CSS, JavaScript",
        "description" => "Xây dựng website bán hàng với giao diện hiện đại, danh sách sản phẩm, giỏ hàng và đăng nhập."
    ]
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu bản thân - <?php echo $name; ?></title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            line-height: 1.7;
        }

        header {
            background: #1769aa;
            color: white;
            text-align: center;
            padding: 45px 20px;
        }

        header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        h2 {
            color: #1769aa;
            margin-bottom: 15px;
        }

        .project {
            border-left: 4px solid #1769aa;
            padding: 12px 18px;
            margin-top: 15px;
            background: #f8fafc;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }
    </style>
</head>

<body>

<header>
    <h1>Xin chào! Tôi là <?php echo $name; ?></h1>
    <p>Trang giới thiệu bản thân và các dự án đã thực hiện</p>
</header>

<div class="container">

    <section class="card">
        <h2>Giới thiệu bản thân</h2>
        <p><strong>Họ và tên:</strong> <?php echo $name; ?></p>
        <p><strong>Trường:</strong> <?php echo $school; ?></p>
        <p><strong>Ngành học:</strong> <?php echo $major; ?></p>
        <p><strong>Trình độ:</strong> <?php echo $year; ?></p>
        <p>
            Tôi là sinh viên ngành Công nghệ thông tin,
            yêu thích lập trình và mong muốn phát triển
            kiến thức trong lĩnh vực công nghệ phần mềm.
        </p>
    </section>

    <section class="card">
        <h2>Các dự án đã thực hiện</h2>

        <?php foreach ($projects as $project): ?>
            <div class="project">
                <h3><?php echo $project["name"]; ?></h3>
                <p>
                    <strong>Công nghệ:</strong>
                    <?php echo $project["technology"]; ?>
                </p>
                <p><?php echo $project["description"]; ?></p>
            </div>
        <?php endforeach; ?>

    </section>

</div>

<footer>
    © 2026 - <?php echo $name; ?>
</footer>

</body>
</html>
