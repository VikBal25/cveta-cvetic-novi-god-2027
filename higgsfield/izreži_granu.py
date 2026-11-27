"""Cuts the blue background off the Higgsfield fir-branch photos -> transparent PNG for the greeting card.
Usage: <python with pillow+numpy> -I izreži_granu.py in.png out.png [width] [blue|green] [crop-top-fraction]"""
import sys
import numpy as np
from PIL import Image, ImageFilter

src, dst = sys.argv[1], sys.argv[2]
width = int(sys.argv[3]) if len(sys.argv) > 3 else 700
key = sys.argv[4] if len(sys.argv) > 4 else "blue"
top = float(sys.argv[5]) if len(sys.argv) > 5 else 0.0
im = Image.open(src).convert("RGB")
im = im.crop((0, int(im.height * top), im.width, im.height))
a = np.asarray(im).astype(np.float32)
if key == "green":                               # treat green as the key channel (swap G and B)
    a = a[..., [0, 2, 1]]
R, G, B = a[..., 0], a[..., 1], a[..., 2]
blue = B - np.maximum(R, G)                      # how much a pixel looks like the key colour
bg = np.median(blue[:40, :40])                   # background level from the corner
alpha = np.clip((bg * 0.75 - blue) / (bg * 0.5), 0, 1)   # full bg -> 0, no blue cast -> 1
alpha = np.asarray(Image.fromarray((alpha * 255).astype(np.uint8)).filter(ImageFilter.GaussianBlur(0.6))).astype(np.float32) / 255
# remove the blue spill from needle edges and snow
B2 = np.minimum(B, np.maximum(R, G) * 1.05 + 6)
out = (np.dstack([R, G, B2, alpha * 255]) if key == "blue" else np.dstack([R, B2, G, alpha * 255])).clip(0, 255).astype(np.uint8)
img = Image.fromarray(out)
img = img.crop(img.getchannel("A").point(lambda v: 255 if v > 20 else 0).getbbox())
img = img.resize((width, round(img.height * width / img.width)), Image.LANCZOS)
img.save(dst, optimize=True)
print(dst, img.size, "bg blue level", round(float(bg), 1))
