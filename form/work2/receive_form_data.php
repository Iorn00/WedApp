<?php
    header("Content-Type: text/plain; charset=UTF-8");
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $key = 'name_post';
            }else {
                $data = $_GET;
                $key = 'name_get';
        }
    $name = $data[$key];
    var_dump($name);
?>