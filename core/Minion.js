import WebSocket from "ws";
import Entity from "./Entity.js";
import { manager } from "../server.js";
import { SmartBuffer } from "smart-buffer";
import { buffers, helper, logger } from "../utils/index.js";
import { config } from "../config/index.js";

export class Minion {
  t;
  ws;
  rX;
  rY;
  client;
  isAlive;
  proxyAgent;
  offsetX;
  offsetY;
  borderX;
  borderY;
  isClosed;
  ownCells;
  gameModeInt;
  playerCells;
  followMouse;
  isConnected;
  isNearMouse;
  encryptionKey;
  facebookBots;
  decryptionKey;
  mapOffsetFixed;
  moveInterval;
  errorTimeout;
  myCellIds;
  followMouseTimeout;
  spawnTimeout;
  spawnLogged;

  constructor(client) {
    this.ws = null;
    this.rX = 1;
    this.rY = 1;
    this.offsetX = 0;
    this.offsetY = 0;
    this.borderX = 0;
    this.borderY = 0;
    this.myCellIds = {};
    this.ownCells = [];
    this.moveInterval = null;
    this.t = config.facebookBotSettings.useFacebookTokens ? manager.t() : -1;
    this.client = client;
    this.isAlive = false;
    this.isClosed = false;
    this.gameModeInt = -1;
    this.playerCells = [];
    this.encryptionKey = 0;
    this.decryptionKey = 0;
    this.followMouse = false;
    this.errorTimeout = null;
    this.spawnTimeout = null;
    this.isConnected = false;
    this.isNearMouse = false;
    this.facebookBots = true;
    this.mapOffsetFixed = false;
    this.followMouseTimeout = null;
    this.spawnLogged = false;
    this.proxyAgent = helper.getProxy();
    this.connect();
  }
  connect() {
    if (!this.client.server) {
      if ((this.client.errLogCount ?? 0) < 10) {
        this.client.errLogCount = (this.client.errLogCount ?? 0) + 1;
        logger.warn("[Minion] client.server mancante o vuoto");
      }
      this.isClosed = true;
      return;
    }

    this.ws = new WebSocket(this.client.server, {
      agent: this.proxyAgent,
      headers: helper.generateHeaders(),
      rejectUnauthorized: false,
    });
    this.ws.binaryType = "nodebuffer";
    this.ws.onopen = this.onopen.bind(this);
    this.ws.onclose = (code, reason) => this.onclose(code, reason);
    this.ws.onerror = (err) => this.onerror(err);
    this.ws.onmessage = this.onmessage.bind(this);
  }
  send(buffer, encrypt = false) {
    if (!this.ws || !buffer) return;
    encrypt && (buffer = helper.xorBuffer(buffer, this.encryptionKey));
    this.encryptionKey &&
      (this.encryptionKey = helper.rotateKey(this.encryptionKey));
    if (this.ws.readyState === 1) this.ws.send(buffer);
  }
  onopen() {
    this.send(buffers.protocolVersion());
    this.send(buffers.protocolKey());
  }
  onclose(code, reason) {
    const reasonText = Buffer.isBuffer(reason)
      ? reason.toString("utf8")
      : String(reason || "");
    if ((this.client.closeLogCount ?? 0) < 10) {
      this.client.closeLogCount = (this.client.closeLogCount ?? 0) + 1;
      logger.warn(
        `[Minion CLOSE] code=${code} reason="${reasonText}" alive=${this.isAlive} conn=${this.isConnected} server=${this.client.server}`
      );
    }

    this.isClosed = true;
    this.clearIntervals();
    this.clearTimeouts();
    this.client.connectedBots--;
    if (this.t !== -1) {
      const tokenIndex = this.t;
      this.t = -1;
      this.facebookBots = true;
      manager.releaseToken(tokenIndex, () => {});
    }
  }
  onerror(err) {
    if ((this.client.errLogCount ?? 0) < 10) {
      this.client.errLogCount = (this.client.errLogCount ?? 0) + 1;
      logger.warn(
        `[Minion ERROR] msg=${err?.message || err} code=${err?.code || ""} server=${this.client.server}`
      );
    }

    this.isClosed = true;
    this.clearTimeouts();
    this.clearIntervals();
    this.facebookBots = true;
    this.errorTimeout = setTimeout(() => {
      if (
        this.ws?.readyState === WebSocket.CONNECTING ||
        this.ws?.readyState === WebSocket.OPEN
      ) {
        this.ws.close();
      }
    }, 1000);
  }
  onmessage({ data: buffer }) {
    let processedBuffer = buffer;
    if (this.decryptionKey) {
      processedBuffer = helper.xorBuffer(
        processedBuffer,
        this.decryptionKey ^ 31128
      );
    }
    this.handleBuffer(processedBuffer);
  }
  handleBuffer(buffer) {
    const reader = SmartBuffer.fromBuffer(buffer);
    const messageType = reader.readUInt8();
    switch (messageType) {
      case 18:
        this.myCellIds = {};
        this.ownCells = [];
        this.playerCells = [];
        this.spawnLogged = false;
        break;
      case 32:
        const cellId = reader.readUInt32LE();
        this.myCellIds[cellId] = cellId;
        if (!this.isAlive) {
          this.isAlive = true;
          this.spawnLogged = false;
          this.moveInterval = setInterval(() => this.move(), 30);
          if (!this.client.startedBots && !this.client.stoppedBots) {
            this.client.startedBots = true;
            logger.info("Bots started.");
          }
          if (!this.followMouseTimeout && !this.followMouse) {
            this.followMouseTimeout = setTimeout(
              () => (this.followMouse = true),
              5000
            );
          }
          if (this.t !== -1 && !this.facebookBots) {
            manager.requestLogin(this.t, (loginBuffer) => {
              this.send(loginBuffer, true);
            });
            this.facebookBots = true;
            this.useMassBoost();
          }
        }
        break;
      case 69:
        this.ghostCells(reader);
        break;
      case 85:
        logger.info("Mass boost activated");
        break;
      case 103:
        this.facebookBots = true;
        this.useMassBoost();
        manager.buyMassBoost(this.t, (massBoostBuffer) => {
          this.send(massBoostBuffer, true);
        });
        break;
      case 104:
        this.facebookBots = true;
        if (this.t !== -1) {
          const tokenIndex = this.t;
          this.t = -1;
          manager.releaseToken(tokenIndex, () => {});
        }
        break;
      case 241:
        this.isConnected = true;
        this.client.connectedBots++;
        if (!this.client.server) break;
        this.decryptionKey = reader.readUInt32LE();
        const serverMatch = this.client.server.match(
          /wss:\/\/(web-arenas-live-[\w-]+\.agario\.miniclippt\.com\/[\w-]+\/[\d-]+)/
        );
        if (serverMatch && serverMatch[1]) {
          this.encryptionKey = helper.murmur2(
            "" + serverMatch[1] + reader.readStringNT("utf-8"),
            255
          );
        }
        break;
      case 242:
        this.send(buffers.spawn(this.client.botName), true);
        break;
      case 255:
        this.handleMessage(
          helper.uncompressBuffer(
            reader.toBuffer().subarray(5),
            Buffer.alloc(reader.readUInt32LE())
          )
        );
        break;
    }
  }
  useMassBoost() {
    if (this.t === -1) return;
    const currentTime = Date.now();
    const accountName = manager.ut[this.t]?.name;
    if (!accountName) return;
    const massBoostExpire = helper.getMassBoostExpire(accountName);
    if (massBoostExpire && currentTime < massBoostExpire) return;
    if (config.facebookBotSettings.useMassBoost && this.facebookBots) {
      manager.buyMassBoost(this.t, (buyBuffer) => {
        this.send(buyBuffer, true);
      });
      manager.setMassBoostExpire(this.t, (expireBuffer) => {
        this.send(expireBuffer, true);
      });
      helper.clearExpiredMassBoosts();
      helper.setMassBoostExpire(accountName, currentTime + 60 * 60 * 100);
      logger.info("Mass boost activated");
    }
  }
  handleMessage(buffer) {
    const reader = SmartBuffer.fromBuffer(buffer);
    const messageType = reader.readUInt8();
    switch (messageType) {
      case 16:
        this.updateNodes(reader);
        break;
      case 64:
        this.updateOffset(reader);
        break;
    }
  }
  ghostCells(reader) {
    reader.readOffset += 2;
    const x = reader.readInt32LE() - this.offsetX;
    const y = reader.readInt32LE() - this.offsetY;
    let quadrant;
    if (x < 0 && y < 0) quadrant = 1;
    else if (x > 0 && y < 0) quadrant = 2;
    else if (x > 0 && y > 0) quadrant = 3;
    else quadrant = 4;
    const quadrantMappings = [
      [
        [1, 1],
        [-1, 1],
        [-1, -1],
        [1, -1],
      ],
      [
        [-1, 1],
        [1, 1],
        [1, -1],
        [-1, -1],
      ],
      [
        [-1, -1],
        [1, -1],
        [1, 1],
        [-1, 1],
      ],
      [
        [1, -1],
        [-1, -1],
        [-1, 1],
        [1, 1],
      ],
    ];
    if (
      this.client.rQuadrant < 1 ||
      this.client.rQuadrant > 4 ||
      this.gameModeInt === 3
    ) {
      return;
    }
    const mapping = quadrantMappings[this.client.rQuadrant - 1];
    [this.rX, this.rY] = mapping[quadrant - 1];
  }
  updateNodes(reader) {
    const removedCount = reader.readUInt16LE();
    for (let i = 0; i < removedCount; i++) {
      const eaterId = reader.readUInt32LE();
      const eatenId = reader.readUInt32LE();
      const cell = this.playerCells[eatenId];
      if (cell) cell.destroy(this);
    }
    while (true) {
      const cellId = reader.readUInt32LE();
      if (cellId === 0) break;
      const x = reader.readInt32LE();
      const y = reader.readInt32LE();
      const size = reader.readUInt16LE();
      const flags = reader.readUInt8();
      const isVirus = !!(flags & 1);
      let skinName = null;
      let color = null;
      let name = null;
      let extraFlags = 0;
      if (flags & 128) {
        extraFlags = reader.readUInt8();
      }
      if (flags & 2) {
        color = helper.intToHex(
          (reader.readUInt8() << 16) |
            (reader.readUInt8() << 8) |
            reader.readUInt8()
        );
      }
      if (flags & 4) name = reader.readStringNT("utf8");
      if (flags & 8) skinName = reader.readStringNT("utf8");
      const isAgitated = !!(flags & 16);
      const isFood = !!(extraFlags & 1);
      const isFriend = !!(extraFlags & 2);
      let accountId = 0;
      if (extraFlags & 4) {
        accountId = reader.readUInt32LE();
      }
      let cell = this.playerCells[cellId];
      if (!cell) {
        cell = new Entity(cellId, accountId);
        this.playerCells[cellId] = cell;
      }
      if (color !== null) {
        cell.color = color;
      }
      if (skinName !== null) {
        cell.name = unescape(encodeURIComponent(skinName));
      }
      if (name !== null) {
        cell.skinName = name;
      }
      if (this.myCellIds[cellId] && this.ownCells.indexOf(cell) === -1) {
        cell.isMine = true;
        this.ownCells.push(cell);
      }
      cell.x = x;
      cell.y = y;
      cell.size = size;
      cell.isFood = isFood;
      cell.isVirus = isVirus;
      cell.agitated = isAgitated;
      cell.isFriend = isFriend;
      cell.accountID = accountId;

      if (cell.isMine && !this.spawnLogged) {
        this.spawnLogged = true;
        const mass = helper.size2mass(size);
        logger.info(
          `[SPAWN DEBUG] cellId=${cellId} size=${size} mass=${mass} tokenIdx=${this.t} fb=${this.facebookBots}`
        );
      }
    }
    const eatenCount = reader.readUInt16LE();
    for (let i = 0; i < eatenCount; i++) {
      const cellId = reader.readUInt32LE();
      if (this.playerCells[cellId]) {
        this.playerCells[cellId].destroy(this);
      }
    }
    if (this.isAlive && this.ownCells.length === 0) {
      if (this.moveInterval) {
        clearInterval(this.moveInterval);
        this.moveInterval = null;
      }
      if (!this.facebookBots && this.followMouseTimeout) {
        clearTimeout(this.followMouseTimeout);
        this.followMouse = false;
        this.followMouseTimeout = null;
      }
      this.isAlive = false;
      this.isNearMouse = false;
      this.spawnLogged = false;
      const skinSettings = config.facebookBotSettings.skin;
      if (skinSettings.enable && this.facebookBots && this.t !== -1) {
        const randomIndex = Math.floor(
          Math.random() * skinSettings.names.length
        );
        const skinName = skinSettings.names[randomIndex];
        manager.changeSkin(this.t, skinName, (skinBuffer) => {
          this.send(skinBuffer, true);
        });
      }
      this.spawnTimeout = setTimeout(
        () => this.send(buffers.spawn(this.client.botName), true),
        0
      );
    }
  }
  updateOffset(reader) {
    const minX = reader.readDoubleLE();
    const minY = reader.readDoubleLE();
    const maxX = reader.readDoubleLE();
    const maxY = reader.readDoubleLE();
    if (!this.mapOffsetFixed) {
      this.borderX = maxX - minX;
      this.borderY = maxY - minY;
      if (maxX - minX > 14000) {
        this.offsetX = (minX + maxX) / 2;
      }
      if (maxY - minY > 14000) {
        this.offsetY = (minY + maxY) / 2;
      }
      this.gameModeInt = reader.readUInt8();
      this.mapOffsetFixed = true;
    }
  }
  checkEnemies(x, y, size, range = 95) {
    const enemies = [];
    for (const cell of Object.values(this.playerCells)) {
      if (cell.isFood) continue;
      if (cell.isMine) continue;
      if (cell.isVirus) continue;
      if (cell.isFriend) continue;
      if (helper.size2mass(size) > 2000) continue;
      if (cell.name == this.client.playerName && this.client.isAlive) continue;
      if (cell.name == unescape(encodeURIComponent(this.client.botName)))
        continue;
      const dx = cell.x - x;
      const dy = cell.y - y;
      const isBigger = cell.size > size * 0.95;
      const distance = Math.hypot(dx, dy) - size - cell.size;
      const isClose = distance < range;
      const sizeRatio = helper.size2mass(cell.size) / helper.size2mass(size);
      if (isBigger && isClose) {
        enemies.push({
          dx: dx,
          dy: dy,
          x: cell.x,
          y: cell.y,
          distance: distance,
          sizeRatio: sizeRatio,
        });
      }
    }
    return enemies;
  }
  // Evita solo nemici attaccati (entro range) mantenendo la traiettoria diretta
  // e stabile verso il target senza oscillazioni o zigzag.
  applyDirectAvoidance(
    x,
    y,
    size,
    goalX,
    goalY,
    range = 95,
    avoidStrength = 0.65
  ) {
    const enemies = this.checkEnemies(x, y, size, range);
    if (enemies.length === 0) {
      return { x: goalX, y: goalY };
    }

    const dxGoal = goalX - x;
    const dyGoal = goalY - y;
    const distGoal = Math.hypot(dxGoal, dyGoal);

    // Se siamo già vicini al punto del giocatore, punta diretto senza curvare
    if (distGoal < 220) {
      return { x: goalX, y: goalY };
    }

    let dirX = distGoal > 0 ? dxGoal / distGoal : 0;
    let dirY = distGoal > 0 ? dyGoal / distGoal : 0;

    let repX = 0;
    let repY = 0;

    for (const { dx, dy, distance } of enemies) {
      const dist = Math.max(1, Math.hypot(dx, dy));
      const closeness = Math.max(0.15, Math.min(1, 1 - Math.max(0, distance) / range));
      repX -= (dx / dist) * closeness;
      repY -= (dy / dist) * closeness;
    }

    const repLen = Math.hypot(repX, repY);
    if (repLen > 0) {
      repX /= repLen;
      repY /= repLen;
      dirX = dirX * (1 - avoidStrength) + repX * avoidStrength;
      dirY = dirY * (1 - avoidStrength) + repY * avoidStrength;
      const outLen = Math.hypot(dirX, dirY);
      if (outLen > 0) {
        dirX /= outLen;
        dirY /= outLen;
      }
    }

    const stepDist = Math.min(1200, Math.max(200, distGoal));
    return {
      x: x + dirX * stepDist,
      y: y + dirY * stepDist,
    };
  }
  nearestPlayer(x, y, size, isFollowMode = false) {
    const followX = this.client.userX / this.rX + this.offsetX;
    const followY = this.client.userY / this.rY + this.offsetY;

    if (isFollowMode) {
      // In modalità Follow punta diretto verso il giocatore ed evita solo nemici attaccati (< 95)
      return this.applyDirectAvoidance(
        x,
        y,
        size,
        followX,
        followY,
        95,
        0.55
      );
    }

    return this.applyDirectAvoidance(x, y, size, followX, followY, 120, 0.65);
  }
  nearestEntity(type, x, y, size) {
    let nearest = null;
    let minDistance = Infinity;
    const enemies = this.checkEnemies(x, y, size, 900);
    for (const cell of Object.values(this.playerCells)) {
      let isValid = false;
      switch (type) {
        case "isFood":
          isValid =
            !cell.isFriend && !cell.isVirus && cell.isFood && !cell.agitated;
          break;
        case "isVirus":
          isValid =
            !cell.isFriend && cell.isVirus && !cell.isFood && !cell.agitated;
          break;
      }
      if (!isValid) continue;
      const distance = helper.calculateDistance(x, y, cell.x, cell.y);

      let isDangerous = false;
      for (const enemy of enemies) {
        const enemyDistance = helper.calculateDistance(
          enemy.x,
          enemy.y,
          cell.x,
          cell.y
        );
        if (enemyDistance < 800) {
          isDangerous = true;
          break;
        }
      }
      if (isDangerous) continue;

      if (distance < minDistance) {
        nearest = cell;
        minDistance = distance;
      }
    }
    return { distance: minDistance, entity: nearest };
  }
  move() {
    if (!this.isAlive) return;
    const center = { x: 0, y: 0, size: 0 };
    const cells = this.ownCells;
    const cellCount = cells.length;
    if (cellCount === 0) return;
    for (const { x, y, size } of cells) {
      center.x += x;
      center.y += y;
      center.size += size;
    }
    center.x /= cellCount;
    center.y /= cellCount;

    const useAI = this.client.botAi;
    const useVShield = this.client.botVShield;
    const isApollo = this.followMouse && useAI && !useVShield;
    const isFollow = this.followMouse && !useAI && !useVShield;

    const playerTarget = this.nearestPlayer(
      center.x,
      center.y,
      center.size,
      isFollow
    );
    const foodTarget = this.nearestEntity(
      "isFood",
      center.x,
      center.y,
      center.size
    );
    const virusTarget = this.nearestEntity(
      "isVirus",
      center.x,
      center.y,
      center.size
    );
    const mouseX = this.client.userX / this.rX + this.offsetX;
    const mouseY = this.client.userY / this.rY + this.offsetY;
    const mouseDistance = helper.calculateDistance(
      center.x,
      center.y,
      mouseX,
      mouseY
    );

    let targetX = playerTarget.x;
    let targetY = playerTarget.y;

    this.isNearMouse =
      mouseDistance < 4000 + helper.size2mass(center.size) * 0.5;

    if (!this.client.isAlive) {
      targetX = playerTarget.x;
      targetY = playerTarget.y;
    }

    if (this.followMouse) {
      if (useVShield) {
        // Modalità V-Shield: punta ai virus evitando i nemici vicini in modo diretto
        if (virusTarget.entity && (useAI || virusTarget.distance < 10000)) {
          const safeVirus = this.applyDirectAvoidance(
            center.x,
            center.y,
            center.size,
            virusTarget.entity.x,
            virusTarget.entity.y,
            150,
            0.75
          );
          targetX = safeVirus.x;
          targetY = safeVirus.y;
        } else if (useAI && foodTarget.entity) {
          const safeFood = this.applyDirectAvoidance(
            center.x,
            center.y,
            center.size,
            foodTarget.entity.x,
            foodTarget.entity.y,
            150,
            0.75
          );
          targetX = safeFood.x;
          targetY = safeFood.y;
        } else {
          const safeFollow = this.applyDirectAvoidance(
            center.x,
            center.y,
            center.size,
            mouseX,
            mouseY,
            120,
            0.65
          );
          targetX = safeFollow.x;
          targetY = safeFollow.y;
        }
      } else if (isApollo) {
        if (foodTarget.entity) {
          const safeFood = this.applyDirectAvoidance(
            center.x,
            center.y,
            center.size,
            foodTarget.entity.x,
            foodTarget.entity.y,
            150,
            0.7
          );
          targetX = safeFood.x;
          targetY = safeFood.y;
        } else {
          const safeFollow = this.applyDirectAvoidance(
            center.x,
            center.y,
            center.size,
            mouseX,
            mouseY,
            140,
            0.7
          );
          targetX = safeFollow.x;
          targetY = safeFollow.y;
        }
      }
    } else if (foodTarget.entity) {
      const safeFood = this.applyDirectAvoidance(
        center.x,
        center.y,
        center.size,
        foodTarget.entity.x,
        foodTarget.entity.y,
        140,
        0.7
      );
      targetX = safeFood.x;
      targetY = safeFood.y;
    }

    this.send(buffers.moveTo(targetX, targetY, this.decryptionKey), true);
  }
  clearIntervals() {
    if (this.moveInterval) {
      clearInterval(this.moveInterval);
      this.moveInterval = null;
    }
  }
  clearTimeouts() {
    if (this.spawnTimeout) {
      clearTimeout(this.spawnTimeout);
      this.spawnTimeout = null;
    }
    if (this.errorTimeout) {
      clearTimeout(this.errorTimeout);
      this.errorTimeout = null;
    }
    if (this.followMouseTimeout) {
      clearTimeout(this.followMouseTimeout);
      this.followMouseTimeout = null;
    }
  }
  stop() {
    this.isClosed = true;
    this.clearIntervals();
    this.clearTimeouts();
    this.ws?.terminate();
    if (this.t !== -1) {
      const tokenIndex = this.t;
      this.t = -1;
      this.facebookBots = false;
      manager.releaseToken(tokenIndex, () => {});
    }
  }
}