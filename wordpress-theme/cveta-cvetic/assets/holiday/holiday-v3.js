/* Praznični sloj 3 · DOČEK: string lights, "2027" balloons, sparks. Adds elements, moves nothing. */
(() => {
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;

  // Gold string lights draped along the top of the page (one swag every ~240px).
  const frame = document.querySelector(".frame");
  const str = document.createElement("div");
  str.className = "hd-string"; str.setAttribute("aria-hidden", "true");
  frame.prepend(str);
  const build = () => {
    const w = str.clientWidth, n = Math.max(3, Math.round(w / 240)), seg = w / n;
    let d = "M0 2";
    for (let i = 0; i < n; i++) d += ` Q${(i + 0.5) * seg} 30 ${(i + 1) * seg} 2`;
    str.innerHTML = `<svg viewBox="0 0 ${w} 34" preserveAspectRatio="none"><path d="${d}" fill="none" stroke="#9c7426" stroke-width="2"/></svg>`;
    for (let i = 0; i < n; i++) {
      [0.2, 0.4, 0.6, 0.8].forEach((t, k) => {
        const x = (i + t) * seg, y = (1 - t) ** 2 * 2 + 2 * (1 - t) * t * 30 + t * t * 2;
        const b = document.createElement("i");
        const warm = ["#ffe39a", "#fff4d6", "#ffd27a", "#ffc0d6"][(i + k) % 4];
        b.style.cssText = `left:${(x - 5).toFixed(1)}px;top:${(y + 1).toFixed(1)}px;background:${warm};animation-delay:${-Math.random() * 2.2}s`;
        str.append(b);
      });
    }
  };
  build();
  addEventListener("resize", build);

  // "2027" gold foil balloons over the photo.
  const media = document.querySelector(".hero-media");
  if (media) {
    media.insertAdjacentHTML("beforeend", `<svg class="hd-2027" viewBox="0 0 230 150" aria-hidden="true">
      <defs><linearGradient id="foil" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff3c9"/><stop offset=".35" stop-color="#e8c56c"/><stop offset=".6" stop-color="#c99a3c"/><stop offset="1" stop-color="#f5dc94"/></linearGradient></defs>
      <g stroke="#b8892f" stroke-width="1" fill="none"><path d="M33 112 C30 128 38 136 34 150"/><path d="M88 112 C92 128 84 138 88 150"/><path d="M143 112 C140 128 148 136 144 150"/><path d="M198 112 C202 128 194 138 198 150"/></g>
      <g font-family="Outfit, sans-serif" font-weight="700" font-size="104" fill="url(#foil)" stroke="#a5762a" stroke-width="2.5" paint-order="stroke" text-anchor="middle">
        <text x="33" y="104" transform="rotate(-6 33 60)">2</text><text x="88" y="98" transform="rotate(4 88 60)">0</text><text x="143" y="104" transform="rotate(-3 143 60)">2</text><text x="198" y="98" transform="rotate(6 198 60)">7</text>
      </g>
      <g fill="#fff" opacity=".55"><ellipse cx="22" cy="30" rx="4" ry="10"/><ellipse cx="76" cy="26" rx="4" ry="10"/><ellipse cx="132" cy="30" rx="4" ry="10"/><ellipse cx="188" cy="26" rx="4" ry="10"/></g>
    </svg>`);
  }

  // Twinkling gold sparks and an occasional small burst inside the hero.
  const hero = document.querySelector(".hero");
  if (!hero || reduce) return;
  const c = document.createElement("canvas");
  c.className = "hd-sparks"; c.setAttribute("aria-hidden", "true");
  (hero.querySelector(".hero-media") || hero.firstElementChild).after(c); // above the photo, under the text
  const x = c.getContext("2d");
  const dpr = Math.min(devicePixelRatio || 1, 2);
  let W = 0, H = 0;
  const size = () => { W = c.width = hero.clientWidth * dpr; H = c.height = hero.clientHeight * dpr; };
  size(); addEventListener("resize", size);
  const cols = ["#d8b25a", "#f5dc94", "#ee8fb2", "#c9a6f0"];
  const stars = Array.from({ length: 60 }, () => ({ x: Math.random(), y: Math.random(), r: 0.6 + Math.random() * 1.8, p: Math.random() * 6.28, s: 0.8 + Math.random() * 1.5, c: cols[(Math.random() * 4) | 0] }));
  let parts = [], last = 0;
  const burst = () => {
    const cx = (0.45 + Math.random() * 0.5) * W, cy = (0.2 + Math.random() * 0.35) * H, col = cols[(Math.random() * 4) | 0];
    for (let i = 0; i < 36; i++) { const a = (i / 36) * 6.28, v = (0.8 + Math.random() * 1.3) * dpr; parts.push({ x: cx, y: cy, vx: Math.cos(a) * v, vy: Math.sin(a) * v, life: 1, col }); }
  };
  const star4 = (px, py, r) => { x.beginPath(); x.moveTo(px, py - r * 2.2); x.quadraticCurveTo(px, py, px + r * 2.2, py); x.quadraticCurveTo(px, py, px, py + r * 2.2); x.quadraticCurveTo(px, py, px - r * 2.2, py); x.quadraticCurveTo(px, py, px, py - r * 2.2); x.fill(); };
  const loop = (t) => {
    x.clearRect(0, 0, W, H);
    for (const s of stars) { x.globalAlpha = 0.25 + 0.75 * Math.abs(Math.sin(t / 1000 * s.s + s.p)); x.fillStyle = s.c; star4(s.x * W, s.y * H, s.r * dpr); }
    if (t - last > 3200) { burst(); last = t; }
    parts = parts.filter((p) => p.life > 0);
    for (const p of parts) { p.x += p.vx; p.y += p.vy; p.vy += 0.018 * dpr; p.vx *= 0.985; p.vy *= 0.985; p.life -= 0.013; x.globalAlpha = Math.max(p.life, 0) * 0.85; x.fillStyle = p.col; x.beginPath(); x.arc(p.x, p.y, 1.7 * dpr, 0, 6.28); x.fill(); }
    x.globalAlpha = 1;
    requestAnimationFrame(loop);
  };
  requestAnimationFrame(loop);
})();
