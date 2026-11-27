"""Second Higgsfield round: livelier New Year versions of the home page photo.

- Videos (Kling 2.5 Turbo Pro, image-to-video, 5 s): the existing holiday photos come alive,
  snow falls and lights twinkle, camera does not move.
- Images (Qwen Image 3 Edit): two more festive photos, same bouquet, left third stays empty.

The key is read from the project's .env (HF_KEY=key-id:secret) and is never printed.
Usage:  python3 -I higgsfield_wow.py                 (everything)
        python3 -I higgsfield_wow.py video-zima magija
Results: higgsfield/<name>.mp4 / .png + higgsfield/log-wow.json
"""
import json
import pathlib
import sys
import time
import urllib.request

HERE = pathlib.Path(__file__).resolve().parent
ROOT = HERE.parents[1]
OUT = HERE / "higgsfield"
API = "https://api.higgsfield.ai"
HERO = ROOT / "wordpress-theme/cveta-cvetic/assets/img/design/home-hero.jpg"

KEEP = ("Edit this exact photo. Keep the same bouquet, the same flowers and their colors, the same pink wrapping paper, "
        "the same framing and camera angle exactly as they are. The left third of the image must stay "
        "an empty, plain, soft light-pink backdrop with no objects and no writing. Photorealistic, "
        "delicate and elegant, no text, no letters, no people. ")
NEG_IMG = ("text, letters, words, typography, captions, headline, title, poster, banner, flyer, advertisement layout, greeting card, logo, labels, buttons, icons, watermark, people, hands, "
           "changed bouquet, different flowers, dark background, clutter on the left side")

VIDEO_PROMPT = ("Locked-off static camera, no camera movement at all. Soft snowflakes slowly drift down through the whole scene, "
                "the fairy-light bokeh gently twinkles and glows, the Christmas ornaments sway very slightly. "
                "The bouquet stays still and unchanged. Calm, cozy, elegant winter magic, smooth and seamless.")
NEG_VID = "camera movement, zoom, pan, shaking, text, letters, people, hands, morphing flowers, flicker, distortion"

JOBS = {
    # name: (kind, source image, prompt[, aspect ratio])
    "grana2": ("image", HERE / "higgsfield/plavo.png", "Keep the background exactly as it is: a perfectly flat, uniform, solid pure blue color everywhere, no gradient, no shadow, no texture. "
               "On it, place a realistic studio photograph of ONE single lush, fluffy, full fir branch (Nordmann fir, dense dark-green needles) lying horizontally across the middle, "
               "its left end drooping down slightly in a natural soft curve, lightly dusted with real snow, with one natural brown pine cone attached near the right end. "
               "Only one branch, no berries, no other objects. Sharp focus, crisp details, soft even lighting. The branch does not touch the edges of the image. No text.", "16:9"),
    "kugla": ("image", HERE / "higgsfield/zeleno.png", "Keep the background exactly as it is: a perfectly flat, uniform, solid green color everywhere, no gradient, no shadow, no texture. "
              "In the center, place a realistic studio photograph of ONE elegant glossy glass Christmas bauble hanging straight down from a thin gold thread that goes up to the top edge of the image, "
              "with a fine ornate gold metal cap. The bauble is pearly pink fading to violet, with delicate hand-painted white snowflakes and a little gold glitter, a soft white highlight. "
              "The bauble reflects only warm white and pink light, not the green background. Sharp focus, photorealistic. No text, no other objects.", "3:4"),
    "grane": ("image", HERE / "higgsfield/plavo.png", "Keep the background exactly as it is: a perfectly flat, uniform, solid pure blue color everywhere, no gradient, no shadow, no texture. "
              "On it, in the center, place a realistic studio photograph of three fresh natural fir branches (Nordmann fir, dense dark-green needles) laid crosswise in a fan, "
              "lightly dusted with real snow, with a small cluster of three glossy red holly berries and one small pine cone where the branches cross. "
              "Sharp focus, crisp natural details, soft even lighting from above. The branches do not touch the edges of the image. No text, no people.", "4:3"),
    "grana": ("image", HERE / "higgsfield/plavo.png", "Keep the background exactly as it is: a perfectly flat, uniform, solid pure blue color everywhere, no gradient, no shadow, no texture. "
              "On it, in the center, place a realistic studio photograph of one long fresh natural fir branch (Nordmann fir, dense dark-green needles) lying horizontally, "
              "with a smaller side twig, lightly dusted with real snow and a small sprig of red berries at its base. "
              "Sharp focus, crisp natural details, soft even lighting. The branch does not touch the edges of the image. No text, no people.", "4:3"),
    "bajka": ("image", HERO, "Keep this exact bouquet (same flowers, colors and pink wrapping) and make it the hero of a WIDE festive New Year scene. "
        "The bouquet stands in the right third of the frame. The scene continues far to the left: " "several small snowy Christmas trees decorated with pink, violet and gold baubles stand behind and beside it, more decorated fir trees fade into a dreamy blurred pink background, soft snowdrifts, a few wrapped gifts with satin bows at the foot of the trees, gently falling snow."
        " Towards the left edge the scene becomes softer and simpler: pale pink misty haze, distant blurred fir trees, snowy ground with a few gifts low near the bottom. The upper left area is only a soft empty pink haze. Photorealistic photograph, shallow depth of field, soft light, pink, violet and gold palette.", "16:9"),
    "bajka-m": ("image", HERO, "Keep this exact bouquet (same flowers, colors and pink wrapping) and make it the hero of a TALL vertical festive New Year scene. "
        "The bouquet stands in the upper half of the frame, centered slightly right. " "Around it: " "several small snowy Christmas trees decorated with pink, violet and gold baubles stand behind and beside it, more decorated fir trees fade into a dreamy blurred pink background, soft snowdrifts, a few wrapped gifts with satin bows at the foot of the trees, gently falling snow."
        " The bottom third of the frame is soft white snowy ground fading into pale pink mist, plain and empty. Photorealistic photograph, shallow depth of field, soft light, pink, violet and gold palette.", "9:16"),
    "pokloni2": ("image", HERO, "Keep this exact bouquet (same flowers, colors and pink wrapping) and make it the hero of a WIDE festive New Year scene. "
        "The bouquet stands in the right third of the frame. The scene continues far to the left: " "many elegant gift boxes in pink, lilac, white and gold with big satin bows are stacked around the bouquet and along the bottom of the frame, a tall decorated Christmas tree with warm fairy lights stands behind, small fir branches and baubles in the snow, light snowfall."
        " Towards the left edge the scene becomes softer and simpler: pale pink misty haze, distant blurred fir trees, snowy ground with a few gifts low near the bottom. The upper left area is only a soft empty pink haze. Photorealistic photograph, shallow depth of field, soft light, pink, violet and gold palette.", "16:9"),
    "pokloni2-m": ("image", HERO, "Keep this exact bouquet (same flowers, colors and pink wrapping) and make it the hero of a TALL vertical festive New Year scene. "
        "The bouquet stands in the upper half of the frame, centered slightly right. " "Around it: " "many elegant gift boxes in pink, lilac, white and gold with big satin bows are stacked around the bouquet and along the bottom of the frame, a tall decorated Christmas tree with warm fairy lights stands behind, small fir branches and baubles in the snow, light snowfall."
        " The bottom third of the frame is soft white snowy ground fading into pale pink mist, plain and empty. Photorealistic photograph, shallow depth of field, soft light, pink, violet and gold palette.", "9:16"),
    "noc": ("image", HERO, "Keep this exact bouquet (same flowers, colors and pink wrapping) and make it the hero of a WIDE festive New Year scene. "
        "The bouquet stands in the right third of the frame. The scene continues far to the left: " "a cozy winter evening: a row of decorated Christmas trees glowing with warm golden fairy lights, soft golden bokeh, wrapped gifts and glass lanterns with candles in fluffy snow, gentle snowfall, magical warm atmosphere with pink tones."
        " Towards the left edge the scene becomes softer and simpler: pale pink misty haze, distant blurred fir trees, snowy ground with a few gifts low near the bottom. The upper left area is only a soft empty pink haze. Photorealistic photograph, shallow depth of field, soft light, pink, violet and gold palette.", "16:9"),
    "noc-m": ("image", HERO, "Keep this exact bouquet (same flowers, colors and pink wrapping) and make it the hero of a TALL vertical festive New Year scene. "
        "The bouquet stands in the upper half of the frame, centered slightly right. " "Around it: " "a cozy winter evening: a row of decorated Christmas trees glowing with warm golden fairy lights, soft golden bokeh, wrapped gifts and glass lanterns with candles in fluffy snow, gentle snowfall, magical warm atmosphere with pink tones."
        " The bottom third of the frame is soft white snowy ground fading into pale pink mist, plain and empty. Photorealistic photograph, shallow depth of field, soft light, pink, violet and gold palette.", "9:16"),
    "video-zima": ("video", ROOT / "wordpress-theme/cveta-cvetic/assets/holiday/foto/zima.jpg", VIDEO_PROMPT),
    "video-docek": ("video", ROOT / "wordpress-theme/cveta-cvetic/assets/holiday/foto/docek.jpg", VIDEO_PROMPT),
    "video-magija": ("video", ROOT / "wordpress-theme/cveta-cvetic/assets/holiday/foto/magija.jpg", VIDEO_PROMPT),
    "magija": ("image", HERO, KEEP + "Turn it into a magical Christmas evening: warm golden fairy lights and soft golden bokeh "
               "glowing in the background on the right, a softly blurred decorated Christmas tree behind the bouquet on the right, "
               "two elegant gift boxes wrapped in pink and violet paper with satin ribbons at the foot of the bouquet, "
               "fluffy snow on the ground and gently falling snowflakes. Cozy, festive, premium florist photo."),
    "pokloni": ("image", HERO, KEEP + "Add a festive New Year still life around the bouquet on the right side only: a few pine cones dusted "
                "with snow, sprigs of fir, a small pink and gold gift box with a bow, sparkling glass ornaments in pink, violet and gold "
                "lying in soft white snow at the bottom, warm twinkling fairy lights along the bottom edge, light snowfall."),
}


def key():
    for line in (ROOT / ".env").read_text().splitlines():
        if line.startswith("HF_KEY="):
            return line.split("=", 1)[1].strip()
    sys.exit("HF_KEY is missing in .env")


def call(method, url, body=None, headers=None, data=None):
    h = headers if headers is not None else {
        "Authorization": f"Key {key()}", "Content-Type": "application/json", "Accept": "application/json"}
    payload = data if data is not None else (json.dumps(body).encode() if body is not None else None)
    req = urllib.request.Request(url, data=payload, method=method, headers=h)
    with urllib.request.urlopen(req, timeout=180) as r:
        raw = r.read()
    return json.loads(raw) if raw else {}


_uploaded = {}


def upload(path):
    if path in _uploaded:
        return _uploaded[path]
    ct = "image/png" if path.suffix == ".png" else "image/jpeg"
    up = call("POST", f"{API}/files/generate-upload-url", {"content_type": ct})
    call("PUT", up["upload_url"], headers=up.get("upload_headers") or {"Content-Type": ct}, data=path.read_bytes())
    _uploaded[path] = up["public_url"]
    return up["public_url"]


def submit(name):
    kind, src, prompt = JOBS[name][:3]
    aspect = JOBS[name][3] if len(JOBS[name]) > 3 else "4:3"
    url = upload(src)
    if kind == "video":
        return call("POST", f"{API}/kling-video/v2.5-turbo/pro/image-to-video", {
            "prompt": prompt, "negative_prompt": NEG_VID, "image_url": url, "duration": 5, "cfg_scale": 0.5,
        })["request_id"]
    return call("POST", f"{API}/alibaba/qwen-image-3/edit", {
        "prompt": prompt, "negative_prompt": NEG_IMG, "image_urls": [url], "resolution": "2k",
        "aspect_ratio": aspect, "prompt_extend": False, "enable_thinking": False,
    })["request_id"]


def media_url(s):
    for k in ("video", "videos", "images"):
        v = s.get(k)
        if isinstance(v, list) and v:
            v = v[0]
        if isinstance(v, dict) and v.get("url"):
            return v["url"]
    return None


def main(names):
    OUT.mkdir(exist_ok=True)
    jobs = {}
    for n in names:
        jobs[n] = submit(n)
        print(n, "queued")
    log, pending, deadline = {}, dict(jobs), time.time() + 1500
    while pending and time.time() < deadline:
        time.sleep(10)
        for n, rid in list(pending.items()):
            s = call("GET", f"{API}/requests/{rid}/status")
            st = s.get("status")
            if st in ("completed", "failed", "nsfw", "canceled"):
                del pending[n]
                log[n] = {"status": st, "request_id": rid}
                if st == "completed":
                    u = media_url(s)
                    ext = ".mp4" if JOBS[n][0] == "video" else ".png"
                    if u:
                        with urllib.request.urlopen(u, timeout=300) as r:
                            (OUT / f"{n}{ext}").write_bytes(r.read())
                        log[n]["file"] = f"higgsfield/{n}{ext}"
                    else:
                        log[n]["raw_keys"] = sorted(s)
                print(n, st)
    for n in pending:
        log[n] = {"status": "timeout", "request_id": pending[n]}
        print(n, "still running")
    (OUT / "log-wow.json").write_text(json.dumps(log, indent=2))


if __name__ == "__main__":
    main(sys.argv[1:] or list(JOBS))
