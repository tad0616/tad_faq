<?php

namespace XoopsModules\Tad_faq;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Tadtools\Utility;

class Tools
{
    //判斷某人在哪些類別中有觀看或發表(upload)的權利
    public static function chk_faq_cate_power($kind = '')
    {
        global $xoopsDB, $xoopsUser;

        $moduleHandler = xoops_getHandler('module');
        $xoopsModule = $moduleHandler->getByDirname('tad_faq');
        $module_id = $xoopsModule->getVar('mid');

        $ok_cat = [];
        if (!empty($xoopsUser)) {
            if (isset($_SESSION['tad_faq_adm']) && $_SESSION['tad_faq_adm']) {
                $ok_cat[] = '0';
            }
            $user_array = $xoopsUser->getGroups();
        } else {
            $user_array = [XOOPS_GROUP_ANONYMOUS];
            unset($_SESSION['tad_faq_adm']);
        }

        // 每個群組各用一個佔位符，避免整串 "1,2,3" 被當成單一值（只會比對到第一個群組）
        $user_array = array_values(array_map('intval', (array) $user_array));
        if (empty($user_array)) {
            return $ok_cat;
        }
        $placeholders = implode(',', array_fill(0, count($user_array), '?'));

        $sql = 'SELECT DISTINCT `gperm_itemid` FROM `' . $xoopsDB->prefix('group_permission') . '` WHERE `gperm_modid`=? AND `gperm_name`=? AND `gperm_groupid` IN (' . $placeholders . ')';
        $types = 'is' . str_repeat('i', count($user_array));
        $result = Utility::query($sql, $types, array_merge([$module_id, (string) $kind], $user_array)) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($gperm_itemid) = $xoopsDB->fetchRow($result)) {
            $ok_cat[] = $gperm_itemid;
        }

        return $ok_cat;
    }

    //取得個分類的文章數
    public static function get_cate_count()
    {
        global $xoopsDB;
        $counter = [];
        $sql = 'SELECT `fcsn`, COUNT(*) FROM `' . $xoopsDB->prefix('tad_faq_content') . '` GROUP BY `fcsn`';
        $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($fcsn, $count) = $xoopsDB->fetchRow($result)) {
            $counter[$fcsn] = $count;
        }

        return $counter;
    }

    /**
     * 富文本儲存前淨化（非模組管理員的編輯者使用）
     * 有 HTMLPurifier（XOOPS 2.7.x）時使用之；沒有時改用 Xmf\FilterInput 白名單，
     * 會移除 iframe 與 style；兩者都沒有時全部跳脫。
     */
    public static function purify($html = '')
    {
        static $purifier = null;
        $html = (string) $html;
        if ('' === $html) {
            return '';
        }

        if (null === $purifier) {
            if (!class_exists('HTMLPurifier') && defined('XOOPS_TRUST_PATH')) {
                foreach ([
                    XOOPS_TRUST_PATH . '/vendor/ezyang/htmlpurifier/library/HTMLPurifier.auto.php',
                    XOOPS_TRUST_PATH . '/modules/protector/library/HTMLPurifier.auto.php',
                ] as $file) {
                    if (is_file($file)) {
                        require_once $file;
                        break;
                    }
                }
            }
            if (class_exists('HTMLPurifier')) {
                $config = \HTMLPurifier_Config::createDefault();
                $config->set('Core.Encoding', 'UTF-8');
                $config->set('Cache.DefinitionImpl', null);
                $config->set('Attr.AllowedFrameTargets', ['_blank']);
                $config->set('Attr.EnableID', true);
                $config->set('HTML.SafeIframe', true);
                $config->set('URI.SafeIframeRegexp', '%^(https?:)?//(www\.youtube(-nocookie)?\.com/embed/|player\.vimeo\.com/video/)%');
                $purifier = new \HTMLPurifier($config);
            } else {
                $purifier = false;
            }
        }

        if ($purifier) {
            return $purifier->purify($html);
        }

        if (class_exists('\Xmf\FilterInput')) {
            $tags = ['p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup', 'span', 'div', 'a', 'img', 'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre', 'code', 'table', 'caption', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td'];
            $attrs = ['href', 'src', 'alt', 'title', 'class', 'target', 'rel', 'width', 'height', 'colspan', 'rowspan', 'scope', 'id'];

            return \Xmf\FilterInput::getInstance($tags, $attrs, 0, 0, 1)->process($html);
        }

        return htmlspecialchars($html, ENT_QUOTES, 'UTF-8');
    }
}
