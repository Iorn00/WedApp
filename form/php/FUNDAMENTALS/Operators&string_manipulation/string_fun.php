<?php
header('Content-Type: text/plain; charset=UTF-8');
$name = "  Lisa  ";
// ลบช่องว่างหัวท้าย
$name = trim($name);
echo "1: " . "Name: [$name]\n";
// ความยาวและตัวพิมพ์ (ตัวอย่าง ASCII)
echo "2: " . "Bytes: ", strlen($name), "\n";
echo "3: " . strtoupper($name), "\n";
echo "4: " . strtolower($name), "\n";
// ตัดและแทนที่ข้อความ
echo "5: " . substr("PHP101 ", 2, 5),"(PHP101)" , "\n";
echo "6: " . str_replace("SQL", "MySQL", "Learn SQL"), "\n";
// ค้นหาข้อความ ตำแหน่ง 0 ใช้ได้
echo "7: "; var_dump(strpos("PHP101", "PHP"));
// แยกและเชื่อมสตริง
$subjects = explode(",", "PHP,SQL");
echo "8: " . implode(" | ", $subjects), "\n";
// strlen นับไบต์ ไม่ใช่จำนวนอักขระ
echo "9: " . "Thai bytes: ", strlen("ไทย"), "\n";   