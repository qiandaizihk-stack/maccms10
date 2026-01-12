<?php
// 测试数据库连接
$config = [
    'hostname' => '127.0.0.1',
    'database' => 'maccms',
    'username' => 'root',
    'password' => 'root',
    'hostport' => '3306',
];

echo "正在测试数据库连接...\n";
echo "主机: {$config['hostname']}:{$config['hostport']}\n";
echo "数据库: {$config['database']}\n";
echo "用户名: {$config['username']}\n\n";

try {
    $dsn = "mysql:host={$config['hostname']};port={$config['hostport']};charset=utf8";
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    echo "✓ 成功连接到 MySQL 服务器\n";
    
    // 检查数据库是否存在
    $dsn = "mysql:host={$config['hostname']};port={$config['hostport']};dbname={$config['database']};charset=utf8";
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    echo "✓ 数据库 '{$config['database']}' 存在且可访问\n";
    
    // 检查管理员表
    $stmt = $pdo->query("SHOW TABLES LIKE 'mac_admin'");
    if ($stmt->rowCount() > 0) {
        echo "✓ 管理员表存在\n";
        
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM mac_admin");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✓ 管理员账户数量: {$result['count']}\n";
    } else {
        echo "✗ 管理员表不存在 - 需要重新安装\n";
    }
    
    echo "\n数据库连接正常！\n";
} catch (PDOException $e) {
    echo "✗ 数据库连接失败: " . $e->getMessage() . "\n";
    
    if (strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "\n原因：MySQL 服务未启动\n";
        echo "解决方案：请启动 phpStudy 中的 MySQL 服务\n";
    } elseif (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "\n原因：用户名或密码错误\n";
        echo "解决方案：检查 application/database.php 中的配置\n";
    } elseif (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "\n原因：数据库 '{$config['database']}' 不存在\n";
        echo "解决方案：需要运行安装程序或手动创建数据库\n";
    }
}
