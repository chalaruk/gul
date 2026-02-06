<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$role = $_SESSION['role'];
$name = $_SESSION['name'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าหลัก - ระบบการศึกษา</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="navbar-brand">
                📚 ระบบการศึกษา
            </div>
            <div class="navbar-user">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($name, 0, 2)); ?>
                </div>
                <div>
                    <div style="font-weight: 600;"><?php echo $name; ?></div>
                    <span class="badge <?php echo $role == 'teacher' ? 'badge-teacher' : 'badge-student'; ?>">
                        <?php echo $role == 'teacher' ? '👨‍🏫 ครู' : ($role == 'admin' ? '👑 Admin' : '👨‍🎓 นักเรียน'); ?>
                    </span>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <div class="welcome-card">
                <h1>ยินดีต้อนรับ, <?php echo $name; ?></h1>
                <p>เลือกเมนูที่ต้องการใช้งาน</p>
            </div>

            <div class="menu-grid">
                <!-- รายวิชา -->
                <a href="admin_subjects.php" class="menu-card">
                    <div class="menu-icon icon-primary">
                        📖
                    </div>
                    <h3>รายวิชา/หลักสูตร</h3>
                    <p>จัดการรายวิชาและหลักสูตรการเรียน</p>
                </a>

                <?php if ($role == 'teacher'): ?>
                    <!-- บันทึกเกรด -->
                    <a href="enter_grade.php" class="menu-card">
                        <div class="menu-icon icon-success">
                            ✅
                        </div>
                        <h3>บันทึกเกรดและประเมินผล</h3>
                        <p>บันทึกและประเมินผลการเรียนของนักเรียน</p>
                    </a>

                    <!-- ออกข้อสอบ -->
                    <a href="create_assignment.php" class="menu-card">
                        <div class="menu-icon icon-warning">
                            📝
                        </div>
                        <h3>ออกข้อสอบ/สั่งการบ้าน</h3>
                        <p>สร้างข้อสอบและมอบหมายการบ้าน</p>
                    </a>

                    <!-- ตรวจงาน -->
                    <a href="check_submissions.php" class="menu-card">
                        <div class="menu-icon icon-primary">
                            🔍
                        </div>
                        <h3>ตรวจงาน/เช็คการส่งงาน</h3>
                        <p>ตรวจสอบและให้คะแนนงานของนักเรียน</p>
                    </a>
                <?php else: ?>
                    <!-- ดูผลการเรียน -->
                    <a href="enter_grade.php" class="menu-card">
                        <div class="menu-icon icon-success">
                            📊
                        </div>
                        <h3>ดูผลการเรียน</h3>
                        <p>ตรวจสอบคะแนนและผลการเรียน</p>
                    </a>

                    <!-- ส่งการบ้าน -->
                    <a href="submit_work.php" class="menu-card">
                        <div class="menu-icon icon-warning">
                            📤
                        </div>
                        <h3>ดูข้อสอบและส่งการบ้าน</h3>
                        <p>ดูข้อสอบและส่งงานที่ได้รับมอบหมาย</p>
                    </a>
                <?php endif; ?>

                <!-- Report -->
                <a href="export_report.php" class="menu-card">
                    <div class="menu-icon icon-danger">
                        📈
                    </div>
                    <h3>Report / Export ข้อมูล</h3>
                    <p>ดูรายงานและส่งออกข้อมูล</p>
                </a>
            </div>

            <a href="logout.php" class="logout-btn">
                🚪 ออกจากระบบ
            </a>
        </div>
    </div>
</body>
</html>
