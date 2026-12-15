<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_faq\Update;
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_faq\Update')) {
    include dirname(__DIR__) . '/preloads/autoloader.php';
}
function xoops_module_update_tad_faq(&$module, $old_version)
{
    global $xoopsDB;

    if (!Update::chk_chk1()) {
        Update::go_update1();
    }

    $old_fckeditor = XOOPS_ROOT_PATH . '/modules/tad_faq/fckeditor';
    if (is_dir($old_fckeditor)) {
        Utility::delete_directory($old_fckeditor);
    }
    if (Update::chk_uid()) {
        Update::go_update_uid();
    }
    if (Update::chk_utf8mb4()) {
        Update::go_update_utf8mb4();
    }
    if (Update::chk_int_columns()) {
        Update::go_update_int_columns();
    }
    if (Update::chk_idx_fcsn_sort()) {
        Update::go_update_idx_fcsn_sort();
    }

    Update::chk_tad_faq_block();

    return true;
}
