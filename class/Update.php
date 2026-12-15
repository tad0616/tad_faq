<?php

namespace XoopsModules\Tad_faq;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Tadtools\Utility;

/*
Update Class Definition

You may not change or alter any portion of this comment or credits of
supporting developers from this source code or any supporting source code
which is considered copyrighted (c) material of the original comment or credit
authors.

This program is distributed in the hope that it will be useful, but
WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * @license      http://www.fsf.org/copyleft/gpl.html GNU public license
 * @copyright    https://xoops.org 2001-2017 &copy; XOOPS Project
 * @author       Mamba <mambax7@gmail.com>
 */

/**
 * Class Update
 */
class Update
{
    public static function chk_chk1()
    {
        global $xoopsDB;
        $sql = 'SELECT count(`counter`) FROM ' . $xoopsDB->prefix('tad_faq_content');
        // 欄位不存在時要回傳 false，不可拋出例外
        $result = Utility::query($sql, '', [], false);
        if (empty($result)) {
            return false;
        }

        return true;
    }

    public static function go_update1()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_faq_content') . ' ADD `counter` SMALLINT(5) NOT NULL';
        Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        return true;
    }

    //修正uid欄位
    public static function chk_uid()
    {
        global $xoopsDB;
        $sql = "SELECT DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = 'uid'";
        $result = Utility::query($sql, 's', [$xoopsDB->prefix('tad_faq_content')]);
        list($type) = $xoopsDB->fetchRow($result);
        if ('smallint' === $type) {
            return true;
        }

        return false;
    }

    //執行更新
    public static function go_update_uid()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix('tad_faq_content') . '` CHANGE `uid` `uid` MEDIUMINT(8) UNSIGNED NOT NULL DEFAULT 0';
        Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        return true;
    }

    //檢查兩張資料表是否尚未升級為 utf8mb4
    public static function chk_utf8mb4()
    {
        global $xoopsDB;
        $tables = [
            $xoopsDB->prefix('tad_faq_cate'),
            $xoopsDB->prefix('tad_faq_content'),
        ];
        $sql = 'SELECT `TABLE_COLLATION` FROM `INFORMATION_SCHEMA`.`TABLES`
        WHERE `TABLE_SCHEMA` = DATABASE() AND `TABLE_NAME` IN (?, ?)';
        $result = Utility::query($sql, 'ss', $tables);
        if (empty($result)) {
            return false;
        }
        while (list($collation) = $xoopsDB->fetchRow($result)) {
            if (0 !== stripos((string) $collation, 'utf8mb4')) {
                return true;
            }
        }

        return false;
    }

    //將兩張資料表轉換為 utf8mb4
    public static function go_update_utf8mb4()
    {
        global $xoopsDB;
        $tables = [
            $xoopsDB->prefix('tad_faq_cate'),
            $xoopsDB->prefix('tad_faq_content'),
        ];
        foreach ($tables as $table) {
            $sql = 'ALTER TABLE `' . $table . '` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci';
            Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        }

        return true;
    }

    //檢查主鍵與點閱數欄位是否尚未擴充為 unsigned int
    public static function chk_int_columns()
    {
        global $xoopsDB;
        $checks = [
            [$xoopsDB->prefix('tad_faq_cate'), 'fcsn'],
            [$xoopsDB->prefix('tad_faq_cate'), 'of_fcsn'],
            [$xoopsDB->prefix('tad_faq_content'), 'fqsn'],
            [$xoopsDB->prefix('tad_faq_content'), 'fcsn'],
            [$xoopsDB->prefix('tad_faq_content'), 'counter'],
        ];
        $sql = 'SELECT `DATA_TYPE`, `COLUMN_TYPE` FROM `INFORMATION_SCHEMA`.`COLUMNS`
        WHERE `TABLE_SCHEMA` = DATABASE() AND `TABLE_NAME` = ? AND `COLUMN_NAME` = ?';
        foreach ($checks as [$table, $column]) {
            $result = Utility::query($sql, 'ss', [$table, $column]);
            if (empty($result)) {
                continue;
            }
            list($data_type, $column_type) = $xoopsDB->fetchRow($result);
            if ('int' !== strtolower((string) $data_type) || false === stripos((string) $column_type, 'unsigned')) {
                return true;
            }
        }

        return false;
    }

    //擴充主鍵與點閱數欄位為 unsigned int
    public static function go_update_int_columns()
    {
        global $xoopsDB;
        $cate_table = $xoopsDB->prefix('tad_faq_cate');
        $content_table = $xoopsDB->prefix('tad_faq_content');

        // 避免既有負數點閱數轉為 unsigned 時出錯
        $sql = 'UPDATE `' . $content_table . '` SET `counter` = 0 WHERE `counter` < 0';
        Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        $sql = 'ALTER TABLE `' . $cate_table . '`
            MODIFY `fcsn` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            MODIFY `of_fcsn` INT(10) UNSIGNED NOT NULL DEFAULT 0';
        Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        $sql = 'ALTER TABLE `' . $content_table . '`
            MODIFY `fqsn` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            MODIFY `fcsn` INT(10) UNSIGNED NOT NULL DEFAULT 0,
            MODIFY `counter` INT(10) UNSIGNED NOT NULL DEFAULT 0';
        Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        return true;
    }

    //檢查 tad_faq_content 是否缺少 (fcsn, sort) 索引
    public static function chk_idx_fcsn_sort()
    {
        global $xoopsDB;
        $sql = "SELECT COUNT(*) FROM `INFORMATION_SCHEMA`.`STATISTICS`
        WHERE `TABLE_SCHEMA` = DATABASE() AND `TABLE_NAME` = ? AND `INDEX_NAME` = 'idx_fcsn_sort'";
        $result = Utility::query($sql, 's', [$xoopsDB->prefix('tad_faq_content')]);
        if (empty($result)) {
            return false;
        }
        list($cnt) = $xoopsDB->fetchRow($result);

        return 0 === (int) $cnt;
    }

    //為 tad_faq_content 新增 (fcsn, sort) 索引
    public static function go_update_idx_fcsn_sort()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix('tad_faq_content') . '` ADD KEY `idx_fcsn_sort` (`fcsn`, `sort`)';
        Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        return true;
    }

    //刪除錯誤的重複欄位及樣板檔
    public static function chk_tad_faq_block()
    {
        global $xoopsDB;
        //die(var_export($xoopsConfig));
        include XOOPS_ROOT_PATH . '/modules/tad_faq/xoops_version.php';

        //先找出該有的區塊以及對應樣板
        foreach ($modversion['blocks'] as $i => $block) {
            $show_func = $block['show_func'];
            $tpl_file_arr[$show_func] = $block['template'];
            $tpl_desc_arr[$show_func] = $block['description'];
        }

        //找出目前所有的樣板檔
        $sql = 'SELECT bid,show_func,template FROM `' . $xoopsDB->prefix('newblocks') . "`
        WHERE `dirname` = 'tad_faq' ORDER BY `func_num`";
        $result = Utility::query($sql);
        while (list($bid, $show_func, $template) = $xoopsDB->fetchRow($result)) {
            //假如現有的區塊和樣板對不上就刪掉
            if (!isset($tpl_file_arr[$show_func]) || $template != $tpl_file_arr[$show_func]) {
                $sql = 'DELETE FROM ' . $xoopsDB->prefix('newblocks') . ' WHERE `bid`=?';
                Utility::query($sql, 'i', [$bid]) or Utility::web_error($sql, __FILE__, __LINE__);

                //連同樣板以及樣板實體檔案也要刪掉
                $sql = 'DELETE a, b FROM ' . $xoopsDB->prefix('tplfile') . ' AS a
                    LEFT JOIN ' . $xoopsDB->prefix('tplsource') . "  AS b ON a.tpl_id=b.tpl_id
                    WHERE a.tpl_refid=? AND a.tpl_module='tad_faq' AND a.tpl_type='block'";
                Utility::query($sql, 'i', [$bid]) or Utility::web_error($sql, __FILE__, __LINE__);
            } else {
                $sql = 'UPDATE ' . $xoopsDB->prefix('tplfile') . "
                SET `tpl_file`=? , `tpl_desc`=?
                WHERE `tpl_refid`=? AND `tpl_module`='tad_faq' AND `tpl_type`='block'";
                Utility::query($sql, 'ssi', [$template, $tpl_desc_arr[$show_func], $bid]) or Utility::web_error($sql, __FILE__, __LINE__);
            }
        }
    }
}
