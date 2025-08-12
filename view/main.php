<?php
include '../conn.php';
session_start();

if (!isset($_SESSION['student_awarenesLS'])) {
    header('location: index.php');
    exit;
}

$code = $_SESSION['code'];


?>



<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <link rel="icon" href="images/teaching.png" type="image/x-icon">


    <title>الرئيسية</title>
</head>
<body>

    <header>
        <div class="header-type">

<div class="type-rl right" id="hireBox">
    <!-- <ion-icon name="grid-outline"></ion-icon> -->
    <h4>البرنامج التوعوي "التوعية الطلابية مسؤولية الجميع"</h4>
</div>


<div class="type-rl " >
    <h4>قسم الأرشاد والتوعية</h4>
</div>


<div class="type-rl left">
    <h4>
    <?php echo $_SESSION['school_name'];?>
</h4>




</div>


</div>
</header>

<!-- popup box start -->
<div class="popup-outer" >
            <div class="popup-box">
                <i id="close" class="close"><ion-icon name="close-outline"></ion-icon></i>
                <div class="profile-text">
                <img class="" src="images/logo-removebg-preview.png" alt="">

                    <h4>البرنامج التوعوي "التوعية الطلابية مسؤولية الجميع"</h4>
                    <p>يشتمل البرنامج التوعوي الشامل على عدة محاضرات توعوية يقدمها مختصين من مؤسسات القطاع الحكومي والخاص وفق مراسلات خاصة للمؤسسات والمدارس وكشوفات واستمارات معدة والتي تتوافق موضوعاتها مع احتياجات الطلبة وميولهم ورغباتهم وسماتهم الشخصية مستفيدا من إمكانات المجتمع المحلي مع مراعاة البيئة المدرسية , حيث تقوم المدارس باتباع الاجراءات المساندة المرفقة مع البرنامج لتسهل تفعيلة بالطريقة المناسبة وفق المطلوب.</p>
<br>
                    <h4>أهداف البرنامج</h4>
                    <p>تفعيل المشاركة المجتمعية ودورها في مساعدة المدرسة على أداء رسالتها السامية لتنشئة الطلبة تنشئة متكاملة في مختلف مناحي الحياة</p>
                </div>
                <form action="#">
                    <div class="button">
                        <!-- <button id="close" class="cancel">أغلاق</button> -->
                    </div>
                </form>
            </div>
        </div>

        <!-- END popup box start -->


  <style>
.submit-btn {
    display: inline-block;
    margin: 30px  !important;
    background-color: red;
    text-decoration: none; /* Removes underline */
    color: white; /* Ensures text is visible */
    border-radius: 5px;
}

.submit-btn:hover {
    background-color: darkred; /* Changes background on hover */
    text-decoration: none; /* Ensures underline does not appear */
}

  </style>

<section class="body-section">

<div style="display: flex; justify-content: space-between;">
    <div>
    <img class="ļogo printHidden" src="../images/a.png" alt="">
    <img class="ļogo printHidden" src="../images/logo-removebg-preview.png" alt="">
    </div>
    <div >
    <a href="logout.php" class=" submit-btn" >خروج</a>
</div>
    </div>

<?php  include 'list.php' ?>



</section>
</body>
</html>

<script src="script.js?v=<?php echo time(); ?>"></script>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>




