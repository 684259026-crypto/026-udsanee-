<?php
require_once('connect.php');

if (isset($_POST['officerID'])) {
    $sql = "UPDATE officer SET 
            officerName = :Name, 
            officerLastname = :Lastname,
            femaleormale = :female or male, 
           
            WHERE officerID = :ID";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam('officerName', $_POST['NamofficerNamee']);
    $stmt->bindParam(':officerLastname', $_POST['officerLastname']);
    $stmt->bindParam(':femaleormale', $_POST['femaleormale']);
    $stmt->bindParam(':ID', $_POST['officerID']);

    echo '
    <script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';

    if ($stmt->execute()) {
        echo '
        <script>
        $(document).ready(function(){
            swal({
                title: "สำเร็จ!",
                text: "แก้ไขข้อมูลเรียบร้อยแล้ว",
                type: "success",
                timer: 2000,
                showConfirmButton: false
              }, function(){
                    window.location.href = "index_stu.php";
              });
        });
        </script>';
    }
}
