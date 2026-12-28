<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
require dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
require dirname(__DIR__) . '/function.php';

// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;
// 只接受 POST 並驗證 XOOPS Token（拖曳排序可能連續送出多次，驗證後不清除 Token）
if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check(false)) {
    die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
}

$sort = 1;
foreach (Request::getArray('tr', [], 'POST') as $recordIDValue) {
    $recordIDValue = (int) $recordIDValue;
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_faq_cate') . '` SET `sort`=? WHERE `fcsn`=?';
    Utility::query($sql, 'ii', [$sort, $recordIDValue]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
    $sort++;
}

echo _TAD_SORTED . "(" . date("Y-m-d H:i:s") . ")";
