/* Praznični sloj 1 · SNEG: falling snowflakes over the whole page. */
(() => {
  if (matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  const box = document.createElement("div");
  box.className = "hd-snow";
  box.setAttribute("aria-hidden", "true");
  const n = innerWidth < 700 ? 35 : 70;
  for (let i = 0; i < n; i++) {
    const f = document.createElement("i");
    const s = 3 + Math.random() * 6;
    f.style.cssText = `left:${Math.random() * 100}%;width:${s}px;height:${s}px;opacity:${0.45 + Math.random() * 0.5};` +
      `animation-duration:${9 + Math.random() * 12}s;animation-delay:${-Math.random() * 20}s;--dx:${-40 + Math.random() * 80}px`;
    box.append(f);
  }
  document.body.append(box);
})();
