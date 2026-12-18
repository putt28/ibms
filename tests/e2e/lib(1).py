import subprocess, json, re, datetime, os

DB = os.environ.get("IBMS_DB", "ibms_db")
RESULTS = []


def sql(q, db=None):
    out = subprocess.run(["mysql", "-uroot", "-N", "-B", db or DB, "-e", q],
                         capture_output=True, text=True)
    if out.returncode != 0:
        raise RuntimeError(out.stderr)
    rows = [r.split("\t") for r in out.stdout.strip().split("\n") if r != ""]
    return rows


def one(q):
    r = sql(q)
    return r[0][0] if r else None


def check(name, cond, detail=""):
    RESULTS.append({"name": name, "ok": bool(cond), "detail": str(detail)[:300]})
    print(("PASS " if cond else "FAIL ") + name + ("" if cond else "   <-- " + str(detail)[:300]))
    return bool(cond)


def text(html):
    t = re.sub(r"<script.*?</script>|<style.*?</style>", " ", html, flags=re.S)
    t = re.sub(r"<[^>]+>", " ", t)
    return re.sub(r"\s+", " ", t)


def denied(resp):
    """True when the app refused: 403, or redirected away with an error flash."""
    if resp.status_code in (401, 403):
        return True
    t = text(resp.text)
    return ("tidak memiliki hak akses" in t or "tidak ditemukan" in t.lower()
            or "tidak valid" in t.lower() or "ditolak" in t.lower())


def save(path):
    ok = sum(1 for r in RESULTS if r["ok"])
    with open(path, "w") as f:
        f.write("# Hasil Pengujian End-to-End IBMS\n\n")
        f.write(f"Dijalankan: {datetime.datetime.now():%Y-%m-%d %H:%M:%S}  \n")
        f.write(f"Total: **{len(RESULTS)}** pemeriksaan, **{ok} lulus**, **{len(RESULTS)-ok} gagal**\n\n")
        f.write("| # | Hasil | Pemeriksaan | Catatan |\n|---|---|---|---|\n")
        for i, r in enumerate(RESULTS, 1):
            f.write(f"| {i} | {'✅' if r['ok'] else '❌'} | {r['name']} | {r['detail'].replace('|','/') if not r['ok'] else ''} |\n")
    return ok, len(RESULTS)
