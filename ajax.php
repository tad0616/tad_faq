<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
require_once dirname(dirname(__DIR__)) . '/mainfile.php';
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(__DIR__ . '/preloads/autoloader.php')) {
    require_once __DIR__ . '/preloads/autoloader.php';
}
// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

$sn = Request::getInt('sn', 0, 'POST');

$sql = 'SELECT `counter`, `fcsn` FROM `' . $xoopsDB->prefix('tad_faq_content') . '` WHERE `fqsn`=? AND `enable`=\'1\'';
$result = Utility::query($sql, 'i', [$sn]) or Utility::web_error($sql, __FILE__, __LINE__);

$row = $xoopsDB->fetchRow($result);
// 查無資料或沒有該分類讀取權限時不回傳也不累加
if (empty($row) || !Utility::power_chk('faq_read', $row[1], '', true, 'tad_faq')) {
    exit;
}
$counter = (int) $row[0];

if (!isset($_SESSION['ok_sn']) || !in_array($sn, $_SESSION['ok_sn'])) {
    $counter++;

    $sql = 'update ' . $xoopsDB->prefix('tad_faq_content') . " set counter=? where fqsn=?";
    Utility::query($sql, 'ii', [$counter, $sn]);
    $_SESSION['ok_sn'][$sn] = $sn;
}
echo $counter;
