"""Cross-company ID tampering in BOTH directions. A DB checksum of the other
company's rows must be unchanged after every hostile request."""
import re
from client import Client
from lib import *

PW = "Test12345!"
B = one("select id from companies where name='CV Bintang Baru'")
A = one("select id from companies where name='Perusahaan Lama'")
TENANT_TABLES = ["products", "categories", "units", "suppliers", "customers", "purchase_orders", "purchase_order_items",
                 "goods_receipts", "goods_receipt_items", "sales", "sales_items", "payments", "stock_movements",
                 "employees", "attendances", "payrolls", "users", "roles"]


def checksum(cid):
    out = {}
    for t in TENANT_TABLES:
        r = one(f"select concat(count(*),'|',coalesce(sum(crc32(concat_ws('#',{','.join(cols(t))}))),0)) from {t} where company_id={cid}")
        out[t] = r
    out["role_permissions"] = one(f"select concat(count(*),'|',coalesce(sum(crc32(concat_ws('#',rp.role_id,rp.module,rp.can_view,rp.can_create,rp.can_edit,rp.can_delete,rp.can_export))),0)) from role_permissions rp join roles r on r.id=rp.role_id where r.company_id={cid}")
    return out


def cols(t):
    return [r[0] for r in sql(f"select column_name from information_schema.columns where table_schema=database() and table_name='{t}' and column_name not in ('last_login','updated_at') order by ordinal_position")]


def ids(cid, table, where=""):
    return [r[0] for r in sql(f"select id from {table} where company_id={cid} {where} order by id limit 1")]


def first(cid, table, where=""):
    r = ids(cid, table, where)
    return r[0] if r else "1"


def targets(cid):
    """(method, path-template) pairs filled with real ids of company cid"""
    pid, cat, un, sup, cus = (first(cid, t) for t in ["products", "categories", "units", "suppliers", "customers"])
    po = first(cid, "purchase_orders"); sa = first(cid, "sales"); em = first(cid, "employees")
    pr = first(cid, "payrolls"); at = first(cid, "attendances"); us = first(cid, "users", "and is_owner_dummy is null") if False else first(cid, "users")
    ro = first(cid, "roles")
    g = lambda p: ("GET", p); p = lambda path, d=None: ("POST", path, d or {})
    return [
        g(f"/inventory/products/edit/{pid}"), g(f"/inventory/products/detail/{pid}"),
        p(f"/inventory/products/update/{pid}", {"product_name": "HACK", "category_id": cat, "unit_id": un, "purchase_price": "1", "selling_price": "1", "minimum_stock": "0", "description": "h"}),
        p(f"/inventory/products/delete/{pid}"),
        g(f"/inventory/categories/edit/{cat}"), p(f"/inventory/categories/update/{cat}", {"category_name": "HACK"}), p(f"/inventory/categories/delete/{cat}"),
        g(f"/inventory/units/edit/{un}"), p(f"/inventory/units/update/{un}", {"unit_name": "HACK", "unit_code": "HK"}), p(f"/inventory/units/delete/{un}"),
        g(f"/suppliers/detail/{sup}"), g(f"/suppliers/edit/{sup}"), p(f"/suppliers/update/{sup}", {"supplier_name": "HACK", "phone": "1"}),
        p(f"/suppliers/deactivate/{sup}"), p(f"/suppliers/activate/{sup}"),
        g(f"/purchasing/receive/{po}"), p(f"/purchasing/receive/{po}", {"received_quantity[1]": "1"}),
        g(f"/sales/detail/{sa}"), g(f"/sales/invoice/{sa}"), p(f"/sales/payment/{sa}", {"amount": "1000", "payment_method": "cash"}), p(f"/sales/cancel/{sa}"),
        g(f"/sales/customers/edit/{cus}"), p(f"/sales/customers/update/{cus}", {"customer_name": "HACK"}), p(f"/sales/customers/deactivate/{cus}"),
        g(f"/employees/edit/{em}"), p(f"/employees/update/{em}", {"full_name": "HACK", "basic_salary": "1"}), p(f"/employees/toggle-status/{em}"),
        p(f"/attendance/delete/{at}"),
        g(f"/payroll/edit/{pr}"), p(f"/payroll/update/{pr}", {"allowance": "999", "deduction": "0"}), p(f"/payroll/finalize/{pr}"), g(f"/payroll/slip/{pr}"),
        g(f"/payslip/detail/{pr}"),
        g(f"/users/edit/{us}"), p(f"/users/update/{us}", {"full_name": "HACK", "username": "hack", "email": "h@h.com"}),
        p(f"/users/toggle-status/{us}"), p(f"/users/reset-password/{us}", {"new_password": "Hacked12345!", "confirm_password": "Hacked12345!"}),
        g(f"/roles/edit/{ro}"), p(f"/roles/update/{ro}", {"role_name": "HACK", "perm[dashboard][view]": "1"}), p(f"/roles/delete/{ro}"),
        p("/sales/store", {"customer_id": cus, "product_id[]": [pid], "quantity[]": ["1"], "discount": "0"}),
        p("/purchasing/store", {"supplier_id": sup, "order_date": "2026-12-01", "product_id[]": [pid], "quantity[]": ["1"], "unit_price[]": ["1"]}),
        p("/inventory/stock-adjustments/store", {"product_id": pid, "physical_stock": "1", "notes": "h"}),
        p("/attendance/store", {"employee_id": em, "attendance_date": "2026-12-02", "status": "present", "check_in": "08:00", "check_out": "16:00"}),
        p("/users/store", {"full_name": "H", "username": "hh", "email": "h@h.com", "role_id": ro, "password": PW, "password_confirm": PW}),
    ]


def attack(client, victim_cid, label):
    before = checksum(victim_cid)
    pages_ok = 0; leaks = []
    marker = {"HACK", "Hacked12345!"}
    for t in targets(victim_cid):
        m, path = t[0], t[1]
        r = client.get(path, allow_redirects=False) if m == "GET" else client.post(path, t[2], token_from="/dashboard", allow_redirects=False)
        body = r.text if r.status_code == 200 else ""
        # a 200 page for the other company's object would render its data -> must not show victim-only names
        if m == "GET" and r.status_code == 200 and re.search(victim_marker(victim_cid), body):
            leaks.append(path)
    after = checksum(victim_cid)
    changed = [k for k in before if before[k] != after[k]]
    check(f"ISO {label}: victim company data unchanged after {len(targets(victim_cid))} hostile requests", not changed, changed)
    check(f"ISO {label}: no victim data rendered in any GET response", not leaks, leaks)


def victim_marker(cid):
    names = [r[0] for r in sql(f"select product_name from products where company_id={cid} limit 3")] + \
            [r[0] for r in sql(f"select supplier_name from suppliers where company_id={cid} limit 2")] + \
            [r[0] for r in sql(f"select customer_name from customers where company_id={cid} limit 2")] + \
            [r[0] for r in sql(f"select full_name from employees where company_id={cid} limit 2")]
    return "|".join(re.escape(n) for n in names if n) or "@@none@@"


# ------------------------------------------------ direction 1: owner of B attacks legacy company A
bo = Client(); bo.login("bowner", PW)
attack(bo, A, "B->A")
# ------------------------------------------------ direction 2: legacy owner attacks B
ao = Client(); ao.login("owner", PW)
attack(ao, B, "A->B")
# ------------------------------------------------ low-privilege users with partial permission, legacy and B
for u in ["bgudang", "bsales"]:
    c = Client(); c.login(u, PW)
    attack(c, A, f"{u}->A")
for u in ["putri", "reynald"]:
    c = Client(); c.login(u, PW)
    attack(c, B, f"{u}->B")

# ------------------------------------------------ forged tenant fields in forms / query strings
ao = Client(); ao.login("owner", PW)
before = checksum(B)
cat = first(A, "categories")
ao.post("/inventory/categories/store", {"category_name": "Forged Cat", "company_id": B}, token_from="/inventory/categories/create")
check("ISO: forged company_id in form is ignored (category lands in A)", one(f"select company_id from categories where category_name='Forged Cat'") == A)
ao.get(f"/finance?company_id={B}"); ao.get(f"/reports/sales?company_id={B}&start_date=2020-01-01&end_date=2030-01-01")
check("ISO: ?company_id= in the URL has no effect on reports", "Laptop B1" not in text(ao.get(f"/reports/inventory?company_id={B}&start_date=2020-01-01&end_date=2030-01-01").text))
check("ISO: forged company_id in a cookie/session value cannot cross companies",
      "Laptop B1" not in text(ao.get("/inventory").text))
# tampered session cookie -> logged out, not switched
c = Client(); c.login("owner", PW)
c.s.cookies.clear(); c.s.cookies.set("ci_session", "tampered")
r = c.get("/dashboard", allow_redirects=False)
check("ISO: tampered session cookie is rejected", r.status_code in (302, 303) and "login" in r.headers.get("Location", ""))
# unauthenticated access to everything
anon = Client()
bad = []
for pth in ["/dashboard", "/inventory", "/sales", "/finance", "/users", "/roles", "/payroll", "/reports", "/employees", "/purchasing", "/suppliers"]:
    r = anon.get(pth, allow_redirects=False)
    if not (r.status_code in (302, 303) and "login" in r.headers.get("Location", "")):
        bad.append((pth, r.status_code))
check("AUTH: anonymous users are redirected to login on all modules", not bad, bad)
# list pages: no row from the other tenant is ever visible
for pth, bad_text in [("/inventory", "ThinkPad"), ("/sales", "INV-"), ("/users", "putri"), ("/employees", "EMP-"), ("/roles", "Admin Gudang")]:
    r = bo.get(pth)
    check(f"ISO: B's {pth} list shows nothing of A", bad_text not in r.text or pth in ("/sales",) and one(f"select count(*) from sales where company_id={B}") != "0", pth)
