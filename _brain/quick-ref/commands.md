# COMMANDS

| Purpose | Command | Notes |
|---|---|---|
| PHP syntax check | `& 'C:\xampp\php\php.exe' -l path\to\file.php` | Run before uploading PHP changes. |
| Diff whitespace check | `git diff --check` | Only if the copy has Git metadata. |
| Local PHP server | `& 'C:\xampp\php\php.exe' -S 127.0.0.1:8029 -t C:\xampp\htdocs\escalations.stratastaffglobal.com` | Use for local smoke testing. |
| Find project code | `rg -n -S "ticket|export|date_created" wp-content\plugins\supportcandy wp-content\plugins\wpsc-export-ticket` | Excludes WordPress core by scope. |
