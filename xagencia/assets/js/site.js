/* Xagencia website behaviour. The interaction layer follows x-wise.ai: scroll reveals,
   the cursor light, card spotlights and tilt, magnetic buttons, and a hero where points
   of light assemble the brand mark and reshape with each service. Pointer effects run
   only on devices with a real pointer; nothing animates for visitors who asked for
   reduced motion. */
(() => {
  "use strict";

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const fine = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

  /* ---------- Scroll reveal ---------- */

  const REVEAL =
    ".h2,.display,.band__note,.prose,.tile,.plate,.ind-card,.step,.why__item,.reach li,.brief,.closing__text,.svc,.chapters,.facts > div,.reveal";
  const SPOT = ".tile,.plate,.ind-card,.brief,.svc__stage,.why__item";
  const TILT = ".tile,.plate,.ind-card,.why__item";
  const MAGNET = ".btn,.header__cta";

  const revealer = new IntersectionObserver(
    (entries) => {
      for (const entry of entries) {
        if (entry.isIntersecting) {
          entry.target.classList.add("in");
          revealer.unobserve(entry.target);
        }
      }
    },
    { rootMargin: "0px 0px -6% 0px", threshold: 0.04 },
  );
  $$(REVEAL).forEach((node) => {
    const siblings = node.parentElement ? Array.from(node.parentElement.children) : [];
    node.style.setProperty("--i", String(Math.min(siblings.indexOf(node), 6)));
    if (reduced) node.classList.add("in");
    else {
      node.classList.add("will-reveal");
      revealer.observe(node);
    }
  });
  $$(".caps").forEach((list) => $$("li", list).forEach((item, k) => item.style.setProperty("--k", String(k))));

  /* ---------- Cursor light, spotlights, tilt, magnets, layered art ---------- */

  if (fine && !reduced) {
    const glow = $("[data-glow]");
    let targetX = window.innerWidth / 2;
    let targetY = window.innerHeight / 3;
    let x = targetX;
    let y = targetY;
    const loop = () => {
      x += (targetX - x) * 0.12;
      y += (targetY - y) * 0.12;
      if (glow) glow.style.transform = `translate3d(${x}px, ${y}px, 0)`;
      requestAnimationFrame(loop);
    };
    requestAnimationFrame(loop);

    window.addEventListener(
      "pointermove",
      (event) => {
        targetX = event.clientX;
        targetY = event.clientY;
        const target = event.target;
        if (!target || !target.closest) return;

        const spot = target.closest(SPOT);
        if (spot) {
          const box = spot.getBoundingClientRect();
          spot.style.setProperty("--mx", `${event.clientX - box.left}px`);
          spot.style.setProperty("--my", `${event.clientY - box.top}px`);
          if (spot.matches(TILT)) {
            spot.style.setProperty("--ry", `${((event.clientX - box.left) / box.width - 0.5) * 9}deg`);
            spot.style.setProperty("--rx", `${((event.clientY - box.top) / box.height - 0.5) * -9}deg`);
          }
        }
        const magnet = target.closest(MAGNET);
        if (magnet) {
          const box = magnet.getBoundingClientRect();
          magnet.style.setProperty("--tx", `${(event.clientX - box.left - box.width / 2) * 0.16}px`);
          magnet.style.setProperty("--ty", `${(event.clientY - box.top - box.height / 2) * 0.26}px`);
        }
      },
      { passive: true },
    );
    document.addEventListener(
      "pointerout",
      (event) => {
        const target = event.target;
        if (!target || !target.closest) return;
        const related = event.relatedTarget;
        const tilt = target.closest(TILT);
        if (tilt && !(related && tilt.contains(related))) {
          tilt.style.setProperty("--rx", "0deg");
          tilt.style.setProperty("--ry", "0deg");
        }
        const magnet = target.closest(MAGNET);
        if (magnet && !(related && magnet.contains(related))) {
          magnet.style.setProperty("--tx", "0px");
          magnet.style.setProperty("--ty", "0px");
        }
      },
      { passive: true },
    );

    // Layered art: each piece moves against the pointer by its own depth.
    $$("[data-parallax-box]").forEach((box) => {
      const layers = $$("[data-depth]", box);
      box.addEventListener(
        "pointermove",
        (event) => {
          const rect = box.getBoundingClientRect();
          const dx = (event.clientX - rect.left) / rect.width - 0.5;
          const dy = (event.clientY - rect.top) / rect.height - 0.5;
          layers.forEach((layer) => {
            const depth = Number(layer.dataset.depth) || 0;
            layer.style.setProperty("--px", `${-dx * depth * rect.width}px`);
            layer.style.setProperty("--py", `${-dy * depth * rect.height}px`);
          });
        },
        { passive: true },
      );
      box.addEventListener("pointerleave", () => {
        layers.forEach((layer) => {
          layer.style.setProperty("--px", "0px");
          layer.style.setProperty("--py", "0px");
        });
      });
    });
  }

  /* ---------- Header: menu, current section ---------- */

  const menuBtn = $("[data-menu-btn]");
  const menu = $("[data-menu]");
  const setMenu = (open, returnFocus) => {
    menu.hidden = !open;
    menuBtn.setAttribute("aria-expanded", String(open));
    menuBtn.textContent = open ? "Close" : "Menu";
    document.body.style.overflow = open ? "hidden" : "";
    if (open) {
      const first = $("a", menu);
      if (first) first.focus();
    } else if (returnFocus) menuBtn.focus();
  };
  menuBtn.addEventListener("click", () => setMenu(menu.hidden, false));
  menu.addEventListener("click", (event) => {
    if (event.target.closest("a")) setMenu(false, false);
  });
  document.addEventListener("keydown", (event) => {
    if (menu.hidden) return;
    if (event.key === "Escape") {
      event.preventDefault();
      setMenu(false, true);
      return;
    }
    if (event.key !== "Tab") return;
    const items = [menuBtn, ...$$("a", menu)];
    const first = items[0];
    const last = items[items.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });
  window.matchMedia("(min-width: 66em)").addEventListener("change", (query) => {
    if (query.matches && !menu.hidden) setMenu(false, false);
  });

  const navLinks = $$(".nav__link");
  const spy = new IntersectionObserver(
    (entries) => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        navLinks.forEach((link) => {
          if (link.getAttribute("href") === `#${entry.target.id}`) link.setAttribute("aria-current", "true");
          else link.removeAttribute("aria-current");
        });
      }
    },
    { rootMargin: "-45% 0px -50% 0px" },
  );
  $$("main section[id]").forEach((section) => spy.observe(section));

  /* ---------- Everything tied to the scroll position ---------- */

  const progress = $("[data-progress]");
  const steps = $("[data-steps]");
  const stepItems = steps ? $$(".step", steps) : [];
  const bigline = $("[data-bigline]");
  let ticking = false;
  const onScroll = () => {
    ticking = false;
    const view = window.innerHeight;
    const max = document.documentElement.scrollHeight - view;
    if (progress) progress.style.transform = `scaleX(${max > 0 ? Math.min(1, window.scrollY / max) : 0})`;

    if (steps) {
      const box = steps.getBoundingClientRect();
      // The rail starts filling as the steps enter the lower third and is full before they leave.
      const p = reduced ? 1 : Math.min(1, Math.max(0, (view * 0.78 - box.top) / (box.height + view * 0.28)));
      steps.style.setProperty("--p", p.toFixed(3));
      stepItems.forEach((item, i) => item.classList.toggle("is-on", p > (i + 0.15) / stepItems.length));
    }
    if (bigline && !reduced) {
      const box = bigline.parentElement.getBoundingClientRect();
      const through = (view - box.top) / (view + box.height);
      bigline.style.setProperty("--x", `${(-through * 42).toFixed(2)}%`);
    }
  };
  const requestScroll = () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(onScroll);
  };
  window.addEventListener("scroll", requestScroll, { passive: true });
  window.addEventListener("resize", requestScroll);
  onScroll();

  /* ---------- Marquees: double the content so the loop has no seam ---------- */

  const ticker = $("[data-ticker]");
  if (ticker && !reduced) ticker.innerHTML += ticker.innerHTML;

  /* ---------- Hero ---------- */

  const CFG = window.XA_CONFIG || {};
  const WORDS = CFG.words && CFG.words.length ? CFG.words : [
    { word: "Branding", note: "Brand strategy and identity. Brand persona and positioning.", shape: "gem" },
    { word: "Visual production", note: "Photography and video production, motion graphics, infographics and design.", shape: "camera" },
    { word: "Digital marketing", note: "Social media management, paid ads, influencer strategy and media buying.", shape: "megaphone" },
    { word: "Business consultation", note: "Market research, product development, customer journey and operational efficiency.", shape: "puzzle" },
    { word: "Digital transformation", note: "Websites and mobile apps, UX/UI design, CRM, POS, HRMS and LMS, CGI and VFX.", shape: "code" },
    { word: "Service robots", note: "Smart delivery and transport, interactive display service, advanced navigation.", shape: "robot" },
  ];
  const STOPS = [
    [255, 226, 233],
    [255, 104, 144],
    [236, 12, 80],
  ];
  const mix = (t) => {
    const scaled = Math.min(0.999, Math.max(0, t)) * (STOPS.length - 1);
    const index = Math.floor(scaled);
    const local = scaled - index;
    return STOPS[index].map((value, channel) => Math.round(value + (STOPS[index + 1][channel] - value) * local));
  };
  const letterColor = (index, total) => {
    const [r, g, b] = mix(total < 2 ? 0.5 : index / (total - 1));
    return `rgb(${r}, ${g}, ${b})`;
  };

  const SIZE = 480;
  // The brand mark: two chevrons, a half-turn apart (coordinates from the profile's vector logo).
  const MARK = [
    [[0, 0], [0, 227.8], [158.1, 385.9], [85.6, 458.3], [85.6, 707.1], [394.7, 398.1]],
    [[716.5, 941.6], [716.5, 713.8], [558.4, 555.7], [630.9, 483.3], [630.9, 234.5], [321.8, 543.5]],
  ];

  function drawShape(ctx, shape) {
    ctx.globalCompositeOperation = "source-over";
    ctx.clearRect(0, 0, SIZE, SIZE);
    ctx.fillStyle = "#fff";
    ctx.strokeStyle = "#fff";
    ctx.lineWidth = 28;
    ctx.lineCap = "round";
    ctx.lineJoin = "round";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    const line = (points, close) => {
      ctx.beginPath();
      points.forEach(([px, py], i) => (i ? ctx.lineTo(px, py) : ctx.moveTo(px, py)));
      if (close) ctx.closePath();
      ctx.stroke();
    };
    const disc = (cx, cy, r) => {
      ctx.beginPath();
      ctx.arc(cx, cy, r, 0, Math.PI * 2);
      ctx.fill();
    };
    const ring = (cx, cy, r, from = 0, to = Math.PI * 2) => {
      ctx.beginPath();
      ctx.arc(cx, cy, r, from, to);
      ctx.stroke();
    };
    if (shape === "mark") {
      const scale = 440 / 941.6;
      const offsetX = (SIZE - 716.5 * scale) / 2;
      MARK.forEach((polygon) => {
        ctx.beginPath();
        polygon.forEach(([px, py], i) => {
          const dx = offsetX + px * scale;
          const dy = 20 + py * scale;
          if (i) ctx.lineTo(dx, dy);
          else ctx.moveTo(dx, dy);
        });
        ctx.closePath();
        ctx.fill();
      });
    } else if (shape === "gem") {
      line([[150, 96], [330, 96], [424, 196], [240, 420], [56, 196]], true);
      ctx.lineWidth = 18;
      line([[56, 196], [424, 196]]);
      line([[150, 96], [186, 196], [240, 420], [294, 196], [330, 96]]);
    } else if (shape === "camera") {
      ctx.beginPath();
      ctx.roundRect(52, 150, 376, 250, 34);
      ctx.stroke();
      ctx.beginPath();
      ctx.roundRect(170, 96, 140, 56, 14);
      ctx.fill();
      ring(240, 276, 82);
      disc(240, 276, 30);
      disc(372, 200, 14);
    } else if (shape === "megaphone") {
      line([[70, 196], [150, 196], [330, 96], [330, 372], [150, 272], [70, 272]], true);
      ctx.beginPath();
      ctx.roundRect(112, 286, 58, 120, 14);
      ctx.fill();
      ctx.lineWidth = 22;
      ring(330, 234, 62, -0.7, 0.7);
      ring(330, 234, 112, -0.6, 0.6);
    } else if (shape === "puzzle") {
      ctx.beginPath();
      ctx.roundRect(96, 150, 250, 250, 26);
      ctx.fill();
      disc(221, 132, 50);
      disc(366, 275, 50);
      ctx.globalCompositeOperation = "destination-out";
      disc(104, 275, 44);
      disc(221, 392, 44);
      ctx.globalCompositeOperation = "source-over";
    } else if (shape === "code") {
      ctx.lineWidth = 34;
      line([[150, 130], [48, 240], [150, 350]]);
      line([[330, 130], [432, 240], [330, 350]]);
      line([[282, 84], [198, 396]]);
    } else if (shape === "robot") {
      ctx.beginPath();
      ctx.roundRect(96, 150, 288, 236, 54);
      ctx.stroke();
      disc(184, 252, 30);
      disc(296, 252, 30);
      ctx.lineWidth = 20;
      line([[196, 326], [284, 326]]);
      line([[240, 150], [240, 92]]);
      disc(240, 76, 22);
      ctx.lineWidth = 26;
      line([[56, 236], [56, 300]]);
      line([[424, 236], [424, 300]]);
    }
  }

  function samplePoints(ctx, shape, count) {
    drawShape(ctx, shape);
    const { data } = ctx.getImageData(0, 0, SIZE, SIZE);
    const found = [];
    for (let py = 0; py < SIZE; py += 3) {
      for (let px = 0; px < SIZE; px += 3) {
        if (data[(py * SIZE + px) * 4 + 3] > 120) found.push(px, py);
      }
    }
    const pairs = found.length / 2;
    const out = new Float32Array(count * 2);
    if (!pairs) return out;
    // A fixed multiplicative walk scatters the picks, so points travel when shapes change.
    const stride = 7919;
    for (let i = 0; i < count; i += 1) {
      const pick = (i * stride) % pairs;
      out[i * 2] = found[pick * 2] / SIZE - 0.5;
      out[i * 2 + 1] = found[pick * 2 + 1] / SIZE - 0.5;
    }
    return out;
  }

  (function hero() {
    const stage = $("[data-hero]");
    const canvas = $("[data-hero-canvas]");
    const anchor = $("[data-hero-spot]");
    const wordBox = $("[data-hero-word]");
    const note = $("[data-hero-note]");
    const bar = $("[data-wordbar]");
    if (!stage || !canvas || !anchor || !wordBox) return;

    let index = 0;
    let paused = false;
    let setShape = () => undefined;

    const letters = (word, kind, delayBase, delayStep) => {
      const group = document.createElement("span");
      group.className = `hero__letters hero__letters--${kind}`;
      word.split("").forEach((letter, i) => {
        const span = document.createElement("span");
        span.textContent = letter;
        span.style.color = letterColor(i, word.length);
        span.style.animationDelay = `${delayBase + i * delayStep}ms`;
        group.appendChild(span);
      });
      return group;
    };
    const showWord = (next, previous) => {
      wordBox.textContent = "";
      if (previous !== null && !reduced) wordBox.appendChild(letters(WORDS[previous].word, "out", 0, 10));
      wordBox.appendChild(letters(WORDS[next].word, "in", 140, 22));
    };

    WORDS.forEach((item, i) => {
      const li = document.createElement("li");
      const button = document.createElement("button");
      button.type = "button";
      button.className = "wordbar__btn";
      button.textContent = item.word;
      button.addEventListener("pointerenter", (event) => {
        if (event.pointerType !== "mouse") return;
        paused = true;
        go(i, true);
      });
      button.addEventListener("pointerleave", () => (paused = false));
      button.addEventListener("click", () => go(i, true));
      li.appendChild(button);
      bar.appendChild(li);
    });
    const buttons = $$(".wordbar__btn", bar);
    const mark = () =>
      buttons.forEach((button, i) => {
        button.classList.toggle("is-on", i === index && started);
        button.setAttribute("aria-pressed", String(i === index && started));
      });

    // The page opens on the brand mark; the first change hands the stage to the services.
    let started = false;
    function go(next, byHand) {
      if (started && next === index) return;
      const previous = index;
      const sameWord = !started && next === index;
      started = true;
      index = next;
      if (!sameWord) showWord(next, previous);
      note.textContent = WORDS[next].note;
      note.classList.remove("is-new");
      void note.offsetWidth;
      note.classList.add("is-new");
      setShape(WORDS[next].shape);
      mark();
      if (byHand) restart();
    }
    showWord(0, null);
    mark();

    let timer = 0;
    function restart() {
      window.clearInterval(timer);
      if (reduced) return;
      timer = window.setInterval(() => {
        if (paused || document.hidden) return;
        go(started ? (index + 1) % WORDS.length : 0, false);
      }, 3400);
    }
    restart();
    $(".hero__title").addEventListener("pointerenter", () => (paused = true));
    $(".hero__title").addEventListener("pointerleave", () => (paused = false));

    const ctx = canvas.getContext("2d");
    const scratch = document.createElement("canvas");
    scratch.width = SIZE;
    scratch.height = SIZE;
    const scratchCtx = scratch.getContext("2d", { willReadFrequently: true });
    if (!ctx || !scratchCtx) return;

    const wide = window.innerWidth >= 900;
    const count = wide ? 3200 : 1600;
    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    let width = 0;
    let height = 0;
    let centerX = 0;
    let centerY = 0;
    let scale = 300;

    const measure = () => {
      const box = stage.getBoundingClientRect();
      const area = anchor.getBoundingClientRect();
      width = box.width;
      height = box.height;
      canvas.width = Math.round(width * dpr);
      canvas.height = Math.round(height * dpr);
      canvas.style.width = `${width}px`;
      canvas.style.height = `${height}px`;
      centerX = area.left - box.left + area.width / 2;
      centerY = area.top - box.top + area.height / 2;
      scale = Math.min(area.width, area.height) * 1.02;
    };
    measure();

    const x = new Float32Array(count);
    const y = new Float32Array(count);
    const vx = new Float32Array(count);
    const vy = new Float32Array(count);
    const seed = new Float32Array(count);
    for (let i = 0; i < count; i += 1) {
      const a = Math.random() * Math.PI * 2;
      const r = 0.5 + Math.random() * 0.7;
      x[i] = centerX + Math.cos(a) * r * scale;
      y[i] = centerY + Math.sin(a) * r * scale;
      seed[i] = Math.random() * Math.PI * 2;
    }

    const cache = new Map();
    const pointsFor = (shape) => {
      let points = cache.get(shape);
      if (!points) {
        points = samplePoints(scratchCtx, shape, count);
        cache.set(shape, points);
      }
      return points;
    };
    let wanted = "mark";
    let targets = pointsFor(wanted);
    let pulse = 1;

    const buckets = 7;
    const fills = Array.from({ length: buckets }, (_, i) => {
      const [r, g, b] = mix(i / (buckets - 1));
      return `rgba(${r}, ${g}, ${b}, 0.92)`;
    });
    const groups = Array.from({ length: buckets }, () => []);

    let mouseX = -9999;
    let mouseY = -9999;
    stage.addEventListener(
      "pointermove",
      (event) => {
        const box = stage.getBoundingClientRect();
        mouseX = event.clientX - box.left;
        mouseY = event.clientY - box.top;
      },
      { passive: true },
    );
    stage.addEventListener("pointerleave", () => {
      mouseX = -9999;
      mouseY = -9999;
    });

    const draw = (time) => {
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      ctx.clearRect(0, 0, width, height);
      ctx.globalCompositeOperation = "lighter";

      const breathe = 0.82 + Math.sin(time * 0.0016) * 0.12 + pulse * 0.28;
      const radius = scale * 0.36 * breathe;
      const orb = ctx.createRadialGradient(centerX, centerY, 0, centerX, centerY, radius);
      orb.addColorStop(0, "rgba(255, 45, 100, 0.42)");
      orb.addColorStop(0.45, "rgba(222, 0, 67, 0.2)");
      orb.addColorStop(1, "rgba(90, 0, 30, 0)");
      ctx.fillStyle = orb;
      ctx.beginPath();
      ctx.arc(centerX, centerY, radius, 0, Math.PI * 2);
      ctx.fill();

      groups.forEach((group) => (group.length = 0));
      for (let i = 0; i < count; i += 1) {
        const bucket = Math.max(0, Math.min(buckets - 1, Math.floor(((x[i] - centerX) / scale + 0.5) * buckets)));
        groups[bucket].push(i);
      }
      const dot = wide ? 1.8 : 1.6;
      groups.forEach((group, bucket) => {
        ctx.fillStyle = fills[bucket];
        for (const i of group) ctx.fillRect(x[i], y[i], dot, dot);
      });
      ctx.globalCompositeOperation = "source-over";
    };

    const settle = () => {
      targets = pointsFor(wanted);
      for (let i = 0; i < count; i += 1) {
        x[i] = centerX + targets[i * 2] * scale;
        y[i] = centerY + targets[i * 2 + 1] * scale;
      }
      draw(0);
    };

    if (reduced) {
      setShape = (shape) => {
        wanted = shape;
        settle();
      };
      settle();
    } else {
      setShape = (shape) => {
        wanted = shape;
        targets = pointsFor(shape);
        pulse = 1;
        for (let i = 0; i < count; i += 1) {
          vx[i] += Math.cos(seed[i]) * 7;
          vy[i] += Math.sin(seed[i]) * 7;
        }
      };
    }

    let visible = true;
    const tick = (time) => {
      requestAnimationFrame(tick);
      if (!visible || document.hidden) return;
      pulse *= 0.96;
      const push = 130 * 130;
      for (let i = 0; i < count; i += 1) {
        const destX = centerX + targets[i * 2] * scale + Math.sin(time * 0.0011 + seed[i]) * 2.4;
        const destY = centerY + targets[i * 2 + 1] * scale + Math.cos(time * 0.0013 + seed[i]) * 2.4;
        vx[i] += (destX - x[i]) * 0.032;
        vy[i] += (destY - y[i]) * 0.032;
        const dx = x[i] - mouseX;
        const dy = y[i] - mouseY;
        const distance = dx * dx + dy * dy;
        if (distance < push && distance > 0.01) {
          const force = (1 - distance / push) * 5.2;
          const length = Math.sqrt(distance);
          vx[i] += (dx / length) * force;
          vy[i] += (dy / length) * force;
        }
        vx[i] *= 0.84;
        vy[i] *= 0.84;
        x[i] += vx[i];
        y[i] += vy[i];
      }
      draw(time);
    };
    if (!reduced) requestAnimationFrame(tick);

    new IntersectionObserver(([entry]) => {
      visible = entry.isIntersecting;
    }).observe(stage);
    new ResizeObserver(() => {
      measure();
      if (reduced) settle();
    }).observe(stage);
  })();

  /* ---------- Services ---------- */

  (function services() {
    const root = $("[data-svc]");
    if (!root) return;
    const tabList = $(".svc__tabs", root);
    const tabs = $$(".svc__tab", root);
    const panels = $$(".svc__panel", root);
    const DURATION = 5200;
    let index = 0;
    let held = false;
    let inView = false;
    let timer = 0;

    const run = () => {
      window.clearTimeout(timer);
      tabs.forEach((tab) => tab.classList.remove("is-run"));
      if (held || !inView || reduced) return;
      const tab = tabs[index];
      void tab.offsetWidth;
      tab.style.setProperty("--dur", `${DURATION}ms`);
      tab.classList.add("is-run");
      timer = window.setTimeout(() => select((index + 1) % tabs.length, false), DURATION);
    };
    function select(next, focus) {
      index = next;
      tabs.forEach((tab, i) => {
        const on = i === next;
        tab.classList.toggle("is-on", on);
        tab.setAttribute("aria-selected", String(on));
        tab.tabIndex = on ? 0 : -1;
        panels[i].hidden = !on;
        panels[i].classList.toggle("is-on", on);
      });
      // Keep the chosen tab in sight inside its own row (phones), without moving the page.
      if (tabList.scrollWidth > tabList.clientWidth) {
        tabList.scrollTo({ left: tabs[next].offsetLeft - 20, behavior: reduced ? "auto" : "smooth" });
      }
      if (focus) tabs[next].focus();
      run();
    }
    tabs.forEach((tab, i) => {
      tab.addEventListener("click", () => {
        held = true;
        select(i, false);
      });
      tab.addEventListener("keydown", (event) => {
        const move = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[event.key];
        if (!move) return;
        event.preventDefault();
        held = true;
        select((i + move + tabs.length) % tabs.length, true);
      });
    });
    root.addEventListener("pointerenter", (event) => {
      if (event.pointerType !== "mouse") return;
      held = true;
      run();
    });
    root.addEventListener("pointerleave", (event) => {
      if (event.pointerType !== "mouse") return;
      held = false;
      run();
    });
    new IntersectionObserver(
      ([entry]) => {
        inView = entry.isIntersecting;
        run();
      },
      { threshold: 0.35 },
    ).observe(root);
  })();

  /* ---------- Work ---------- */

  (function work() {
    const all = window.XA_WORK || [];
    const gallery = $("[data-gallery]");
    const more = $("[data-more]");
    const chapters = $$("[data-kind]");
    if (!gallery || !all.length) return;

    // Mix the clients inside each kind, so the first rows show the range of the work.
    const interleave = (items) => {
      const groups = new Map();
      items.forEach((item) => {
        if (!groups.has(item.alt)) groups.set(item.alt, []);
        groups.get(item.alt).push(item);
      });
      const lists = Array.from(groups.values());
      const out = [];
      for (let i = 0; out.length < items.length; i += 1) lists.forEach((list) => list[i] && out.push(list[i]));
      return out;
    };
    const KIND_LABEL = Object.assign({ design: "Design", branding: "Branding", photography: "Photography" }, (window.XA_CONFIG || {}).kinds || {});
    const byKind = {};
    Object.keys(KIND_LABEL).forEach((kind) => {
      byKind[kind] = interleave(all.filter((item) => item.kind === kind));
      const count = $(`[data-count="${kind}"]`);
      if (count) count.textContent = String(byKind[kind].length);
    });

    const PAGE = 12;
    let kind = Object.keys(KIND_LABEL).find((k) => byKind[k] && byKind[k].length) || "design";
    chapters.forEach((c) => {
      const on = c.dataset.kind === kind;
      c.classList.toggle("is-on", on);
      c.setAttribute("aria-selected", String(on));
      c.hidden = !(byKind[c.dataset.kind] || []).length;
    });
    let shown = PAGE;
    let columns = 0;
    const columnCount = () => (window.innerWidth >= 1100 ? 4 : window.innerWidth >= 640 ? 3 : 2);

    const render = () => {
      const items = byKind[kind];
      columns = columnCount();
      gallery.textContent = "";
      const cols = Array.from({ length: columns }, () => {
        const col = document.createElement("div");
        col.className = "gallery__col";
        gallery.appendChild(col);
        return { el: col, height: 0 };
      });
      items.slice(0, shown).forEach((item, i) => {
        const button = document.createElement("button");
        button.type = "button";
        button.className = "shot";
        button.style.setProperty("--i", String(i % PAGE));
        button.setAttribute("aria-label", `${item.alt}. Open larger.`);
        const img = document.createElement("img");
        img.src = item.thumb || `assets/work/thumb/${item.id}.webp`;
        img.alt = "";
        img.width = item.w;
        img.height = item.h;
        img.loading = "lazy";
        img.decoding = "async";
        const cap = document.createElement("span");
        cap.className = "shot__cap";
        cap.textContent = item.sector;
        button.append(img, cap);
        button.addEventListener("click", () => open(i, button));
        // Always into the shortest column: the grid stays level and never reshuffles.
        const target = cols.reduce((a, b) => (b.height < a.height ? b : a));
        target.el.appendChild(button);
        target.height += item.h / item.w;
      });
      more.hidden = shown >= items.length;
    };
    chapters.forEach((chapter) =>
      chapter.addEventListener("click", () => {
        kind = chapter.dataset.kind;
        shown = PAGE;
        chapters.forEach((other) => {
          const on = other === chapter;
          other.classList.toggle("is-on", on);
          other.setAttribute("aria-selected", String(on));
        });
        render();
      }),
    );
    more.addEventListener("click", () => {
      const before = shown;
      shown += PAGE;
      render();
      const next = $$(".shot", gallery)[before];
      if (next) next.focus({ preventScroll: true });
    });
    window.addEventListener("resize", () => {
      if (columnCount() !== columns) render();
    });
    render();

    /* The viewer */
    const box = $("[data-lightbox]");
    const image = $("[data-lb-img]", box);
    const caption = $("[data-lb-caption]", box);
    const counter = $("[data-lb-count]", box);
    const closeBtn = $("[data-lb-close]", box);
    let at = 0;
    let opener = null;

    const show = (i) => {
      const items = byKind[kind];
      at = (i + items.length) % items.length;
      const item = items[at];
      image.classList.remove("is-in");
      image.src = item.full || `assets/work/full/${item.id}.webp`;
      image.alt = item.alt;
      void image.offsetWidth;
      image.classList.add("is-in");
      caption.textContent = `${KIND_LABEL[kind]}, ${item.sector}`;
      counter.textContent = `${at + 1} of ${items.length}`;
      // Warm the next one so stepping through feels instant.
      const nextItem = items[(at + 1) % items.length];
      new Image().src = nextItem.full || `assets/work/full/${nextItem.id}.webp`;
    };
    function open(i, from) {
      opener = from;
      box.hidden = false;
      document.body.style.overflow = "hidden";
      show(i);
      closeBtn.focus();
    }
    const close = () => {
      box.hidden = true;
      document.body.style.overflow = "";
      image.removeAttribute("src");
      if (opener && opener.isConnected) opener.focus({ preventScroll: true });
    };
    closeBtn.addEventListener("click", close);
    $("[data-lb-prev]", box).addEventListener("click", () => show(at - 1));
    $("[data-lb-next]", box).addEventListener("click", () => show(at + 1));
    box.addEventListener("click", (event) => {
      if (event.target === box || event.target.classList.contains("lightbox__figure")) close();
    });
    document.addEventListener("keydown", (event) => {
      if (box.hidden) return;
      if (event.key === "Escape") close();
      else if (event.key === "ArrowLeft") show(at - 1);
      else if (event.key === "ArrowRight") show(at + 1);
      else if (event.key === "Tab") {
        const items = $$("button", box);
        const first = items[0];
        const last = items[items.length - 1];
        if (event.shiftKey && document.activeElement === first) {
          event.preventDefault();
          last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
          event.preventDefault();
          first.focus();
        }
      }
    });
    let touchX = null;
    box.addEventListener("pointerdown", (event) => (touchX = event.clientX));
    box.addEventListener("pointerup", (event) => {
      if (touchX === null) return;
      const delta = event.clientX - touchX;
      touchX = null;
      if (Math.abs(delta) > 60) show(at + (delta < 0 ? 1 : -1));
    });
  })();

  /* ---------- Clients ---------- */

  (function clients() {
    const root = $("[data-logos]");
    const list = window.XA_CLIENTS || [];
    if (!root || !list.length) return;
    const rows = 3;
    const per = Math.ceil(list.length / rows);
    for (let r = 0; r < rows; r += 1) {
      const row = document.createElement("div");
      row.className = "logos__row";
      const track = document.createElement("div");
      track.className = "logos__track";
      track.style.setProperty("--dur", `${78 + r * 12}s`);
      const slice = list.slice(r * per, (r + 1) * per);
      // Twice over, so the row loops without a seam; the copy is hidden from screen readers.
      (reduced ? [slice] : [slice, slice]).forEach((set, copy) =>
        set.forEach((client) => {
          const img = document.createElement("img");
          img.src = client.src || `assets/clients/${client.id}.webp`;
          img.alt = copy ? "" : client.name || "Client logo";
          if (copy) img.setAttribute("aria-hidden", "true");
          img.width = 264;
          img.height = 240;
          img.loading = "lazy";
          img.decoding = "async";
          track.appendChild(img);
        }),
      );
      row.appendChild(track);
      root.appendChild(row);
    }
  })();

  /* ---------- Contact ---------- */

  (function contact() {
    const form = $("[data-form]");
    if (!form) return;
    const status = $("[data-form-status]", form);
    const startedAt = Date.now();
    const chips = $$(".chip", form);
    chips.forEach((chip) =>
      chip.addEventListener("click", () => {
        const on = chip.getAttribute("aria-pressed") !== "true";
        chip.setAttribute("aria-pressed", String(on));
        chip.classList.toggle("is-on", on);
      }),
    );
    const check = (input) => {
      const value = input.value.trim();
      const ok = input.type === "email" ? /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) : value.length > 0;
      input.setAttribute("aria-invalid", String(!ok));
      const error = $(".field__error", input.parentElement);
      if (error) error.hidden = ok;
      return ok;
    };
    $$("[required]", form).forEach((input) =>
      input.addEventListener("input", () => {
        if (input.getAttribute("aria-invalid") === "true") check(input);
      }),
    );
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      const required = $$("[required]", form);
      const bad = required.filter((input) => !check(input));
      if (bad.length) {
        bad[0].focus();
        status.textContent = "";
        return;
      }
      const data = new FormData(form);
      const value = (name) => String(data.get(name) || "").trim();
      const needs = chips.filter((chip) => chip.classList.contains("is-on")).map((chip) => chip.textContent.trim());
      const lines = [
        `Name: ${value("name")}`,
        value("company") && `Company: ${value("company")}`,
        `Email: ${value("email")}`,
        value("phone") && `Phone: ${value("phone")}`,
        needs.length && `Needs: ${needs.join(", ")}`,
        value("message") && `\n${value("message")}`,
      ].filter(Boolean);
      const subject = `New project enquiry${value("company") ? ` from ${value("company")}` : ""}`;
      const to = (window.XA_CONFIG || {}).email || "info@xagencia.pro";
      const mailto = () => {
        window.location.href = `mailto:${to}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(lines.join("\n"))}`;
        status.textContent = `Your email app should now be open with the message ready. If nothing opened, write to ${to}.`;
      };
      const ajax = (window.XA_CONFIG || {}).ajax;
      if (!ajax) return mailto();
      data.append("action", "xa_enquiry");
      data.append("needs", needs.join(", "));
      data.append("started", String(startedAt));
      const button = form.querySelector('[type="submit"]');
      button.disabled = true;
      status.textContent = "Sending…";
      fetch(ajax, { method: "POST", body: data, credentials: "same-origin" })
        .then((res) => res.json().then((json) => ({ ok: res.ok, json })))
        .then(({ ok, json }) => {
          if (ok && json && json.success) {
            status.textContent = (json.data && json.data.message) || "Thank you. Your enquiry has been sent.";
            form.reset();
            chips.forEach((chip) => {
              chip.setAttribute("aria-pressed", "false");
              chip.classList.remove("is-on");
            });
          } else {
            status.textContent = (json && json.data && json.data.message) || "";
            if (!status.textContent) mailto();
          }
        })
        .catch(mailto)
        .finally(() => {
          button.disabled = false;
        });
    });
  })();
})();
