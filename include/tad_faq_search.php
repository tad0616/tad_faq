<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_faq\Tools;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_faq\Tools')) {
    require XOOPS_ROOT_PATH . '/modules/tad_faq/preloads/autoloader.php';
}

//常見問答搜尋程式（只搜尋已啟用、且使用者有讀取權限之分類的問答）
function tad_faq_search($queryarray, $andor, $limit, $offset, $userid)
{
    global $xoopsDB;

    $read_fcsn = array_values(array_filter(array_map('intval', Tools::chk_faq_cate_power('faq_read'))));
    if (empty($read_fcsn)) {
        return [];
    }

    $types  = '';
    $params = [];
    $sql    = 'SELECT `fcsn`,`title`,`post_date`, `uid` FROM `' . $xoopsDB->prefix('tad_faq_content') . "` WHERE `enable`='1'";
    $sql .= ' AND `fcsn` IN (' . implode(',', array_fill(0, count($read_fcsn), '?')) . ')';
    $types .= str_repeat('i', count($read_fcsn));
    $params = array_merge($params, $read_fcsn);

    if (0 != $userid) {
        $sql .= ' AND `uid`=?';
        $types .= 'i';
        $params[] = (int) $userid;
    }

    $queryarray = is_array($queryarray) ? array_values($queryarray) : [];
    $andor      = 'OR' === strtoupper((string) $andor) ? 'OR' : 'AND';
    if (count($queryarray) > 0) {
        $where = [];
        foreach ($queryarray as $keyword) {
            $where[] = '(`title` LIKE ? OR `content` LIKE ?)';
            $types .= 'ss';
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
        }
        $sql .= ' AND (' . implode(" {$andor} ", $where) . ')';
    }
    $sql .= ' ORDER BY `post_date` DESC';

    $limit  = (int) $limit;
    $offset = (int) $offset;
    if ($limit > 0) {
        $sql .= " LIMIT {$offset}, {$limit}";
    }

    $result = Utility::query($sql, $types, $params) or Utility::web_error($sql, __FILE__, __LINE__);
    $ret    = [];
    $i      = 0;
    while ($myrow = $xoopsDB->fetchArray($result)) {
        $ret[$i]['image'] = 'images/comment_edit.png';
        $ret[$i]['link']  = 'index.php?fcsn=' . $myrow['fcsn'];
        $ret[$i]['title'] = $myrow['title'];
        $ret[$i]['time']  = strtotime($myrow['post_date']);
        $ret[$i]['uid']   = $myrow['uid'];
        $i++;
    }

    return $ret;
}
