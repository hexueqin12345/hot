<?php
header("Content-Type: text/html; charset=utf-8");

// 获取表单提交的数据
$username = $_POST['username'] ?? '';
$phone = $_POST['phone'] ?? '';
$comment = $_POST['comment'] ?? '';

// 验证数据不为空
if (empty($username) || empty($phone)) {
    echo "<script>alert('姓名和电话不能为空！'); window.location.href='callme.html';</script>";
    exit;
}

// 1. 保存到原始的文本文件（保留原有功能）
$file = fopen("data.txt", "a");
$time = date("Y-m-d H:i:s");
$content = "姓名：{$username} | 电话：{$phone} | 留言：{$comment} | 预约时间：{$time}\r\n";
fwrite($file, $content);
fclose($file);

// 2. 同步到管理系统的预约数据文件 reserve_data.txt
$reserveFile = "reserve_data.txt";
// 读取现有预约数据
$existingData = file_exists($reserveFile) ? json_decode(file_get_contents($reserveFile), true) : [];
// 生成预约编号（R + 3位自增数字）
$newId = "R" . str_pad(count($existingData) + 1, 3, "0", STR_PAD_LEFT);
// 组装新预约数据
$newReserve = [
    "id" => $newId,
    "name" => $username,
    "phone" => $phone,
    "time" => $time,
    "store" => "贵阳总店", // 可根据需求改为用户选择的门店，这里默认
    "msg" => $comment
];
// 追加新数据并保存
$existingData[] = $newReserve;
file_put_contents($reserveFile, json_encode($existingData, JSON_UNESCAPED_UNICODE));

// 提示成功并跳转
echo "<script>alert('预约提交成功！'); window.location.href='callme.html';</script>";
?>