"""Generates the holiday versions of the home page photo with the Higgsfield API (Qwen Image 3 Edit).

The key is read from the project's .env (HF_KEY=key-id:secret) and is never printed.
Usage:  python3 -I higgsfield_generate.py            (all 4)
        python3 -I higgsfield_generate.py sneg bozic (only some)
Results: higgsfield/<name>.png + higgsfield/log.json
"""
import json
import pathlib
import sys
import time
import urllib.request

ROOT = pathlib.Path(__file__).resolve().parents[2]
OUT = pathlib.Path(__file__).resolve().parent / "higgsfield"
SRC = ROOT / "wordpress-theme/cveta-cvetic/assets/img/design/home-hero.jpg"
API = "https://api.higgsfield.ai"

KEEP = ("Edit this exact photo. Keep the same bouquet, the same flowers and their colors, the same pink wrapping paper, "
        "the same framing, camera angle and soft pink background exactly as they are. The left third of the image must stay "
        "an empty, plain, soft light-pink backdrop with no objects and no writing. Photorealistic, soft daylight, "
        "delicate and elegant, no text, no letters, no people. ")
PROMPTS = {
    "sneg": KEEP + "Add a gentle winter atmosphere: soft falling snowflakes, a small white snowdrift along the bottom edge, "
                   "faint frost sparkle on the pink wrapping paper.",
    "bozic": KEEP + "Add a fresh green fir branch entering from the right edge with two or three glass Christmas ornaments in "
                    "pink, violet and gold hanging on it, a little snow on the branch, light snowfall, a soft snowdrift at the bottom.",
    "docek": KEEP + "Add a warm fairy-light garland draped across the top of the background with soft golden bokeh, "
                    "a few falling snowflakes and a light snowdrift along the bottom edge.",
    "zima": KEEP + "Add a cozy New Year mood: soft snowdrifts along the bottom, a fir branch from the right with pink and gold "
                   "ornaments, a warm fairy-light garland in the background and gently falling snow.",
}
NEGATIVE = "text, letters, words, typography, captions, logo, labels, buttons, watermark, people, hands, changed bouquet, different flowers, dark background, clutter on the left side"


def key():
    for line in (ROOT / ".env").read_text().splitlines():
        if line.startswith("HF_KEY="):
            return line.split("=", 1)[1].strip()
    sys.exit("HF_KEY is missing in .env")


def call(method, url, body=None, headers=None, data=None):
    h = {"Authorization": f"Key {key()}", "Content-Type": "application/json", "Accept": "application/json"}
    if headers is not None:
        h = headers
    payload = data if data is not None else (json.dumps(body).encode() if body is not None else None)
    req = urllib.request.Request(url, data=payload, method=method, headers=h)
    with urllib.request.urlopen(req, timeout=120) as r:
        raw = r.read()
    return json.loads(raw) if raw else {}


def main(names):
    OUT.mkdir(exist_ok=True)
    up = call("POST", f"{API}/files/generate-upload-url", {"content_type": "image/jpeg"})
    call("PUT", up["upload_url"], headers=up.get("upload_headers") or {"Content-Type": "image/jpeg"}, data=SRC.read_bytes())
    src_url = up["public_url"]
    print("photo uploaded")

    jobs = {}
    for n in names:
        r = call("POST", f"{API}/alibaba/qwen-image-3/edit", {
            "prompt": PROMPTS[n], "negative_prompt": NEGATIVE, "image_urls": [src_url],
            "resolution": "2k", "aspect_ratio": "4:3", "prompt_extend": False, "enable_thinking": False,
        })
        jobs[n] = r["request_id"]
        print(n, "queued")

    log = {}
    pending = dict(jobs)
    deadline = time.time() + 900
    while pending and time.time() < deadline:
        time.sleep(8)
        for n, rid in list(pending.items()):
            s = call("GET", f"{API}/requests/{rid}/status")
            st = s.get("status")
            if st in ("completed", "failed", "nsfw", "canceled"):
                del pending[n]
                log[n] = {"status": st, "request_id": rid}
                if st == "completed":
                    url = s["images"][0]["url"]
                    with urllib.request.urlopen(url, timeout=120) as r:
                        (OUT / f"{n}.png").write_bytes(r.read())
                    log[n]["file"] = f"higgsfield/{n}.png"
                print(n, st)
    for n in pending:
        log[n] = {"status": "timeout", "request_id": pending[n]}
        print(n, "still running")
    (OUT / "log.json").write_text(json.dumps(log, indent=2))


if __name__ == "__main__":
    main(sys.argv[1:] or list(PROMPTS))
