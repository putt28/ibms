"""Company B: custom roles, users, permission enforcement, escalation guards,
purchasing -> inventory -> sales -> payments -> finance/reports, HR flow."""
import re, json
from client import Client
from lib import *

PW = "Test12345!"
CID = one("select id from companies where name='CV Bintang Baru'")
owner = Client(); owner.login("bowner", PW)


def perms(**mods):
    """perms(sales='vce', inventory='v') -> form data perm[module][action]=1"""
    amap = {"v": "view", "c": "create", "e": "edit", "d": "delete", "x": "export"}
    d = {}
    for m, acts in mods.items():
        for ch in acts:
            d[f"perm[{m}][{amap[ch]}]"] = "1"
    return d


def make_role(name, **mods):
    data = {"role_name": name, "description": f"Role {name}"}
    data.update(perms(**mods))
    return owner.post("/roles/store", data, token_from="/roles/create")


def role_id(name):
    return one(f"select id from roles where company_id={CID} and role_name='{name}'")


def make_user(username, rname, full=None):
    return owner.post("/users/store", {"full_name": full or username.title() + " User", "username": username,
                      "email": f"{username}@example.com", "role_id": role_id(rname),
                      "password": PW, "password_confirm": PW}, token_from="/users/create")

# ---------------------------------------------------------------- roles
make_role("Sales", dashboard="v", sales="vce", customers="vce", inventory="v")
make_role("Gudang", dashboard="v", inventory="vcedx", categories="vce", units="vce", suppliers="vce", purchasing="vce")
make_role("Keuangan", dashboard="v", finance="v", reports="vx")
make_role("HRD", dashboard="v", employees="vced", attendance="vced", payroll="vcedx")
make_role("Staff", dashboard="v", my_attendance="vc", payslip="v")
make_role("Manager Akun", dashboard="v", users="vce", roles="vce", sales="v")
for n in ["Sales", "Gudang", "Keuangan", "HRD", "Staff", "Manager Akun"]:
    check(f"B: custom role '{n}' created in company B", role_id(n) is not None)
check("B: Gudang role stored with correct permission rows",
      one(f"select can_delete from role_permissions where role_id={role_id('Gudang')} and module='inventory'") == "1"
      and one(f"select count(*) from role_permissions where role_id={role_id('Gudang')} and module='finance'") == "0")
r = make_role("Sales", dashboard="v")
check("B: duplicate role name rejected", one(f"select count(*) from roles where company_id={CID} and role_name='Sales'") == "1")
r = make_role("Owner", dashboard="v")
check("B: role named 'Owner' rejected", one(f"select count(*) from roles where company_id={CID} and role_name='Owner'") == "1")
# role in company A with the same name is allowed (unique per company)
check("B: legacy company A has its own 'Karyawan' role (isolated)", one("select count(*) from roles where role_name='Karyawan' and company_id<>%s and company_id is not null" % CID) >= "1")

for u, rn in [("bsales", "Sales"), ("bgudang", "Gudang"), ("bfin", "Keuangan"), ("bhrd", "HRD"), ("bstaff", "Staff"), ("bmgr", "Manager Akun")]:
    make_user(u, rn)
    check(f"B: user {u} created with company B + role {rn}",
          one(f"select concat(company_id,'|',role_id) from users where username='{u}'") == f"{CID}|{role_id(rn)}")
check("B: Owner cannot hand out a role of another company",
      denied(owner.post("/users/store", {"full_name": "Hacker X", "username": "xrole", "email": "x@x.com",
             "role_id": one("select id from roles where role_name='Admin HRD' and company_id=2"),
             "password": PW, "password_confirm": PW}, token_from="/users/create")) or one("select count(*) from users where username='xrole'") == "0")
check("B: user creation ignores a forged company_id in the form",
      (owner.post("/users/store", {"full_name": "Forged Co", "username": "forged1", "email": "f1@x.com", "company_id": "2",
                  "role_id": role_id("Staff"), "password": PW, "password_confirm": PW}, token_from="/users/create"),
       one("select company_id from users where username='forged1'"))[1] == CID)

# ---------------------------------------------------------------- access matrix
sales, gudang, fin, hrd, staff, mgr = (Client() for _ in range(6))
for c, u in [(sales, "bsales"), (gudang, "bgudang"), (fin, "bfin"), (hrd, "bhrd"), (staff, "bstaff"), (mgr, "bmgr")]:
    check(f"B: {u} can log in", "/dashboard" in c.login(u, PW).url)


def menu_labels(c):
    t = text(c.get("/dashboard").text)
    seg = t[t.find("Main Menu"):t.find("Logout")]
    return seg

m = menu_labels(sales)
check("B: Sales menu shows Sales/Inventory only", "Sales" in m and "Inventory" in m and "Finance" not in m and "Payroll" not in m and "User Management" not in m, m)
m = menu_labels(fin)
check("B: Keuangan menu shows Finance/Reports only", "Finance" in m and "Reports" in m and "Inventory" not in m and "Sales" not in m, m)
t = text(staff.get("/dashboard").text)
check("B: Staff (self-service) dashboard offers My Payslip + Attendance only", "My Payslip" in t and "Attendance" in t and "Inventory" not in t and "Finance" not in t and "Payroll" not in t, t[:300])
check("B: Staff dashboard links point to /attendance/me (not the admin page)", "attendance/me" in staff.get("/dashboard").text)
m = menu_labels(owner)
check("B: Owner menu shows every module", all(x in m for x in ["Inventory", "Finance", "Payroll", "User Management", "Role", "Reports"]), m)

for c, u, ok, no in [
    (sales, "bsales", ["/sales", "/sales/create", "/sales/customers", "/inventory"], ["/finance", "/purchasing", "/suppliers", "/payroll", "/users", "/roles", "/reports", "/employees", "/inventory/products/create", "/inventory/stock-adjustments/create"]),
    (gudang, "bgudang", ["/inventory", "/inventory/products/create", "/purchasing", "/purchasing/create", "/suppliers", "/inventory/categories", "/inventory/units"], ["/sales", "/finance", "/payroll", "/users", "/reports"]),
    (fin, "bfin", ["/finance", "/reports", "/reports/sales"], ["/sales", "/inventory", "/users", "/payroll", "/employees"]),
    (hrd, "bhrd", ["/employees", "/employees/create", "/attendance", "/payroll"], ["/finance", "/inventory", "/users", "/sales"]),
    (staff, "bstaff", ["/attendance/me", "/payslip"], ["/attendance", "/employees", "/payroll", "/inventory", "/finance", "/sales"]),
]:
    for p in ok:
        r = c.get(p); check(f"B: {u} may open {p}", r.status_code == 200 and "tidak memiliki hak akses" not in r.text, r.status_code)
    for p in no:
        r = c.get(p, allow_redirects=False)
        check(f"B: {u} URL {p} blocked on the server", r.status_code in (302, 303, 403) and "/dashboard" in r.headers.get("Location", "/dashboard"), (r.status_code, r.headers.get("Location")))

# writes that the role does not hold -> 403 and nothing stored
r = sales.post("/inventory/products/store", {"product_name": "Hack", "category_id": 1, "unit_id": 1, "purchase_price": 1, "selling_price": "1", "initial_stock": 1, "minimum_stock": 0}, token_from="/sales")
check("B: Sales user cannot create a product by direct POST (403)", r.status_code == 403 and one(f"select count(*) from products where company_id={CID}") == "0", r.status_code)
r = sales.post("/sales/cancel/999999", {}, token_from="/sales")
check("B: Sales user lacks sales.delete -> cancel POST is 403", r.status_code == 403, r.status_code)
r = staff.post("/payroll/generate", {"month": 12, "year": 2026}, token_from="/attendance/me")
check("B: Staff cannot generate payroll (403)", r.status_code == 403, r.status_code)

# ---------------------------------------------------------------- escalation guards
owner_role = one(f"select id from roles where company_id={CID} and is_owner=1")
r = mgr.post("/users/store", {"full_name": "Sneaky Owner", "username": "sneaky", "email": "s@x.com", "role_id": owner_role, "password": PW, "password_confirm": PW}, token_from="/users/create")
check("ESC: user-manager cannot create a user with the Owner role", one("select count(*) from users where username='sneaky'") == "0")
bowner_id = one("select id from users where username='bowner'")
r = mgr.post(f"/users/reset-password/{bowner_id}", {"new_password": "Hacked12345!", "confirm_password": "Hacked12345!"}, token_from="/users")
check("ESC: user-manager cannot reset the Owner password", one(f"select password_hash from users where id={bowner_id}") == one(f"select password_hash from users where id={bowner_id}") and "Client" and Client().login("bowner", "Hacked12345!").url.endswith("/login"))
r = mgr.post(f"/users/update/{bowner_id}", {"full_name": "Demoted", "username": "bowner", "email": "bowner@example.com", "role_id": role_id("Staff")}, token_from="/users")
check("ESC: user-manager cannot demote/edit the Owner account", one(f"select role_id from users where id={bowner_id}") == owner_role)
r = mgr.post(f"/users/toggle-status/{bowner_id}", {}, token_from="/users")
check("ESC: user-manager cannot deactivate the Owner", one(f"select status from users where id={bowner_id}") == "active")
d = {"role_name": "Super", "description": "x"}; d.update(perms(finance="v", payroll="vcedx", sales="v"))
r = mgr.post("/roles/store", d, token_from="/roles/create")
check("ESC: role-manager cannot grant permissions he does not hold", one(f"select count(*) from roles where company_id={CID} and role_name='Super'") == "0")
d = {"role_name": "Viewer", "description": "x"}; d.update(perms(sales="v", dashboard="v"))
r = mgr.post("/roles/store", d, token_from="/roles/create")
check("ESC: role-manager can create a role within his own permissions", one(f"select count(*) from roles where company_id={CID} and role_name='Viewer'") == "1")
my_role = role_id("Manager Akun")
r = mgr.post(f"/roles/update/{my_role}", {"role_name": "Manager Akun", **perms(users="vce", roles="vce", sales="v", dashboard="v")}, token_from="/roles")
check("ESC: user cannot edit his own role", one(f"select can_delete from role_permissions where role_id={my_role} and module='users'") == "0")
r = mgr.post(f"/roles/update/{owner_role}", {"role_name": "Owner", **perms(dashboard="v")}, token_from="/roles")
check("ESC: Owner role cannot be modified", one(f"select count(*) from role_permissions where role_id={owner_role} and can_view=1") == "17")
r = owner.post(f"/roles/delete/{owner_role}", {}, token_from="/roles")
check("ESC: Owner role cannot be deleted", one(f"select count(*) from roles where id={owner_role}") == "1")
r = owner.post(f"/roles/delete/{role_id('Sales')}", {}, token_from="/roles")
check("ROLE: role in use by a user cannot be deleted", one(f"select count(*) from roles where id={role_id('Sales')}") == "1")
owner.post(f"/users/toggle-status/{bowner_id}", {}, token_from="/users")
check("USER: last active Owner / own account cannot be deactivated", one(f"select status from users where id={bowner_id}") == "active")

# ---------------------------------------------------------------- permission changes take effect immediately
sess = Client(); sess.login("bsales", PW)
check("PERM: bsales can open /sales/customers/create before change", sess.get("/sales/customers/create").status_code == 200 and "tidak memiliki hak akses" not in sess.get("/sales/customers/create").text)
rid = role_id("Sales")
d = {"role_name": "Sales", "description": "Role Sales"}; d.update(perms(dashboard="v", sales="vce", inventory="v"))   # drop customers
owner.post(f"/roles/update/{rid}", d, token_from=f"/roles/edit/{rid}")
r = sess.get("/sales/customers/create", allow_redirects=False)
check("PERM: role edit applies immediately to a logged-in user", r.status_code in (302, 303) and "dashboard" in r.headers.get("Location", ""), r.status_code)
d.update(perms(customers="vce"))
owner.post(f"/roles/update/{rid}", d, token_from=f"/roles/edit/{rid}")
check("PERM: re-granting works again", sess.get("/sales/customers/create").status_code == 200)

# deactivated user is thrown out on the next request
make_user("btemp", "Staff")
tmp = Client(); tmp.login("btemp", PW)
check("USER: btemp logged in", tmp.get("/attendance/me", allow_redirects=False).status_code in (200, 302))
tid = one("select id from users where username='btemp'")
owner.post(f"/users/toggle-status/{tid}", {}, token_from="/users")
r = tmp.get("/dashboard", allow_redirects=False)
check("USER: deactivated user is logged out on next request", r.status_code in (302, 303) and "login" in r.headers.get("Location", ""), r.status_code)
check("USER: deactivated user cannot log in again", "/login" in Client().login("btemp", PW).url)
