<?php
$users = [
    ['id'=>'U001', 'name'=>'Alice',
     'role'=>'admin', 'status'=>'active'],
    ['id'=>'U002', 'name'=>'Bob',
     'role'=>'teacher', 'status'=>'active'],
    ['id'=>'U003', 'name'=>'Charlie',
     'role'=>'student', 'status'=>'active'],
    ['id'=>'U004', 'name'=>'David',
     'role'=>'student', 'status'=>'inactive'],
    ['id'=>'U005', 'name'=>'Emma',
     'role'=>'teacher', 'status'=>'inactive'],
];
// ระเบียนที่สาม: ชื่อและสถานะ
echo $users[2]['name'] . "<br>";
echo $users[4]['status'];

/* 
รหัส (ID)    ชื่อ (Name)   บทบาท(Role)    สถานะ (Status)
U001	    Alice	    admin	        active      [0]
U002	    Bob	        teacher	        active      [1]
U003	    Charlie	    student	        active      [2]echo $users[2]['name'] .
U004	    David	    student	        inactive    [3]
U005	    Emma	    teacher	        inactive    [4]echo $users[4]['status'];
*/