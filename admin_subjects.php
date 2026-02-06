<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$role = $_SESSION['role'];
$name = $_SESSION['name'];

// ถ้าเป็นครูและมีการกดปุ่มสร้าง
if ($role == 'teacher' && isset($_POST['add_subject'])) {
    $subject_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    mysqli_query($conn, "INSERT INTO subjects (name) VALUES ('$subject_name')");
    $success_message = "สร้างหลักสูตรสำเร็จ!";
}

// ดึงข้อมูลวิชามาโชว์
$result = mysqli_query($conn, "SELECT * FROM subjects ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายวิชา - ระบบการศึกษา</title>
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
                        <?php echo $role == 'teacher' ? '👨‍🏫 ครู' : '👨‍🎓 นักเรียน'; ?>
                    </span>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <div class="welcome-card">
                <h1>📖 รายวิชา/หลักสูตร</h1>
                <p>จัดการและดูรายวิชาทั้งหมด</p>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    ✅ <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <!-- สร้างวิชาใหม่ (เฉพาะครู) -->
            <?php if ($role == 'teacher'): ?>
                <div class="content-card">
                    <h2>➕ สร้างหลักสูตรใหม่</h2>
                    <form method="post">
                        <div class="form-group">
                            <label for="subject_name">ชื่อวิชา</label>
                            <input type="text" id="subject_name" name="subject_name" class="form-control" 
                                   placeholder="เช่น คณิตศาสตร์ ม.1" required>
                        </div>
                        <button type="submit" name="add_subject" class="btn btn-primary">
                            💾 บันทึกวิชาใหม่
                        </button>
                    </form>
                </div>
            <?php endif; ?>

            <!-- รายวิชาทั้งหมด -->
            <div class="content-card">
                <h2>📚 รายวิชาทั้งหมด</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ลำดับ</th>
                                <th>ชื่อวิชา</th>
                                <th>สถานะ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 1;
                            while($row = mysqli_fetch_assoc($result)): 
                            ?>
                                <tr>
                                    <td><?php echo $count++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                    <td><span class="badge badge-success">✅ เปิดสอน</span></td>
                                </tr>
                            <?php endwhile; ?>
                            
                            <?php if (mysqli_num_rows($result) == 0): ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; padding: 2rem; color: #6b7280;">
                                        ยังไม่มีรายวิชาในระบบ
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="margin-top: 2rem;">
                <a href="admin_menu.php" class="btn btn-sm btn-info">
                    ← กลับหน้าหลัก
                </a>
                <a href="logout.php" class="logout-btn">
                    🚪 ออกจากระบบ
                </a>
            </div>
        </div>
    </div>
</body>
</html>
