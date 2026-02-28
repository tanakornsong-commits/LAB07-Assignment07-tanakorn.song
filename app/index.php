<?php
$servername = "db-server";
$username = "app_user";
// ดึงรหัสผ่านจากไฟล์ Secret อัตโนมัติ
$password = trim(file_get_contents('/run/secrets/db_user_pass'));
$dbname = "event_db";

// เชื่อมต่อฐานข้อมูล
$conn = new mysqli($servername, $username, $password, $dbname);

// เช็คการเชื่อมต่อ
if ($conn->connect_error) {
  die("การเชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

// ดึงข้อมูลจากตาราง students
$sql = "SELECT * FROM students";
$result = $conn->query($sql);

echo "<h2 style='font-family: sans-serif;'>ข้อมูลนักศึกษา (Event Registration)</h2>";
echo "<table border='1' cellpadding='10' cellspacing='0' style='font-family: sans-serif; border-collapse: collapse;'>";

if ($result && $result->num_rows > 0) {
  // สร้างหัวตารางอัตโนมัติตามฐานข้อมูล
  echo "<tr style='background-color: #f2f2f2;'>";
  while ($field = $result->fetch_field()) {
      echo "<th>" . htmlspecialchars($field->name) . "</th>";
  }
  echo "</tr>";

  // แสดงผลข้อมูลทุกแถว
  while($row = $result->fetch_assoc()) {
    echo "<tr>";
    foreach ($row as $data) {
        echo "<td>" . htmlspecialchars($data) . "</td>";
    }
    echo "</tr>";
  }
} else {
  echo "<tr><td>ไม่พบข้อมูล (อย่าลืมเข้าไป Import ไฟล์ SQL ใน phpMyAdmin นะครับ)</td></tr>";
}
echo "</table>";

$conn->close();
?>