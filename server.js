// server.js — ZeroExtens Bots PRO (improved)
import { config } from './config/index.js';
import Client from './core/Client.js';
import { helper, logger } from './utils/index.js';
import { WebSocketServer } from 'ws';
import TokenManager from './core/TokenManager.js';
import { fetchProxies } from './scripts/fetchProxies.js';

const manager = new TokenManager();
const server = helper.createServer();
const wss = new WebSocketServer({ server });

// ═══ Statistiche globali ═══
const globalStats = {
  connectedClients: 0,
  totalBotsSpawned: 0,
  startTime: Date.now(),
};

// ═══ HTTP handler ═══
server.on('request', (req, res) => {
  if (req.url === '/' || req.url === '/health') {
    res.writeHead(200, { 'Content-Type': 'text/plain' });
    res.end('XevBots OK');
    return;
  }
  if (config.stats?.enable && req.url === (config.stats?.path || '/stats')) {
    const uptime = Math.floor((Date.now() - globalStats.startTime) / 1000);
    const payload = JSON.stringify({
      version: '2.0',
      uptime,
      connectedClients: globalStats.connectedClients,
      totalBotsSpawned: globalStats.totalBotsSpawned,
      validTokens: manager.valid?.length ?? 0,
      proxies: helper.proxies.length,
    });
    res.writeHead(200, { 'Content-Type': 'application/json' });
    res.end(payload);
    return;
  }
  res.writeHead(404);
  res.end();
});

// ═══ WebSocket ═══
wss.on('connection', (ws) => {
  const maxC = config.serverSettings.maxClients || 500;
  if (globalStats.connectedClients >= maxC) {
    logger.warn(`Max clients (${maxC}) reached, rejecting connection`);
    ws.close(1013, 'Server full');
    return;
  }

  const client = new Client(ws);
  client.lastActivity = Date.now();
  globalStats.connectedClients++;
  logger.info(`Client Connected (${globalStats.connectedClients}/${maxC})`);

  let disconnected = false;
  const heartbeatMs = config.serverSettings.heartbeatInterval || 15000;

  const heartbeat = setInterval(() => {
    const lastAct = client.lastActivity || Date.now();
    const idle = Date.now() - lastAct;
    if (idle > 60000) {
      logger.warn(`Client zombie detected (idle ${Math.floor(idle / 1000)}s), closing`);
      clearInterval(heartbeat);
      ws.terminate();
    }
  }, heartbeatMs);

  const handleDisconnect = () => {
    if (disconnected) return;
    disconnected = true;
    clearInterval(heartbeat);
    client.stopBots();
    globalStats.connectedClients = Math.max(0, globalStats.connectedClients - 1);
    logger.warn('Client Disconnected!');
  };

  ws.on('message', (buffer) => {
    client.lastActivity = Date.now();
    try {
      client.handleMessage(buffer);
    } catch (e) {
      logger.warn('Server: corrupted message — dropped');
    }
  });

  ws.on('close', handleDisconnect);
  ws.on('error', (err) => {
    logger.warn(`Client socket error: ${err?.message || err}`);
    handleDisconnect();
  });
});

// ═══ Avvio ═══
const port = process.env.PORT || config.serverSettings.port;

helper.setupProxies();

server.listen(port, () => {
  logger.info(`Server started on port ${port} with ${helper.proxies.length} proxies`);
});

fetchProxies({ skipTest: true }).then((count) => {
  if (count > 0) helper.setupProxies();
  logger.info(`Fetched ${count} fresh proxies`);
}).catch((e) => {
  logger.warn(`Proxy fetch failed: ${e.message}`);
});

const proxyRefreshInterval = setInterval(() => {
  fetchProxies({ skipTest: true }).then((count) => {
    if (count > 0) helper.setupProxies();
    logger.info(`Refreshed ${count} proxies`);
  }).catch((e) => {
    logger.warn(`Proxy refresh failed: ${e.message}`);
  });
}, 60 * 60 * 1000);

manager.checkTokens((count) => {
  logger.info(`TokenManager: ${count} valid token(s) loaded`);
});

// ═══ Graceful Shutdown ═══
let shuttingDown = false;

const gracefulShutdown = (signal) => {
  if (shuttingDown) return;
  shuttingDown = true;
  logger.info(`Received ${signal}, shutting down gracefully...`);
  clearInterval(proxyRefreshInterval);
  wss.clients.forEach((ws) => {
    if (ws.readyState === ws.OPEN) ws.close(1001, 'Server shutting down');
  });
  wss.close(() => {
    server.close(() => {
      logger.info('Server closed');
      process.exit(0);
    });
  });
  setTimeout(() => {
    logger.warn('Force closing after 10s timeout');
    process.exit(1);
  }, 10000);
};

process.on('SIGTERM', () => gracefulShutdown('SIGTERM'));
process.on('SIGINT', () => gracefulShutdown('SIGINT'));

process.on('uncaughtException', (err) => {
  logger.warn(`Uncaught Exception: ${err.message}`);
});

process.on('unhandledRejection', (err) => {
  logger.warn(`Unhandled Rejection: ${err?.message || String(err)}`);
});

wss.on('error', (err) => {
  logger.warn(`WebSocket server error: ${err.message}`);
});

server.on('error', (err) => {
  if (err.code === 'EADDRINUSE') {
    logger.warn(`Port ${port} is already in use`);
    process.exit(1);
  } else {
    logger.warn(`Server error: ${err.message}`);
  }
});

export { manager, globalStats };