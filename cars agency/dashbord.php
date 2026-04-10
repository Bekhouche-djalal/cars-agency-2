<?php
session_start();

if(!isset($_SESSION['email'])) {
    header("Location: page1.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "akli");
if(!$conn){
    die("error");
}

// جلب الحجوزات
$res = mysqli_query($conn,
"SELECT bookings.*, cars.name, cars.price, cars.quantite
 FROM bookings 
 JOIN cars ON bookings.car_id = cars.id
 ORDER BY bookings.id DESC");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - وكالة السيارات</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
   
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <span>Car</span> Agency
        </div>
        <nav class="nav">
            <a href="#dashboard" class="nav-link active" onclick="scrollToSection(event, 'dashboard')">
                📊 لوحة التحكم
            </a>
            <a href="#add-car" class="nav-link" onclick="scrollToSection(event, 'add-car')">
                🚗 إضافة سيارة
            </a>
            <a href="#bookings" class="nav-link" onclick="scrollToSection(event, 'bookings')">
                📅 الحجوزات
            </a>
        </nav>
        <a href="index.html" class="logout">🚪 تسجيل الخروج</a>
    </aside>

    <!-- MAIN -->
    <main class="main">
        <header class="header">
            <h1>لوحة تسيير الموقع</h1>
            <div class="user">👤 المدير</div>
        </header>

        <!-- DASHBOARD SECTION -->
        <section class="section" id="dashboard">
            <h2 class="section-title">📊 لوحة التحكم</h2>
            <div class="stats">
                <div class="stat">
                    <div class="stat-header">👥 عدد العملاء</div>
                    <div class="stat-value">156</div>
                </div>
                <div class="stat">
  

                    <div class="stat-header">🚗 السيارات المتوفرة </div>
                    <div class="stat-value"></div>
                    
                </div>
                <div class="stat">
                    <div class="stat-header">📅 الحجوزات النشطة</div>
                    <div class="stat-value">12</div>
                </div>
                <div class="stat">
                    <div class="stat-header">💰 إجمالي المداخيل</div>
                    <div class="stat-value">45,230 $</div>
                </div>
            </div>
        </section>

        <!-- ADD CAR SECTION -->
        <section class="section" id="add-car">
            <h2 class="section-title">🚗 إضافة سيارة</h2>
            <div class="card">
                <h3>إضافة سيارة جديدة</h3>
                <form method="POST" action="dashbord.php" enctype="multipart/form-data" class="form">
                    <div class="form-group">
                        <label>اسم السيارة</label>
                        <input type="text" name="name" placeholder="مثال: BMW M4" required>
                    </div>
                    <div class="form-group">
                        <label>السعر ($)</label>
                        <input type="number" name="price" placeholder="95000" required>
                    </div>
                    <div class="form-group">
                        <label>الكمية المتوفرة</label>
                        <input type="number" name="quantity" min="1" placeholder="5" required>
                    </div>
                    <div class="form-group">
                        <label>صورة السيارة</label>
                        <input type="file" name="image" accept="image/*" required>
                    </div>
                    <input type="submit" class="btn" name="add">إضافة
                </form>
            </div>
            <?php
            if(isset($_POST['add'])){
                $namev = $_POST['name'];
                $pricev = $_POST['price'];
                $quantityv = $_POST['quantity'];
                $imagev = '';

                // التعامل مع رفع الصورة
                if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
                    // إنشاء المجلد إذا لم يكن موجود
                    $uploadDir = 'image/';
                    if(!is_dir($uploadDir)){
                        @mkdir($uploadDir, 0777, true);
                    }
                    
                    // اسم فريد للصورة
                    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $imageName = time() . '.' . $ext;
                    $imagePath = $uploadDir . $imageName;
                    
                    // نقل الملف
                    if(move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)){
                        $imagev = $imageName;
                        chmod($imagePath, 0644);
                    } else {
                        echo "❌ خطأ في رفع الصورة";
                        exit;
                    }
                } else {
                    echo "❌ يرجى اختيار صورة";
                    exit;
                }

                $sql = "INSERT INTO cars (name, price, image, quantite) VALUES ('$namev', '$pricev', '$imagev', '$quantityv')";
                if(mysqli_query($conn, $sql)){
                    echo "✅ تمت إضافة السيارة بنجاح!";
                } else {
                    echo "❌ خطأ: " . mysqli_error($conn);
                }
            }
            ?>
<div class="card">
                <h3>السيارات</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>الصورة</th>
                            <th>السيارة</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                      
                    </tbody>
                </table>
            </div>
        </section>

        <!-- BOOKINGS SECTION -->
        <section class="section" id="bookings">
            <h2 class="section-title">📅 الحجوزات</h2>
            <div class="card">
                <h3>الحجوزات</h3>
                <div class="bookings">
                    <?php while($b = mysqli_fetch_assoc($res)){

    // حساب الأيام
    $start = strtotime($b["s_date"]);
    $end = strtotime($b["e_date"]);

    $days = ($end - $start) / (60*60*24);
    if($days < 1){
        $days = 1;
    }

    // السعر
    $total = $days * $b["price"];

    // حساب الحالة حسب quantite
    $check = mysqli_query($conn,
    "SELECT COUNT(*) as total 
     FROM bookings 
     WHERE car_id='{$b['car_id']}'
     AND (s_date <= '{$b['e_date']}' AND e_date >= '{$b['s_date']}')");

    $data = mysqli_fetch_assoc($check);
    $booked = $data['total'];

    $available = $b['quantite'] - $booked;

    if($available <= 0){
        $status = "<span class='badge red'> Full</span>";
    } 
    else {
        $status = "<span class='badge green'> Available</span>";
    }
?>
                    <div class="booking">
                        <div class="booking-info">
                            <p><strong>العميل:</strong> <?php echo $b['first_name']; ?></p>
                            <p><strong>السيارة:</strong>  <?php echo $b['name']; ?></p>
                            <p><strong>التاريخ:</strong>  <?php echo $b['s_date']; ?> → <?php echo $b['e_date']; ?></p>
                            <p><strong>المدة:</strong> <?php echo $days; ?> أيام</p>
                            <p><strong>السعر:</strong> <?php echo $total; ?> $</p>
                            <span class="badge confirmed">✓ مؤكد</span>
                            <?php echo $status; ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
