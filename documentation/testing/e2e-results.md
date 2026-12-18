# Hasil Pengujian End-to-End IBMS

Dijalankan: 2026-12-17 23:02:51  
Total: **339** pemeriksaan, **339 lulus**, **0 gagal**

| # | Hasil | Pemeriksaan | Catatan |
|---|---|---|---|
| 1 | ✅ | A: legacy Owner can log in (was locked out before: company_id NULL) |  |
| 2 | ✅ | A: dashboard shows legacy company name |  |
| 3 | ✅ | A: legacy data still present (4 products) |  |
| 4 | ✅ | A: Owner opens /inventory |  |
| 5 | ✅ | A: Owner opens /suppliers |  |
| 6 | ✅ | A: Owner opens /purchasing |  |
| 7 | ✅ | A: Owner opens /sales |  |
| 8 | ✅ | A: Owner opens /sales/customers |  |
| 9 | ✅ | A: Owner opens /finance |  |
| 10 | ✅ | A: Owner opens /reports |  |
| 11 | ✅ | A: Owner opens /employees |  |
| 12 | ✅ | A: Owner opens /attendance |  |
| 13 | ✅ | A: Owner opens /payroll |  |
| 14 | ✅ | A: Owner opens /users |  |
| 15 | ✅ | A: Owner opens /roles |  |
| 16 | ✅ | A: Owner opens /inventory/categories |  |
| 17 | ✅ | A: Owner opens /inventory/units |  |
| 18 | ✅ | A: Owner opens /inventory/stock-adjustments |  |
| 19 | ✅ | A: Owner opens /inventory/reports/stock |  |
| 20 | ✅ | A: Owner opens /reports/sales |  |
| 21 | ✅ | A: Owner opens /reports/purchasing |  |
| 22 | ✅ | A: Owner opens /reports/inventory |  |
| 23 | ✅ | A: Owner opens /attendance/bulk |  |
| 24 | ✅ | A: legacy invoice visible |  |
| 25 | ✅ | A: Owner of A does not see user 'andiowner' of company B |  |
| 26 | ✅ | A: roles list shows only A roles |  |
| 27 | ✅ | A: legacy user aqila can log in |  |
| 28 | ✅ | A: aqila may open /employees |  |
| 29 | ✅ | A: aqila may open /attendance |  |
| 30 | ✅ | A: aqila may open /payroll |  |
| 31 | ✅ | A: aqila blocked from /finance |  |
| 32 | ✅ | A: aqila blocked from /inventory |  |
| 33 | ✅ | A: aqila blocked from /users |  |
| 34 | ✅ | A: aqila blocked from /roles |  |
| 35 | ✅ | A: aqila blocked from /sales |  |
| 36 | ✅ | A: legacy user putri can log in |  |
| 37 | ✅ | A: putri may open /finance |  |
| 38 | ✅ | A: putri may open /reports |  |
| 39 | ✅ | A: putri blocked from /employees |  |
| 40 | ✅ | A: putri blocked from /inventory |  |
| 41 | ✅ | A: putri blocked from /users |  |
| 42 | ✅ | A: putri blocked from /payroll |  |
| 43 | ✅ | A: legacy user reynald can log in |  |
| 44 | ✅ | A: reynald may open /inventory |  |
| 45 | ✅ | A: reynald may open /suppliers |  |
| 46 | ✅ | A: reynald may open /purchasing |  |
| 47 | ✅ | A: reynald may open /sales |  |
| 48 | ✅ | A: reynald may open /sales/customers |  |
| 49 | ✅ | A: reynald blocked from /finance |  |
| 50 | ✅ | A: reynald blocked from /employees |  |
| 51 | ✅ | A: reynald blocked from /users |  |
| 52 | ✅ | A: reynald blocked from /payroll |  |
| 53 | ✅ | A: legacy user rayssa can log in |  |
| 54 | ✅ | A: rayssa may open /attendance/me |  |
| 55 | ✅ | A: rayssa may open /payslip |  |
| 56 | ✅ | A: rayssa blocked from /inventory |  |
| 57 | ✅ | A: rayssa blocked from /employees |  |
| 58 | ✅ | A: rayssa blocked from /payroll |  |
| 59 | ✅ | A: rayssa blocked from /finance |  |
| 60 | ✅ | A: rayssa blocked from /attendance |  |
| 61 | ✅ | B: registration succeeds |  |
| 62 | ✅ | B: owner user linked to new company |  |
| 63 | ✅ | B: Owner role created for the company with is_owner=1 |  |
| 64 | ✅ | B: default master data seeded (5 categories, 6 units) |  |
| 65 | ✅ | B: table products starts empty |  |
| 66 | ✅ | B: table suppliers starts empty |  |
| 67 | ✅ | B: table customers starts empty |  |
| 68 | ✅ | B: table sales starts empty |  |
| 69 | ✅ | B: table purchase_orders starts empty |  |
| 70 | ✅ | B: table employees starts empty |  |
| 71 | ✅ | B: table attendances starts empty |  |
| 72 | ✅ | B: table payrolls starts empty |  |
| 73 | ✅ | B: table payments starts empty |  |
| 74 | ✅ | B: table stock_movements starts empty |  |
| 75 | ✅ | B: table goods_receipts starts empty |  |
| 76 | ✅ | B: duplicate username rejected and nothing half-saved |  |
| 77 | ✅ | B: weak password rejected |  |
| 78 | ✅ | CSRF: POST without token rejected |  |
| 79 | ✅ | B: dashboard shows own company name |  |
| 80 | ✅ | B: dashboard shows 0 products |  |
| 81 | ✅ | B: dashboard shows no legacy sales |  |
| 82 | ✅ | B: inventory page empty of legacy products |  |
| 83 | ✅ | B: suppliers empty of legacy |  |
| 84 | ✅ | B: customers empty of legacy |  |
| 85 | ✅ | B: employees empty of legacy |  |
| 86 | ✅ | B: users page has only B users |  |
| 87 | ✅ | B: finance/reports show no legacy money |  |
| 88 | ✅ | B: payroll page has no rows |  |
| 89 | ✅ | B: custom role 'Sales' created in company B |  |
| 90 | ✅ | B: custom role 'Gudang' created in company B |  |
| 91 | ✅ | B: custom role 'Keuangan' created in company B |  |
| 92 | ✅ | B: custom role 'HRD' created in company B |  |
| 93 | ✅ | B: custom role 'Staff' created in company B |  |
| 94 | ✅ | B: custom role 'Manager Akun' created in company B |  |
| 95 | ✅ | B: Gudang role stored with correct permission rows |  |
| 96 | ✅ | B: duplicate role name rejected |  |
| 97 | ✅ | B: role named 'Owner' rejected |  |
| 98 | ✅ | B: legacy company A has its own 'Karyawan' role (isolated) |  |
| 99 | ✅ | B: user bsales created with company B + role Sales |  |
| 100 | ✅ | B: user bgudang created with company B + role Gudang |  |
| 101 | ✅ | B: user bfin created with company B + role Keuangan |  |
| 102 | ✅ | B: user bhrd created with company B + role HRD |  |
| 103 | ✅ | B: user bstaff created with company B + role Staff |  |
| 104 | ✅ | B: user bmgr created with company B + role Manager Akun |  |
| 105 | ✅ | B: Owner cannot hand out a role of another company |  |
| 106 | ✅ | B: user creation ignores a forged company_id in the form |  |
| 107 | ✅ | B: bsales can log in |  |
| 108 | ✅ | B: bgudang can log in |  |
| 109 | ✅ | B: bfin can log in |  |
| 110 | ✅ | B: bhrd can log in |  |
| 111 | ✅ | B: bstaff can log in |  |
| 112 | ✅ | B: bmgr can log in |  |
| 113 | ✅ | B: Sales menu shows Sales/Inventory only |  |
| 114 | ✅ | B: Keuangan menu shows Finance/Reports only |  |
| 115 | ✅ | B: Staff (self-service) dashboard offers My Payslip + Attendance only |  |
| 116 | ✅ | B: Staff dashboard links point to /attendance/me (not the admin page) |  |
| 117 | ✅ | B: Owner menu shows every module |  |
| 118 | ✅ | B: bsales may open /sales |  |
| 119 | ✅ | B: bsales may open /sales/create |  |
| 120 | ✅ | B: bsales may open /sales/customers |  |
| 121 | ✅ | B: bsales may open /inventory |  |
| 122 | ✅ | B: bsales URL /finance blocked on the server |  |
| 123 | ✅ | B: bsales URL /purchasing blocked on the server |  |
| 124 | ✅ | B: bsales URL /suppliers blocked on the server |  |
| 125 | ✅ | B: bsales URL /payroll blocked on the server |  |
| 126 | ✅ | B: bsales URL /users blocked on the server |  |
| 127 | ✅ | B: bsales URL /roles blocked on the server |  |
| 128 | ✅ | B: bsales URL /reports blocked on the server |  |
| 129 | ✅ | B: bsales URL /employees blocked on the server |  |
| 130 | ✅ | B: bsales URL /inventory/products/create blocked on the server |  |
| 131 | ✅ | B: bsales URL /inventory/stock-adjustments/create blocked on the server |  |
| 132 | ✅ | B: bgudang may open /inventory |  |
| 133 | ✅ | B: bgudang may open /inventory/products/create |  |
| 134 | ✅ | B: bgudang may open /purchasing |  |
| 135 | ✅ | B: bgudang may open /purchasing/create |  |
| 136 | ✅ | B: bgudang may open /suppliers |  |
| 137 | ✅ | B: bgudang may open /inventory/categories |  |
| 138 | ✅ | B: bgudang may open /inventory/units |  |
| 139 | ✅ | B: bgudang URL /sales blocked on the server |  |
| 140 | ✅ | B: bgudang URL /finance blocked on the server |  |
| 141 | ✅ | B: bgudang URL /payroll blocked on the server |  |
| 142 | ✅ | B: bgudang URL /users blocked on the server |  |
| 143 | ✅ | B: bgudang URL /reports blocked on the server |  |
| 144 | ✅ | B: bfin may open /finance |  |
| 145 | ✅ | B: bfin may open /reports |  |
| 146 | ✅ | B: bfin may open /reports/sales |  |
| 147 | ✅ | B: bfin URL /sales blocked on the server |  |
| 148 | ✅ | B: bfin URL /inventory blocked on the server |  |
| 149 | ✅ | B: bfin URL /users blocked on the server |  |
| 150 | ✅ | B: bfin URL /payroll blocked on the server |  |
| 151 | ✅ | B: bfin URL /employees blocked on the server |  |
| 152 | ✅ | B: bhrd may open /employees |  |
| 153 | ✅ | B: bhrd may open /employees/create |  |
| 154 | ✅ | B: bhrd may open /attendance |  |
| 155 | ✅ | B: bhrd may open /payroll |  |
| 156 | ✅ | B: bhrd URL /finance blocked on the server |  |
| 157 | ✅ | B: bhrd URL /inventory blocked on the server |  |
| 158 | ✅ | B: bhrd URL /users blocked on the server |  |
| 159 | ✅ | B: bhrd URL /sales blocked on the server |  |
| 160 | ✅ | B: bstaff may open /attendance/me |  |
| 161 | ✅ | B: bstaff may open /payslip |  |
| 162 | ✅ | B: bstaff URL /attendance blocked on the server |  |
| 163 | ✅ | B: bstaff URL /employees blocked on the server |  |
| 164 | ✅ | B: bstaff URL /payroll blocked on the server |  |
| 165 | ✅ | B: bstaff URL /inventory blocked on the server |  |
| 166 | ✅ | B: bstaff URL /finance blocked on the server |  |
| 167 | ✅ | B: bstaff URL /sales blocked on the server |  |
| 168 | ✅ | B: Sales user cannot create a product by direct POST (403) |  |
| 169 | ✅ | B: Sales user lacks sales.delete -> cancel POST is 403 |  |
| 170 | ✅ | B: Staff cannot generate payroll (403) |  |
| 171 | ✅ | ESC: user-manager cannot create a user with the Owner role |  |
| 172 | ✅ | ESC: user-manager cannot reset the Owner password |  |
| 173 | ✅ | ESC: user-manager cannot demote/edit the Owner account |  |
| 174 | ✅ | ESC: user-manager cannot deactivate the Owner |  |
| 175 | ✅ | ESC: role-manager cannot grant permissions he does not hold |  |
| 176 | ✅ | ESC: role-manager can create a role within his own permissions |  |
| 177 | ✅ | ESC: user cannot edit his own role |  |
| 178 | ✅ | ESC: Owner role cannot be modified |  |
| 179 | ✅ | ESC: Owner role cannot be deleted |  |
| 180 | ✅ | ROLE: role in use by a user cannot be deleted |  |
| 181 | ✅ | USER: last active Owner / own account cannot be deactivated |  |
| 182 | ✅ | PERM: bsales can open /sales/customers/create before change |  |
| 183 | ✅ | PERM: role edit applies immediately to a logged-in user |  |
| 184 | ✅ | PERM: re-granting works again |  |
| 185 | ✅ | USER: btemp logged in |  |
| 186 | ✅ | USER: deactivated user is logged out on next request |  |
| 187 | ✅ | USER: deactivated user cannot log in again |  |
| 188 | ✅ | FLOW: gudang creates supplier in company B |  |
| 189 | ✅ | FLOW: product created with company_id of B and initial stock 10 |  |
| 190 | ✅ | FLOW: initial stock movement stored with company_id |  |
| 191 | ✅ | FLOW: second product with zero opening stock |  |
| 192 | ✅ | ISO: product cannot use a category of another company |  |
| 193 | ✅ | FLOW: sales user creates customer in company B |  |
| 194 | ✅ | FLOW: PO created (status ordered, total 7.200.000) |  |
| 195 | ✅ | FLOW: PO items carry company_id |  |
| 196 | ✅ | FLOW: stock unchanged until goods are received |  |
| 197 | ✅ | FLOW: partial receipt -> PO partially_received |  |
| 198 | ✅ | FLOW: stock increased by received quantities (P1 15, P2 8) |  |
| 199 | ✅ | FLOW: weighted average cost P1 = (10*1.000.000+5*1.200.000)/15 |  |
| 200 | ✅ | FLOW: goods receipt rows carry company_id |  |
| 201 | ✅ | FLOW: over-receiving is rejected and stock unchanged |  |
| 202 | ✅ | FLOW: second receipt completes the PO -> received |  |
| 203 | ✅ | FLOW: stock movement ledger ties to current stock (P1) |  |
| 204 | ✅ | FLOW: received PO cannot be received again |  |
| 205 | ✅ | FLOW: overselling is rejected (stock check) |  |
| 206 | ✅ | FLOW: sale created with correct totals |  |
| 207 | ✅ | FLOW: sale deducted stock exactly once (P1 12, P2 16) |  |
| 208 | ✅ | FLOW: sale items + movements carry company_id |  |
| 209 | ✅ | FLOW: second sale exceeding remaining stock rejected |  |
| 210 | ✅ | FLOW: discount larger than subtotal rejected |  |
| 211 | ✅ | FLOW: partial payment recorded -> partial |  |
| 212 | ✅ | FLOW: payment row carries company_id |  |
| 213 | ✅ | FLOW: overpayment rejected |  |
| 214 | ✅ | FLOW: settling the remainder -> paid, no double counting |  |
| 215 | ✅ | FLOW: cancel needs sales.delete (user lacks it -> 403) |  |
| 216 | ✅ | FLOW: a paid sale cannot be cancelled (refund first) |  |
| 217 | ✅ | FLOW: second sale created (stock P2 14) |  |
| 218 | ✅ | FLOW: owner cancels unpaid sale -> status cancelled, stock restored once |  |
| 219 | ✅ | FLOW: cancelling twice does not restore stock twice |  |
| 220 | ✅ | FLOW: cancelled sale cannot receive payment |  |
| 221 | ✅ | FLOW: stock adjustment updates stock + movement with company_id |  |
| 222 | ✅ | FLOW: stock never negative anywhere in company B |  |
| 223 | ✅ | FIN: finance page total sales = DB (completed sales only) |  |
| 224 | ✅ | FIN: finance page payments received = DB sum of payments |  |
| 225 | ✅ | FIN: finance does not include legacy company's 22.500.000 |  |
| 226 | ✅ | REPORT: reports index shows B purchase value 7.200.000 |  |
| 227 | ✅ | REPORT: sales report lists B invoice and excludes legacy invoice |  |
| 228 | ✅ | REPORT: inventory report lists B products only |  |
| 229 | ✅ | REPORT: purchasing report lists B PO only |  |
| 230 | ✅ | REPORT: invalid date range is refused |  |
| 231 | ✅ | DASH: B dashboard now counts 2 products |  |
| 232 | ✅ | DASH: B dashboard shows B sales total |  |
| 233 | ✅ | HR: employee created in company B |  |
| 234 | ✅ | ISO: employee cannot be linked to a login of another company |  |
| 235 | ✅ | HR: staff self check-in stored with company_id |  |
| 236 | ✅ | HR: double check-in does not create a second row |  |
| 237 | ✅ | HR: HRD stores attendance for own employee |  |
| 238 | ✅ | ISO: HRD cannot record attendance for another company's employee |  |
| 239 | ✅ | HR: payroll generated only for company B employees |  |
| 240 | ✅ | HR: payroll counts attendance (present_days >= 1) |  |
| 241 | ✅ | HR: allowance/deduction -> net salary 4.200.000 |  |
| 242 | ✅ | HR: payroll finalized |  |
| 243 | ✅ | HR: attendance locked after payroll finalized |  |
| 244 | ✅ | HR: staff sees own payslip |  |
| 245 | ✅ | ISO: staff cannot open a legacy payslip |  |
| 246 | ✅ | HR: payroll CSV export only has B rows |  |
| 247 | ✅ | ISO B->A: victim company data unchanged after 45 hostile requests |  |
| 248 | ✅ | ISO B->A: no victim data rendered in any GET response |  |
| 249 | ✅ | ISO A->B: victim company data unchanged after 45 hostile requests |  |
| 250 | ✅ | ISO A->B: no victim data rendered in any GET response |  |
| 251 | ✅ | ISO bgudang->A: victim company data unchanged after 45 hostile requests |  |
| 252 | ✅ | ISO bgudang->A: no victim data rendered in any GET response |  |
| 253 | ✅ | ISO bsales->A: victim company data unchanged after 45 hostile requests |  |
| 254 | ✅ | ISO bsales->A: no victim data rendered in any GET response |  |
| 255 | ✅ | ISO putri->B: victim company data unchanged after 45 hostile requests |  |
| 256 | ✅ | ISO putri->B: no victim data rendered in any GET response |  |
| 257 | ✅ | ISO reynald->B: victim company data unchanged after 45 hostile requests |  |
| 258 | ✅ | ISO reynald->B: no victim data rendered in any GET response |  |
| 259 | ✅ | ISO: forged company_id in form is ignored (category lands in A) |  |
| 260 | ✅ | ISO: ?company_id= in the URL has no effect on reports |  |
| 261 | ✅ | ISO: forged company_id in a cookie/session value cannot cross companies |  |
| 262 | ✅ | ISO: tampered session cookie is rejected |  |
| 263 | ✅ | AUTH: anonymous users are redirected to login on all modules |  |
| 264 | ✅ | ISO: B's /inventory list shows nothing of A |  |
| 265 | ✅ | ISO: B's /sales list shows nothing of A |  |
| 266 | ✅ | ISO: B's /users list shows nothing of A |  |
| 267 | ✅ | ISO: B's /employees list shows nothing of A |  |
| 268 | ✅ | ISO: B's /roles list shows nothing of A |  |
| 269 | ✅ | UI: view-only user sees the product list |  |
| 270 | ✅ | UI: view-only user sees no Add/Edit/Delete product controls |  |
| 271 | ✅ | UI: owner sees the product controls |  |
| 272 | ✅ | UI: view-only user has no export links |  |
| 273 | ✅ | EXPORT: stock Excel is a real xlsx containing B products only |  |
| 274 | ✅ | EXPORT: xlsx has Laptop B1 and no legacy product |  |
| 275 | ✅ | EXPORT: stock PDF generated |  |
| 276 | ✅ | EXPORT: stock report page offers export buttons to owner |  |
| 277 | ✅ | EMPTY: new company registered |  |
| 278 | ✅ | EMPTY: new owner logs in |  |
| 279 | ✅ | EMPTY: a brand-new company opens every module without errors |  |
| 280 | ✅ | EMPTY: new company dashboard shows zero values, not legacy numbers |  |
| 281 | ✅ | DEMO: seeder refuses to run in production |  |
| 282 | ✅ | DEMO: seeder creates the demo company |  |
| 283 | ✅ | DEMO: second run creates no duplicates |  |
| 284 | ✅ | DEMO: every module has data |  |
| 285 | ✅ | DEMO: other companies' data untouched by seeding |  |
| 286 | ✅ | DEMO-INT: no negative stock / ledger balance |  |
| 287 | ✅ | DEMO-INT: stock equals ledger sum and last balance |  |
| 288 | ✅ | DEMO-INT: sale totals = items - discount; paid = sum(payments); no overpayment |  |
| 289 | ✅ | DEMO-INT: payment_status consistent; cancelled sales have no payment |  |
| 290 | ✅ | DEMO-INT: PO totals, received qty and status consistent |  |
| 291 | ✅ | DEMO-INT: payroll net = basic + allowance - deduction |  |
| 292 | ✅ | DEMO-INT: no cross-company references |  |
| 293 | ✅ | DEMO: no built-in Super Admin/Admin/Employee roles |  |
| 294 | ✅ | DEMO: no NULL company_id in demo rows' parents |  |
| 295 | ✅ | DEMO-UI: /dashboard opens with demo data |  |
| 296 | ✅ | DEMO-UI: /inventory opens with demo data |  |
| 297 | ✅ | DEMO-UI: /inventory/categories opens with demo data |  |
| 298 | ✅ | DEMO-UI: /inventory/units opens with demo data |  |
| 299 | ✅ | DEMO-UI: /inventory/stock-adjustments opens with demo data |  |
| 300 | ✅ | DEMO-UI: /inventory/reports/stock opens with demo data |  |
| 301 | ✅ | DEMO-UI: /suppliers opens with demo data |  |
| 302 | ✅ | DEMO-UI: /sales/customers opens with demo data |  |
| 303 | ✅ | DEMO-UI: /purchasing opens with demo data |  |
| 304 | ✅ | DEMO-UI: /sales opens with demo data |  |
| 305 | ✅ | DEMO-UI: /finance opens with demo data |  |
| 306 | ✅ | DEMO-UI: /reports opens with demo data |  |
| 307 | ✅ | DEMO-UI: /employees opens with demo data |  |
| 308 | ✅ | DEMO-UI: /attendance opens with demo data |  |
| 309 | ✅ | DEMO-UI: /payroll opens with demo data |  |
| 310 | ✅ | DEMO-UI: /users opens with demo data |  |
| 311 | ✅ | DEMO-UI: /roles opens with demo data |  |
| 312 | ✅ | DEMO-UI: dashboard shows demo company and product count from DB |  |
| 313 | ✅ | DEMO-UI: dashboard shows no data of other companies |  |
| 314 | ✅ | DEMO-UI: Finance totals equal DB (sales, payments received) |  |
| 315 | ✅ | DEMO-UI: sales list shows demo invoice; detail & invoice open |  |
| 316 | ✅ | DEMO-UI: sales report (date filter) lists demo invoices |  |
| 317 | ✅ | DEMO-UI: product detail opens |  |
| 318 | ✅ | DEMO-ROLE: Staf Penjualan opens /sales, blocked from /finance and /payroll |  |
| 319 | ✅ | DEMO-ROLE: Staf Keuangan opens /finance, blocked from /inventory/products/create |  |
| 320 | ✅ | DEMO-ROLE: Staf Gudang opens /purchasing and export, blocked from /sales |  |
| 321 | ✅ | DEMO-ROLE: Staf HRD opens /payroll and /attendance |  |
| 322 | ✅ | DEMO-ROLE: Karyawan sees own payslip; another employee's slip denied |  |
| 323 | ✅ | DEMO-ROLE: Karyawan cannot read someone else's payslip |  |
| 324 | ✅ | DEMO-FLOW: purchase receive on demo data adds stock |  |
| 325 | ✅ | DEMO-FLOW: sale on demo data reduces stock |  |
| 326 | ✅ | DEMO-FLOW: overselling still rejected on demo data |  |
| 327 | ✅ | ISO B->DEMO: victim company data unchanged after 45 hostile requests |  |
| 328 | ✅ | ISO B->DEMO: no victim data rendered in any GET response |  |
| 329 | ✅ | ISO DEMO->B: victim company data unchanged after 45 hostile requests |  |
| 330 | ✅ | ISO DEMO->B: no victim data rendered in any GET response |  |
| 331 | ✅ | ISO DEMO->A: victim company data unchanged after 45 hostile requests |  |
| 332 | ✅ | ISO DEMO->A: no victim data rendered in any GET response |  |
| 333 | ✅ | ISO: B owner's lists show no demo data |  |
| 334 | ✅ | DEMO: removal needs no data of other companies |  |
| 335 | ✅ | DEMO-REMOVE: demo company and all its rows are gone |  |
| 336 | ✅ | DEMO-REMOVE: other companies (A, B, others) byte-identical to before demo existed |  |
| 337 | ✅ | DEMO-REMOVE: removal with no demo is a safe no-op |  |
| 338 | ✅ | DEMO: can be re-created after removal |  |
| 339 | ✅ | DEMO-REMOVE: removal after re-creation also clean |  |
