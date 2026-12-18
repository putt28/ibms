"""UI gating by permission, exports, empty states for a brand-new company."""
from client import Client
from lib import *
PW = "Test12345!"
B = one("select id from companies where name='CV Bintang Baru'")
owner = Client(); owner.login("bowner", PW)
# role with view-only on inventory
owner.post("/roles/store", {"role_name": "Viewer Stok", "perm[dashboard][view]": "1", "perm[inventory][view]": "1"}, token_from="/roles/create")
rid = one(f"select id from roles where company_id={B} and role_name='Viewer Stok'")
owner.post("/users/store", {"full_name": "Viewer Stok", "username": "bview", "email": "bv@example.com", "role_id": rid, "password": PW, "password_confirm": PW}, token_from="/users/create")
v = Client(); v.login("bview", PW)
h = v.get("/inventory").text
check("UI: view-only user sees the product list", "Laptop B1" in h)
check("UI: view-only user sees no Add/Edit/Delete product controls", "inventory/products/create" not in h and "inventory/products/edit" not in h and "inventory/products/delete" not in h)
h2 = owner.get("/inventory").text
check("UI: owner sees the product controls", "inventory/products/create" in h2 and "inventory/products/edit" in h2)
check("UI: view-only user has no export links", "export-excel" not in v.get("/inventory/reports/stock").text and v.get("/inventory/reports/stock/export-excel", allow_redirects=False).status_code in (302, 303, 403))
r = owner.get("/inventory/reports/stock/export-excel")
check("EXPORT: stock Excel is a real xlsx containing B products only", r.status_code == 200 and r.content[:2] == b"PK" and b"spreadsheetml" in r.headers.get("Content-Type", "").encode())
import io, zipfile
z = zipfile.ZipFile(io.BytesIO(r.content)); xml = z.read("xl/sharedStrings.xml").decode()
check("EXPORT: xlsx has Laptop B1 and no legacy product", "Laptop B1" in xml and "ThinkPad" not in xml)
r = owner.get("/inventory/reports/stock/export-pdf")
check("EXPORT: stock PDF generated", r.status_code == 200 and r.content[:4] == b"%PDF")
check("EXPORT: stock report page offers export buttons to owner", "export-excel" in owner.get("/inventory/reports/stock").text)
# empty states for a new company
c = Client()
c.post("/register", {"company_name": "PT Nol Data", "name": "Nol Owner", "username": "nolowner", "email": "nol@example.com", "password": PW, "password_confirm": PW}, token_from="/register")
check("EMPTY: new company registered", one("select count(*) from users where username='nolowner'") == "1")
n = Client(); n.login("nolowner", PW)
check("EMPTY: new owner logs in", "/dashboard" in n.get("/dashboard").url)
ok = True; bad = []
for pth in ["/dashboard", "/inventory", "/sales", "/purchasing", "/suppliers", "/sales/customers", "/employees", "/finance", "/reports", "/payroll", "/attendance", "/users", "/roles", "/inventory/stock-adjustments", "/inventory/reports/stock"]:
    r = n.get(pth)
    if r.status_code != 200 or "Fatal error" in r.text or "Whoops" in r.text or "ErrorException" in r.text:
        bad.append((pth, r.status_code))
check("EMPTY: a brand-new company opens every module without errors", not bad, bad)
d = text(n.get("/dashboard").text)
check("EMPTY: new company dashboard shows zero values, not legacy numbers", "28.160.000" not in d and "22.500.000" not in d and "PT Nol Data" in d)
