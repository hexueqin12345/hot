<?php
header("Content-Type: text/html; charset=utf-8");
$username = $_POST['regname'] ?? '';
$password = $_POST['regpwd'] ?? '';

if (!empty($username) && !empty($password)) {
    // 把注册信息保存到user.txt
    $userData = "用户名：{$username} | 密码：{$password}\r\n";
    file_put_contents('user.txt', $userData, FILE_APPEND);
    echo "<script>alert('注册成功！请登录'); window.location.href='callme.html';</script>";
} else {
    echo "<script>alert('用户名和密码不能为空！'); window.history.back();</script>";
}
?>