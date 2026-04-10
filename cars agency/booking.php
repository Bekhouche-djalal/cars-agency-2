<?php
// اتصال بقاعدة البيانات
$conn = mysqli_connect("localhost", "root", "", "akli");
if(!$conn){
    die("❌ خطأ في الاتصال بقاعدة البيانات");
}

// تأكد من وجود id في الرابط
if(isset($_GET["id"])){
    $car_id = intval($_GET["id"]);
} else {
    die("❌ Car ID missing in URL");
}

// جلب معلومات السيارة
$res = mysqli_query($conn, "SELECT * FROM cars WHERE id=$car_id");
if(!$res || mysqli_num_rows($res) == 0){
    die("❌ Car not found");
}
$car = mysqli_fetch_assoc($res);

// متغيرات الرسائل
$errors = [];
$success = "";

if(isset($_POST["confirm"])){

    // جلب البيانات من الفورم
    $firstname = trim($_POST["firstName"]);
    $lastname = trim($_POST["lastName"]);
    $phoneNumber = trim($_POST["phoneNumber"]);
    $licenseNumber = trim($_POST["licenseNumber"]);
    $startDate = $_POST["startDate"];
    $endDate = $_POST["endDate"];

    // Validation
    if(!ctype_alpha(str_replace(' ', '', $firstname))){
        $errors['firstName'] = "❌ الاسم الأول: حروف فقط";
    }
    if(!ctype_alpha(str_replace(' ', '', $lastname))){
        $errors['lastName'] = "❌ الاسم الأخير: حروف فقط";
    }
    if(!ctype_digit($phoneNumber)){
        $errors['phoneNumber'] = "❌ رقم الهاتف: أرقام فقط";
    }
    if($startDate >= $endDate){
        $errors['endDate'] = "❌ تاريخ الانتهاء يجب أن يكون بعد تاريخ البداية";
    }

    // إذا ماكانش أخطاء، نسجل في قاعدة البيانات
 if(empty($errors))
{
        // حساب عدد الأيام
                                         $carData = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT quantite FROM cars WHERE id='$car_id'"));

$quantite = $carData['quantite'];

// نحسب عدد الحجوزات المتداخلة
$check = mysqli_query($conn,
"SELECT COUNT(*) as total FROM bookings
 WHERE car_id='$car_id'
 AND (s_date <= '$endDate' AND e_date >= '$startDate')");

$data = mysqli_fetch_assoc($check);
$booked = $data['total'];

$available = $quantite - $booked;
                             // ❌ إذا ماكانش سيارات
                               if($available <= 0){
                                  $errors['availability'] = "❌ لا توجد سيارات متاحة لهذا التاريخ";
                              }
                              else 
                         {

                                    

                            // INSERT
                             $query = "INSERT INTO bookings(first_name, car_id, last_name, phone, parmit, s_date, e_date)
                               VALUES ('$firstname', '$car_id', '$lastname', '$phoneNumber', '$licenseNumber', '$startDate', '$endDate')";

                               if(mysqli_query($conn, $query)){
                                  $success = "✅ تم الحجز بنجاح";
                                } else {
                                  $errors['db'] = "❌ " . mysqli_error($conn);
                                  }
                         }
    
      
}}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Your Car - Car Agency</title>
<link rel="stylesheet" href="booking.css">
</head>
<body>

<div class="booking-page-container">
    <div class="booking-form-wrapper">
        <h1>Complete Your <span class="red-text">Booking</span></h1>

        <!-- Car Info -->
        <div class="car-info">
            <p><strong>Vehicle: </strong> <?php echo htmlspecialchars($car["name"]); ?></p>
            <p><strong>Daily Price: </strong> $<?php echo htmlspecialchars($car["price"]); ?> per day</p>
        </div>

        <!-- عرض رسالة النجاح -->
        <?php
        if($success != ""){
            echo "<div class='success-message-box'><p>$success</p></div>";
        }
        ?>

        <!-- Booking Form -->
        <form class="booking-form" method="POST" action="">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="firstName" class="<?php echo isset($errors['firstName']) ? 'input-error' : ''; ?>" required>
                <?php if(isset($errors['firstName'])) echo "<span class='error-text'>".$errors['firstName']."</span>"; ?>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="lastName" class="<?php echo isset($errors['lastName']) ? 'input-error' : ''; ?>" required>
                <?php if(isset($errors['lastName'])) echo "<span class='error-text'>".$errors['lastName']."</span>"; ?>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phoneNumber" class="<?php echo isset($errors['phoneNumber']) ? 'input-error' : ''; ?>" required>
                <?php if(isset($errors['phoneNumber'])) echo "<span class='error-text'>".$errors['phoneNumber']."</span>"; ?>
            </div>
            <div class="form-group">
                <label>Driver's License Number</label>
                <input type="text" name="licenseNumber" required>
            </div>
            <div class="form-group">
                <label>Start Date</label>
                <input type="date" name="startDate" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label>End Date</label>
                <input type="date" name="endDate" class="<?php echo isset($errors['endDate']) ? 'input-error' : ''; ?>" required min="<?php echo date('Y-m-d'); ?>">
                <?php if(isset($errors['endDate'])) echo "<span class='error-text'>".$errors['endDate']."</span>"; ?>
            </div>
            <div class="form-actions">
                <input type="submit" name="confirm" class="btn-confirm" value="Confirm Booking">
                <button type="button" class="btn-back" onclick="window.location.href='index.php#cars'">Back to Cars</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>