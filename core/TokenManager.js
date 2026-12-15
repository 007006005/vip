import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";
import { SmartBuffer } from "smart-buffer";
import { logger } from "../utils/index.js";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
// TokenManager si trova in <root>/core/TokenManager.js
// La cartella data e' in <root>/data/ con i file token.json e bost.json
const projectRoot = path.resolve(__dirname, "..");
const dataDir = path.join(projectRoot, "data");
const tokensFilePath = path.join(dataDir, "token.json");
const boostFilePath = path.join(dataDir, "bost.json");

// Imposta true solo se vuoi verificare i token su Facebook Graph API.
// Per attivare subito in locale tutti i token letti senza attese su liste grandi, resta su false.
const VERIFY_WITH_FACEBOOK = true;

// Quanti bot possono nascere/condividere contemporaneamente lo stesso token.
const BOTS_PER_TOKEN = 20;

// Inserisci qui gli opcode/parametri confermati dal tuo protocollo solo dopo averli verificati.
// Se lasciati a null, i metodi non inviano pacchetti non confermati.
const PROTOCOL_CONFIG = {
  loginOpcode: null,
  buyMassBoostOpcode: null,
  setMassBoostExpireOpcode: null,
  massBoostDurationMs: 60 * 60 * 1000,
  targetMass: 150,
};

function normalizeTokens(raw) {
  if (Array.isArray(raw)) {
    return raw
      .map((t) => (typeof t === "string" ? t : t && t.token ? t.token : ""))
      .filter((t) => typeof t === "string" && t.trim() !== "");
  }
  if (typeof raw === "string") {
    return raw.trim() ? [raw.trim()] : [];
  }
  if (raw && typeof raw === "object") {
    return normalizeTokens(raw.tokens || raw.token || []);
  }
  return [];
}

function buildLoginBuffer(tokenEntry, opcode) {
  if (!tokenEntry || !tokenEntry.token || typeof opcode !== "number") {
    return null;
  }
  const writer = new SmartBuffer();
  writer.writeUInt8(opcode);
  writer.writeStringNT(tokenEntry.token, "utf8");
  return writer.toBuffer();
}

function buildMassBoostBuffer(tokenEntry, opcode) {
  if (!tokenEntry || typeof opcode !== "number") {
    return null;
  }
  const writer = new SmartBuffer();
  writer.writeUInt8(opcode);
  return writer.toBuffer();
}

function buildMassBoostExpireBuffer(tokenEntry, opcode, expireAtMs) {
  if (!tokenEntry || typeof opcode !== "number") {
    return null;
  }
  const writer = new SmartBuffer();
  writer.writeUInt8(opcode);
  writer.writeUInt32LE(Math.floor(expireAtMs / 1000));
  return writer.toBuffer();
}

export default class TokenManager {
  constructor(botsPerToken = BOTS_PER_TOKEN) {
    this.tokens = [];
    this.valid = [];
    this.ut = {};
    this.boosts = {};
    this.botsPerToken = Math.max(1, Number(botsPerToken) || 5);
    this.protocol = { ...PROTOCOL_CONFIG };
    this.load();
  }

  activateLocalTokens() {
    this.valid = this.tokens.map((token, i) => ({
      id: String(i),
      name: "token-" + i,
      token,
      active: true,
    }));
    return this.valid.length;
  }

  loadBoostFile() {
    try {
      const rawBoost = JSON.parse(fs.readFileSync(boostFilePath, "utf-8"));
      if (rawBoost && typeof rawBoost === "object" && !Array.isArray(rawBoost)) {
        this.boosts = { ...rawBoost };
        return this.boosts;
      }
    } catch {
      // Se il file non esiste o non e' valido, lo inizializza a oggetto vuoto
    }
    this.boosts = {};
    return this.boosts;
  }

  saveBoostFile(boostData = this.boosts) {
    try {
      if (!fs.existsSync(dataDir)) {
        fs.mkdirSync(dataDir, { recursive: true });
      }
      fs.writeFileSync(boostFilePath, JSON.stringify(boostData, null, 2), "utf-8");
      return true;
    } catch (err) {
      logger.warn(`TokenManager: impossibile salvare bost.json (${err.message})`);
      return false;
    }
  }

  generateBoostFile(options = {}) {
    const {
      sourceData = null,
      maxEntries = 500,
      multiplyProgressively = true,
      overwrite = true,
    } = options;

    let baseEntries = [];

    if (sourceData && typeof sourceData === "object" && !Array.isArray(sourceData)) {
      baseEntries = Object.entries(sourceData);
    } else if (Object.keys(this.boosts).length > 0) {
      baseEntries = Object.entries(this.boosts);
    } else {
      const loaded = this.loadBoostFile();
      baseEntries = Object.entries(loaded);
    }

    if (!baseEntries.length) {
      const now = Date.now();
      baseEntries = this.valid.map((entry, idx) => [
        entry.id || String(idx + 1),
        now + this.protocol.massBoostDurationMs,
      ]);
    }

    if (!baseEntries.length) {
      baseEntries = [["1", Date.now() + this.protocol.massBoostDurationMs]];
    }

    const total = Math.max(1, Number(maxEntries) || 500);
    const n = baseEntries.length;
    const generated = {};

    for (let idx = 0; idx < total; idx++) {
      const [origKey, origVal] = baseEntries[idx % n];
      const cycle = Math.floor(idx / n);
      const key = cycle === 0 ? String(origKey) : `${origKey}_${cycle + 1}`;
      const numericVal = Number(origVal);
      const factor = multiplyProgressively ? idx + 1 : 1;
      generated[key] = Number.isFinite(numericVal) ? numericVal * factor : origVal;
    }

    if (!overwrite && Object.keys(this.boosts).length > 0) {
      this.boosts = { ...generated, ...this.boosts };
    } else {
      this.boosts = generated;
    }

    this.saveBoostFile(this.boosts);
    logger.info(
      `TokenManager: generato/aggiornato bost.json con ${Object.keys(this.boosts).length} voci`
    );
    return this.boosts;
  }

  getBoost(idOrKey) {
    if (idOrKey === undefined || idOrKey === null) return null;
    const key = String(idOrKey);
    if (Object.prototype.hasOwnProperty.call(this.boosts, key)) {
      return this.boosts[key];
    }
    const tokenEntry = this.getTokenEntry(Number(idOrKey));
    if (tokenEntry?.id && Object.prototype.hasOwnProperty.call(this.boosts, String(tokenEntry.id))) {
      return this.boosts[String(tokenEntry.id)];
    }
    return null;
  }

  setBoost(idOrKey, value) {
    if (idOrKey === undefined || idOrKey === null) return false;
    this.boosts[String(idOrKey)] = value;
    return this.saveBoostFile(this.boosts);
  }

  load() {
    this.loadBoostFile();
    try {
      const raw = JSON.parse(fs.readFileSync(tokensFilePath, "utf-8"));
      this.tokens = normalizeTokens(raw);
      const activatedCount = this.activateLocalTokens();
      logger.info(
        `TokenManager: ${this.tokens.length} token letto/i (${activatedCount} attivi in locale, max ${this.botsPerToken} bot/token)`
      );
    } catch {
      this.tokens = [];
      this.valid = [];
      logger.warn("TokenManager: nessun file token valido trovato in data/token.json");
    }
  }

  async checkTokens(callback) {
    let validCount = 0;
    if (!VERIFY_WITH_FACEBOOK) {
      validCount = this.activateLocalTokens();
    } else {
      const valid = [];
      for (const token of this.tokens) {
        const result = await verifyToken(token);
        if (result) {
          valid.push({ ...result, active: true });
          validCount++;
        }
      }
      this.valid = valid;
    }
    logger.info(`TokenManager: ${validCount} token validi/attivi`);
    if (typeof callback === "function") callback(validCount);
  }

  t() {
    if (!this.valid.length && this.tokens.length) {
      this.activateLocalTokens();
    }
    for (let i = 0; i < this.valid.length; i++) {
      if (this.valid[i]?.active === false) continue;
      const current = this.ut[i];
      const usedCount = current ? current.count || 0 : 0;
      if (usedCount < this.botsPerToken) {
        this.ut[i] = {
          name: this.valid[i].name,
          count: usedCount + 1,
          assignedAt: current?.assignedAt || Date.now(),
        };
        return i;
      }
    }
    return -1;
  }

  releaseToken(index, callback) {
    if (index === -1 || index === undefined || index === null) {
      if (typeof callback === "function") callback();
      return;
    }
    const current = this.ut[index];
    if (current) {
      const nextCount = (current.count || 1) - 1;
      if (nextCount > 0) {
        this.ut[index] = { ...current, count: nextCount };
      } else {
        delete this.ut[index];
      }
    }
    if (typeof callback === "function") callback();
  }

  clearTokenUsage() {
    this.ut = {};
  }

  getActiveTokens() {
    return Object.entries(this.ut).map(([idx, info]) => ({
      index: Number(idx),
      name: info?.name || `token-${idx}`,
      count: info?.count || 1,
      assignedAt: info?.assignedAt || 0,
    }));
  }

  getActiveCount() {
    return Object.values(this.ut).reduce((acc, info) => acc + (info?.count || 1), 0);
  }

  getTokenEntry(tokenIndex) {
    return this.valid[tokenIndex] || null;
  }

  requestLogin(tokenIndex, callback) {
    if (typeof callback !== "function") return;
    const entry = this.getTokenEntry(tokenIndex);
    const buffer = buildLoginBuffer(entry, this.protocol.loginOpcode);
    if (buffer) callback(buffer);
  }

  buyMassBoost(tokenIndex, callback) {
    if (typeof callback !== "function") return;
    const entry = this.getTokenEntry(tokenIndex);
    const buffer = buildMassBoostBuffer(
      entry,
      this.protocol.buyMassBoostOpcode
    );
    if (buffer) callback(buffer);
  }

  setMassBoostExpire(tokenIndex, callback) {
    if (typeof callback !== "function") return;
    const entry = this.getTokenEntry(tokenIndex);
    const expireAt = Date.now() + this.protocol.massBoostDurationMs;
    const buffer = buildMassBoostExpireBuffer(
      entry,
      this.protocol.setMassBoostExpireOpcode,
      expireAt
    );
    if (buffer) callback(buffer);
  }

  changeSkin() {}
}

async function verifyToken(token) {
  try {
    const res = await fetch(
      "https://graph.facebook.com/me?access_token=" + encodeURIComponent(token)
    );
    const j = await res.json();
    if (j && j.error) return null;
    if (j && j.id) return { id: j.id, name: j.name || "token", token };
    return null;
  } catch {
    logger.warn(
      "TokenManager: Facebook non raggiungibile — token considerato valido senza verifica"
    );
    return { id: "", name: "token", token };
  }
}
