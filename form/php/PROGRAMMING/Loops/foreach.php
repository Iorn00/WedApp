<?php
// วิธีที่ 1: ตัวอย่างพื้นฐาน (อาร์เรย์แบบดัชนี)
echo "Method 1: ";
$numbers = [1, 2, 3, 4, 5];
foreach ($numbers as $number) {
    echo $number . " ";
}
// วิธีที่ 2: อาร์เรย์ User Management
echo "<br><br>Method 2:<br>";
$names = [
    'U001' => 'Alice',
    'U002' => 'Bob',
    'U003' => 'Charlie',
    'U004' => 'David',
    'U005' => 'Emma',
    'M500' => 'orn',
];
foreach ($names as $id => $name) {
    echo "$id: $name<br>";
}
/* ID → ชื่อ → foreach → หนึ่งบรรทัดต่อผู้ใช้ */