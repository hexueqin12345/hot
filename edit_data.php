<?php
header("Content-Type: application/json; charset=utf-8");
$dataType = $_POST['type'] ?? '';
$id = $_POST['id'] ?? '';
$formData = $_POST['data'] ?? [];

$fileMap = [
    'member' => 'member_data.txt',
    'store' => 'store_data.txt',
    'dish' => 'dish_data.txt',
    'reserve' => 'reserve_data.txt',
    'user' => 'user_data.txt'
];

if (!isset($fileMap[$dataType]) || empty($id) || empty($formData)) {
    echo json_encode(['code' => 0, 'msg' => '参数错误']);
    exit;
}

$file = $fileMap[$dataType];
if (!file_exists($file)) {
    echo json_encode(['code' => 0, 'msg' => '数据文件不存在']);
    exit;
}

$existingData = json_decode(file_get_contents($file), true);
// 查找并修改对应数据
foreach ($existingData as &$item) {
    if ($item['id'] == $id) {
        $item = array_merge($item, $formData);
        break;
    }
}
// 保存修改
file_put_contents($file, json_encode($existingData, JSON_UNESCAPED_UNICODE));

echo json_encode(['code' => 1, 'msg' => '编辑成功']);
?>