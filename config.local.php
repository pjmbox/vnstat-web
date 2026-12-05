<?php
/**
 * 本地覆盖配置（升级 vnstat-web 时不会被覆盖，前提是别 git clean -x）
 *
 * $ALLOWED_INTERFACES: 只允许这些网络接口出现在 Web 界面中。
 *   - 留空数组 [] 表示不限制，显示 vnstat 监控的所有接口。
 *   - 示例: ['eth0', 'wlan0']
 */
$ALLOWED_INTERFACES = [
    'wan',
    'lan',
    'iot',
    'tv2',
    'cnt',
];
