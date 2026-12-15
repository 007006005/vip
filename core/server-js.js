'use strict';

const http = require('http');
const crypto = require('crypto');
const { WebSocketServer } = require('ws');
const account = require('./zl_account');

// ===================== Costanti di gioco =====================
const TICK_MS = 40;
const DT = 0.04;
const BORDER = { x0: 0, y0: 0, x1: 11180, y1: 11180 };
const START_MASS = 10;
const MAX_CELLS = 16;
const MAX_CELL_MASS = 22500;
const MIN_SPLIT_MASS = 35;
const MIN_EJECT_MASS = 32;
const EJECT_LOSS = 16;
const EJECT_MASS = 13;
const FOOD_TARGET = 700;
const VIRUS_TARGET = 16;
const VIRUS_MASS = 100;
const VIRUS_FEEDS = 7;
const MAX_PLAYERS_PER_ROOM = 80;
const MAX_CONN_PER_IP = 8;

// Numero di bot (env BOTS), limitato a 0-60
const BOTS = (() => {
  const n = parseInt(process.env.BOTS, 10);
  if (isNaN(n)) return 12;
  return Math.max(0, Math.min(60, n));
})();

// Origini consentite (lista separata da virgole)
const ALLOWED_ORIGINS = (process.env.ALLOWED_ORIGINS || '')
  .split(',')
  .map((s) => s.trim())
  .filter(Boolean);

const TEAM_COLORS = [[255, 70, 70], [60, 220, 100], [70, 130, 255]];
const BOT_NAMES = ['Zero', 'Nova', 'Pixel', 'Blaze', 'Orbit', 'Echo', 'Rogue', 'Comet', 'Viper', 'Mochi', 'Titan', 'Pulse', 'Ghost', 'Drift', 'Ninja'];

// Tipi di entita'
const TYPE_CELL = 0;
const TYPE_FOOD = 1;
const TYPE_VIRUS = 2;
const TYPE_EJECT = 3;

const MODES = ['ffa', 'ffa2', 'experimental', 'teams', 'party'];

// ===================== Utilita' =====================
const radiusOf = (mass) => Math.sqrt(mass * 100);
const rand = (a, b) => a + Math.random() * (b - a);

// Colore casuale in HSL convertito in RGB
function hslToRgb(h, s, l) {
  h /= 360;
  const a = s * Math.min(l, 1 - l);
  const f = (n) => {
    const k = (n + h * 12) % 12;
    return l - a * Math.max(-1, Math.min(k - 3, Math.min(9 - k, 1)));
  };
  return [Math.round(f(0) * 255), Math.round(f(8) * 255), Math.round(f(4) * 255)];
}
function randomColor() {
  return hslToRgb(Math.floor(Math.random() * 360), 0.9, 0.55);
}

// Writer con buffer che cresce automaticamente
class Writer {
  constructor(size) {
    this.buf = Buffer.alloc(size || 256);
    this.pos = 0;
  }
  ensure(n) {
    if (this.pos + n <= this.buf.length) return;
    let len = this.buf.length * 2;
    while (len < this.pos + n) len *= 2;
    const nb = Buffer.alloc(len);
    this.buf.copy(nb, 0, 0, this.pos);
    this.buf = nb;
  }
  u8(v) { this.ensure(1); this.buf.writeUInt8(v & 255, this.pos); this.pos += 1; }
  u16(v) { this.ensure(2); this.buf.writeUInt16LE(v & 65535, this.pos); this.pos += 2; }
  i16(v) {
    const r = Math.max(-32768, Math.min(32767, Math.round(v)));
    this.ensure(2); this.buf.writeInt16LE(r, this.pos); this.pos += 2;
  }
  u32(v) { this.ensure(4); this.buf.writeUInt32LE(v >>> 0, this.pos); this.pos += 4; }
  f32(v) { this.ensure(4); this.buf.writeFloatLE(v, this.pos); this.pos += 4; }
  f64(v) { this.ensure(8); this.buf.writeDoubleLE(v, this.pos); this.pos += 8; }
  // Stringa UTF16LE terminata da NUL
  str(s) {
    s = String(s || '');
    for (let i = 0; i < s.length; i++) this.u16(s.charCodeAt(i));
    this.u16(0);
  }
  done() { return this.buf.subarray(0, this.pos); }
}

// Legge una stringa UTF16LE a partire da un offset
function readUtf16(buf, offset) {
  const len = Math.floor((buf.length - offset) / 2) * 2;
  if (len <= 0) return '';
  return buf.subarray(offset, offset + len).toString('utf16le');
}

// Pulisce il nome: niente controlli ne' < >, max 15 caratteri
function cleanName(s) {
  return String(s || '').replace(/[\u0000-\u001f\u007f<>]/g, '').trim().slice(0, 15);
}

// ===================== Giocatore =====================
let pidCounter = 0;
class Player {
  constructor(game, conn, isBot) {
    this.game = game;
    this.conn = conn;
    this.isBot = !!isBot;
    this.pid = ++pidCounter;
    this.name = '';
    this.user = null;
    this.team = 0;
    this.color = randomColor();
    this.cells = [];
    this.alive = false;
    this.mx = (BORDER.x0 + BORDER.x1) / 2;
    this.my = (BORDER.y0 + BORDER.y1) / 2;
    this.spawnAt = 0;
    this.sessionUid = null;
    this.kills = 0;
    this.maxMass = 0;
    this.lastEject = 0;
    this.lastChat = 0;
    this.lastSpawn = 0;
    this.known = new Set();
    this.pendingAdd = [];
    this.spectate = false;
    this.botThink = 0;
    this.respawnAt = 0;
  }
  totalMass() {
    let t = 0;
    for (const c of this.cells) t += c.mass;
    return t;
  }
  // Centro pesato sulla massa, null se senza celle
  center() {
    let m = 0, x = 0, y = 0;
    for (const c of this.cells) { m += c.mass; x += c.x * c.mass; y += c.y * c.mass; }
    if (m <= 0) return null;
    return { x: x / m, y: y / m, mass: m };
  }
}

// ===================== Game =====================
class Game {
  constructor(key, mode) {
    this.key = key;
    this.mode = mode;
    this.ents = new Map();
    this.nextId = 1;
    this.players = new Set();
    this.eats = [];
    this.tickN = 0;
    this.lb = [];
    this.foodCount = 0;
    this.virusCount = 0;
    this.emptySince = Date.now();
    this.now = Date.now();
    this.persistent = mode !== 'party';

    if (this.persistent) {
      for (let i = 0; i < FOOD_TARGET; i++) this.spawnFood();
      for (let i = 0; i < VIRUS_TARGET; i++) this.spawnVirus();
      for (let i = 0; i < BOTS; i++) this.addBot();
    }
    this.timer = setInterval(() => {
      try { this.tick(); } catch (e) { console.error('Errore nel tick:', e); }
    }, TICK_MS);
  }

  stop() { clearInterval(this.timer); }

  newEnt(type, x, y, mass, color) {
    const e = {
      id: this.nextId++, type, x, y, mass, r: radiusOf(mass), color,
      owner: null, name: '', bx: 0, by: 0, bspeed: 0, mergeAt: 0,
      feeds: 0, dead: false, dirty: true,
    };
    this.ents.set(e.id, e);
    return e;
  }

  spawnFood() {
    const m = 20;
    const e = this.newEnt(TYPE_FOOD, rand(BORDER.x0 + m, BORDER.x1 - m), rand(BORDER.y0 + m, BORDER.y1 - m), 1, randomColor());
    this.foodCount++;
    return e;
  }

  spawnVirus(x, y) {
    const m = 300;
    if (x === undefined) {
      x = rand(BORDER.x0 + m, BORDER.x1 - m);
      y = rand(BORDER.y0 + m, BORDER.y1 - m);
    }
    const e = this.newEnt(TYPE_VIRUS, x, y, VIRUS_MASS, [51, 255, 51]);
    this.virusCount++;
    return e;
  }

  // Rimuove un'entita' tenendo aggiornati i contatori
  kill(e) {
    if (e.dead) return;
    e.dead = true;
    if (e.type === TYPE_FOOD) this.foodCount--;
    else if (e.type === TYPE_VIRUS) this.virusCount--;
  }

  humans() {
    let n = 0;
    for (const p of this.players) if (!p.isBot) n++;
    return n;
  }

  smallestTeam() {
    const counts = [0, 0, 0];
    for (const p of this.players) counts[p.team]++;
    let best = 0;
    for (let i = 1; i < 3; i++) if (counts[i] < counts[best]) best = i;
    return best;
  }

  addPlayer(p) {
    p.team = this.smallestTeam();
    if (this.mode === 'teams') p.color = TEAM_COLORS[p.team];
    this.players.add(p);
  }

  addBot() {
    const p = new Player(this, null, true);
    p.name = BOT_NAMES[Math.floor(Math.random() * BOT_NAMES.length)] + (1 + Math.floor(Math.random() * 99));
    this.addPlayer(p);
    this.spawnPlayer(p);
    return p;
  }

  spawnPlayer(p) {
    if (p.alive) return;
    const m = 400;
    const x = rand(BORDER.x0 + m, BORDER.x1 - m);
    const y = rand(BORDER.y0 + m, BORDER.y1 - m);
    const mass = p.isBot ? 134 : START_MASS;
    const c = this.newEnt(TYPE_CELL, x, y, mass, p.color);
    c.owner = p;
    c.name = p.name;
    p.cells = [c];
    p.alive = true;
    p.maxMass = mass;
    p.mx = x;
    p.my = y;
    p.kills = 0;
    p.spawnAt = this.now;
    p.sessionUid = crypto.randomBytes(16).toString('hex');
    p.pendingAdd.push(c.id);
  }

  playerDied(p, killer) {
    p.alive = false;
    p.cells = [];
    if (killer && killer.owner) killer.owner.kills++;
    if (p.user) {
      account.saveSession(p.user, p.sessionUid, {
        kills: p.kills,
        maxMass: p.maxMass,
        seconds: Math.floor((this.now - p.spawnAt) / 1000),
      }).catch((e) => console.error('saveSession fallita:', e));
    }
    if (p.isBot) p.respawnAt = this.now + 3000;
  }

  removePlayer(p) {
    for (const c of p.cells) this.kill(c);
    p.cells = [];
    p.alive = false;
    this.players.delete(p);
    if (this.humans() === 0) this.emptySince = Date.now();
  }

  // Divide le celle verso il cursore
  split(p) {
    if (!p.alive) return;
    const cells = p.cells.slice().sort((a, b) => b.mass - a.mass);
    for (const c of cells) {
      if (p.cells.length >= MAX_CELLS) break;
      if (c.mass < MIN_SPLIT_MASS) continue;
      let dx = p.mx - c.x, dy = p.my - c.y;
      let d = Math.hypot(dx, dy);
      if (d < 1e-6) { dx = 1; dy = 0; d = 1; }
      dx /= d; dy /= d;
      const half = c.mass / 2;
      c.mass = half;
      c.r = radiusOf(half);
      c.dirty = true;
      c.mergeAt = this.now + 15000 + half * 10;
      const n = this.newEnt(TYPE_CELL, c.x, c.y, half, c.color);
      n.owner = p;
      n.name = c.name;
      n.bx = dx; n.by = dy; n.bspeed = 780;
      n.mergeAt = c.mergeAt;
      p.cells.push(n);
      p.pendingAdd.push(n.id);
    }
  }

  // Espelle massa verso il cursore
  eject(p) {
    if (!p.alive) return;
    if (this.now - p.lastEject < 50) return;
    p.lastEject = this.now;
    for (const c of p.cells) {
      if (c.mass < MIN_EJECT_MASS) continue;
      let dx = p.mx - c.x, dy = p.my - c.y;
      let d = Math.hypot(dx, dy);
      if (d < 1e-6) { dx = 1; dy = 0; d = 1; }
      dx /= d; dy /= d;
      c.mass -= EJECT_LOSS;
      c.r = radiusOf(c.mass);
      c.dirty = true;
      const e = this.newEnt(TYPE_EJECT, c.x + dx * c.r, c.y + dy * c.r, EJECT_MASS, c.color);
      e.bx = dx; e.by = dy; e.bspeed = 650;
    }
  }

  chat(p, text) {
    if (this.now - p.lastChat < 1000) return;
    text = String(text || '').replace(/[\u0000-\u001f\u007f<>]/g, '').trim().slice(0, 120);
    if (!text) return;
    p.lastChat = this.now;
    const w = new Writer(128);
    w.u8(99);
    w.u8(0);
    w.u8(p.color[0]); w.u8(p.color[1]); w.u8(p.color[2]);
    w.str(p.name || 'Guest');
    w.str(text);
    const buf = w.done();
    for (const q of this.players) this.send(q, buf);
  }

  send(p, buf) {
    if (p.conn && p.conn.readyState === 1) {
      try { p.conn.send(buf, { binary: true }); } catch (e) { /* ignora */ }
    }
  }

  friendly(a, b) {
    // Mentre seguono, i bot non mangiano il leader, ne' si mangiano tra loro
    const L = this.leader;
    if (L && a.owner && b.owner &&
        (a.owner.isBot || a.owner === L) && (b.owner.isBot || b.owner === L)) return true;
    if (a.owner === b.owner) return true;
    return this.mode === 'teams' && a.owner.team === b.owner.team;
  }

  // ===================== Tick =====================
  tick() {
    this.now = Date.now();
    this.tickN++;
    this.eats = [];

    // Giocatore seguito dai bot: il primo umano vivo (o quello chiamato FOLLOW_NAME)
    this.leader = null;
    if (process.env.FOLLOW !== '0') {
      const want = process.env.FOLLOW_NAME;
      for (const p of this.players) {
        if (!p.isBot && p.alive && (!want || p.name === want)) { this.leader = p; break; }
      }
    }

    // Bot: respawn e IA ogni 200ms
    for (const p of this.players) {
      if (!p.isBot) continue;
      if (!p.alive) {
        if (this.now >= p.respawnAt) this.spawnPlayer(p);
      } else if (this.leader) {
        p.mx = this.leader.mx;
        p.my = this.leader.my;
      } else if (this.now - p.botThink >= 200) {
        p.botThink = this.now;
        this.botThink(p);
      }
    }

    // Movimento
    for (const e of this.ents.values()) {
      if (e.dead) continue;
      if (e.type === TYPE_CELL) {
        const p = e.owner;
        const dx = p.mx - e.x, dy = p.my - e.y;
        const d = Math.hypot(dx, dy);
        if (d > 1e-6) {
          const step = Math.min(d, 2200 * Math.pow(e.r, -0.439) * DT);
          e.x += (dx / d) * step;
          e.y += (dy / d) * step;
        }
        if (e.mass > START_MASS) {
          const nm = Math.max(START_MASS, e.mass * (1 - 0.002 * DT));
          if (nm !== e.mass) { e.mass = nm; e.r = radiusOf(nm); e.dirty = true; }
        }
      }
      if (e.bspeed > 0) {
        e.x += e.bx * e.bspeed * DT;
        e.y += e.by * e.bspeed * DT;
        e.bspeed *= Math.pow(0.9, DT * 25);
        if (e.bspeed < 8) e.bspeed = 0;
        e.dirty = true;
      }
      if (e.type === TYPE_CELL || e.bspeed > 0 || e.type === TYPE_EJECT || e.type === TYPE_VIRUS) {
        const m = e.r * 0.5;
        e.x = Math.max(BORDER.x0 + m, Math.min(BORDER.x1 - m, e.x));
        e.y = Math.max(BORDER.y0 + m, Math.min(BORDER.y1 - m, e.y));
      }
    }

    this.collisions();

    // Pulizia celle morte e aggiornamento maxMass
    for (const p of this.players) {
      if (!p.alive) continue;
      p.cells = p.cells.filter((c) => !c.dead);
      const t = p.totalMass();
      if (t > p.maxMass) p.maxMass = t;
    }

    // Rigenerazione cibo e virus
    for (let i = 0; i < 12 && this.foodCount < FOOD_TARGET; i++) this.spawnFood();
    if (this.tickN % 50 === 0 && this.virusCount < VIRUS_TARGET) this.spawnVirus();

    if (this.tickN % 20 === 0) this.updateLeaderboard();

    for (const p of this.players) this.sendUpdate(p);

    for (const [id, e] of this.ents) {
      if (e.dead) this.ents.delete(id);
      else e.dirty = false;
    }
  }

  collisions() {
    const cells = [];
    for (const e of this.ents.values()) if (e.type === TYPE_CELL && !e.dead) cells.push(e);

    // Cella contro cella
    for (let i = 0; i < cells.length; i++) {
      for (let j = i + 1; j < cells.length; j++) {
        const a = cells[i], b = cells[j];
        if (a.dead || b.dead) continue;
        const dx = b.x - a.x, dy = b.y - a.y;
        const sum = a.r + b.r;
        if (Math.abs(dx) > sum || Math.abs(dy) > sum) continue;
        const d = Math.hypot(dx, dy);
        if (d >= sum) continue;
        const big = a.mass >= b.mass ? a : b;
        const small = big === a ? b : a;
        if (a.owner === b.owner) {
          if (this.now >= a.mergeAt && this.now >= b.mergeAt && d < big.r - small.r * 0.3) {
            this.absorb(big, small);
          } else if (d > 0.001) {
            // Spinge le celle dello stesso giocatore l'una lontano dall'altra
            const push = (sum - d) / 2;
            const nx = dx / d, ny = dy / d;
            a.x -= nx * push; a.y -= ny * push;
            b.x += nx * push; b.y += ny * push;
            a.dirty = b.dirty = true;
          }
        } else if (!this.friendly(a, b)) {
          if (big.mass > small.mass * 1.25 && d < big.r - small.r * 0.4) this.absorb(big, small);
        }
      }
    }

    // Celle contro altre entita'
    for (const c of cells) {
      if (c.dead) continue;
      for (const e of this.ents.values()) {
        if (e.dead || e.type === TYPE_CELL) continue;
        if (Math.abs(e.x - c.x) > c.r || Math.abs(e.y - c.y) > c.r) continue;
        const d = Math.hypot(e.x - c.x, e.y - c.y);
        if (d < c.r - e.r * 0.4 && c.mass > e.mass * 1.25) {
          if (e.type === TYPE_VIRUS) this.pop(c, e);
          else this.absorb(c, e);
          if (c.dead) break;
        }
      }
    }

    // Eiezioni in movimento che nutrono i virus
    for (const e of this.ents.values()) {
      if (e.dead || e.type !== TYPE_EJECT || e.bspeed <= 0) continue;
      for (const v of this.ents.values()) {
        if (v.dead || v.type !== TYPE_VIRUS) continue;
        if (Math.hypot(e.x - v.x, e.y - v.y) < v.r) {
          this.kill(e);
          v.mass += e.mass;
          v.r = radiusOf(v.mass);
          v.feeds++;
          v.dirty = true;
          if (v.feeds >= VIRUS_FEEDS) {
            v.feeds = 0;
            v.mass = VIRUS_MASS;
            v.r = radiusOf(VIRUS_MASS);
            const nv = this.spawnVirus(v.x, v.y);
            nv.bx = e.bx; nv.by = e.by; nv.bspeed = 780;
          }
          break;
        }
      }
    }
  }

  absorb(big, small) {
    this.kill(small);
    this.eats.push([big.id, small.id]);
    if (big.type === TYPE_CELL) {
      const gain = (small.type === TYPE_FOOD && big.owner.isBot) ? 3 : small.mass;
      big.mass = Math.min(MAX_CELL_MASS, big.mass + gain);
      big.r = radiusOf(big.mass);
      big.dirty = true;
    }
    if (small.type === TYPE_CELL) {
      const o = small.owner;
      if (!o.cells.some((x) => x !== small && !x.dead)) this.playerDied(o, big);
    }
  }

  // Un virus esplode la cella che lo tocca
  pop(c, v) {
    this.kill(v);
    this.eats.push([c.id, v.id]);
    const total = Math.min(MAX_CELL_MASS, c.mass + v.mass * 3);
    const o = c.owner;
    const live = o.cells.filter((x) => !x.dead).length;
    const avail = MAX_CELLS - live;
    const k = Math.min(avail, 7, Math.floor(total / 10) - 1);
    if (k <= 0) {
      c.mass = total;
      c.r = radiusOf(total);
      c.dirty = true;
      return;
    }
    const m = total / (k + 1);
    c.mass = m;
    c.r = radiusOf(m);
    c.dirty = true;
    c.mergeAt = this.now + 15000 + m * 10;
    const start = Math.random() * Math.PI * 2;
    for (let i = 0; i < k; i++) {
      const ang = start + (i * Math.PI * 2) / k;
      const f = this.newEnt(TYPE_CELL, c.x, c.y, m, c.color);
      f.owner = o;
      f.name = c.name;
      f.bx = Math.cos(ang); f.by = Math.sin(ang); f.bspeed = 620;
      f.mergeAt = this.now + 15000 + m * 10;
      o.cells.push(f);
      o.pendingAdd.push(f.id);
    }
  }

  // IA dei bot
  botThink(p) {
    let c = null;
    for (const x of p.cells) if (!x.dead && (!c || x.mass > c.mass)) c = x;
    if (!c) return;
    const range = 700 + c.r;
    let flee = null, fleeD = Infinity;
    let target = null, best = -Infinity;
    for (const e of this.ents.values()) {
      if (e.dead || e === c) continue;
      if (Math.abs(e.x - c.x) > range || Math.abs(e.y - c.y) > range) continue;
      const d = Math.hypot(e.x - c.x, e.y - c.y);
      if (d > range) continue;
      if (e.type === TYPE_CELL) {
        if (e.owner === p || this.friendly(c, e)) continue;
        if (e.mass > c.mass * 1.25 && d < e.r + 400) {
          if (d < fleeD) { fleeD = d; flee = e; }
        } else if (c.mass > e.mass * 1.3) {
          const s = e.mass * 3 - d;
          if (s > best) { best = s; target = e; }
        }
      } else if (e.type === TYPE_VIRUS) {
        if (c.mass > e.mass * 1.25 && d < c.r + 120) {
          if (d < fleeD) { fleeD = d; flee = e; }
        }
      } else {
        const s = e.mass - 0.6 * d;
        if (s > best) { best = s; target = e; }
      }
    }
    if (flee) {
      p.mx = c.x + (c.x - flee.x) * 3;
      p.my = c.y + (c.y - flee.y) * 3;
    } else if (target) {
      p.mx = target.x;
      p.my = target.y;
    } else if (Math.random() < 0.3) {
      p.mx = rand(BORDER.x0, BORDER.x1);
      p.my = rand(BORDER.y0, BORDER.y1);
    }
  }

  updateLeaderboard() {
    const arr = [];
    for (const p of this.players) if (p.alive && p.cells.length) arr.push(p);
    arr.sort((a, b) => b.totalMass() - a.totalMass());
    this.lb = arr;
    this.top = arr[0] || null;

    const w = new Writer(256);
    if (this.mode === 'teams') {
      const t = [0, 0, 0];
      let sum = 0;
      for (const p of arr) { const m = p.totalMass(); t[p.team] += m; sum += m; }
      w.u8(50);
      w.u32(3);
      for (let i = 0; i < 3; i++) w.f32(sum > 0 ? t[i] / sum : 1 / 3);
    } else {
      const top = arr.slice(0, 10);
      w.u8(49);
      w.u32(top.length);
      for (const p of top) {
        w.u32(p.cells[0].id);
        w.str(p.name);
      }
    }
    const buf = w.done();
    for (const p of this.players) this.send(p, buf);
  }

  // Calcola la vista (centro e riquadro visibile) di un giocatore
  viewOf(p) {
    let cx, cy, total = 0;
    let src = null;
    if (p.alive && p.cells.length) src = p;
    else if (this.top && this.top.alive && this.top.cells.length) src = this.top;
    if (src) {
      const ctr = src.center();
      cx = ctr.x; cy = ctr.y;
      for (const c of src.cells) total += c.r;
    } else {
      cx = (BORDER.x0 + BORDER.x1) / 2;
      cy = (BORDER.y0 + BORDER.y1) / 2;
    }
    if (!total) total = 64;
    const scale = Math.pow(Math.min(64 / Math.max(total, 1), 1), 0.4);
    return { cx, cy, hw: 1500 / scale, hh: 900 / scale };
  }

  sendUpdate(p) {
    if (!p.conn || p.conn.readyState !== 1) return;

    // Nuove celle appartenenti al giocatore
    if (p.pendingAdd.length) {
      for (const id of p.pendingAdd) {
        const w = new Writer(8);
        w.u8(32);
        w.u32(id);
        this.send(p, w.done());
      }
      p.pendingAdd = [];
    }

    const v = this.viewOf(p);
    const visible = new Set();
    const upd = [];
    for (const e of this.ents.values()) {
      if (e.dead) continue;
      if (Math.abs(e.x - v.cx) > v.hw + e.r || Math.abs(e.y - v.cy) > v.hh + e.r) continue;
      visible.add(e.id);
      if (!p.known.has(e.id) || e.type === TYPE_CELL || e.type === TYPE_EJECT || e.bspeed > 0 || e.dirty) upd.push(e);
    }
    const removed = [];
    for (const id of p.known) {
      if (!visible.has(id)) removed.push(id);
      else {
        const e = this.ents.get(id);
        if (!e || e.dead) removed.push(id);
      }
    }
    // Eventi di mangiata solo se entrambe le entita' sono note
    const eats = this.eats.filter((pr) => p.known.has(pr[0]) && p.known.has(pr[1]));

    const w = new Writer(1024);
    w.u8(16);
    w.u16(eats.length);
    for (const pr of eats) { w.u32(pr[0]); w.u32(pr[1]); }
    for (const e of upd) {
      w.u32(e.id);
      w.i16(e.x); w.i16(e.y); w.i16(e.r);
      w.u8(e.color[0]); w.u8(e.color[1]); w.u8(e.color[2]);
      w.u8(e.type === TYPE_VIRUS ? 1 : 0);
      if (e.type === TYPE_CELL) w.str(e.name);
    }
    w.u32(0);
    w.u32(removed.length);
    for (const id of removed) w.u32(id);
    this.send(p, w.done());

    // Aggiorna l'insieme delle entita' note
    for (const id of removed) p.known.delete(id);
    for (const e of upd) p.known.add(e.id);

    // Modalita' spettatore
    if (!p.alive) {
      const sw = new Writer(16);
      sw.u8(17);
      sw.f32(v.cx); sw.f32(v.cy); sw.f32(1);
      this.send(p, sw.done());
    }
  }
}

// ===================== Gestione stanze =====================
const games = new Map();

function sanitizeRoom(r) {
  return String(r || '').replace(/[^a-zA-Z0-9_-]/g, '').slice(0, 24);
}

function getGame(mode, room) {
  if (!MODES.includes(mode)) mode = 'ffa';
  let key = mode;
  if (mode === 'party') key = 'party:' + (sanitizeRoom(room) || 'public');
  let g = games.get(key);
  if (!g) {
    g = new Game(key, mode);
    games.set(key, g);
  }
  return g;
}

// Pulizia delle stanze vuote non persistenti
setInterval(() => {
  const now = Date.now();
  for (const [key, g] of games) {
    if (!g.persistent && g.humans() === 0 && now - g.emptySince > 60000) {
      g.stop();
      games.delete(key);
    }
  }
}, 15000);

// ===================== HTTP =====================
const server = http.createServer((req, res) => {
  if (req.url === '/health') {
    let players = 0;
    for (const g of games.values()) players += g.humans();
    res.writeHead(200, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify({ ok: true, rooms: games.size, players }));
    return;
  }
  res.writeHead(200, { 'Content-Type': 'text/plain; charset=utf-8' });
  res.end('ZeroLegend Agar server OK');
});

// ===================== WebSocket =====================
const wss = new WebSocketServer({
  server,
  maxPayload: 1200,
  verifyClient: (info) => {
    if (!ALLOWED_ORIGINS.length) return true;
    return ALLOWED_ORIGINS.includes(info.origin);
  },
});

const ipCounts = new Map();

wss.on('connection', (ws, req) => {
  const xff = req.headers['x-forwarded-for'];
  const ip = (xff ? String(xff).split(',')[0].trim() : '') || req.socket.remoteAddress || 'unknown';

  const cnt = ipCounts.get(ip) || 0;
  if (cnt >= MAX_CONN_PER_IP) { ws.close(1013); return; }
  ipCounts.set(ip, cnt + 1);

  // Modalita' e stanza dalla query string
  let mode = 'ffa', room = '';
  try {
    const u = new URL(req.url, 'http://localhost');
    mode = u.searchParams.get('mode') || 'ffa';
    room = u.searchParams.get('room') || '';
  } catch (e) { /* ignora */ }

  const game = getGame(mode, room);

  const release = () => {
    const n = (ipCounts.get(ip) || 1) - 1;
    if (n <= 0) ipCounts.delete(ip); else ipCounts.set(ip, n);
  };

  if (game.players.size >= MAX_PLAYERS_PER_ROOM) {
    release();
    ws.close(1013);
    return;
  }

  const p = new Player(game, ws, false);
  game.addPlayer(p);
  game.emptySince = 0;
  ws.isAlive = true;

  // Pacchetto iniziale con i confini del mondo
  const w = new Writer(40);
  w.u8(64);
  w.f64(BORDER.x0); w.f64(BORDER.y0); w.f64(BORDER.x1); w.f64(BORDER.y1);
  ws.send(w.done(), { binary: true });

  // Limite di 150 messaggi al secondo
  let msgCount = 0;
  const rateTimer = setInterval(() => { msgCount = 0; }, 1000);

  ws.on('message', (data, isBinary) => {
    if (!isBinary) return;
    if (++msgCount > 150) return;
    const buf = Buffer.isBuffer(data) ? data : Buffer.from(data);
    if (buf.length < 1) return;
    const op = buf.readUInt8(0);
    try {
      switch (op) {
        case 150: { // verifica token
          const token = readUtf16(buf, 1);
          Promise.resolve(account.verifyToken(token))
            .then((user) => { if (user) p.user = user; })
            .catch(() => {});
          break;
        }
        case 192: { // spawn
          if (!p.alive && Date.now() - p.lastSpawn >= 800) {
            p.lastSpawn = Date.now();
            const nm = readUtf16(buf, 1);
            p.name = p.user && (p.user.name || p.user.username)
              ? cleanName(p.user.name || p.user.username) || cleanName(nm)
              : cleanName(nm);
            game.now = Date.now();
            game.spawnPlayer(p);
          }
          break;
        }
        case 16: { // posizione del mouse
          if (buf.length >= 17) {
            const x = buf.readDoubleLE(1), y = buf.readDoubleLE(9);
            if (isFinite(x) && isFinite(y)) {
              p.mx = Math.max(BORDER.x0 - 500, Math.min(BORDER.x1 + 500, x));
              p.my = Math.max(BORDER.y0 - 500, Math.min(BORDER.y1 + 500, y));
            }
          }
          break;
        }
        case 17: game.now = Date.now(); game.split(p); break;
        case 21: game.now = Date.now(); game.eject(p); break;
        case 206: // chat
          if (buf.length > 2) { game.now = Date.now(); game.chat(p, readUtf16(buf, 2)); }
          break;
        default: break;
      }
    } catch (e) {
      console.error('Errore messaggio:', e);
    }
  });

  ws.on('close', () => {
    clearInterval(rateTimer);
    release();
    game.removePlayer(p);
  });

  ws.on('error', () => {});
  ws.on('pong', () => { ws.isAlive = true; });
});

// Heartbeat ogni 30 secondi
setInterval(() => {
  for (const ws of wss.clients) {
    if (!ws.isAlive) { ws.terminate(); continue; }
    ws.isAlive = false;
    try { ws.ping(); } catch (e) { /* ignora */ }
  }
}, 30000);

const PORT = process.env.PORT || 3000;
server.listen(PORT, () => {
  console.log('ZeroLegend Agar in ascolto sulla porta ' + PORT);
  if (!process.env.AUTH_SECRET) console.warn('ATTENZIONE: AUTH_SECRET non impostato');
});