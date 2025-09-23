<?php

// عند الضغط على زر الارسال
if (isset($_POST['save_Docum'])) {
    // استلام رقم المراسلة
    $number_email = $_POST['number_email'];

   if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $file_name = $_FILES['file']['name'];
        $ext = pathinfo($file_name, PATHINFO_EXTENSION); // الامتداد فقط
        $new_name = time() . "." . $ext;                 // اسم جديد
        $target_dir = "uploads/";
        $target_file = $target_dir . $new_name;          // المسار الكامل للحفظ

        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            // ادخال البيانات في قاعدة البيانات
            $stmt = $mysqli->prepare("INSERT INTO email_document (number_email, file) VALUES (?, ?)");
            $stmt->bind_param("ss", $number_email, $new_name);

            if ($stmt->execute()) {
                // بعد الارسال الناجح
                echo "<script> window.location.href='home.php'</script>";
                exit();
            } else {
                echo "خطأ في الحفظ: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "فشل في رفع الملف!";
        }
    } else {
        echo "يرجى اختيار ملف!";
    }
}
?>


<section id="sec-6" style="display:none;">

    <style>
        .active {
            display: block;
        }

        .hidden {
            display: none;

        }
    </style>

    <span class="printer printHidden" id="toggleBtnDoc" style="display: block; margin:40px 20px 0px 0px;"><img src="images/add.png" alt=""></span>


    <div id="tableDocum" class="list-box active">
<div id="popup" class="preview-popup">
    <img src="" alt="معاينة">
</div>



        <table class="main-table " style="margin-top:20px;">
            <thead>
                <tr>
                    <th>رقم المراسلة</th>
                    <th>صورة المخاطبة</th>
                </tr>
            </thead>
            <tbody>

                <?php

                $query = $mysqli->query("
    SELECT * 
    FROM `email_document` 
  
");
                while ($row = $query->fetch_assoc()):

                ?>
                    <tr>
                        <td><?php echo $row['number_email'] ?></td>
      <td>
            <a href="uploads/<?php echo htmlspecialchars($row['file']); ?>" 
               target="_blank" 
               class="preview-link"
               data-img="uploads/<?php echo htmlspecialchars($row['file']); ?>">
               عرض الصورة
            </a>
        </td>

                    </tr>
                <?php endwhile; ?>

        </table>
    </div>


    <div class="register-box hidden" id="formDocum">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="user-box">
                <input type="number" name="number_email">
                <label>رقم المراسلة</label>
            </div>

            <div class="user-box">
                <input type="file" name="file" required>
            </div>

            <input type="submit" name="save_Docum" value="أرسال">


        </form>
    </div>


</section>


<script>
    document.querySelector('#toggleBtnDoc').addEventListener('click', function() {
        const tableDocum = document.getElementById('tableDocum');
        const formDocum = document.getElementById('formDocum');

        if (tableDocum.classList.contains('active')) {
            tableDocum.classList.remove('active');
            formDocum.classList.add('active');
            tableDocum.classList.add('hidden');
            formDocum.classList.remove('hidden');


            this.innerHTML = '<img src="images/back.png" alt="">';
        } else {
            formDocum.classList.remove('active');
            tableDocum.classList.add('active');

            formDocum.classList.add('hidden');
            tableDocum.classList.remove('hidden');
            this.innerHTML = '<img src="images/add.png" alt="">';
        }
    }); 
</script>


<style>
.preview-popup {
  position: absolute;
  display: none;
  border: 1px solid #ccc;
  background: #fff;
  padding: 5px;
  z-index: 9999;
}
.preview-popup img {
  max-width: 600px;
  height: auto;
}
</style>

<script>
const popup = document.getElementById("popup");
const popupImg = popup.querySelector("img");

// كل الروابط اللي لها معاينة
document.querySelectorAll(".preview-link").forEach(link => { 
    link.addEventListener("mousemove", (e) => {
        const imgSrc = link.getAttribute("data-img");
        popupImg.src = imgSrc;
        popup.style.display = "block";
        popup.style.top = (e.pageY + 15) + "px"; // تحت المؤشر
        popup.style.left = (e.pageX + 15) + "px"; // يمين المؤشر
    });
    link.addEventListener("mouseleave", () => {
        popup.style.display = "none";
    });
});
</script>