<?php
session_start();

// 1. ระบบป้องกัน: ถ้าไม่ใช่ Admin ให้ถอยกลับไปหน้า Login
if (!isset($_SESSION['user_id']) || $_SESSION['status'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// 2. เชื่อมต่อฐานข้อมูล (ต้องถอยหลัง ../ เพราะอยู่ในโฟลเดอร์ admin)
include_once '../connect.php';

// 3. ดึงข้อมูล Users ทั้งหมด
$sql = "SELECT * FROM users ORDER BY id ASC"; // เรียงตาม ID
$result = mysqli_query($con, $sql);

$fullname = $_SESSION['fullname'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Warp Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body { background-color: #121212; color: #ccc; font-family: 'Segoe UI', sans-serif; }
        
        /* Sidebar & Colors */
        .sidebar { width: 260px; height: 100vh; position: fixed; background: #000; border-right: 1px solid #333; padding: 20px; }
        .text-gold { color: #FFD700 !important; }
        .nav-link { color: #888; padding: 12px; border-radius: 8px; margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { background: rgba(255, 215, 0, 0.15); color: #FFD700; }
        .main-content { margin-left: 260px; padding: 30px; }
        
        /* Admin Cards */
        .admin-card {
            background: #1E1E1E; border: 1px solid #333; border-radius: 10px; padding: 20px;
            border-left: 4px solid #FFD700;
        }
        .admin-card h3 { color: #fff; font-weight: bold; }
        
        /* Custom Table */
        .table-dark-custom { background-color: #1E1E1E; border-radius: 10px; overflow: hidden; }
        .table-dark-custom th { background-color: #252525; color: #FFD700; border-bottom: 2px solid #444; text-transform: uppercase; font-size: 0.85rem;}
        .table-dark-custom td { border-bottom: 1px solid #333; color: #ccc; vertical-align: middle; }
        
        /* Badges Status Color */
        .bg-role-admin { background-color: #FFD700; color: #000; } /* สีทอง */
        .bg-role-user { background-color: #28a745; color: #fff; } /* สีเขียว */
        .bg-role-shipper { background-color: #00d2d3; color: #000; } /* สีฟ้า */
    </style>
</head>
<body>

    <div class="sidebar d-flex flex-column">
        <div class="text-center mb-4">
            <i class="fas fa-shield-alt fa-3x text-gold mb-2"></i>
            <h4 class="text-white">ADMIN <span class="text-gold">PANEL</span></h4>
        </div>
        <ul class="nav flex-column flex-grow-1">
            <li class="nav-item"><a href="#" class="nav-link active"><i class="fas fa-users me-2"></i> จัดการสมาชิก</a></li>
            <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-boxes me-2"></i> จัดการสินค้า</a></li>
            <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-truck me-2"></i> การขนส่ง</a></li>
        </ul>
        <div class="mt-auto">
            <p class="small mb-1">Admin: <?php echo htmlspecialchars($fullname); ?></p>
            <a href="../logout.php" class="btn btn-outline-danger w-100 btn-sm">ออกจากระบบ</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white fw-bold">จัดการสมาชิก (Users)</h2>
            <button class="btn btn-warning text-dark fw-bold"><i class="fas fa-user-plus me-2"></i> เพิ่มสมาชิกใหม่</button>
        </div>

        <div class="card bg-dark border-secondary shadow-lg">
            <div class="card-header border-secondary">
                <h5 class="mb-0 text-white"><i class="fas fa-list me-2 text-gold"></i> รายชื่อสมาชิกทั้งหมด</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover table-dark-custom mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>เบอร์โทร</th>
                                <th>สถานะ (Role)</th>
                                <th class="text-end">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php 
                            // [!!!] วนลูปข้อมูลจากฐานข้อมูล [!!!]
                            if (mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    
                                    // Logic เลือกสีป้ายสถานะ
                                    $badge_class = 'bg-secondary';
                                    if ($row['status'] == 'admin') { $badge_class = 'bg-role-admin'; }
                                    elseif ($row['status'] == 'user') { $badge_class = 'bg-role-user'; }
                                    elseif ($row['status'] == 'shipper') { $badge_class = 'bg-role-shipper'; }

                                    echo "<tr>";
                                        echo "<td>" . $row['id'] . "</td>";
                                        echo "<td class='fw-bold text-white'>" . $row['username'] . "</td>";
                                        echo "<td>" . $row['fullname'] . "</td>";
                                        echo "<td>" . $row['phone'] . "</td>";
                                        
                                        // แสดงป้ายสถานะ
                                        echo "<td><span class='badge $badge_class'>" . strtoupper($row['status']) . "</span></td>";
                                        
                                        // ปุ่มจัดการ (Edit / Delete)
                                        echo "<td class='text-end'>";
                                            echo "<a href='#' class='btn btn-sm btn-outline-primary me-1'><i class='fas fa-edit'></i></a>";
                                            echo "<a href='#' class='btn btn-sm btn-outline-danger'><i class='fas fa-trash'></i></a>";
                                        echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                // ถ้าไม่มีข้อมูล
                                echo "<tr><td colspan='6' class='text-center py-4 text-muted'>ไม่พบข้อมูลสมาชิก</td></tr>";
                            }
                            ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>