# Class Diagram

```mermaid
classDiagram
    class BaseController
    class Tenant { +id() int }
    class Permission {
        +boot(userId)
        +can(module, action) bool
        +canAny(module) bool
        +matrix() array
        +menu() array
        +isOwner() bool
        +companyId() int
    }
    class CompanyProvisioner { +create(data) int }
    class AuthFilter { +before() }
    class PermissionFilter { +before(args) }
    class Auth { +login() +logout() }
    class RegisterController { +store() }
    class Users
    class Roles
    class Dashboard
    class Products
    class Inventory { +exportExcel() +exportPdf() }
    class StockAdjustment
    class Categories
    class Units
    class Suppliers
    class Customers
    class Purchasing { +receive() }
    class Sales { +payment() +cancel() }
    class Finance
    class Reports
    class Employees
    class Attendance
    class EmployeeAttendance
    class Payroll { +generate() +finalize() }

    BaseController <|-- Auth
    BaseController <|-- Users
    BaseController <|-- Roles
    BaseController <|-- Products
    BaseController <|-- Sales
    BaseController <|-- Purchasing
    BaseController <|-- Payroll
    AuthFilter ..> Permission : boot
    PermissionFilter ..> Permission : can
    Permission ..> Tenant
    RegisterController ..> CompanyProvisioner
    Products ..> Tenant
    Sales ..> Tenant
    Purchasing ..> Tenant
    Payroll ..> Tenant
    Products --> ProductModel
    Products --> StockMovementModel
    Sales --> SalesModel
    Sales --> SalesItemModel
    Purchasing --> PurchaseOrderModel
    Purchasing --> GoodsReceiptModel
```
Model lain: `CategoryModel`, `UnitModel`, `SupplierModel`, `CustomerModel`, `UserModel`, `PurchaseOrderItemModel`, `GoodsReceiptItemModel`. Controller lain memakai pola yang sama (Tenant + route filter `perm:`).
