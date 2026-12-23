<?php
// วิธีที่ 1: ตัวอย่างพื้นฐาน (ไม่ใช้อาร์เรย์)
echo "Method 1: ";
$i = 1;
do {
    echo $i . " ";
    $i++;
} while ($i <= 5);
// วิธีที่ 2: อาร์เรย์ User Management
echo "<br><br>Method 2:<br>";
$names = ['Alice', 'Bob', 'Charlie', 'David', 'Emma', 'orn'];
$i = 0;
// ทราบว่าชุดข้อมูลไม่ว่าง
do {
    echo $names[$i] . "<br>";
    $i++;
} while ($i < count($names));

/* แสดงชื่อ → เพิ่มดัชนี → ตรวจเงื่อนไข */