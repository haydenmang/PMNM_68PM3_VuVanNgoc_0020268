<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Quản lý Sinh Viên'; ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f4f3;
            color: #333;
        }
        /* Navbar */
        .navbar {
            background-color: #8c8c8c;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }
        .navbar .logo {
            font-size: 20px;
            font-weight: bold;
        }
        .navbar .nav-links {
            font-size: 14px;
        }
        .navbar .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }
        .navbar .nav-links a:hover {
            text-decoration: underline;
        }
        .navbar .nav-links a.active {
            font-weight: bold;
            border-bottom: 2px solid white;
            padding-bottom: 2px;
        }

        /* Main Content */
        .content {
            padding: 20px 40px;
        }
        .page-title {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
            font-weight: normal;
        }
        
        /* Search and Actions */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .search-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .search-input {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 300px;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-blue {
            background-color: #5c8dff;
            color: white;
        }
        .btn-white {
            background-color: #fff;
            color: #333;
            border: 1px solid #ccc;
        }
        .btn-green {
            background-color: #6cbf84;
            color: white;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        thead {
            background-color: #7b7b7b;
            color: white;
            font-weight: normal;
        }
        tbody tr:nth-child(even) {
            background-color: #eaf3ed;
        }
        tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }
        
        /* Badges & Action Buttons */
        .badge {
            background-color: #b5ccbc;
            color: #333;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
        }
        .action-btns {
            display: flex;
            gap: 5px;
        }
        .btn-edit {
            background-color: #e5c365;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }
        .btn-delete {
            background-color: #d96f6f;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }
        
        /* Footer */
        .footer {
            background-color: #b0b0b0;
            color: #fff;
            text-align: center;
            padding: 10px;
            font-size: 12px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        
        /* Pagination */
        .pagination {
            display: flex;
            gap: 5px;
            margin-top: 20px;
            margin-bottom: 50px;
        }
        .pagination a {
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 5px 10px;
            text-decoration: none;
            color: #333;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">QLSV</div>
        <div class="nav-links">
            <?php $currentController = explode('/', $viewname ?? 'home/')[0]; ?>
            <a href="/sinhvien/index" class="<?php echo $currentController === 'sinhvien' ? 'active' : ''; ?>">Quản lý sinh viên</a> | 
            <a href="/lophoc/index" class="<?php echo $currentController === 'lophoc' ? 'active' : ''; ?>">Quản lý lớp học</a> | 
            <a href="/auth/logout" style="color: #ffcccc; margin-left: 20px;">Đăng xuất</a>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <?php require_once '../app/views/' . $viewname . '.php'; ?>
    </div>

    <!-- Footer -->
    <div class="footer">
        © 2026 Hệ thống Quản lý Sinh viên — PMNM_68PM3_QLSV
    </div>

</body>
</html>