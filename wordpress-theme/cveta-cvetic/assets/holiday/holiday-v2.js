/* Praznični sloj 2 · BOŽIĆ: garland, lights, baubles, holly, light snow. Adds elements, moves nothing. */
(() => {
  const rnd = (a, b) => a + Math.random() * (b - a);
  const W = 220, H = 32;
  // A swag of fir: quadratic curve with needles; the segment repeats seamlessly.
  const P = [[0, 3], [110, 28], [220, 3]];
  const at = (t) => [(1 - t) ** 2 * P[0][0] + 2 * (1 - t) * t * P[1][0] + t * t * P[2][0], (1 - t) ** 2 * P[0][1] + 2 * (1 - t) * t * P[1][1] + t * t * P[2][1]];
  let g = `<svg xmlns="http://www.w3.org/2000/svg" width="${W}" height="${H}" viewBox="0 0 ${W} ${H}">`;
  g += `<path d="M${P[0]} Q${P[1]} ${P[2]}" fill="none" stroke="#24583a" stroke-width="4"/>`;
  for (let i = 0; i <= 110; i++) {
    const [x, y] = at(i / 110), a = rnd(0, Math.PI * 2), l = rnd(5, 9);
    g += `<line x1="${x.toFixed(1)}" y1="${y.toFixed(1)}" x2="${(x + Math.cos(a) * l).toFixed(1)}" y2="${(y + Math.sin(a) * l * 0.8).toFixed(1)}" stroke="${["#1f5a37", "#2c6b44", "#3b7d52", "#24583a"][i % 4]}" stroke-width="2" stroke-linecap="round"/>`;
  }
  [[0.12, "#c8264f"], [0.62, "#c8264f"], [0.88, "#b3123e"]].forEach(([t, c]) => { const [x, y] = at(t); g += `<circle cx="${(x + 3).toFixed(1)}" cy="${(y + 5).toFixed(1)}" r="3.3" fill="${c}"/><circle cx="${(x + 7).toFixed(1)}" cy="${(y + 3).toFixed(1)}" r="3.3" fill="${c}"/>`; });
  g += "</svg>";
  const url = `url("data:image/svg+xml,${encodeURIComponent(g)}")`;

  const lightsFor = (host) => {
    // Bulbs follow the same curve; positions are computed per segment across the host width.
    const lights = document.createElement("div");
    lights.className = "hd-lights";
    const colors = ["#ffd76e", "#ee8fb2", "#c9a6f0", "#ff6b81"];
    const segs = Math.ceil(host.clientWidth / W) + 1, off = (host.clientWidth / 2) % W - W / 2 - W;
    for (let s = 0; s < segs + 1; s++) {
      [0.3, 0.5, 0.7].forEach((t, k) => {
        const [x, y] = at(t), c = colors[(s * 3 + k) % 4];
        const b = document.createElement("i");
        b.style.cssText = `left:${(off + s * W + x - 4.5).toFixed(1)}px;top:${(y + 3).toFixed(1)}px;background:${c};box-shadow:0 0 8px 2px ${c};animation-delay:${-Math.random() * 2.4}s`;
        lights.append(b);
      });
    }
    return lights;
  };

  const frame = document.querySelector(".frame");
  const top = document.createElement("div");
  top.className = "hd-garland"; top.style.backgroundImage = url; top.setAttribute("aria-hidden", "true");
  frame.prepend(top);
  top.append(lightsFor(top));

  const footer = document.querySelector(".footer");
  if (footer) { const f = document.createElement("div"); f.className = "hd-garland hd-garland--footer"; f.style.backgroundImage = url; f.setAttribute("aria-hidden", "true"); footer.prepend(f); f.append(lightsFor(f)); }

  // Baubles hanging over the hero photo.
  const bauble = (len, r, c1, c2) => `<span><svg width="${r * 2 + 4}" height="${len + r * 2 + 10}" viewBox="0 0 ${r * 2 + 4} ${len + r * 2 + 10}"><line x1="${r + 2}" y1="0" x2="${r + 2}" y2="${len}" stroke="#b9a6cc" stroke-width="1.4"/><rect x="${r - 3}" y="${len - 2}" width="10" height="8" rx="2" fill="#d8b25a"/><defs><radialGradient id="b${c1.slice(1)}" cx=".35" cy=".3"><stop offset="0" stop-color="${c1}"/><stop offset="1" stop-color="${c2}"/></radialGradient></defs><circle cx="${r + 2}" cy="${len + r + 6}" r="${r}" fill="url(#b${c1.slice(1)})"/><ellipse cx="${r - r * 0.35 + 2}" cy="${len + r * 0.55 + 6}" rx="${r * 0.22}" ry="${r * 0.35}" fill="#fff" opacity=".5"/></svg></span>`;
  const media = document.querySelector(".hero-media");
  if (media) {
    const b = document.createElement("div");
    b.className = "hd-baubles"; b.setAttribute("aria-hidden", "true");
    b.innerHTML = bauble(210, 20, "#ff7a95", "#b3123e") + bauble(170, 16, "#fff1c4", "#c9a24a") + bauble(260, 22, "#c9a6f0", "#6a22a8") + bauble(190, 15, "#fbd3df", "#e5679a") + bauble(235, 18, "#ff7a95", "#b3123e");
    media.append(b);
  }

  // Holly on category tiles, a gold bow on the violet "Mini buketi" tile.
  const holly = '<svg class="hd-orn" viewBox="0 0 54 44" aria-hidden="true"><path d="M27 22C18 10 6 12 2 18c6 0 8 4 6 8 5-3 10-1 12 3 2-4 5-6 7-7z" fill="#2c6b44"/><path d="M27 22c9-12 21-10 25-4-6 0-8 4-6 8-5-3-10-1-12 3-2-4-5-6-7-7z" fill="#1f5a37"/><path d="M27 22 22 9" stroke="#1f5a37" stroke-width="1.5"/><circle cx="24" cy="25" r="4.4" fill="#c8264f"/><circle cx="31" cy="26" r="4.4" fill="#b3123e"/><circle cx="27.5" cy="31" r="4.4" fill="#d2335c"/><circle cx="23" cy="23.6" r="1.3" fill="#fff" opacity=".7"/></svg>';
  const bow = '<svg class="hd-orn" viewBox="0 0 64 52" aria-hidden="true"><defs><linearGradient id="gbow" x1="0" x2="1"><stop offset="0" stop-color="#f7dc8f"/><stop offset=".5" stop-color="#d8b25a"/><stop offset="1" stop-color="#b8892f"/></linearGradient></defs><path d="M32 22C22 6 6 6 6 16s14 10 26 6zM32 22C42 6 58 6 58 16s-14 10-26 6z" fill="url(#gbow)"/><path d="M32 22 20 48l6-2 3 5zM32 22l12 26-6-2-3 5z" fill="url(#gbow)"/><circle cx="32" cy="22" r="6" fill="#c9a24a"/></svg>';
  document.querySelectorAll(".bento .tile").forEach((t) => t.insertAdjacentHTML("beforeend", t.classList.contains("tile-violet") ? bow : holly));

  // Light snow.
  if (!matchMedia("(prefers-reduced-motion: reduce)").matches) {
    const box = document.createElement("div"); box.className = "hd-snow"; box.setAttribute("aria-hidden", "true");
    for (let i = 0; i < (innerWidth < 700 ? 18 : 30); i++) { const f = document.createElement("i"), s = 3 + Math.random() * 4; f.style.cssText = `left:${Math.random() * 100}%;width:${s}px;height:${s}px;opacity:${0.5 + Math.random() * 0.4};animation-duration:${10 + Math.random() * 12}s;animation-delay:${-Math.random() * 20}s;--dx:${-30 + Math.random() * 60}px`; box.append(f); }
    document.body.append(box);
  }
})();
