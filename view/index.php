<?php
include '../conn.php';
session_start();

if (isset($_SESSION['student_awarenesLS'])) {
    header('location: main.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = trim($_POST['code']);
    $civilID = trim($_POST['civilID']);

    $sql = "SELECT * FROM schools WHERE code = ? AND (civil_no1 = ? OR civil_no2 = ? OR civil_no3 = ? OR civil_no4 = ?)";

    // Check database connection
    if (!$mysqli) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Prepare the SQL statement
    $stmt = $mysqli->prepare($sql);
    
    if ($stmt) {
        // Bind all five parameters
        $stmt->bind_param("sssss", $code, $civilID, $civilID, $civilID, $civilID);
        
        // Execute the statement
        $stmt->execute();
        
        // Get the result
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            
            $_SESSION['student_awarenesLS'] = true;  // Store authentication flag
            $_SESSION['code'] = $code;
            $_SESSION['school_name'] = $row['name'];
            
            header('location: main.php');
            exit;
        } else {
            echo "<script>alert('بيانات غير صحيحة. الرجاء المحاولة مرة أخرى.');</script>";
        }

        $stmt->close();
    }
    
    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
    <link rel="icon" href="images/teaching.png" type="image/x-icon">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <title>تسجيل الدخول</title>
</head>
<body>
    <div class="container">
        <form action="" method="post">
            <div class="login-box">
                <div class="image-logo">
                    <img src="../images/a.png" alt="">
                    <img src="../images/logo.jpg" alt="">
                </div>
                <h3>دائرة التوجيه المهني والإرشاد الطلابي - قسم الإرشاد والتوعية</h3>
                <h3>البرنامج التوعوي "التوعية الطلابية مسؤولية الجميع"</h3>
                <div class="row">
                    <input type="text" name="code" required placeholder="ضع رمز المدرسة">
                    <input type="password" name="civilID" required placeholder="ضع الرقم المدني">
                </div>
                <button class="submit-btn">دخول</button>
            </div>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>
