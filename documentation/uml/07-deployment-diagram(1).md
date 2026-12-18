# Deployment Diagram — USULAN

> Belum ada deployment nyata. Diagram ini hanya usulan; pengujian dilakukan lokal (`php spark serve` + MariaDB).

```mermaid
flowchart TB
    User[Browser] -->|HTTPS| Web[Nginx/Apache + PHP-FPM 8.3\nCodeIgniter 4, root=public/]
    Web -->|3306, jaringan privat| DB[(MariaDB 10.4+)]
    Web --> Files[writable/ : log, session, cache]
    DBBackup[Backup harian mysqldump] --- DB
```
