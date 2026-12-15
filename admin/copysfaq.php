<?php
use Xmf\Request;
use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
$GLOBALS['xoopsOption']['template_main'] = 'tad_faq_admin.tpl';
require_once __DIR__ . '/header.php';
require_once dirname(__DIR__) . '/function.php';

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$fcsn = Request::getInt('fcsn');
$categoryid = Request::getInt('categoryid');

// 複製與匯入會寫入資料，只接受 POST 並驗證 XOOPS Token
if (in_array($op, ['copyfaq', 'import_faq'], true)) {
    if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header('copysfaq.php', 3, _TAD_PERMISSION_DENIED);
    }
}

switch ($op) {

    case 'copyfaq':
        copyfaq($categoryid);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    case 'listfaq':
        listfaq($categoryid);
        break;

    case 'import_faq':
        import_faq($categoryid);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //預設動作
    default:
        list_smartfaq();
        $op = 'list_smartfaq';
        break;

}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('token_html', $GLOBALS['xoopsSecurity']->getTokenHTML());
$xoTheme->addStylesheet('modules/tadtools/css/my-input.css');
require_once __DIR__ . '/footer.php';

/*-----------function區--------------*/

//列出所有tad_faq_board資料
function list_smartfaq()
{
    global $xoopsDB, $xoopsModule, $xoopsTpl;

    //取得某模組編號
    $moduleHandler = xoops_getHandler('module');
    $ThexoopsModule = $moduleHandler->getByDirname('smartfaq');

    if ($ThexoopsModule) {
        $mod_id = $ThexoopsModule->getVar('mid');
        $xoopsTpl->assign('show_error', '0');
    } else {
        $xoopsTpl->assign('show_error', '1');

        return;
    }

    //轉移權限(原權限)
    $sql = 'SELECT `gperm_groupid`,`gperm_itemid`,`gperm_name` FROM `' . $xoopsDB->prefix('group_permission') . '` WHERE `gperm_modid` =?';
    $result = Utility::query($sql, 'i', [$mod_id]) or redirect_header('index.php', 3, $sql);

    while (list($gperm_groupid, $gperm_itemid, $gperm_name) = $xoopsDB->fetchRow($result)) {
        $power[$gperm_itemid][$gperm_name][$gperm_groupid] = $gperm_groupid;
    }

    //轉移權限（新權限）
    $mid = $xoopsModule->getVar('mid');
    $sql = 'SELECT `gperm_groupid`, `gperm_itemid`, `gperm_name` FROM `' . $xoopsDB->prefix('group_permission') . '` WHERE `gperm_modid` =?';
    $result = Utility::query($sql, 'i', [$mid]) or redirect_header('index.php', 3, $sql);

    while (list($gperm_groupid, $gperm_itemid, $gperm_name) = $xoopsDB->fetchRow($result)) {
        $now_power[$gperm_itemid][$gperm_name][$gperm_groupid] = $gperm_groupid;
    }

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('smartfaq_categories') . '`';
    $result = Utility::query($sql) or redirect_header('index.php', 3, $sql);

    $all_content = [];
    $i = 0;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： `categoryid`, `parentid`, `name`, `description`, `total`, `weight`, `created`
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        $cate_map = get_sfaq_cate_map();
        $target_fcsn = isset($cate_map[$categoryid]) ? (int) $cate_map[$categoryid] : 0;

        $all_content[$i]['categoryid'] = $categoryid;
        $all_content[$i]['parentid'] = $parentid;
        $all_content[$i]['name'] = $name;
        $all_content[$i]['description'] = $description;
        $all_content[$i]['total'] = $total;
        $all_content[$i]['weight'] = $weight;
        $all_content[$i]['created'] = $created;
        $all_content[$i]['exist'] = tad_faq_cate_exist($categoryid, $target_fcsn);
        $all_content[$i]['faq_number'] = $target_fcsn > 0 ? get_faq_number($target_fcsn) : 0;
        $all_content[$i]['i'] = $i;
        $i++;
    }

    BootstrapTable::render(false, false, true);
    $xoopsTpl->assign('all_content', $all_content);
    $xoopsTpl->assign('item_count', count($all_content));
}

function get_faq_number($categoryid = '')
{
    global $xoopsDB;

    $sql = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_faq_content') . '` WHERE `fcsn` =?';
    $result = Utility::query($sql, 'i', [$categoryid]) or redirect_header('index.php', 3, $sql);

    list($sn) = $xoopsDB->fetchRow($result);

    return $sn;
}

// 取得並驗證 smartfaq categoryid -> tad_faq fcsn 的對應表
function get_sfaq_cate_map()
{
    global $xoopsDB;
    if (!isset($_SESSION['tad_faq_sfaq_cate_map']) || !is_array($_SESSION['tad_faq_sfaq_cate_map'])) {
        $_SESSION['tad_faq_sfaq_cate_map'] = [];
    }

    $valid_map = [];
    foreach ($_SESSION['tad_faq_sfaq_cate_map'] as $sfaq_cid => $fcsn) {
        $fcsn = (int) $fcsn;
        if ($fcsn <= 0) {
            continue;
        }
        $sql = 'SELECT `fcsn` FROM `' . $xoopsDB->prefix('tad_faq_cate') . '` WHERE `fcsn`=?';
        $result = Utility::query($sql, 'i', [$fcsn]);
        if ($result && $xoopsDB->fetchRow($result)) {
            $valid_map[(int) $sfaq_cid] = $fcsn;
        }
    }
    $_SESSION['tad_faq_sfaq_cate_map'] = $valid_map;

    return $valid_map;
}

//新增資料到 tad_faq_cate 中（使用自動編號，避免覆寫既有分類）
function copyfaq($categoryid = 0)
{
    global $xoopsDB;
    $categoryid = (int) $categoryid;
    $cate_map = get_sfaq_cate_map();

    if (empty($categoryid)) {
        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('smartfaq_categories') . '` ORDER BY `parentid` ASC, `categoryid` ASC';
        $result = Utility::query($sql) or redirect_header('index.php', 3, $sql);
    } else {
        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('smartfaq_categories') . '` WHERE `categoryid` =?';
        $result = Utility::query($sql, 'i', [$categoryid]) or redirect_header('index.php', 3, $sql);
    }

    $last_fcsn = 0;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $sfaq_cid = (int) ($all['categoryid'] ?? 0);
        $sfaq_pid = (int) ($all['parentid'] ?? 0);
        $name = (string) ($all['name'] ?? '');
        $description = (string) ($all['description'] ?? '');
        $weight = (int) ($all['weight'] ?? 0);

        // 若本次已匯入過該分類且仍存在，直接沿用對應編號不重複新增
        if (isset($cate_map[$sfaq_cid])) {
            $last_fcsn = $cate_map[$sfaq_cid];
            continue;
        }

        $of_fcsn = ($sfaq_pid > 0 && isset($cate_map[$sfaq_pid])) ? $cate_map[$sfaq_pid] : 0;

        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_faq_cate') . '`
        (`of_fcsn`, `title`, `description`, `sort`, `cate_pic`)
        VALUES(?, ?, ?, ?, ?)';
        Utility::query($sql, 'issis', [$of_fcsn, $name, $description, $weight, '']) or redirect_header('index.php', 3, $sql);
        $new_fcsn = (int) $xoopsDB->getInsertId();

        // 為新匯入的分類補上預設權限
        Utility::save_perm([1, 2, 3], $new_fcsn, 'faq_read');
        Utility::save_perm([1], $new_fcsn, 'faq_edit');

        $cate_map[$sfaq_cid] = $new_fcsn;
        $last_fcsn = $new_fcsn;
    }

    $_SESSION['tad_faq_sfaq_cate_map'] = $cate_map;

    return $last_fcsn;
}

//有無該分類（依對應的 tad_faq fcsn 判斷）
function tad_faq_cate_exist($categoryid, $target_fcsn = 0)
{
    global $xoopsDB;
    $target_fcsn = (int) $target_fcsn;
    if ($target_fcsn <= 0) {
        return false;
    }

    $sql = 'SELECT `title` FROM `' . $xoopsDB->prefix('tad_faq_cate') . '` WHERE `fcsn`=?';
    $result = Utility::query($sql, 'i', [$target_fcsn]) or redirect_header('index.php', 3, $sql);

    list($title) = $xoopsDB->fetchRow($result);
    if (!empty($title)) {
        $sql = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('smartfaq_faq') . '` WHERE `categoryid`=?';
        $result = Utility::query($sql, 'i', [(int) $categoryid]) or redirect_header('index.php', 3, $sql);

        list($count) = $xoopsDB->fetchRow($result);

        return $count;
    }

    return false;
}

//列出常見問答
function listfaq($categoryid = '')
{
    global $xoopsDB, $xoopsTpl;

    $sql = 'SELECT a.*, b.answer
    FROM `' . $xoopsDB->prefix('smartfaq_faq') . '` AS a
    LEFT JOIN `' . $xoopsDB->prefix('smartfaq_answers') . '` AS b
    ON a.faqid = b.faqid';

    $params = [];
    $type = '';

    // 如果 categoryid 不為空，添加條件和參數
    if (!empty($categoryid)) {
        $sql .= ' WHERE a.categoryid = ?';
        $params[] = $categoryid;
        $type = 'i'; // categoryid 是整數類型
    }

    // 執行查詢
    $result = Utility::query($sql, $type, $params) or redirect_header('index.php', 3, $sql);

    $all_content = [];
    $i = 0;
    while ($all = $xoopsDB->fetchArray($result)) {
        foreach ($all as $k => $v) {
            $$k = $v;
            $all_content[$i][$k] = $v;
        }
        $all_content[$i]['datesub'] = date('Y-m-d H:i:s', $datesub);
        $all_content[$i]['question'] = nl2br($question);
        $all_content[$i]['answer'] = nl2br($answer);
        $i++;
    }

    BootstrapTable::render(false, false, true);
    $xoopsTpl->assign('categoryid', $categoryid);
    $xoopsTpl->assign('all_content', $all_content);
    $xoopsTpl->assign('item_count', count($all_content));
    $xoopsTpl->assign('op', 'listfaq');
}

//匯入常見問答（使用自動編號，不覆寫既有資料）
function import_faq($categoryid = 0)
{
    global $xoopsDB;
    $categoryid = (int) $categoryid;
    $cate_map = get_sfaq_cate_map();

    $sql = 'SELECT a.*, b.answer
        FROM `' . $xoopsDB->prefix('smartfaq_faq') . '` AS a
        LEFT JOIN `' . $xoopsDB->prefix('smartfaq_answers') . '` AS b
        ON a.faqid = b.faqid';

    $params = [];
    $type = '';

    // 如果 categoryid 不為空，添加條件和參數
    if (!empty($categoryid)) {
        $sql .= ' WHERE a.categoryid = ?';
        $params[] = $categoryid;
        $type = 'i'; // categoryid 是整數類型
    }

    // 執行查詢
    $result = Utility::query($sql, $type, $params) or redirect_header('index.php', 3, $sql);
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $sfaq_cid = (int) ($all['categoryid'] ?? 0);
        if (!isset($cate_map[$sfaq_cid])) {
            $new_fcsn = copyfaq($sfaq_cid);
            $cate_map = get_sfaq_cate_map();
            if ($new_fcsn > 0) {
                $cate_map[$sfaq_cid] = $new_fcsn;
            }
        }
        $target_fcsn = isset($cate_map[$sfaq_cid]) ? (int) $cate_map[$sfaq_cid] : 0;

        $datesub = date('Y-m-d H:i:s', (int) ($all['datesub'] ?? 0));
        $question = nl2br((string) ($all['question'] ?? ''));
        $answer = nl2br((string) ($all['answer'] ?? ''));
        $weight = (int) ($all['weight'] ?? 0);
        $uid = (int) ($all['uid'] ?? 0);
        $counter = max(0, (int) ($all['counter'] ?? 0));

        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_faq_content') . "`
        (`fcsn`, `title`, `sort`, `uid`, `post_date`, `content`, `enable`, `counter`)
        VALUES(?, ?, ?, ?, ?, ?, '1', ?)";
        Utility::query($sql, 'isiissi', [$target_fcsn, $question, $weight, $uid, $datesub, $answer, $counter]) or redirect_header('index.php', 3, $sql);
    }
}
