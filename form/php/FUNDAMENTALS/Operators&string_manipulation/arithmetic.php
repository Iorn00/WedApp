<?php
header('Content-Type: text/plain; charset=UTF-8');
// คำนวณค่าลงทะเบียน
    $credits = 3;
    $price = 500;
    $fee = $credits * $price;
        echo "1: " . "Fee: $fee\n";
    $fee += 50; // เพิ่มค่าบริการ
        echo "2: " . "With service fee: $fee\n";
    $fee -= 100; // หักส่วนลด
        echo "3: " . "After discount: $fee\n";

// ตัวดำเนินการคำนวณอื่น ๆ
echo "4: " . "Sum: ", 8 + 2, "\n";
echo "5: " . "Difference: ", 8 - 2, "\n";
echo "6: " . "Division: ", 7 / 2, "\n";
echo "7: " . "Remainder: ", 7 % 2, "\n"; // มอด,เศษเหลือ
echo "8: " . "Power: ", 2 ** 3, "\n"; //ยกกำลัง
// เพิ่มค่าและกำหนดค่า
$credits++;
    echo "9: " . "Credits: $credits\n";