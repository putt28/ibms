"""Tiny HTTP client for the IBMS end-to-end tests (handles cookies + CSRF)."""
import re
import requests

BASE = "http://localhost:8080"
TOKEN_RE = re.compile(r'name="csrf_test_name"\s+value="([^"]+)"')
TOKEN_RE2 = re.compile(r'value="([^"]+)"\s+name="csrf_test_name"')


class Client:
    def __init__(self, base=BASE):
        self.base = base
        self.s = requests.Session()

    def get(self, path, **kw):
        return self.s.get(self.base + path, allow_redirects=kw.pop("allow_redirects", True), **kw)

    def token(self, from_path="/login"):
        r = self.get(from_path)
        m = TOKEN_RE.search(r.text) or TOKEN_RE2.search(r.text)
        if not m:
            # fall back to the CSRF cookie value (cookie-based protection)
            return None
        return m.group(1)

    def post(self, path, data=None, token_from=None, allow_redirects=True):
        data = dict(data or {})
        tok = self.token(token_from or "/dashboard")
        if tok is None:
            tok = self.token("/login")
        if tok:
            data["csrf_test_name"] = tok
        return self.s.post(self.base + path, data=data, allow_redirects=allow_redirects)

    def login(self, username, password):
        r = self.get("/login")
        m = TOKEN_RE.search(r.text) or TOKEN_RE2.search(r.text)
        data = {"username": username, "password": password}
        if m:
            data["csrf_test_name"] = m.group(1)
        return self.s.post(self.base + "/login", data=data, allow_redirects=True)

    def logout(self):
        return self.post("/logout", token_from="/dashboard")
