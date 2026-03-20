<?php
if (isset($_POST['CustomerID']) && isset($_POST['Name'])):
    require 'connect.php';

    $sql = "INSERT INTO officer (officerID, officerName,femaleormale ) 
            VALUES (:officerID, officerName, officerLasrname,femaleormale)";

    $stmt = $conn->prepare($sql);
    $stmt->bindparam(':officerID', $_POST['officerID']);
    $stmt->bindparam(':officerName', $_POST['oficerName']);
    $stmt->bindparam(':officerLastname', $_POST['officerLastname']);

    if ($stmt->execute()):
        echo "<script>
                alert('เพิ่มข้อมูลสำเร็จ!');
                window.location.href='index_stu.php';
              </script>";
    else :
        echo "<script>alert('เกิดข้อผิดพลาดในการเพิ่มข้อมูล');</script>";
    endif;
    $conn = null;
endif;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>เพิ่มข้อมูลเจ้าหน้าที่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>เพิ่มข้อมูลลูกค้าใหม่</h2>
        <form action="addofficer.php" method="post" class="card p-4 shadow-sm">
            <label>รหัสเจ้าหน้าที่:</label>
            <input type="text" name="officerID" placeholder="เช่น C006" class="form-control mb-2" required>

            <label>ชื่อ:</label>
            <input type="text" name="officerName" placeholder="Name" class="form-control mb-2" required>

            <label>นามสกล:</label>
            <input type="officerLastname" name="Birthdate" class="form-control mb-2">




            <div class="mt-3">
                <input type="submit" value="บันทึกข้อมูล" class="btn btn-success">
                <a href="index_stu.php" class="btn btn-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</body>

</html>