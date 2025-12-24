<?php
header("Content-Type: application/json; charset=utf-8");
$dataType = $_POST['type'] ?? ''; // 数据类型：member/store/dish/reserve/user
$formData = $_POST['data'] ?? [];

// 定义各类型数据的存储文件
$fileMap = [
    'member' => 'member_data.txt',
    'store' => 'store_data.txt',
    'dish' => 'dish_data.txt',
    'reserve' => 'reserve_data.txt',
    'user' => 'user_data.txt'
];

if (!isset($fileMap[$dataType]) || empty($formData)) {
    echo json_encode(['code' => 0, 'msg' => '参数错误']);
    exit;
}

$file = $fileMap[$dataType];
// 读取现有数据
$existingData = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
// 生成唯一编号（简单自增）
$newId = count($existingData) + 1;
$prefix = [
    'member' => 'V',
    'store' => 'B',
    'dish' => 'C',
    'reserve' => 'R',
    'user' => 'A'
][$dataType];
$formData['id'] = $prefix . str_pad($newId, 3, '0', STR_PAD_LEFT);
// 新增数据
$existingData[] = $formData;
// 保存到文件
file_put_contents($file, json_encode($existingData, JSON_UNESCAPED_UNICODE));

echo json_encode(['code' => 1, 'msg' => '新增成功', 'data' => $formData]);
?>