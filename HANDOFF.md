# 工作交接

## 目標
- 稽核並修補 tad_faq 模組（資安、PHP 8.3～8.5、Smarty、Bootstrap 5、無障礙、MySQL），版號升為 4.1。

## 已完成
- MC-001～MC-014 已修正；除 MC-009 外皆以管理員、測試會員、未登入請求與資料庫實測驗證。
- `xoops_version.php` 版號改為 4.1.0-Stable／4.1，README 新增「Tad FAQ 4.1 (尚未釋出)」13 項。
- 全部修改尚未 commit。

## 下一步（照優先順序）
1. 到後台「模組管理」執行 tad_faq「更新」，讓資料庫模組版本變成 4.1。
2. 依 `MODULE-CHECK.md` 請使用者決定：MC-019（utf8→utf8mb4，emoji 會出錯頁）、MC-015（`(fcsn, sort)` 索引）、MC-016（smartfaq 匯入覆寫）、MC-017（刪分類留孤兒資料）、MC-018（Bootstrap 舊 class）。MC-015／019 涉及資料表，須同步改 `sql/mysql.sql`、`include/onUpdate.php`，版號已是 4.1 可直接沿用。
3. 待使用者回覆：前台編輯是否改為「只能改自己發的問答」（目前依 AGENTS.md 為分類編輯權限即可改全部）。
4. MC-009 仍為「已修正但未驗證」：DELETE 分支只能在舊版升級情境實測。
5. `language/*/changelog.txt` 尚停在 4.0，釋出時再更新。
6. 使用者確認後 commit（commit 訊息用繁中）。

## 動過的檔案
- `index.php` — 寫入操作改 POST＋Token、逐筆檢查分類編輯權限、新分類限管理員、內容先 `Tools::purify()` 再 `AccessibilityFixer::of()`、停用模組快取、移除 `Utility::test`。
- `class/Tools.php` — `chk_faq_cate_power()` 改逐群組佔位符；新增 `purify()`（仿 tad_book3）。
- `save_sort.php`、`admin/save_sort.php` — 限管理員、POST＋Token `check(false)`。
- `admin/main.php`、`admin/copysfaq.php` 與對應樣板 — Token、刪除／匯入改 POST。
- `class/Update.php`、`include/*.php`、`function.php`、`ajax.php`、`include/tad_faq_search.php`、`css/module.css`、`templates/*.tpl`、`language/*/main.php`（新增 `_MD_TADFAQ_CLOSE`、`_MD_TADFAQ_COUNTER`）、`xoops_version.php`、`README`。

## 已做的決策
- 前台編輯權限依 AGENTS.md：模組管理員或分類 `faq_edit`；原程式「限本人」條件未啟用，待使用者決定。
- 只有非管理員的富文本會被淨化；管理員內容保留原樣。
- 排序 AJAX 用 `check(false)`，連續拖曳才不會讓 Token 失效。
- 依 CLAUDE.md，Bootstrap 舊 class 只提醒、不全面改寫。

## 試過但行不通的方法
- 在 `http://localhost` 登入 → Cookie 存不住；改用 `http://tad.tn.edu.tw`（同指向本機）。
- 以命令列腳本載入 `mainfile.php` 測升級 → 會載入 `secure.php`，違反稽核規則，不要再用。
- 用 curl 在 Git Bash 送中文參數 → 編碼錯誤；改送 ASCII，或由 Python 產生檔案再用 `--data-binary`。
- 偽造不符區塊測 Update 刪除分支 → 核心更新會先刪掉，碰不到模組程式。

## 長期有效的知識
- 稽核追蹤：`MODULE-CHECK.md`（MC-001～MC-019，下一個編號 MC-020）。
- 測試資料：會員 faqtester（uid 139，群組 2，分類 1 有 faq_edit）、分類 1 與 3（AdminOnlyCate）、4 筆問答、已刪分類 2 的殘留權限。
- 測試庫為 `ic`（資料表前綴 `xx_`），連線用 `~/.config/xoops-module-check/mysql.cnf`。
