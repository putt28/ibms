"""Demo data: idempotent seeding, integrity, role users, isolation, removal."""
import os, subprocess, re
from client import Client
from lib import *

PW = "Test12345!"
ROOT = os.path.abspath(os.path.join(os.getcwd()))


def spark(*args, env=None):
    e = dict(os.environ, DEMO_PASSWORD=PW); e.update(env or {})
    r = subprocess.run(["php", "spark", *args], cwd=ROOT, capture_output=True, text=True, env=e)
    return r.stdout + r.stderr


NON_DEMO = "(company_id is null or company_id not in (select id from companies where name like '%(DEMO)'))"


def others():
    out = {}
    for t in TENANT_TABLES:
        cl = ",".join(cols(t))
        out[t] = one(f"select concat(count(*),'|',coalesce(sum(crc32(concat_ws('#',{cl}))),0)) from {t} where {NON_DEMO}")
    out["companies"] = one("select concat(count(*),'|',coalesce(sum(crc32(concat_ws('#',id,name))),0)) from companies where name not like '%(DEMO)'")
    return out


def demo_id():
    return one("select id from companies where name='PT Demo Sejahtera (DEMO)'")


# -------- production guard (nothing may be created)
before_o = others()
_envp = os.path.join(ROOT, ".env"); _orig = open(_envp).read()
try:
    open(_envp, "w").write(re.sub(r"(?m)^CI_ENVIRONMENT\s*=.*$", "CI_ENVIRONMENT = production", _orig))
    out = spark("db:seed", "DemoDataSeeder")
finally:
    open(_envp, "w").write(_orig)
check("DEMO: seeder refuses to run in production", demo_id() is None, out[-200:])

# -------- seed twice
out = spark("db:seed", "DemoDataSeeder")
D = demo_id()
check("DEMO: seeder creates the demo company", D is not None and "selesai" in out, out[-300:])
snap = {t: one(f"select count(*) from {t} where company_id={D}") for t in TENANT_TABLES}
out2 = spark("db:seed", "DemoDataSeeder")
snap2 = {t: one(f"select count(*) from {t} where company_id={D}") for t in TENANT_TABLES}
check("DEMO: second run creates no duplicates", snap == snap2 and "dilewati" in out2 and one("select count(*) from companies where name like '%(DEMO)'") == "1", (snap, snap2))
check("DEMO: every module has data", all(int(snap[t]) > 0 for t in ["products", "categories", "units", "suppliers", "customers", "purchase_orders", "purchase_order_items", "goods_receipts", "goods_receipt_items", "sales", "sales_items", "payments", "stock_movements", "employees", "attendances", "payrolls", "users", "roles"]), snap)
check("DEMO: other companies' data untouched by seeding", others() == before_o)

# -------- integrity (same rules the application enforces)
Q = lambda q: one(q) == "0"
check("DEMO-INT: no negative stock / ledger balance", Q(f"select count(*) from products where company_id={D} and current_stock<0") and Q(f"select count(*) from stock_movements where company_id={D} and balance_qty<0"))
check("DEMO-INT: stock equals ledger sum and last balance", Q(f"select count(*) from products p where company_id={D} and (abs(current_stock-(select coalesce(sum(quantity_in-quantity_out),0) from stock_movements m where m.product_id=p.id))>0.0005 or abs(current_stock-coalesce((select balance_qty from stock_movements m where m.product_id=p.id order by m.id desc limit 1),0))>0.0005)"))
check("DEMO-INT: sale totals = items - discount; paid = sum(payments); no overpayment", Q(f"select count(*) from sales s where company_id={D} and (abs(subtotal-(select sum(subtotal) from sales_items i where i.sales_id=s.id))>0.01 or abs(grand_total-(subtotal-discount))>0.01 or abs(paid_amount-coalesce((select sum(amount) from payments p where p.sales_id=s.id),0))>0.01 or paid_amount>grand_total)"))
check("DEMO-INT: payment_status consistent; cancelled sales have no payment", Q(f"select count(*) from sales s where company_id={D} and (payment_status <> case when paid_amount<=0 then 'unpaid' when paid_amount>=grand_total then 'paid' else 'partial' end or (status='cancelled' and exists(select 1 from payments p where p.sales_id=s.id)))"))
check("DEMO-INT: PO totals, received qty and status consistent", Q(f"select count(*) from purchase_orders o where company_id={D} and abs(total_amount-(select sum(subtotal) from purchase_order_items i where i.purchase_order_id=o.id))>0.01") and Q(f"select count(*) from purchase_order_items i where company_id={D} and (received_quantity>quantity or abs(received_quantity-coalesce((select sum(quantity) from goods_receipt_items g where g.purchase_order_item_id=i.id),0))>0.0005)"))
check("DEMO-INT: payroll net = basic + allowance - deduction", Q(f"select count(*) from payrolls where company_id={D} and abs(net_salary-(basic_salary+allowance-deduction))>0.01"))
check("DEMO-INT: no cross-company references", Q(f"select (select count(*) from sales s join customers c on c.id=s.customer_id where s.company_id={D} and c.company_id<>{D})+(select count(*) from sales_items i join products p on p.id=i.product_id where i.company_id={D} and p.company_id<>{D})+(select count(*) from purchase_orders o join suppliers s on s.id=o.supplier_id where o.company_id={D} and s.company_id<>{D})+(select count(*) from products p join categories c on c.id=p.category_id where p.company_id={D} and c.company_id<>{D})+(select count(*) from employees e join users u on u.id=e.user_id where e.company_id={D} and u.company_id<>{D})"))
check("DEMO: no built-in Super Admin/Admin/Employee roles", Q(f"select count(*) from roles where company_id={D} and role_name in ('Super Admin','Admin','Employee','Administrator')"))
check("DEMO: no NULL company_id in demo rows' parents", Q("select count(*) from products where company_id is null"))

# -------- UI as demo users
own = Client(); own.login("demo_owner", PW)
for pth in ["/dashboard", "/inventory", "/inventory/categories", "/inventory/units", "/inventory/stock-adjustments", "/inventory/reports/stock", "/suppliers", "/sales/customers", "/purchasing", "/sales", "/finance", "/reports", "/employees", "/attendance", "/payroll", "/users", "/roles"]:
    r = own.get(pth)
    check(f"DEMO-UI: {pth} opens with demo data", r.status_code == 200 and "Whoops" not in r.text and "login" not in r.url, r.status_code)
dash = text(own.get("/dashboard").text)
nprod = one(f"select count(*) from products where company_id={D}")
check("DEMO-UI: dashboard shows demo company and product count from DB", "PT Demo Sejahtera" in dash and re.search(rf"\b{nprod}\b", dash) is not None)
check("DEMO-UI: dashboard shows no data of other companies", "28.160.000" not in dash and "Laptop B1" not in text(own.get("/inventory").text))
fmt = lambda v: "Rp" + f"{float(v):,.0f}".replace(",", ".")
fin = text(own.get("/finance").text)
tot = one(f"select sum(grand_total) from sales where company_id={D} and status='completed'")
paid = one(f"select sum(amount) from payments p join sales s on s.id=p.sales_id where p.company_id={D} and s.status='completed'")
check("DEMO-UI: Finance totals equal DB (sales, payments received)", fmt(tot) in fin and fmt(paid) in fin, (fmt(tot), fmt(paid)))
sl = own.get("/sales").text
inv = one(f"select invoice_number from sales where company_id={D} order by id desc limit 1")
check("DEMO-UI: sales list shows demo invoice; detail & invoice open", inv in sl and own.get(f"/sales/detail/{one(f'select id from sales where invoice_number=\'{inv}\'')}").status_code == 200)
rep = text(own.get(f"/reports/sales?start_date={sql('select date_sub(curdate(), interval 120 day)')[0][0]}&end_date={sql('select curdate()')[0][0]}").text)
check("DEMO-UI: sales report (date filter) lists demo invoices", inv in rep)
prod_name = one(f"select product_name from products where company_id={D} limit 1")
check("DEMO-UI: product detail opens", own.get(f"/inventory/products/detail/{one(f'select id from products where company_id={D} limit 1')}").status_code == 200 and prod_name in own.get("/inventory").text)

# role users see only what their custom role allows
pj = Client(); pj.login("demo_penjualan", PW)
check("DEMO-ROLE: Staf Penjualan opens /sales, blocked from /finance and /payroll", pj.get("/sales").status_code == 200 and all(pj.get(p, allow_redirects=False).status_code in (302, 303, 403) for p in ["/finance", "/payroll", "/users", "/purchasing"]))
kn = Client(); kn.login("demo_keuangan", PW)
check("DEMO-ROLE: Staf Keuangan opens /finance, blocked from /inventory/products/create", kn.get("/finance").status_code == 200 and kn.get("/inventory/products/create", allow_redirects=False).status_code in (302, 303, 403))
gd = Client(); gd.login("demo_gudang", PW)
check("DEMO-ROLE: Staf Gudang opens /purchasing and export, blocked from /sales", gd.get("/purchasing").status_code == 200 and gd.get("/inventory/reports/stock/export-excel").content[:2] == b"PK" and gd.get("/sales", allow_redirects=False).status_code in (302, 303, 403))
hr = Client(); hr.login("demo_hrd", PW)
check("DEMO-ROLE: Staf HRD opens /payroll and /attendance", hr.get("/payroll").status_code == 200 and hr.get("/attendance").status_code == 200 and hr.get("/finance", allow_redirects=False).status_code in (302, 303, 403))
kw = Client(); kw.login("demo_karyawan", PW)
slip = one(f"select p.id from payrolls p join employees e on e.id=p.employee_id join users u on u.id=e.user_id where u.username='demo_karyawan' and p.status='finalized' limit 1")
check("DEMO-ROLE: Karyawan sees own payslip; another employee's slip denied", kw.get("/payslip").status_code == 200 and kw.get(f"/payslip/detail/{slip}").status_code == 200)
other_slip = one(f"select p.id from payrolls p join employees e on e.id=p.employee_id left join users u on u.id=e.user_id where p.company_id={D} and (u.username is null or u.username<>'demo_karyawan') and p.status='finalized' limit 1")
rr = kw.get(f"/payslip/detail/{other_slip}", allow_redirects=False)
check("DEMO-ROLE: Karyawan cannot read someone else's payslip", rr.status_code in (302, 303, 403) or "Rp" not in text(rr.text) or False, rr.status_code)

# -------- live flows on the demo data
prod = sql(f"select id,current_stock,average_cost from products where company_id={D} order by id limit 2")
p1, s1 = prod[0][0], float(prod[0][1])
sup = one(f"select id from suppliers where company_id={D} limit 1"); cus = one(f"select id from customers where company_id={D} limit 1")
own.post("/purchasing/store", {"supplier_id": sup, "order_date": str(sql('select curdate()')[0][0]), "product_id[]": [p1], "quantity[]": ["10"], "unit_price[]": ["1000000"]}, token_from="/purchasing/create")
po = one(f"select id from purchase_orders where company_id={D} order by id desc limit 1"); it = one(f"select id from purchase_order_items where purchase_order_id={po}")
own.post(f"/purchasing/receive/{po}", {f"received_quantity[{it}]": "10", f"unit_cost[{it}]": "1000000"}, token_from=f"/purchasing/receive/{po}")
check("DEMO-FLOW: purchase receive on demo data adds stock", float(one(f"select current_stock from products where id={p1}")) == s1 + 10, one(f"select current_stock from products where id={p1}"))
own.post("/sales/store", {"customer_id": cus, "product_id[]": [p1], "quantity[]": ["3"], "discount": "0"}, token_from="/sales/create")
check("DEMO-FLOW: sale on demo data reduces stock", float(one(f"select current_stock from products where id={p1}")) == s1 + 7)
own.post("/sales/store", {"customer_id": cus, "product_id[]": [p1], "quantity[]": ["99999"], "discount": "0"}, token_from="/sales/create")
check("DEMO-FLOW: overselling still rejected on demo data", float(one(f"select current_stock from products where id={p1}")) == s1 + 7 and Q(f"select count(*) from products where company_id={D} and current_stock<0"))

# -------- isolation with the demo company present
others_now = others()
B = one("select id from companies where name='CV Bintang Baru'")
bo = Client(); bo.login("bowner", PW)
ds_before = {t: checksum(D)[t] for t in TENANT_TABLES}
attack(bo, D, "B->DEMO")
attack(own, B, "DEMO->B")
attack(own, A, "DEMO->A")
check("ISO: B owner's lists show no demo data", prod_name not in text(bo.get("/inventory").text) and "PT Demo" not in text(bo.get("/dashboard").text))

# -------- removal
check("DEMO: removal needs no data of other companies", others() == others_now)
out = spark("demo:remove", "--yes")
check("DEMO-REMOVE: demo company and all its rows are gone", demo_id() is None and all(one(f"select count(*) from {t} where company_id={D}") == "0" for t in TENANT_TABLES), out[-300:])
check("DEMO-REMOVE: other companies (A, B, others) byte-identical to before demo existed", others() == before_o, [k for k in before_o if before_o[k] != others()[k]])
check("DEMO-REMOVE: removal with no demo is a safe no-op", "Tidak ada data demo" in spark("demo:remove", "--yes"))
out = spark("db:seed", "DemoDataSeeder")
check("DEMO: can be re-created after removal", demo_id() is not None and "selesai" in out)
# leave the demo data in place for later tests? remove again to keep the DB state predictable
spark("demo:remove", "--yes")
check("DEMO-REMOVE: removal after re-creation also clean", demo_id() is None and others() == before_o)
