"""Saves the local WordPress site (http://localhost:8080) as static pages for a GitHub Pages demo.

Pages: the home page, everything linked from it on the same site (menu, categories, products), one level deep.
Assets (CSS, JS, images, fonts, video) are downloaded as they are referenced. Query strings (?ver=...) are dropped.
Every http://localhost:8080 address is rewritten to the Pages base path, e.g. /cveta-cvetic-novi-god-2027.

Usage: python3 -I tools/make_static_demo.py <output dir> <base path>
"""
import html
import pathlib
import re
import sys
import urllib.parse
import urllib.request

ORIGIN = "http://localhost:8080"
OUT = pathlib.Path(sys.argv[1])
BASE = sys.argv[2].rstrip("/")
SKIP = ("/wp-admin", "/wp-login", "/wp-json", "/feed", "/xmlrpc", "/cart", "/checkout", "/my-account", "/korpa",
        "/placanje", "/moj-nalog", "/lista-zelja", "/?", "/comments", "/panel-")
URL_RE = re.compile(r"""(?:(?:src|href|data-src|poster)=["']|url\(["']?|srcset=["'][^"']*?)(http://localhost:8080[^"')\s,]*)""")
ANY_RE = re.compile(r"http:(?:\\/|/){2}localhost:8080[^\"')\s,<>]*")


def get(url):
    req = urllib.request.Request(url, headers={"User-Agent": "static-demo"})
    with urllib.request.urlopen(req, timeout=60) as r:
        return r.read(), r.headers.get_content_type()


def local_path(url, is_page):
    p = urllib.parse.urlsplit(html.unescape(url)).path or "/"
    p = urllib.parse.unquote(p)
    if is_page:
        return OUT / p.lstrip("/") / "index.html"
    return OUT / p.lstrip("/")


def is_asset(url):
    path = urllib.parse.urlsplit(url).path
    return "/wp-content/" in path or "/wp-includes/" in path or re.search(r"\.\w{2,5}$", path) is not None


def rewrite(text):
    def fix(m):
        u = m.group(0)
        slash = "\\/" if "\\/" in u else "/"
        u2 = u.replace("\\/", "/")
        parts = urllib.parse.urlsplit(html.unescape(u2))
        keep_query = not is_asset(u2) and parts.query
        new = BASE + (parts.path or "/") + ("?" + parts.query if keep_query else "") + (("#" + parts.fragment) if parts.fragment else "")
        return new.replace("/", slash) if slash != "/" else new
    return ANY_RE.sub(fix, text)


pages = {ORIGIN + "/"}
assets, done = set(), set()


def collect(text, base_url, from_page):
    for m in re.finditer(r"""http:(?:\\/|/){2}localhost:8080[^"')\s,<>]*""", text):
        u = html.unescape(m.group(0).replace("\\/", "/")).split("#")[0]
        path = urllib.parse.urlsplit(u).path
        if is_asset(u):
            assets.add(u.split("?")[0])
        elif from_page and not any(path.startswith(s) or u.startswith(ORIGIN + s) for s in SKIP) and "?" not in u:
            pages.add(u)
    if not from_page:  # relative url(...) inside CSS
        for m in re.finditer(r"url\(['\"]?(?!data:|http|#)([^'\")]+)", text):
            assets.add(urllib.parse.urljoin(base_url, m.group(1)).split("?")[0])


home_html = get(ORIGIN + "/")[0].decode("utf-8", "replace")
collect(home_html, ORIGIN + "/", True)
for u in sorted(pages):
    try:
        body, ctype = get(u)
    except Exception as e:  # noqa: BLE001
        print("skip page", u, e)
        continue
    t = body.decode("utf-8", "replace")
    collect(t, u, False)
    for m in re.finditer(r"""http:(?:\\/|/){2}localhost:8080[^"')\s,<>]*""", t):
        a = html.unescape(m.group(0).replace("\\/", "/")).split("#")[0]
        if is_asset(a):
            assets.add(a.split("?")[0])
    dst = local_path(u, True)
    dst.parent.mkdir(parents=True, exist_ok=True)
    dst.write_text(rewrite(t))
    print("page", u)

while assets - done:
    for a in sorted(assets - done):
        done.add(a)
        try:
            body, ctype = get(a)
        except Exception as e:  # noqa: BLE001
            print("skip asset", a, e)
            continue
        dst = local_path(a, False)
        dst.parent.mkdir(parents=True, exist_ok=True)
        if a.endswith(".css") or a.endswith(".js"):
            t = body.decode("utf-8", "replace")
            if a.endswith(".css"):
                collect(t, a, False)
            dst.write_text(rewrite(t))
        else:
            dst.write_bytes(body)
# Files loaded by scripts at run time (not visible in the HTML): the greeting card's branch and bauble.
import shutil
img = pathlib.Path(__file__).resolve().parents[1] / "wordpress-theme/cveta-cvetic/assets/holiday/img"
dst = OUT / "wp-content/themes/cveta-cvetic/assets/holiday/img"
dst.mkdir(parents=True, exist_ok=True)
for f in img.glob("*.webp"):
    shutil.copy(f, dst / f.name)
for junk in (OUT / "wp-admin",):  # form endpoints picked up as "assets"
    shutil.rmtree(junk, ignore_errors=True)
(OUT / ".nojekyll").write_text("")
(OUT / "404.html").write_text((OUT / "index.html").read_text())
print("pages", len(pages), "assets", len(done))
