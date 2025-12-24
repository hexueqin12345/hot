<?php
header("Content-Type: text/html; charset=utf-8");
$username = $_POST['logname'] ?? '';
$password = $_POST['logpwd'] ?? '';
$userFile = file_get_contents('user.txt') ?? '';

if (strpos($userFile, "用户名：{$username} | 密码：{$password}") !== false) {
    echo "<script>alert('登录成功！'); window.location.href='index.html';</script>";
} else {
    echo "<script>alert('用户名或密码错误！'); window.history.back();</script>";
}
?>