# Component Diagram

```mermaid
flowchart LR
    Browser --> Routes[Routes.php + filter auth, perm, csrf, secureheaders]
    Routes --> Filters[AuthFilter / PermissionFilter]
    Filters --> Perm[Permission + Tenant]
    Routes --> Ctrl[Controllers: Auth, Users, Roles, Inventory, Purchasing, Sales, Finance, Reports, HR]
    Ctrl --> Perm
    Ctrl --> Prov[CompanyProvisioner]
    Ctrl --> Models[Models + Query Builder]
    Ctrl --> Views[Views Bootstrap 5]
    Ctrl --> Export[PhpSpreadsheet / Dompdf]
    Models --> DB[(MariaDB ibms_db)]
    Prov --> DB
```
