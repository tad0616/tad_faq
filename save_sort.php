<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require_once dirname(dirname(__DIR__)) . '/mainfile.php';
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(__DIR__ . '/preloads/autoloader.php')) {
    require_once __DIR__ . '/preloads/autoloader.php';
}
xoops_loadLanguage('main', 'tadtools');

// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

// 只有模組管理員可排序；只接受 POST 並驗證 XOOPS Token（連續拖曳會送出多次，驗證後不清除 Token）
$moduleHandler = xoops_getHandler('module');
$faqModule     = $moduleHandler->getByDirname('tad_faq');
$isFaqAdmin    = $xoopsUser && $faqModule && $xoopsUser->isAdmin($faqModule->getVar('mid'));
if (!$isFaqAdmin || 'POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check(false)) {
    die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
}

$updateRecordsArray = Request::getArray('tr', [], 'POST');

$sort = 1;
foreach ($updateRecordsArray as $recordIDValue) {
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_faq_content') . '` SET `sort`=? WHERE `fqsn`=?';
    Utility::query($sql, 'ii', [$sort, (int) $recordIDValue]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');

    $sort++;
}

echo _TAD_SORTED . "(" . date("Y-m-d H:i:s") . ")";
