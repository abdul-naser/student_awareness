<section class="list-box" id="sec-5" style="display:none;">




 
    
    <button class="printer printHidden" onclick=PrintPage()><img src="images/printer.png" alt=""></button>
    
  
    

    
    
    <!-- title in when print  -->
    <div  class="logo-print ">
    <img class="" src="images/a.png" alt="">
    <h2>قسم الأرشاد والتوعية</h2>
    
        <img class="" src="images/logo-removebg-preview.png" alt="">
        </div>
    <!-- ---------------------------- -->
    
   

    <?php
   $currentYear = date('Y');
   $currentMonth = date('m');
   if($currentMonth >='09' && $currentMonth <= '12') {
       $previousYear = $currentYear + 1;
   }
   else {
       $previousYear = $currentYear - 1;
   }
    ?>
    
    <table   class="main-table" style="margin-top:20px;">
    <caption>احصائيات توزيع البرامج للمؤسسات المساهمة <?php echo $previousYear . '/' . $currentYear; ?> م</caption>

                        <thead >
                            <tr >
                      
                                <th >المؤسسة</th>
                                <th >المجموع الكلي</th>
                                <th >الفصل الدراسي الاول</th>
                                <th >الفصل الدراسي الثاني</th>
                                <th >صحار</th>
                                <th >شناص</th>
                                <th >لوى</th>
                                <th >صحم</th>
                                <th >الخابورة</th>
                                <th >السويق</th>
                            </tr>
                        </thead>
                        <tbody >
    
                        <?php 
    
                        $query = $mysqli->query("SELECT * FROM `enterprise`");
                        while($row = $query->fetch_assoc()):
    
                        ?>
                     
                        <tr  class="hover:bg-cyan-100  cursor-pointer duration-300">
         
    
                      
    <td><?php  echo $row['name_enterprise'] ?></td>
    <td>
    <?php  
    $name_enterprise = $row['name_enterprise']; 

    $condition = ($currentMonth >= 9 && $currentMonth <= 12) 
    ? "$currentYear AND $previousYear" 
    : "$previousYear AND $currentYear";
 
    // $previousYear = $currentYear + 1;
// $query2 = $mysqli->query("SELECT * FROM awareness_programme WHERE name_enterprise = '$name_enterprise' AND YEAR(date) BETWEEN $condition");

$query2 = $mysqli->query("
    SELECT ap.*, s.wilayat AS wilayatSchool
    FROM awareness_programme ap
    INNER JOIN schools s 
        ON ap.school_code = s.code
    WHERE ap.name_enterprise = '$name_enterprise'
      AND YEAR(ap.date) BETWEEN $condition
");


    $noAllProgram = mysqli_num_rows($query2);
    echo $noAllProgram;
    $countFirstSemester = 0;
    $countSecondSemester = 0;
    $countSohar =0;
    $countShinas =0;
    $countLiwa =0;
    $countSaham =0;
    $countKhaboura =0;
    $countSuwaiq =0;




    while($innerRow  = $query2->fetch_assoc()){

    $date = strtotime($innerRow ['date']);
    $mon = date('m',$date);
    if(($mon >= 9 && $mon <= 12) ||  $mon >= 1 && $mon <= 7) {
    if (($mon >= 9 && $mon <= 12) || $mon == 1) { // First semester
        $countFirstSemester++;
    }

    if ($mon >= 2 && $mon <= 7) { // Second semester
        $countSecondSemester++;
    }


    if($innerRow['wilayatSchool'] === 'صــحار') {
        $countSohar++;

    }

    
    if($innerRow['wilayatSchool'] === 'شـناص') {
        $countShinas++;

    }

    
    if($innerRow['wilayatSchool'] === 'لـوى') {
        $countLiwa++;

    }

    
    if($innerRow['wilayatSchool'] === 'صــحم') {
        $countSaham++;

    }

    
    if($innerRow['wilayatSchool'] === 'الخابورة') {
        $countKhaboura++;

    }

    
    if($innerRow['wilayatSchool'] === 'السـويق') {
        $countSuwaiq++;

    }




    }
}
 

   


    $noAllProgram =0;
    ?> 
    </td>
    <td><?php echo $countFirstSemester  ?></td>
    <td><?php echo $countSecondSemester  ?></td>
    <td><?php echo $countSohar  ?></td>
    <td><?php echo $countShinas  ?></td>
    <td><?php echo $countLiwa  ?></td>
    <td><?php echo $countSaham  ?></td>
    <td><?php echo $countKhaboura  ?></td>
    <td><?php echo $countSuwaiq  ?></td>


    
    
    
                        <?php 
                    endwhile; ?>
                        </tbody>
                </tr>
                    </table>
    
    
    
   
    
    </section>