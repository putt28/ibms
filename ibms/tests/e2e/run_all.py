import glob, os, sys
sys.path.insert(0, os.path.dirname(__file__))
import lib
ns = {"__name__": "e2e"}
for f in sorted(glob.glob(os.path.join(os.path.dirname(__file__), "test_*.py"))):
    print(f"\n===== {os.path.basename(f)} =====")
    try:
        exec(compile(open(f).read(), f, "exec"), ns)
    except Exception as e:  # a crash is a failure, keep going
        import traceback; traceback.print_exc()
        lib.check(f"{os.path.basename(f)} ran without crashing", False, repr(e))
out = os.path.join(os.path.dirname(__file__), "..", "..", "documentation", "testing", "e2e-results.md")
os.makedirs(os.path.dirname(out), exist_ok=True)
ok, total = lib.save(out)
print(f"\n{ok}/{total} checks passed -> {os.path.relpath(out)}")
sys.exit(0 if ok == total else 1)
