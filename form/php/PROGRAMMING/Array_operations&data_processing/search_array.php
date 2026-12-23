<?php
$names = ['Alice', 'Bob', 'Charlie', 'David', 'Emma'];
$roles = ['U001'=>'admin', 'U002'=>'teacher',
          'U003'=>'student', 'U004'=>'student',
          'U005'=>'teacher'];
// 1. หาดัชนีที่ตรงกัน
$index = array_search('Charlie', $names, true);
echo 'Index: ' . ($index !== false ? $index : 'Not found');
echo '<br>';
// 2. ตรวจว่ามีค่าหรือไม่
$found = in_array('Emma', $names, true);
echo 'Emma exists: ' . ($found ? 'Yes' : 'No') . '<br>';
// 3. ตรวจว่ามีคีย์หรือไม่
$found = array_key_exists('U005', $roles);
echo 'U005 exists: ' . ($found ? 'Yes' : 'No');