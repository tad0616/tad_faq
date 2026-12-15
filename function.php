<?php
use Xmf\Request;
use XoopsModules\Tadtools\AccessibilityFixer;
use XoopsModules\Tadtools\Utility;

xoops_loadLanguage('main', 'tadtools');

//以流水號取得某筆tad_faq_cate資料
function get_tad_faq_cate($fcsn = '')
{
    global $xoopsDB;
    if (empty($fcsn)) {
        $data   = [];
        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_faq_cate') . '` ORDER BY `sort`';
        $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        while ($cate = $xoopsDB->fetchArray($result)) {
            $data[$cate['of_fcsn']][$cate['fcsn']] = $cate;
        }
    } else {
        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_faq_cate') . '` WHERE `fcsn`=?';
        $result = Utility::query($sql, 'i', [$fcsn]) or Utility::web_error($sql, __FILE__, __LINE__);
        $data   = $xoopsDB->fetchArray($result);
    }

    return $data;
}

//以流水號取得某筆tad_faq_content資料
function get_tad_faq_content($fqsn = '')
{
    global $xoopsDB;
    if (empty($fqsn)) {
        return;
    }

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_faq_content') . '` WHERE `fqsn`=?';
    $result = Utility::query($sql, 'i', [$fqsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);

    return $data;
}

//新增資料到tad_faq_cate中
function insert_tad_faq_cate($new_title = '')
{
    global $xoopsDB;
    if (!empty($new_title)) {
        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_faq_cate') . '` (`of_fcsn`,`title`) VALUES (?,?)';
        Utility::query($sql, 'is', [Request::getInt('fcsn', 0, 'POST'), $new_title]) or Utility::web_error($sql, __FILE__, __LINE__);

    } else {
        $description = AccessibilityFixer::of(Request::getText('description', '', 'POST'));

        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_faq_cate') . '` (`of_fcsn`,`title`,`description`,`sort`,`cate_pic`) VALUES (?,?,?,?,?)';
        Utility::query($sql, 'issis', [Request::getInt('of_fcsn', 0, 'POST'), Request::getString('title', '', 'POST'), $description, Request::getInt('sort', 0, 'POST'), Request::getString('cate_pic', '', 'POST')]) or Utility::web_error($sql, __FILE__, __LINE__);

    }

    //取得最後新增資料的流水編號
    $fcsn = $xoopsDB->getInsertId();

    $faq_read = Request::getArray('faq_read', [], 'POST');
    $faq_edit = Request::getArray('faq_edit', [], 'POST');
    $faq_read = empty($faq_read) ? [1, 2, 3] : array_map('intval', $faq_read);
    $faq_edit = empty($faq_edit) ? [1] : array_map('intval', $faq_edit);

    //寫入權限
    Utility::save_perm($faq_read, $fcsn, 'faq_read');
    Utility::save_perm($faq_edit, $fcsn, 'faq_edit');

    return $fcsn;
}

//判斷某類別中有哪些觀看或發表的群組 $mode=name or id
function get_cate_enable_group($kind = '', $fcsn = '', $mode = 'id')
{
    global $xoopsDB, $xoopsModule;
    $module_id = $xoopsModule->getVar('mid');

    $sql    = 'SELECT a.`gperm_groupid`, b.`name` FROM `' . $xoopsDB->prefix('group_permission') . '` AS a LEFT JOIN `' . $xoopsDB->prefix('groups') . '` AS b ON a.`gperm_groupid`=b.`groupid` WHERE a.`gperm_modid`=? AND a.`gperm_name`=? AND a.`gperm_itemid`=?';
    $result = Utility::query($sql, 'isi', [$module_id, $kind, $fcsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $ok_group = [];
    while (list($gperm_groupid, $name) = $xoopsDB->fetchRow($result)) {
        $ok_group[] = 'name' === $mode ? $name : $gperm_groupid;
    }

    return $ok_group;
}
