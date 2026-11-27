/* Praznična čestitka: a greeting card hanging on a gold thread in the first screen, with a fir sprig and a bauble.
   The text follows the Serbian holidays by date:
     until 31.12.  "Srećna Nova 2027!"           · Srećni praznici!
     1.–6.1.       "Srećna Nova 2027!"           · i srećan Božić!
     7.1.          "Srećan Božić!"               · Srećni praznici!
     8.–14.1.      "Srećna Srpska Nova godina!"  · Srećni praznici!
     after 14.1.   "Srećni praznici!"
   Only decoration: absolutely positioned inside the hero, nothing moves. */
(() => {
  const hero = document.querySelector(".hero");
  if (!hero) return;
  const en = (document.documentElement.lang || "").toLowerCase().startsWith("en");
  const d = new Date(), m = d.getMonth() + 1, day = d.getDate();
  const year = m >= 10 ? d.getFullYear() + 1 : d.getFullYear(); // autumn and December greet the coming year
  let small, big, sub;
  if (m === 1 && day === 7) { small = en ? "Merry" : "Srećan"; big = en ? "Christmas!" : "Božić!"; sub = en ? "Season's greetings" : "Srećni praznici!"; }
  else if (m === 1 && day >= 8 && day <= 14) { small = en ? "Happy Serbian" : "Srećna Srpska"; big = en ? "New Year!" : "Nova godina!"; sub = en ? "Season's greetings" : "Srećni praznici!"; }
  else if (m === 1 && day > 14) { small = en ? "Season's" : "Srećni"; big = en ? "greetings!" : "praznici!"; sub = "Cveta Cvetić"; }
  else { small = en ? "Happy" : "Srećna"; big = (en ? "New Year " : "Nova ") + year + "!"; sub = m === 1 ? (en ? "and Merry Christmas!" : "i srećan Božić!") : (en ? "Season's greetings" : "Srećni praznici!"); }

  // Real photos made in Higgsfield with the background removed (img/ next to this script):
  // one fluffy fir branch with a pine cone lying on the card, and a glass bauble on a gold thread.
  const base = (document.currentScript && document.currentScript.src) || location.href;
  const url = (f) => new URL("img/" + f, base).href;
  const sprig = `<img class="hd-g-sprig" src="${url("jelova-grana-sisarka.webp")}" alt="" width="700" height="334" decoding="async">`;
  const bauble = `<img class="hd-g-bauble" src="${url("kugla.webp")}" alt="" width="220" height="356" decoding="async">`;

  const el = document.createElement("div");
  el.className = "hd-greet";
  el.innerHTML = `<span class="hd-g-thread" aria-hidden="true"></span>` +
    `<div class="hd-g-card">${sprig}${bauble}<span class="hd-g-small">${small}</span><strong class="hd-g-big">${big}</strong><span class="hd-g-sub">${sub}</span></div>`;
  hero.append(el);
})();
