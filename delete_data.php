<?php
header("Content-Type: application/json; charset=utf-8");
$dataType = $_POST['type'] ?? '';
$id = $_POST['id'] ?? '';

$fileMap = [
    'member' => 'member_data.txt',
    'store' => 'store_data.txt',
    'dish' => 'dish_data.txt',
    'reserve' => 'reserve_data.txt',
    'user' => 'user_data.txt'
];

if (!isset($fileMap[$dataType]) || empty($id)) {
    echo json_encode(['code' => 0, 'msg' => '参数错误']);
    exit;
}

$file = $fileMap[$dataType];
if (!file_exists($file)) {
    echo json_encode(['code' => 0, 'msg' => '数据文件不存在']);
    exit;
}

$existingData = json_decode(file_get_contents($file), true);
// 过滤掉要删除的数据
$newData = array_filter($existingData, function($item) use ($id) {
    return $item['id'] != $id;
});
// 保存修改
file_put_contents($file, json_encode(array_values($newData), JSON_UNESCAPED_UNICODE));

echo json_encode(['code' => 1, 'msg' => '删除成功']);
?>