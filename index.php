<?php
use Xmf\Request;
use XoopsModules\Tadtools\AccessibilityFixer;
use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\SweetAlert;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_faq\Tools;

/*-----------引入檔案區--------------*/
require __DIR__ . '/header.php';
// 頁面內含每個 session 專屬的 XOOPS Token 與依權限顯示的按鈕，停用模組快取
$GLOBALS['xoopsConfig']['module_cache'][$xoopsModule->getVar('mid')] = 0;
$xoopsOption['template_main'] = 'tad_faq_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op   = Request::getString('op');
$fcsn = Request::getInt('fcsn');
$fqsn = Request::getInt('fqsn');

switch ($op) {
    case 'update_status':
        chk_post_token();
        update_status($fqsn, Request::getString('enable', '', 'POST'));
        header('location: index.php?fcsn=' . $fcsn);
        exit;

    //刪除資料
    case 'delete_tad_faq_content':
        chk_post_token();
        delete_tad_faq_content($fqsn);
        header('location: index.php?fcsn=' . $fcsn);
        exit;

    //新增資料
    case 'insert_tad_faq_content':
        chk_post_token();
        $fcsn = insert_tad_faq_content();
        header('location: index.php?fcsn=' . $fcsn);
        exit;

    //更新資料
    case 'update_tad_faq_content':
        chk_post_token();
        $fcsn = update_tad_faq_content($fqsn);
        header('location: index.php?fcsn=' . $fcsn);
        exit;

    case 'tad_faq_content_form':
        tad_faq_content_form($fcsn, $fqsn);
        break;

    default:
        if (!empty($fcsn)) {
            list_faq($fcsn);
            $op = 'list_faq';
        } else {
            list_all();
            $op = 'list_all';
        }
        break;
}

$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$css_ver = @filemtime(__DIR__ . '/css/module.css') ?: time();
$xoTheme->addStylesheet('modules/tad_faq/css/module.css?v=' . $css_ver);

require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/

//寫入類操作只接受 POST，並驗證 XOOPS Token
function chk_post_token()
{
    if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }
}

//是否可編輯某分類（模組管理員或對該分類有 faq_edit 權限）
function can_edit_cate($fcsn = 0)
{
    $fcsn = (int) $fcsn;
    if (!empty($_SESSION['tad_faq_adm'])) {
        return true;
    }
    if (empty($fcsn)) {
        return false;
    }

    return in_array($fcsn, Tools::chk_faq_cate_power('faq_edit'));
}

//列出所有tad_faq_cate資料
function list_all()
{
    global $xoopsDB, $xoopsModuleConfig, $xoopsTpl;

    $edit_power = Tools::chk_faq_cate_power('faq_edit');
    $xoopsTpl->assign('edit_power', $edit_power);
    $read_power = Tools::chk_faq_cate_power('faq_read');

    $counter = Tools::get_cate_count();

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_faq_cate') . '` ORDER BY `sort`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = [];
    $i    = 3;
    while (list($fcsn, $of_fcsn, $title, $description, $sort, $cate_pic) = $xoopsDB->fetchRow($result)) {
        if (!in_array($fcsn, $read_power)) {
            continue;
        }

        if (1 == $i % 3) {
            $img = '001_58.gif';
        } elseif (2 == $i % 3) {
            $img = '001_59.gif';
        } else {
            $img = '001_60.gif';
        }
        $num = (empty($counter[$fcsn])) ? 0 : $counter[$fcsn];
        //$data[$i]['num']     = sprintf(_MD_TADFAQ_FAQ_NUM, $num);
        $data[$i]['num']     = $num;
        $data[$i]['fcsn']    = $fcsn;
        $data[$i]['img']     = $img;
        $data[$i]['title']   = $title;
        $data[$i]['counter'] = $num;
        $i++;
    }

    $visible_cate_count = 0;
    foreach ($data as $item) {
        if (!empty($item['counter'])) {
            $visible_cate_count++;
        }
    }

    $xoopsTpl->assign('faq', $data);
    $xoopsTpl->assign('cate_count', $visible_cate_count);
    $xoopsTpl->assign('module_title', $xoopsModuleConfig['module_title']);
}

//列出 FAQ 列表
function list_faq($fcsn = '')
{
    global $xoopsDB, $xoopsUser, $xoopsTpl;
    Utility::get_jquery(true);

    //權限檢查
    $faq_read_power = Utility::power_chk('faq_read', $fcsn);
    $faq_edit_power = can_edit_cate($fcsn);

    //依據該群組是否對該權限項目有使用權之判斷 ，做不同之處理
    if (!$faq_read_power) {
        redirect_header('index.php', 3, _MD_TADFAQ_NO_ACCESS_POWER);
    }

    $cate = get_tad_faq_cate($fcsn);
    if (empty($cate)) {
        redirect_header('index.php', 3, _MD_TADFAQ_NO_ACCESS_POWER);
    }

    //刪除與排序用的 XOOPS Token（刪除以 POST 送出）
    $token = $GLOBALS['xoopsSecurity']->createToken();
    if ($faq_edit_power) {
        $SweetAlert         = new SweetAlert();
        $SweetAlert->method = 'post';
        $SweetAlert->render('delete_tad_faq_content_func', "index.php?op=delete_tad_faq_content&fcsn={$fcsn}&XOOPS_TOKEN_REQUEST={$token}&fqsn=", 'fqsn');
    }

    $xoopsTpl->assign('fcsn', $fcsn);
    $cates = get_tad_faq_cate();

    $now_uid = ($xoopsUser) ? $xoopsUser->uid() : 0;

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_faq_content') . '` WHERE `fcsn`=? ORDER BY `sort`';
    $result = Utility::query($sql, 'i', [$fcsn]) or Utility::web_error($sql, __FILE__, __LINE__);
    $faq    = [];
    $i      = 1;
    while ($data = $xoopsDB->fetchArray($result)) {

        $data['i']             = $i;
        $data['update_enable'] = $data['enable'] ? '0' : '1';
        $data['enable_txt']    = $data['enable'] ? _MD_TADFAQ_UNABLE : _MD_TADFAQ_ENABLE;
        $data['edit_power']    = ($faq_edit_power and $now_uid == $data['uid']) ? true : false;

        $faq[$i] = $data;
        $i++;
    }

    $visible_faq_count = 0;
    foreach ($faq as $item) {
        if (!empty($item['enable']) || !empty($_SESSION['tad_faq_adm']) || $faq_edit_power) {
            $visible_faq_count++;
        }
    }

    $xoopsTpl->assign('cates', $cates);
    $xoopsTpl->assign('has_cates', is_array($cates) && count($cates) > 0);
    $xoopsTpl->assign('cate_title', $cate['title']);
    $xoopsTpl->assign('faq', $faq);
    $xoopsTpl->assign('faq_count', $visible_faq_count);
    $xoopsTpl->assign('faq_edit_power', $faq_edit_power);
    $xoopsTpl->assign('edit_power', $faq_edit_power);
    $xoopsTpl->assign('xoops_token', $token);
    Utility::setup_meta(_MD_TADFAQ_FAQ . '/' . $cate['title']);
}

//刪除tad_faq_content某筆資料資料
function delete_tad_faq_content($fqsn = '')
{
    global $xoopsDB;
    $faq = get_tad_faq_content($fqsn);
    if (empty($faq) || !can_edit_cate($faq['fcsn'])) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_faq_content') . '` WHERE `fqsn`=?';
    Utility::query($sql, 'i', [$fqsn]) or Utility::web_error($sql, __FILE__, __LINE__);

}

//啟動或關閉
function update_status($fqsn = '', $enable = '')
{
    global $xoopsDB;
    $faq = get_tad_faq_content($fqsn);
    if (empty($faq) || !can_edit_cate($faq['fcsn'])) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    // enable 為 enum('1','0')，只接受字串 '1' 或 '0'
    $enable = '1' === (string) $enable ? '1' : '0';
    $sql    = 'UPDATE `' . $xoopsDB->prefix('tad_faq_content') . '` SET `enable`=? WHERE `fqsn`=?';
    Utility::query($sql, 'si', [$enable, $fqsn]) or Utility::web_error($sql, __FILE__, __LINE__);

}

//分類選單
function get_faq_cate_opt($the_fcsn = '')
{
    global $xoopsDB;
    $opt       = '';
    $edit_fcsn = Tools::chk_faq_cate_power('faq_edit');
    $sql       = 'SELECT `fcsn`, `title` FROM `' . $xoopsDB->prefix('tad_faq_cate') . '` ORDER BY `sort`';
    $result    = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    while (list($fcsn, $title) = $xoopsDB->fetchRow($result)) {
        $selected = ($the_fcsn == $fcsn) ? 'selected' : '';
        if (!empty($_SESSION['tad_faq_adm']) or in_array($fcsn, $edit_fcsn)) {
            $title = htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8');
            $opt .= "<option value='{$fcsn}' {$selected}>{$title}</option>";
        }
    }

    return $opt;
}

//tad_faq_content編輯表單
function tad_faq_content_form($fcsn = '', $fqsn = '')
{
    global $xoopsTpl;

    //抓取預設值
    $DBV = !empty($fqsn) ? get_tad_faq_content($fqsn) : [];

    //權限檢查：修改時須可編輯該筆所屬分類；新增時至少要能編輯某個分類
    if (!empty($fqsn)) {
        if (empty($DBV) || !can_edit_cate($DBV['fcsn'])) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
    } elseif (empty($_SESSION['tad_faq_adm']) && empty(array_filter(Tools::chk_faq_cate_power('faq_edit')))) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    //預設值設定
    $fqsn    = (!isset($DBV['fqsn'])) ? $fqsn : $DBV['fqsn'];
    $fcsn    = (!isset($DBV['fcsn'])) ? $fcsn : $DBV['fcsn'];
    $title   = (!isset($DBV['title'])) ? '' : $DBV['title'];
    $content = (!isset($DBV['content'])) ? '' : $DBV['content'];
    $enable  = (!isset($DBV['enable'])) ? '1' : $DBV['enable'];

    $faq_cate_opt = get_faq_cate_opt($fcsn);

    $CkEditor = new CkEditor('tad_faq', 'content', $content);
    $CkEditor->setHeight(400);
    $editor = $CkEditor->render();

    $op = (empty($fqsn)) ? 'insert_tad_faq_content' : 'update_tad_faq_content';

    $xoopsTpl->assign('fqsn', $fqsn);
    $xoopsTpl->assign('fcsn', $fcsn);
    $xoopsTpl->assign('faq_cate_opt', $faq_cate_opt);
    $xoopsTpl->assign('title', $title);
    $xoopsTpl->assign('editor', $editor);
    $xoopsTpl->assign('enable', $enable);
    $xoopsTpl->assign('op', $op);
    $xoopsTpl->assign('token_html', $GLOBALS['xoopsSecurity']->getTokenHTML());
}

//取得表單送出的分類（只有模組管理員可建立新分類），並檢查編輯權限
function get_post_fcsn()
{
    $new_cate = Request::getString('new_cate', '', 'POST');
    if ('' !== $new_cate) {
        if (empty($_SESSION['tad_faq_adm'])) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }

        return (int) insert_tad_faq_cate($new_cate);
    }

    $fcsn = Request::getInt('fcsn', 0, 'POST');
    if (!can_edit_cate($fcsn)) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    return $fcsn;
}

//處理表單送出的問答內容：非模組管理員先淨化 HTML，再做無障礙修正
function get_post_content()
{
    $content = Request::getText('content', '', 'POST');
    if (empty($_SESSION['tad_faq_adm'])) {
        $content = Tools::purify($content);
    }

    return AccessibilityFixer::of($content);
}

//新增資料到tad_faq_content中
function insert_tad_faq_content()
{
    global $xoopsDB, $xoopsUser;

    $fcsn    = get_post_fcsn();
    $content = get_post_content();
    $title   = Request::getString('title', '', 'POST');
    $enable  = '1' === Request::getString('enable', '1', 'POST') ? '1' : '0';

    $uid  = ($xoopsUser) ? $xoopsUser->uid() : 0;
    $sort = get_max_faq_sort($fcsn);
    $now  = date('Y-m-d H:i:s', xoops_getUserTimestamp(time()));
    $sql  = 'INSERT INTO `' . $xoopsDB->prefix('tad_faq_content') . '` (`fcsn`,`title`,`sort`,`uid`,`post_date`,`content`,`enable`) VALUES(?,?,?,?,?,?,?)';
    Utility::query($sql, 'isiisss', [$fcsn, $title, $sort, $uid, $now, $content, $enable]) or Utility::web_error($sql, __FILE__, __LINE__);

    return $fcsn;
}

//更新tad_faq_content某一筆資料
function update_tad_faq_content($fqsn = '')
{
    global $xoopsDB;
    $faq = get_tad_faq_content($fqsn);
    if (empty($faq) || !can_edit_cate($faq['fcsn'])) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    $fcsn    = get_post_fcsn();
    $content = get_post_content();
    $title   = Request::getString('title', '', 'POST');
    $enable  = '1' === Request::getString('enable', '1', 'POST') ? '1' : '0';
    $now     = date('Y-m-d H:i:s', xoops_getUserTimestamp(time()));
    $sql     = 'UPDATE `' . $xoopsDB->prefix('tad_faq_content') . '` SET `fcsn` = ?, `title` = ?, `post_date` = ?, `content` = ?, `enable` = ? WHERE `fqsn` = ?';
    Utility::query($sql, 'issssi', [$fcsn, $title, $now, $content, $enable, $fqsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    return $fcsn;
}

//自動取得新排序
function get_max_faq_sort($fcsn = '')
{
    global $xoopsDB;
    $sql    = 'SELECT MAX(`sort`) FROM `' . $xoopsDB->prefix('tad_faq_content') . '` WHERE `fcsn` = ?';
    $result = Utility::query($sql, 'i', [$fcsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($sort) = $xoopsDB->fetchRow($result);

    return (int) $sort + 1;
}
