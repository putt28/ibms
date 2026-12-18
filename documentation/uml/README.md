# UML IBMS (Mermaid)

Diagram dibuat dari kode dan skema database yang sebenarnya (setelah perbaikan). Render dengan GitHub, VS Code (Markdown Preview Mermaid) atau <https://mermaid.live>.

| File | Isi | Sumber |
|---|---|---|
| 01-use-case-diagram.md | Aktor Owner dan User dengan Role Kustom | Routes.php, Permission.php |
| 02-activity-diagram.md | Registrasi, login/otorisasi, pembelian, penjualan | Controller terkait |
| 03-entity-relationship-diagram.md | Tabel, kolom penting, FK | `database/schema/ibms_schema.sql` |
| 04-class-diagram.md | Library, filter, controller, model | `app/` |
| 05-sequence-diagram.md | Login, request ber-izin, penerimaan barang, penjualan | Controller terkait |
| 06-component-diagram.md | Komponen aplikasi | `app/` |
| 07-deployment-diagram.md | **USULAN** deployment (belum ada deployment nyata) | - |
