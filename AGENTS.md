# Tad FAQ（tad_faq）開發指引

## 概述

- 用途：XOOPS 常見問答模組，依分類管理問與答，提供前台瀏覽／編輯、後台分類與權限管理、區塊、站內搜尋，以及從 smartfaq 模組匯入資料。
- 資料表：`tad_faq_cate`（分類）、`tad_faq_content`（問答，含 `sort`、`counter`、`enable`）；結構見 `sql/mysql.sql`。
- 重要入口與目錄：
  - `index.php`：前台列表與問答新增／修改／刪除／啟用切換（依 `op` 分派）
  - `ajax.php`：問答點閱數累加；`save_sort.php`：前台拖曳排序寫回 `sort`
  - `interface.php`：前台選單與 `$_SESSION['tad_faq_adm']` 管理員判斷
  - `function.php`：`get_tad_faq_cate()`、`get_tad_faq_content()` 等共用讀取函式
  - `admin/main.php`（分類管理）、`admin/power.php`（群組權限）、`admin/copysfaq.php`（smartfaq 匯入）、`admin/save_sort.php`
  - `class/Tools.php`：`chk_faq_cate_power()`（`faq_read`／`faq_edit` 分類權限）、`get_cate_count()`；`class/Update.php`：升級檢查
  - `blocks/tad_faq_block.php`、`include/tad_faq_search.php`、`include/onInstall.php`／`onUpdate.php`／`onUninstall.php`
  - `templates/`：`tad_faq_index.tpl`、`tad_faq_admin.tpl` 搭配 `op_*.tpl` 子樣板；`templates/blocks/tad_faq_block.tpl`

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 版本、資料表、樣板、區塊、設定 | `xoops_version.php` |
| 資料表結構與升級 | `sql/mysql.sql`、`include/onUpdate.php`、`class/Update.php` |
| 分類讀取／編輯權限 | `class/Tools.php`、`admin/power.php` |
| 更新記錄格式 | `README` |

## 編碼慣例

- 資料庫查詢沿用 tadtools 的 `Utility::query($sql, $types, $params)` 參數化寫法，錯誤用 `Utility::web_error()`。
- 前台編輯權限一律經 `Tools::chk_faq_cate_power('faq_edit')` 或 `$_SESSION['tad_faq_adm']` 判斷；讀取權限用 `faq_read`。
- 問答內容編輯器使用 tadtools `CkEditor`。
- **無障礙修正 API**：程式中凡有呼叫 `Wcag::amend()` 者（目前在 `index.php` 新增／更新問答），一律改用 `AccessibilityFixer::of()`；新增程式也不得再使用 `Wcag::amend()`。改寫時一併確認 `use` 匯入與命名空間正確，並核對參數與回傳值的用法與原呼叫相符。

## 邊界

- `admin/copysfaq.php` 會讀取 smartfaq 的資料表與群組權限，修改時不得改寫 smartfaq 的資料。
- 上傳目錄為 `uploads/tad_faq/`（安裝時建立），不要修改其中的使用者檔案。

## 驗證

- 前台：`http://localhost/modules/tad_faq/index.php`，以管理員登入後新增、修改、刪除一筆問答，切換啟用狀態並拖曳排序，確認資料與順序正確且無 Smarty／PHP 警告。
- 後台：`http://localhost/modules/tad_faq/admin/main.php` 新增／修改分類，`admin/power.php` 設定權限後以一般會員確認讀取與編輯權限生效。
- 首頁區塊與站內搜尋（`search.php`）能正確列出問答。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
