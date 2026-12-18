"""Scenario A (legacy company), registration of company B, role based access."""
import re, sys
from client import Client
from lib import *

PW = "Test12345!"

# ---------------------------------------------------------------- Company A
a = Client()
r = a.login("owner", PW)
check("A: legacy Owner can log in (was locked out before: company_id NULL)", "/dashboard" in r.url and "Dashboard" in r.text)
t = text(a.get("/dashboard").text)
check("A: dashboard shows legacy company name", "Perusahaan Lama" in t)
check("A: legacy data still present (4 products)", int(one("select count(*) from products where company_id=2")) == 4)
for path in ["/inventory", "/suppliers", "/purchasing", "/sales", "/sales/customers", "/finance", "/reports",
             "/employees", "/attendance", "/payroll", "/users", "/roles", "/inventory/categories", "/inventory/units",
             "/inventory/stock-adjustments", "/inventory/reports/stock", "/reports/sales", "/reports/purchasing",
             "/reports/inventory", "/attendance/bulk"]:
    check(f"A: Owner opens {path}", a.get(path).status_code == 200)
check("A: legacy invoice visible", "INV-20261117-538C24" in a.get("/sales").text)
check("A: Owner of A does not see user 'andiowner' of company B", "andiowner" not in a.get("/users").text)
check("A: roles list shows only A roles", "Owner" in a.get("/roles").text)

# legacy clones keep old access
def user_access(username, allowed, forbidden):
    c = Client()
    r = c.login(username, PW)
    ok = "/dashboard" in r.url
    check(f"A: legacy user {username} can log in", ok)
    for p in allowed:
        check(f"A: {username} may open {p}", c.get(p).status_code == 200 and "tidak memiliki hak akses" not in c.get(p).text)
    for p in forbidden:
        resp = c.get(p)
        check(f"A: {username} blocked from {p}", "tidak memiliki hak akses" in resp.text or "/dashboard" in resp.url)
    return c

user_access("aqila", ["/employees", "/attendance", "/payroll"], ["/finance", "/inventory", "/users", "/roles", "/sales"])
user_access("putri", ["/finance", "/reports"], ["/employees", "/inventory", "/users", "/payroll"])
user_access("reynald", ["/inventory", "/suppliers", "/purchasing", "/sales", "/sales/customers"], ["/finance", "/employees", "/users", "/payroll"])
c_k = user_access("rayssa", ["/attendance/me", "/payslip"], ["/inventory", "/employees", "/payroll", "/finance", "/attendance"])

# ---------------------------------------------------------------- Company B
b = Client()
tok = b.token("/register")
before_companies = int(one("select count(*) from companies"))
r = b.s.post(b.base + "/register", data={
    "csrf_test_name": tok, "company_name": "CV Bintang Baru", "name": "Budi Owner", "username": "bowner",
    "email": "bowner@example.com", "password": PW, "password_confirm": PW})
check("B: registration succeeds", int(one("select count(*) from companies")) == before_companies + 1, r.url)
cid = one("select id from companies where name='CV Bintang Baru'")
check("B: owner user linked to new company", one(f"select company_id from users where username='bowner'") == cid)
check("B: Owner role created for the company with is_owner=1",
      one(f"select count(*) from roles where company_id={cid} and is_owner=1") == "1")
check("B: default master data seeded (5 categories, 6 units)",
      one(f"select count(*) from categories where company_id={cid}") == "5" and one(f"select count(*) from units where company_id={cid}") == "6")
for tbl in ["products", "suppliers", "customers", "sales", "purchase_orders", "employees", "attendances", "payrolls",
            "payments", "stock_movements", "goods_receipts"]:
    check(f"B: table {tbl} starts empty", one(f"select count(*) from {tbl} where company_id={cid}") == "0")

# registration validation + atomicity
tok = b.token("/register")
before = (one("select count(*) from companies"), one("select count(*) from users"))
r = b.s.post(b.base + "/register", data={"csrf_test_name": tok, "company_name": "CV Duplikat", "name": "X Owner", "username": "bowner",
                                          "email": "dup@example.com", "password": PW, "password_confirm": PW})
check("B: duplicate username rejected and nothing half-saved", (one("select count(*) from companies"), one("select count(*) from users")) == before)
tok = b.token("/register")
r = b.s.post(b.base + "/register", data={"csrf_test_name": tok, "company_name": "CV Lemah", "name": "Weak Owner", "username": "weakowner",
                                          "email": "weak@example.com", "password": "short", "password_confirm": "short"})
check("B: weak password rejected", one("select count(*) from users where username='weakowner'") == "0")
r = b.s.post(b.base + "/register", data={"company_name": "CV Tanpa CSRF", "name": "No Csrf", "username": "nocsrf",
                                          "email": "nocsrf@example.com", "password": PW, "password_confirm": PW})
check("CSRF: POST without token rejected", one("select count(*) from users where username='nocsrf'") == "0" and r.status_code in (403, 400, 200))

b = Client(); b.login("bowner", PW)
t = text(b.get("/dashboard").text)
check("B: dashboard shows own company name", "CV Bintang Baru" in t and "Perusahaan Lama" not in t)
check("B: dashboard shows 0 products", re.search(r"\b0 Produk Terdaftar", t) is not None, t[t.find("Main Menu"):][:500])
check("B: dashboard shows no legacy sales", "INV-20261117" not in t and "Rp22.500.000" not in t)
check("B: inventory page empty of legacy products", "ThinkPad" not in b.get("/inventory").text)
check("B: suppliers empty of legacy", "Sumber Makmur" not in b.get("/suppliers").text and "Cahaya Abadi" not in b.get("/suppliers").text)
check("B: customers empty of legacy", "Putri Ramadhani" not in b.get("/sales/customers").text)
check("B: employees empty of legacy", "rayssa" not in b.get("/employees").text.lower() and "reynald" not in b.get("/employees").text.lower())
check("B: users page has only B users", "rayssa" not in b.get("/users").text and "bowner" in b.get("/users").text)
check("B: finance/reports show no legacy money", "22.500.000" not in b.get("/finance").text and "22.500.000" not in b.get("/reports").text)
check("B: payroll page has no rows", "rayssa" not in b.get("/payroll").text.lower())
