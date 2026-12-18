# WasteWatch (PHP + MySQL)
1. Install XAMPP (Apache + MySQL) and copy this folder to `htdocs/wastewatch`.
2. Open phpMyAdmin → Import → `schema.sql` (creates DB `wastewatch` with sample yards).
3. Edit DB credentials at the top of `config.php` if needed.
4. Visit http://localhost/wastewatch/

| Requirement | File |
|---|---|
| Registration / Login | register.php, login.php |
| Data entry (INSERT) | dashboard.php (List scrap form) |
| Display (SELECT) | dashboard.php, finder.php |
| Update | edit.php |
| Delete | dashboard.php (Delete button) |
| Transaction (user ↔ junkyard) | sell.php |
