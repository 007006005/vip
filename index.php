<?php
// Portale Zero World: login, registrazione, menu a sezioni e dashboard utente.
header('Cache-Control: no-store');
?><!doctype html>
<html lang="it">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0b131e">
<meta name="mobile-web-app-capable" content="yes">
<title>Zero World Arcade · Portale</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎮</text></svg>">
<link rel="stylesheet" href="/assets/css/portal.css">
<link rel="stylesheet" href="/assets/css/zero-portal-enhance.css">
<link rel="stylesheet" href="/assets/css/zero-friends.css">
<link rel="stylesheet" href="/assets/css/zero-nav-bg.css">
<style id="zw-arrive-style">
html.zw-arrive-init body {
  opacity: 0 !important;
  filter: blur(16px) brightness(1.6) !important;
  transform: translateY(10px) scale(1.015) !important;
  transition: none !important;
}
html.zw-arrive-play body {
  opacity: 1 !important;
  filter: none !important;
  transform: none !important;
  transition: opacity 1.35s ease-out, filter 1.35s ease-out, transform 1.35s ease-out !important;
}
@media (prefers-reduced-motion: reduce) {
  html.zw-arrive-init body,
  html.zw-arrive-play body {
    filter: none !important;
    transform: none !important;
    transition: opacity .5s ease-out !important;
  }
}
</style>
<script>
(function(){
  var hasParam = /[?&]zw_fade=1(?:&|$)/.test(location.search);
  var hasFlag = false;
  try { hasFlag = sessionStorage.getItem('zw_arrive_fade') === '1'; } catch(e) {}
  if (!hasParam && !hasFlag) return;

  try { sessionStorage.removeItem('zw_arrive_fade'); } catch(e) {}
  document.documentElement.classList.add('zw-arrive-init');

  if (hasParam && window.history && history.replaceState) {
    try {
      var cleanUrl = location.href.replace(/([?&])zw_fade=1(&|$)/, function(m, p1, p2){
        return p2 ? p1 : '';
      }).replace(/[?&]$/, '');
      history.replaceState(null, '', cleanUrl);
    } catch(e) {}
  }

  function startFadeIn(){
    requestAnimationFrame(function(){
      requestAnimationFrame(function(){
        document.documentElement.classList.remove('zw-arrive-init');
        document.documentElement.classList.add('zw-arrive-play');
        setTimeout(function(){
          document.documentElement.classList.remove('zw-arrive-play');
          var st = document.getElementById('zw-arrive-style');
          if (st) st.remove();
        }, 1500);
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startFadeIn, { once: true });
  } else {
    startFadeIn();
  }
})();
</script>
<style>
:root{
  --shout-h: 0px;
  --head-h: 67px;
  --primary: #38bdf8;
  --primary-glow: rgba(56, 189, 248, 0.25);
  --secondary: #0ea5e9;
  --bg-dark: #0b131e;
  --card-bg: #131f33;
  --border-color: rgba(56, 189, 248, 0.2);
  --text-main: #f0f9ff;
  --text-muted: #94a3b8;
  --mali-w: 310px;
}
html{-webkit-text-size-adjust:100%;max-width:100%;overflow-x:hidden;scroll-padding-top:calc(var(--head-h) + 70px)}
body{display:flex;flex-direction:column;min-height:100vh;min-height:100dvh;margin:0;background:var(--bg-dark);color:var(--text-main);font-family:system-ui,-apple-system,sans-serif;transition:padding-top .25s ease;position:relative;overflow-x:hidden}
body.shout-on{padding-top:var(--shout-h)}
body.shout-on .top{top:var(--shout-h)}
body.shout-on .zmenu{top:calc(var(--head-h) + var(--shout-h))}
#zwBg{position:fixed;inset:0;width:100%;height:100%;z-index:1;pointer-events:none;display:block}
.wrap{flex:1 0 auto;width:100%;max-width:1600px;margin:0 auto;box-sizing:border-box;padding:32px 40px;position:relative;z-index:2}
img,video,canvas,svg{max-width:100%;height:auto}
.top{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:12px 40px;background:rgba(11, 19, 30, 0.9);backdrop-filter:blur(14px);border-bottom:1px solid var(--border-color);position:sticky;top:0;z-index:100;width:100%;box-sizing:border-box;box-shadow:0 4px 15px rgba(0,0,0,0.4)}
.top h1{margin:0;font-size:24px;letter-spacing:0.5px;white-space:nowrap;display:flex;align-items:center}
.top h1 a{color:#fff;text-decoration:none;display:flex;align-items:center;gap:10px;text-shadow:0 0 10px rgba(56, 189, 248, 0.4)}
.top-right{display:flex;align-items:center;gap:12px;margin-left:auto;min-width:0}
.top-search{width:240px;margin:0;position:relative;display:flex;align-items:center}
.top-search input{width:100%;height:42px;padding:0 32px 0 16px;margin:0;border-radius:12px;border:1px solid var(--border-color);background:#070d16;color:#fff;font-size:14px;outline:none;box-sizing:border-box;transition:all 0.2s ease}
.top-search input:focus{border-color:var(--primary);box-shadow:0 0 12px var(--primary-glow);background:#0b131e}
.top-search .clear-btn{position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:14px;display:none;padding:0;line-height:1}
.top-search input:-webkit-autofill,.top-search input:-webkit-autofill:hover,.top-search input:-webkit-autofill:focus{-webkit-text-fill-color:#fff;caret-color:#fff;-webkit-box-shadow:0 0 0 1000px #070d16 inset;box-shadow:0 0 0 1000px #070d16 inset;transition:background-color 99999s ease-in-out 0s}
.top-search input::placeholder{color:var(--text-muted);opacity:1}
.top-search input[type=search]{-webkit-appearance:none;appearance:none}
.top-search input[type=search]::-webkit-search-cancel-button,.top-search input[type=search]::-webkit-search-decoration{-webkit-appearance:none;display:none}
.top-right .nav{display:flex;align-items:center;gap:10px;flex-wrap:wrap;justify-content:flex-end}
.top-right .chip{display:inline-flex;align-items:center;gap:10px;background:#131f33;border:1px solid var(--border-color);padding:0 16px;height:42px;border-radius:12px;box-sizing:border-box;color:#fff;font-size:14px;max-width:100%}
.top-right .chip b{line-height:1;display:inline-block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:160px}
.btn{border:0;border-radius:12px;padding:0 20px;height:42px;background:#1a2942;color:var(--text-main);font-weight:700;font-size:14px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;transition:all 0.2s ease;line-height:1;text-decoration:none}
.btn:hover{filter:brightness(1.15)}
.btn:disabled{opacity:.55;cursor:default;filter:none}
.btn-cyan{background:var(--primary);color:#0b131e;box-shadow:0 0 12px var(--primary-glow)}
.btn-red{background:#e11d48;color:#fff;box-shadow:0 0 10px rgba(225, 29, 72, 0.3)}
.btn-violet{background:#7c3aed;color:#fff;box-shadow:0 0 10px rgba(124, 58, 237, 0.3)}
.social-logins{display:grid;grid-template-columns:repeat(2, 1fr);gap:8px;margin-bottom:16px}
.social-btn{display:flex;align-items:center;justify-content:center;gap:8px;height:40px;border-radius:10px;border:1px solid var(--border-color);background:#1a2942;color:#fff;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;transition:all 0.2s ease}
.social-btn:hover{filter:brightness(1.2);border-color:var(--primary)}
.social-divider{display:flex;align-items:center;text-align:center;color:var(--text-muted);font-size:12px;margin:14px 0}
.social-divider::before,.social-divider::after{content:'';flex:1;border-bottom:1px solid rgba(255,255,255,0.1)}
.social-divider::before{margin-right:.75em}
.social-divider::after{margin-left:.75em}
.menu-toggle{display:none;background:#1a2942;border:1px solid var(--border-color);color:#fff;font-size:20px;height:42px;width:42px;padding:0;border-radius:12px;cursor:pointer;align-items:center;justify-content:center;flex:0 0 auto}
.zmenu{position:sticky;top:var(--head-h);z-index:90;display:flex;gap:10px;flex-wrap:wrap;padding:14px 40px;background:rgba(13, 23, 39, 0.9);backdrop-filter:blur(12px);border-bottom:1px solid var(--border-color);width:100%;box-sizing:border-box;box-shadow:0 10px 30px rgba(0,0,0,0.5)}
.zmenu a{padding:0 20px;border-radius:10px;color:var(--text-main);text-decoration:none;font-weight:700;font-size:14px;background:#1a2942;border:1px solid rgba(255,255,255,0.05);white-space:nowrap;height:42px;box-sizing:border-box;display:inline-flex;align-items:center;transition:all 0.25s ease}
.zmenu a:hover{border-color:var(--primary);background:rgba(56, 189, 248, 0.15);color:var(--primary);box-shadow:0 0 12px var(--primary-glow);transform:translateY(-1px)}
.zmenu a.on{background:var(--primary);color:#0b131e;box-shadow:0 0 16px var(--primary-glow);border-color:transparent}
.zsec{display:none}.zsec.on{display:block}
.zav{display:inline-block;width:28px;height:28px;border-radius:50%;vertical-align:middle;margin:0;border:2px solid #fff;background:linear-gradient(145deg,#38bdf8,#0ea5e9);box-sizing:border-box;flex:0 0 auto}
.zav.big{width:96px;height:96px;border-width:3px;box-shadow:0 0 25px var(--primary-glow)}
.zhead{display:flex;gap:22px;align-items:center;flex-wrap:wrap}
.zhead h2{margin:0;font-size:28px;letter-spacing:0.5px;color:#fff;word-break:break-word;text-transform:none}
.zmuted{color:var(--text-muted);font-size:14px}
.zgrid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(220px,100%),1fr));gap:18px;margin-top:18px}
.zstat{background:var(--card-bg);border:1px solid var(--border-color);border-radius:16px;padding:20px;text-align:center;backdrop-filter:blur(8px);transition:transform 0.2s ease;min-width:0}
.zstat:hover{transform:translateY(-2px);border-color:rgba(56, 189, 248, 0.5)}
.zstat b{display:block;font-size:28px;margin-bottom:6px;color:#fff;word-break:break-word}
.zstat span{font-size:13px;color:var(--text-muted)}
.ztabs,.zchips{display:flex;gap:8px;flex-wrap:wrap;margin:16px 0}
.ztabs button,.zchips button{border:0;border-radius:10px;padding:0 20px;height:42px;background:#1a2942;color:var(--text-main);font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;transition:all 0.2s ease}
.ztabs button:hover,.zchips button:hover{filter:brightness(1.15)}
.ztabs button.on,.zchips button.on{background:var(--primary);color:#0b131e;box-shadow:0 0 12px var(--primary-glow)}
.zrow{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:16px;background:rgba(19, 31, 51, 0.6);border-radius:12px;margin-bottom:10px;border:1px solid rgba(255,255,255,0.04);flex-wrap:wrap}
.zrow:last-child{margin-bottom:0}
.zrow .ic{font-size:32px;margin-right:12px}
.zrow .zl{display:flex;align-items:center;min-width:0;flex:1 1 240px}
.zrow .zm{display:flex;gap:18px;flex-wrap:wrap;font-size:14px;color:var(--text-muted)}
.zplus{color:#4ade80;font-weight:700}.zminus{color:#f43f5e;font-weight:700}
.zdot{display:inline-block;width:40px;height:40px;border-radius:50%;margin:4px;border:2px solid #fff;vertical-align:middle}
.zbar{height:10px;border-radius:5px;background:rgba(255,255,255,0.1);overflow:hidden;margin-top:12px}.zbar i{display:block;height:100%;background:#4ade80;box-shadow:0 0 8px #4ade80}
.ztiles{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(280px,100%),1fr));gap:18px;margin-top:18px}
.ztiles a,.game{display:block;padding:22px;border-radius:16px;background:var(--card-bg);border:1px solid var(--border-color);color:inherit;text-decoration:none;box-sizing:border-box;transition:all 0.25s cubic-bezier(0.4,0,0.2,1);backdrop-filter:blur(6px);min-width:0}
.ztiles a:hover,.game:hover{border-color:var(--primary);transform:translateY(-4px);box-shadow:0 10px 30px rgba(56, 189, 248, 0.2)}
.ztiles a b,.game h4{display:block;font-size:20px;margin:0 0 8px;color:#fff}
.ztiles a > .zmuted{display:block;line-height:1.5}
.zbest{margin-top:10px;font-size:13px;color:#38bdf8;font-weight:600}
.zlb select{padding:12px;border-radius:10px;border:1px solid #1a2942;background:#070d16;color:#fff;width:100%;max-width:360px;font-size:15px}
.zscroll{overflow-x:auto}
.znew{display:inline-block;margin-left:8px;padding:3px 8px;border-radius:6px;background:#0ea5e9;color:#fff;font-size:10px;font-weight:900;letter-spacing:0.06em;vertical-align:middle;text-transform:uppercase;box-shadow:0 0 8px rgba(14, 165, 233, 0.4)}
.card{background:var(--card-bg);border:1px solid var(--border-color);border-radius:18px;padding:28px;margin-bottom:24px;box-sizing:border-box;backdrop-filter:blur(10px);box-shadow:0 10px 40px rgba(0,0,0,0.4);min-width:0}
.auth{width:100%;max-width:460px;margin:60px auto}
input,select,textarea{width:100%;padding:14px 16px;border-radius:10px;border:1px solid #1a2942;background:#070d16;color:#fff;font-size:16px;box-sizing:border-box;margin-bottom:14px;transition:border-color 0.2s ease}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 12px var(--primary-glow)}
.lb-live{display:flex;align-items:center;gap:8px;margin:4px 0 16px;font-size:13px;color:var(--text-muted)}
.lb-live i{width:9px;height:9px;border-radius:50%;background:#4ade80;box-shadow:0 0 8px #4ade80;animation:lbPulse 1.6s ease-in-out infinite}
@keyframes lbPulse{0%,100%{opacity:1}50%{opacity:.35}}
.lb-all{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(300px,100%),1fr));gap:18px}
.lb-game{background:rgba(19,31,51,.6);border:1px solid var(--border-color);border-radius:14px;padding:16px;min-width:0}
.lb-game h3{margin:0 0 12px;font-size:16px;color:#fff;display:flex;align-items:center;gap:8px}
.lb-game .zrow{padding:10px 12px;margin-bottom:6px;flex-wrap:nowrap}
.lb-game .zrow span{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.feat-banner{display:grid;grid-template-columns:repeat(auto-fit, minmax(min(280px,100%), 1fr));gap:18px;margin-bottom:24px}
.feat-card{background:rgba(19, 31, 51, 0.8);border:1px solid var(--border-color);border-radius:16px;padding:20px;display:flex;flex-direction:column;justify-content:space-between;min-width:0}
.feat-card h3{margin:0 0 6px}
.zl-badge{display:inline-block;font-size:12px;font-weight:700;padding:3px 12px;border-radius:999px;background:#1a2942;color:#aab2c3;vertical-align:middle;margin-left:10px}
.zl-badge.ok{background:#12351f;color:#5be08a}
.zl-badge.warn{background:#3a2e12;color:#ffc65c}
.zl-badge.bad{background:#3a1717;color:#ff7b7b}
.zl-days{font-size:34px;font-weight:800;line-height:1.1;color:#fff}
.zl-clock{font:600 15px ui-monospace,monospace;color:#aab2c3;margin-top:4px}
.zl-bar{height:8px;background:#070d16;border-radius:99px;overflow:hidden;margin:12px 0}
.zl-bar>i{display:block;height:100%;background:var(--primary);box-shadow:0 0 8px var(--primary-glow)}
.zl-key{display:flex;gap:8px;margin:14px 0;flex-wrap:wrap}
.zl-key code{flex:1 1 260px;background:#070d16;border:1px solid #1a2942;border-radius:10px;padding:12px 14px;font:600 15px ui-monospace,monospace;letter-spacing:.5px;user-select:all;overflow:auto;white-space:nowrap}
.zl-alert{background:rgba(225,29,72,.12);border:1px solid rgba(225,29,72,.45);border-radius:14px;padding:18px;margin-bottom:14px}
.zl-alert b{display:block;font-size:17px;margin-bottom:4px;color:#fff}
.zl-alert.warn{background:rgba(255,198,92,.1);border-color:rgba(255,198,92,.4)}
.zl-plans{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(170px,100%),1fr));gap:14px;margin-top:14px}
.zl-plan{background:#070d16;border:1px solid var(--border-color);border-radius:14px;padding:18px;text-align:center}
.zl-plan b{display:block;font-size:17px;color:#fff}
.zl-plan span{display:block;color:var(--text-muted);font-size:14px;margin:4px 0 12px}
.zl-err{color:#f43f5e;font-size:14px;margin-top:10px}
.zl-steps{margin:10px 0 0;padding-left:20px;color:var(--text-muted);font-size:14px;line-height:1.8}
.zl-dash-box{margin-top:20px;background:rgba(7,13,22,.85);border:1px solid var(--border-color);border-radius:16px;padding:20px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.zl-dash-box h3{margin:0 0 6px;color:#fff;font-size:18px}
.zl-bot-box{margin-top:22px;background:rgba(7,13,22,.85);border:1px solid var(--border-color);border-radius:16px;padding:20px}
.zl-bot-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.zl-bot-head h3{margin:0;color:#fff;font-size:18px}
.zl-bot-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(200px,100%),1fr));gap:12px;margin-bottom:14px}
.zl-bot-field label{display:block;font-size:12px;color:var(--text-muted);margin-bottom:6px;font-weight:600}
.zl-bot-field input,.zl-bot-field select{margin-bottom:0;height:40px;padding:0 12px;font-size:14px}
.zl-bot-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.zl-bot-status{margin-top:12px;font-size:13px;line-height:1.5;color:var(--text-muted)}
.zl-bot-status.ok{color:#4ade80}
.zl-bot-status.err{color:#f43f5e}
.zl-bot-renew{display:inline-block;margin-top:10px;color:var(--primary);font-size:12px;font-weight:800;letter-spacing:0.05em;text-transform:uppercase;text-decoration:none}
.zl-bot-renew:hover{text-decoration:underline}

/* Assistente a scomparsa a destra al centro con bottoncino al centro */
#maliDrawer{
  position:fixed;
  right:0;
  top:50%;
  transform:translateY(-50%) translateX(calc(100% - 36px));
  z-index:9999;
  display:flex;
  align-items:center;
  transition:transform .28s cubic-bezier(0.22, 1, 0.36, 1);
  max-width:calc(100vw - 8px);
}
#maliDrawer.is-open{
  transform:translateY(-50%) translateX(0);
}
#maliToggleTab{
  flex:0 0 36px;
  width:36px;
  height:70px;
  border-radius:12px 0 0 12px;
  background:rgba(19, 31, 51, 0.96);
  border:1px solid var(--primary);
  border-right:0;
  color:#fff;
  box-shadow:-6px 0 20px rgba(0,0,0,0.45), 0 0 14px var(--primary-glow);
  cursor:pointer;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  gap:3px;
  padding:0;
  font-size:17px;
  line-height:1;
}
#maliToggleTab:hover{background:#1a2942;color:var(--primary)}
#maliToggleTab .mali-arr{font-size:11px;color:var(--primary);transition:transform .25s ease}
#maliDrawer.is-open #maliToggleTab .mali-arr{transform:rotate(180deg)}
#maliPanel{
  width:var(--mali-w);
  max-width:calc(100vw - 44px);
  background:rgba(13, 23, 39, 0.97);
  border:1px solid var(--primary);
  border-right:0;
  border-radius:18px 0 0 18px;
  padding:16px;
  box-shadow:-12px 14px 36px rgba(0,0,0,0.65), 0 0 22px var(--primary-glow);
  backdrop-filter:blur(12px);
  box-sizing:border-box;
}
.mali-panel-top{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:10px;
  margin-bottom:10px;
}
.mali-panel-title{
  display:flex;
  align-items:center;
  gap:8px;
  font-size:14px;
  font-weight:800;
  color:var(--primary);
}
#maliCloseBtn{
  width:28px;
  height:28px;
  border-radius:8px;
  border:1px solid rgba(255,255,255,0.14);
  background:#1a2942;
  color:#fff;
  font-size:13px;
  cursor:pointer;
  display:inline-flex;
  align-items:center;
  justify-content:center;
}
#maliCloseBtn:hover{border-color:var(--primary);color:var(--primary)}
#maliBubble{
  background:rgba(7, 13, 22, 0.92);
  border:1px solid rgba(56, 189, 248, 0.25);
  border-radius:12px;
  padding:11px 13px;
  font-size:13px;
  line-height:1.45;
  color:#f0f9ff;
  margin-bottom:12px;
}
.mali-actions{
  display:flex;
  gap:8px;
  align-items:center;
  justify-content:space-between;
}
#maliAvatarBtn{
  flex:1 1 auto;
  height:36px;
  border-radius:10px;
  background:var(--primary);
  color:#0b131e;
  border:0;
  font-weight:800;
  font-size:12px;
  cursor:pointer;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:6px;
  padding:0 12px;
}
#maliAvatarBtn:hover{filter:brightness(1.1)}

/* Nasconde pupazzetto e card/popup extra di Mali in basso a destra */
#maliAssistant,
[id*="maliMascot"],
[id*="maliPopup"],
[id*="maliWidget"]:not(#maliDrawer):not(#maliPanel):not(#maliToggleTab),
.mali-mascot,
.mali-widget:not(#maliDrawer):not(#maliPanel):not(#maliToggleTab) {
  display: none !important;
  visibility: hidden !important;
  pointer-events: none !important;
}

/* Sposta la ciattina più a destra in basso */
.zs-chat-wrap,
.zs-dock,
[class*="zs-chat-bar"],
[class*="chat-widget"],
[class*="chat-dock"] {
  right: 8px !important;
  left: auto !important;
  margin-left: auto !important;
}

.zfoot{flex-shrink:0;margin-top:50px;background:rgba(11, 19, 30, 0.95);border-top:1px solid var(--border-color);color:var(--text-main);font-size:14px;width:100%;position:relative;z-index:2}
.zfoot .zf-in{width:100%;max-width:1600px;margin:0 auto;padding:36px 40px;display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:30px;box-sizing:border-box}
.zfoot h4{margin:0 0 14px;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:#38bdf8}
.zfoot a{display:block;color:var(--text-main);text-decoration:none;padding:5px 0;opacity:0.8;transition:opacity 0.2s ease, color 0.2s ease}
.zfoot a:hover{opacity:1;color:var(--primary)}
.zfoot .zf-brand b{display:block;font-size:22px;margin-bottom:8px;color:#fff}
.zfoot .zf-brand p{margin:0;opacity:0.75;line-height:1.6;max-width:420px}
.zfoot .zf-bot{width:100%;max-width:1600px;margin:0 auto;padding:16px 40px 24px;border-top:1px solid rgba(255,255,255,0.06);display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;font-size:12px;opacity:0.7;box-sizing:border-box}
#shoutBar{position:fixed;top:0;left:0;right:0;height:96px;overflow:hidden;display:none;z-index:2000;pointer-events:none;background:linear-gradient(180deg,rgba(0,0,0,0.85),rgba(0,0,0,0.62))}
#shoutBar span{position:absolute;left:0;top:0;line-height:96px;white-space:nowrap;font-size:72px;font-weight:900;letter-spacing:2px;color:#ffe14d;-webkit-text-stroke:2px #b30000;text-shadow:0 3px 8px #000}
@keyframes shoutMove{from{transform:translateX(var(--sx))}to{transform:translateX(var(--ex))}}
@media(max-width:1100px){
  .wrap,.top,.zmenu,.zfoot .zf-in,.zfoot .zf-bot{padding-left:20px;padding-right:20px}
  .top-search{width:200px}
  .zfoot .zf-in{grid-template-columns:1fr 1fr}
  .zfoot .zf-brand{grid-column:1/-1}
}
@media(max-width:768px){
  .wrap,.top,.zmenu,.zfoot .zf-in,.zfoot .zf-bot{padding-left:16px;padding-right:16px}
  .wrap{padding-top:20px;padding-bottom:calc(90px + env(safe-area-inset-bottom,0px))}
  .top{padding:12px 16px;flex-wrap:wrap}
  .top-right{width:100%;justify-content:flex-end;margin-top:8px;flex-wrap:wrap}
  .top-search{flex:1 1 140px;width:auto;min-width:0}
  .top .nav{order:3;width:100%;justify-content:flex-start}
  .top h1{font-size:20px}
  .menu-toggle{display:inline-flex}
  .zmenu{display:none;flex-direction:column;flex-wrap:nowrap;position:fixed;top:calc(var(--head-h) + var(--shout-h));left:0;right:0;max-height:calc(100dvh - var(--head-h) - var(--shout-h));overflow-y:auto;background:rgba(11, 19, 30, 0.98);backdrop-filter:blur(16px);border-bottom:1px solid var(--border-color);padding:16px;box-shadow:0 20px 40px rgba(0,0,0,0.8);z-index:1000}
  .zmenu.mobile-open{display:flex}
  .zmenu a{width:100%;justify-content:flex-start;padding:0 16px}
  .card{padding:18px;border-radius:14px}
  .zhead{gap:14px}
  .zhead h2{font-size:22px}
  .zav.big{width:72px;height:72px}
  .zgrid{grid-template-columns:repeat(2,1fr);gap:12px}
  .zstat{padding:14px}
  .zstat b{font-size:22px}
  .ztiles{grid-template-columns:1fr}
  .ztabs,.zchips{flex-wrap:nowrap;overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:none;padding-bottom:4px}
  .ztabs button,.zchips button{flex:0 0 auto}
  .zrow{padding:12px}
  .zrow .zm{gap:12px}
  .zfoot .zf-in{grid-template-columns:1fr;gap:20px}
  .auth{margin:24px auto}
  #maliToggleTab{width:30px;height:58px;font-size:15px}
  #maliDrawer{transform:translateY(-50%) translateX(calc(100% - 30px))}
  #shoutBar{height:64px}
  #shoutBar span{line-height:64px;font-size:44px;-webkit-text-stroke:1.5px #b30000}
}
@media(max-width:480px){
  .zgrid{grid-template-columns:1fr}
  .zl-days{font-size:28px}
  .zfoot .zf-bot{flex-direction:column}
  .top-right .chip b{max-width:110px}
  .lb-game .zrow{padding:9px 10px}
}
@supports(padding:max(0px)){
  .zfoot .zf-bot{padding-bottom:max(24px,env(safe-area-inset-bottom))}
}
.extension-downloads{width:100%;margin-top:4px}.extension-downloads-head{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:14px}.extension-downloads-head h3{margin:0 0 4px;color:#fff;font-size:20px}.extension-release{display:inline-flex;align-items:center;padding:7px 10px;border-radius:999px;background:rgba(56,189,248,.16);border:1px solid rgba(56,189,248,.45);color:#7dd3fc;font:700 12px ui-monospace,monospace}.browser-download-card{position:relative;display:flex;align-items:center;flex-wrap:wrap;gap:12px;min-width:0;padding:14px;border-radius:16px;background:linear-gradient(145deg,rgba(7,13,22,.96),rgba(19,31,51,.9));border:1px solid rgba(255,255,255,.1);box-shadow:0 8px 24px rgba(0,0,0,.24);transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease}.browser-download-card:hover{transform:translateY(-3px);border-color:#38bdf8;box-shadow:0 10px 28px rgba(56,189,248,.22)}.browser-brand{flex:0 0 46px;width:46px;height:46px;display:grid;place-items:center;border-radius:13px;background:rgba(255,255,255,.06)}.browser-download-copy{min-width:0;flex:1 1 220px}.browser-download-copy b{display:block;color:#fff;font-size:14px;margin-bottom:4px}.browser-download-copy span{display:block;color:#94a3b8;font-size:11px;line-height:1.35}.browser-download-btn{flex:0 0 auto!important;height:36px!important;padding:0 12px!important;background:#38bdf8!important;color:#07111b!important;white-space:nowrap}.extension-download-note{margin:12px 0 0;color:#94a3b8;font-size:12px;line-height:1.5}.extension-download-row{display:block!important;padding:18px!important}.browser-download-card+.browser-download-card{margin-top:12px}
@media(max-width:768px){.browser-download-card{padding:12px}.extension-downloads-head{align-items:flex-start}.extension-release{font-size:11px}}
.zw-ext-killed{display:none!important;visibility:hidden!important;pointer-events:none!important}
</style>
<script src="/assets/js/zero-portal-enhance.js" defer></script>
<script src="/assets/js/zero-avatar.js" defer></script>
<script src="/assets/js/zero-nav-bg.js" defer></script>
<script src="/assets/js/zero-classifica.js?v=2" defer></script>
<script>
/* Rimuove il popup "Scarica le estensioni Zero World" iniettato dagli script esterni */
(function(){
  var KEY = /Scarica le estensioni Zero World/i;
  function sweep(){
    try {
      var kids = document.body.children;
      for (var i = 0; i < kids.length; i++) {
        var el = kids[i];
        if (el.id === 'app' || el.id === 'authBox' || el.id === 'zfoot' || el.id === 'topHeader' || el.id === 'zmenu' || el.tagName === 'MAIN' || el.tagName === 'SCRIPT') continue;
        if (KEY.test(el.textContent || '')) el.classList.add('zw-ext-killed');
      }
    } catch (e) {}
  }
  function start(){
    sweep();
    if (window.MutationObserver) new MutationObserver(sweep).observe(document.body, { childList: true });
  }
  if (document.body) start(); else document.addEventListener('DOMContentLoaded', start);
})();
</script>
</head>

<body>
<canvas id="zwBg" aria-hidden="true"></canvas>

<header class="top" id="topHeader">
  <h1><a href="/portal/index.php">🌐 Zero World</a></h1>
  <div class="top-right">
    <div class="top-search">
      <input type="search" id="globalPortalSearch" name="zw_q_nofill" readonly onfocus="this.removeAttribute('readonly')"
             placeholder="Cerca giochi… ( / )"
             autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false"
             data-lpignore="true" data-1p-ignore="true" data-form-type="other"
             aria-label="Cerca nel portale">
      <button type="button" class="clear-btn" id="clearSearchBtn" aria-label="Cancella ricerca">✖</button>
    </div>
    <div class="nav" id="nav"></div>
    <button class="menu-toggle" id="menuToggleBtn" type="button" aria-label="Menu" aria-expanded="false">☰</button>
  </div>
</header>

<nav class="zmenu" id="zmenu" style="display:none"></nav>

<main class="wrap">
  <section id="authBox" class="auth card" style="display:none">
    <div class="tabs ztabs" style="margin-top:0">
      <button id="tabLogin" class="on" type="button" style="flex:1">Accedi</button>
      <button id="tabReg" type="button" style="flex:1">Registrati</button>
    </div>
    <div style="margin-top:16px">
      <div class="social-logins">
        <a href="/api/auth.php?provider=google" class="social-btn">🌐 Google</a>
        <a href="/api/auth.php?provider=facebook" class="social-btn">📘 Facebook</a>
        <a href="/api/auth.php?provider=discord" class="social-btn">💬 Discord</a>
        <a href="/api/auth.php?provider=youtube" class="social-btn">▶️ YouTube</a>
      </div>
      <div class="social-divider">oppure con credenziali</div>
    </div>
    <div id="formLogin" style="margin-top:12px">
      <div class="row" style="background:transparent;border:0;padding:0"><input id="lUser" placeholder="Username o email" autocomplete="username"></div>
      <div class="row" style="background:transparent;border:0;padding:0"><input id="lPass" type="password" placeholder="Password o PIN" autocomplete="current-password"></div>
      <div class="row" style="background:transparent;border:0;padding:0"><button class="btn btn-cyan" id="doLogin" type="button" style="width:100%;justify-content:center">Entra</button></div>
    </div>
    <div id="formReg" style="display:none;margin-top:12px">
      <div class="row" style="background:transparent;border:0;padding:0"><input id="rUser" placeholder="Username (3-20: lettere, numeri, _)" autocomplete="username"></div>
      <div class="row" style="background:transparent;border:0;padding:0"><input id="rMail" type="email" placeholder="Email (facoltativa)" autocomplete="email"></div>
      <div class="row" style="background:transparent;border:0;padding:0"><input id="rPass" type="password" placeholder="Password (min. 8) o PIN 4-6 cifre" autocomplete="new-password"></div>
      <div class="row" style="background:transparent;border:0;padding:0"><input id="rPass2" type="password" placeholder="Ripeti password" autocomplete="new-password"></div>
      <div class="row" style="background:transparent;border:0;padding:0"><button class="btn btn-cyan" id="doReg" type="button" style="width:100%;justify-content:center">Crea account</button></div>
    </div>
    <p class="status" id="authMsg" style="margin-top:14px;text-align:center"></p>
  </section>

  <div id="app" style="display:none">
    <section class="zsec" id="sec-home"></section>
    <section class="zsec" id="sec-giochi"></section>
    <section class="zsec" id="sec-dashboard"></section>
    <section class="zsec" id="sec-classifiche"></section>
    <section class="zsec" id="sec-profilo"></section>
    <section class="zsec" id="sec-amici"></section>
    <section class="zsec" id="sec-licenza"></section>
    <div class="card" id="zcCard" style="display:none">
      <h2>🎯 Classifica live · Zero Ops</h2>
      <div id="zero-classifica" data-limit="10" data-api="/api/zeroops_leaderboard.php"></div>
    </div>
  </div>
</main>

<aside id="maliDrawer" aria-label="Assistente virtuale a scomparsa">
  <button type="button" id="maliToggleTab" title="Apri o chiudi assistente" aria-label="Apri o chiudi assistente" aria-expanded="false">
    <span>🧒</span>
    <span class="mali-arr">◂</span>
  </button>
  <div id="maliPanel">
    <div class="mali-panel-top">
      <span class="mali-panel-title">💬 Assistente</span>
      <button type="button" id="maliCloseBtn" title="Chiudi menu" aria-label="Chiudi menu">✕</button>
    </div>
    <div id="maliBubble">
      <span id="maliText">Ciao! Muovi il mouse su qualsiasi sezione o gioco per avere spiegazioni dettagliate in tempo reale.</span>
    </div>
    <div class="mali-actions">
      <button type="button" id="maliAvatarBtn" title="Nuovo suggerimento">💡 Suggerimento</button>
      <button type="button" class="btn" id="maliDismissBtn" style="height:36px;padding:0 12px;font-size:12px">Chiudi</button>
    </div>
  </div>
</aside>

<footer class="zfoot" id="zfoot">
  <div class="zf-in">
    <div class="zf-brand"><b>🌐 Zero World</b><p>Il portale dei tuoi giochi: un solo account per giocare, salire di livello, collezionare skin e sfidare la classifica in modalità fullscreen.</p></div>
    <div><h4>Portale</h4><a href="#home">🏠 Home</a><a href="#giochi">🎮 Giochi</a><a href="#dashboard">📊 Dashboard</a><a href="#classifiche">🏆 Classifiche</a><a href="#profilo">👤 Profilo</a><a href="#amici">👥 Amici</a><a href="#licenza">🔑 Licenza</a></div>
    <div><h4>Gioca</h4><a href="https://api.master-elettroerosioni.it/" target="_blank" rel="noopener">🔫 Riftline Ops</a><a href="/games/zeroagar_classic.php">🟢 ZeroAgar Classic</a><a href="/games/agar/">⚪ Agar</a><a href="/games/growth_orbit.php">🛰️ Neon Arena</a><a href="#giochi">Tutti i giochi</a></div>
    <div><h4>Aiuto</h4><a href="#home" id="zfHelp">💬 Chiedi all'assistente</a><a href="#" id="zfLang">🌐 Cambia lingua</a><a href="#" id="zfTop">⬆ Torna su</a></div>
  </div>
  <div class="zf-bot"><span>© <span id="zfYear"></span> Zero World · Tutti i diritti riservati</span><span>Account unico per portale e giochi</span></div>
</footer>

<script src="/assets/js/portal.js"></script>
<script src="/assets/js/zero-portal-plus.js"></script>
<script src="/assets/js/zero-friends.js"></script>
<script src="/assets/js/zero-support.js?v=2"></script>
<script src="/assets/js/zero-lang.js" defer></script>
<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var E = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (m) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m]; }); };
  var ROLES = ['user', 'vip', 'helper', 'mod', 'admin', 'founder'];
  var LIC_ADMIN = ['admin', 'owner', 'superadmin', 'founder'];
  var AUTH = '/api/auth.php', DASH = '/api/dashboard.php';
  var LIC_PATHS = ['/api/license_api.php', '/license_api.php', '/portal/api/license_api.php'], LIC = LIC_PATHS[0];
  var USERSCRIPT_VERSION = '4.4.0';
  var USERSCRIPT_URL = 'https://www.master-elettroerosioni.it/aggiornamenti/zero.user.js';
  var ZEROPACK_URL = 'https://www.master-elettroerosioni.it/aggiornamenti/ZeroPack.rar';

  if (window.ZWPlus) {
    window.ZWPlus.home = function(box, ZW) {};
  }

  var GAMES = [
    { key: 'riftline_ops', ic: '🔫', name: 'Zero Ops', url: 'https://lobby.master-elettroerosioni.it/', d: 'FPS 3D nel browser: sopravvivi a 8 ondate e abbatti The Warden.', tag: 'FPS', isNew: true },
    { key: 'piazza_monete', ic: '🪙', name: 'Piazza delle Monete', url: '/games/ZeroMoney/piazza_go.php', d: 'Raccogli monete, spara agli avversari e sali di livello. Accesso automatico dal portale.', tag: 'Multiplayer', isNew: true },
    { key: 'growth_orbit', ic: '🛰️', name: 'Zero World · Neon Arena', url: '/games/growth_orbit.php', d: "L'arena principale con chat, social e missioni.", tag: 'Multiplayer' },
    { key: 'zeroagar_classic', ic: '🟢', name: 'ZeroAgar Classic', url: '/games/zeroagar_classic.php', d: "Divora, cresci e domina l'arena globale.", tag: 'Multiplayer' },
    { key: 'agar', ic: '⚪', name: 'Agar', url: '/games/agar/', d: 'Il classico, con account, livelli e classifica.', tag: 'Online' },
    { key: 'neon_snake', ic: '🐍', name: 'Neon Snake', url: '/games/neon_snake.php', d: 'Il serpente in versione neon.', tag: 'Arcade' },
    { key: 'zero_tetrix', ic: '🧱', name: 'Zero Tetrix', url: '/games/zero_tetrix.php', d: 'Incastra i blocchi, fai punti.', tag: 'Arcade' },
    { key: 'zero_breakout', ic: '🏓', name: 'Zero Breakout', url: '/games/zero_breakout.php', d: 'Rompi tutti i mattoni.', tag: 'Arcade' },
    { key: 'pixel_invaders', ic: '👾', name: 'Pixel Invaders', url: '/games/pixel_invaders.php', d: 'Difendi la Terra dagli invasori.', tag: 'Arcade' },
    { key: 'cyber_pong', ic: '🎾', name: 'Cyber Pong', url: '/games/cyber_pong.php', d: 'Il pong del futuro.', tag: 'Arcade' },
    { key: 'beat_orbit', ic: '🎵', name: 'Beat Orbit', url: '/games/beat_orbit.php', d: 'Segui il ritmo in orbita.', tag: 'Arcade' },
    { key: 'blob_sumo', ic: '🫧', name: 'Blob Sumo', url: '/games/blob_sumo.php', d: 'Spingi fuori gli avversari.', tag: 'Arcade' },
    { key: 'laser_maze', ic: '🔦', name: 'Laser Maze', url: '/games/laser_maze.php', d: 'Guida il laser nel labirinto.', tag: 'Puzzle' },
    { key: 'orbit_miner', ic: '⛏️', name: 'Orbit Miner', url: '/games/orbit_miner.php', d: 'Estrai risorse tra gli asteroidi.', tag: 'Idle' },
    { key: 'stack_tower', ic: '🗼', name: 'Stack Tower', url: '/games/stack_tower.php', d: 'Costruisci la torre più alta.', tag: 'Arcade' }
  ];
  var GMAP = {}; GAMES.forEach(function (g) { GMAP[g.key] = g; });
  function gInfo(k) { return GMAP[k] || { key: k, ic: '🎮', name: String(k).replace(/[_-]+/g, ' ').replace(/\b\w/g, function (c) { return c.toUpperCase(); }), url: '/games/coming-soon.html?g=' + encodeURIComponent(String(k).replace(/[_-]+/g, ' ')), tag: '' }; }

  var SKIN_N = { neon: 'Neon', gold: 'Oro', rainbow: 'Arcobaleno', lava: 'Lava', ice: 'Ghiaccio', toxic: 'Tossico', sunset: 'Tramonto', galaxy: 'Galassia', aurora: 'Aurora', ocean: 'Oceano', candy: 'Caramella', shadow: 'Ombra', fire: 'Fuoco', matrix: 'Matrix' };
  var UPG_N = { start: 'Massa iniziale', speed: 'Velocità', magnet: 'Magnete passivo', dur: 'Durata bonus', shield: 'Scudo iniziale', merge: 'Fusione rapida', xp: 'XP extra', coin: 'Coin extra', radar: 'Radar', revive: 'Seconda vita', cdr: 'Ricarica rapida', feast: 'Banchetto', vampire: 'Vampiro', regen: 'Rigenerazione' };
  var BOT_N = { collector: 'Bot Raccoglitore', hunter: 'Bot Cacciatore' };
  function skinName(id) { var m = /^lv(\d{1,4})$/.exec(id); return m ? 'Livello ' + m[1] : (SKIN_N[id] || id); }

  var S = { user: null, dash: null, dashAt: 0, cat: 'Tutti', search: '', tab: 'overview', lb: 'all', hist: 'acq' };
  var SECS = ['home', 'giochi', 'dashboard', 'classifiche', 'profilo', 'amici', 'licenza'];
  var licTimer = null;
  var lbTimer = null, lbSig = '', lbTok = 0, LB_EVERY = 50 * 60 * 1000;

  function msg(t, ok) { var m = $('authMsg'); if (m) { m.textContent = t || ''; m.style.color = ok ? '#4ade80' : '#f43f5e'; } }
  function jget(url) { return fetch(url, { credentials: 'include', cache: 'no-store', headers: { Accept: 'application/json' } }).then(function (r) { return r.json().catch(function () { return null; }); }); }
  function licFetch(action, data) {
    var tries = LIC_PATHS.slice().sort(function (a, b) { return (b === LIC) - (a === LIC); });
    var errs = [];
    function next(i) {
      if (i >= tries.length) {
        var real = errs.filter(function (e) { return e.status !== 404; })[0] || errs[0];
        return Promise.resolve({ ok: false, error: real ? real.msg : 'Nessuna risposta dal server.' });
      }
      var opt = { credentials: 'include', cache: 'no-store', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } };
      if (data) { opt.method = 'POST'; opt.headers['Content-Type'] = 'application/json'; opt.body = JSON.stringify(data); }
      return fetch(tries[i] + '?action=' + action, opt).then(function (r) {
        return r.text().then(function (t) {
          var j = null; try { j = JSON.parse(t); } catch (e) {}
          if (j && typeof j === 'object') {
            LIC = tries[i];
            if (j.ok === undefined && j.success !== undefined) j.ok = !!j.success;
            return j;
          }
          errs.push({ status: r.status, msg: r.status === 404
            ? 'file non trovato (' + tries[i] + ')'
            : 'risposta non valida, HTTP ' + r.status + ' da ' + tries[i] });
          return next(i + 1);
        });
      }).catch(function () { errs.push({ status: 0, msg: 'connessione fallita verso ' + tries[i] }); return next(i + 1); });
    }
    return next(0);
  }
  function fillDashLic() {
    licFetch('status').then(function (d) {
      var el = $('dashLic'); if (!el || !d || !d.ok) return;
      el.innerHTML = dashLicense({ license: d.license }) + installRow();
    });
  }
  function fmtTime(s) { s = s | 0; var h = Math.floor(s / 3600), m = Math.floor(s % 3600 / 60); return h ? h + 'h ' + m + 'm' : m + 'm ' + (s % 60) + 's'; }
  function fmtDate(v) { if (!v) return '—'; var d = typeof v === 'number' ? new Date(v * 1000) : new Date(String(v).replace(' ', 'T')); return isNaN(d) ? '—' : d.toLocaleString('it-IT', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' }); }
  function toTs(v) { if (typeof v === 'number') return v; var t = Date.parse(String(v || '').replace(' ', 'T')); return isNaN(t) ? 0 : t / 1000; }
  function num(n) { return (n | 0).toLocaleString('it-IT'); }
  function avatar(big) { return '<span class="zav' + (big ? ' big' : '') + '" data-zero-avatar></span>'; }
  function paintAvatars() { if (window.ZeroAvatar) { window.ZeroAvatar.applyAll(); } }

  function syncHeadH() {
    var h = $('topHeader');
    if (h) document.documentElement.style.setProperty('--head-h', h.offsetHeight + 'px');
  }
  window.addEventListener('resize', function () {
    syncHeadH();
    if (window.innerWidth > 768) closeMenu();
    nudgeChatRight();
  });
  window.addEventListener('load', function () {
    syncHeadH();
    cleanupExternalWidgets();
    nudgeChatRight();
  });
  if (window.ResizeObserver && $('topHeader')) new ResizeObserver(syncHeadH).observe($('topHeader'));

  function closeMenu() {
    var m = $('zmenu'), t = $('menuToggleBtn');
    if (m) m.classList.remove('mobile-open');
    if (t) t.setAttribute('aria-expanded', 'false');
  }

  function setMaliOpen(open) {
    var drawer = $('maliDrawer'), tab = $('maliToggleTab');
    if (!drawer) return;
    drawer.style.display = '';
    drawer.classList.toggle('is-open', !!open);
    if (tab) tab.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  function cleanupExternalWidgets() {
    try {
      document.querySelectorAll('body > div, body > aside, body > section').forEach(function (el) {
        if (el.id === 'maliDrawer' || el.id === 'app' || el.id === 'authBox' || el.id === 'zfoot' || el.id === 'topHeader' || el.id === 'zmenu') return;
        var txt = (el.textContent || '');
        if (/Sono Mali|Si, spiegami|No, grazie|Mali l'Assistente/i.test(txt) && !el.closest('#maliDrawer')) {
          el.style.setProperty('display', 'none', 'important');
        }
      });
    } catch (e) {}
  }

  function nudgeChatRight() {
    try {
      document.querySelectorAll('body > div, body > aside').forEach(function (el) {
        if (el.id === 'maliDrawer' || el.id === 'app' || el.id === 'authBox' || el.id === 'zfoot' || el.id === 'topHeader' || el.id === 'zmenu') return;
        var cs = getComputedStyle(el);
        if (cs.position === 'fixed' && parseInt(cs.bottom, 10) < 120) {
          var txt = (el.textContent || '').trim();
          if (/Chat/i.test(txt) && txt.length < 180) {
            el.style.setProperty('right', '8px', 'important');
            el.style.setProperty('left', 'auto', 'important');
          }
        }
      });
    } catch (e) {}
  }

  function initMaliGuide() {
    var maliText = $('maliText'), drawer = $('maliDrawer'), tab = $('maliToggleTab'), closeBtn = $('maliCloseBtn'), dismissBtn = $('maliDismissBtn');
    cleanupExternalWidgets();
    nudgeChatRight();
    if (!initMaliGuide.obs && window.MutationObserver && document.body) {
      initMaliGuide.obs = new MutationObserver(function () {
        cleanupExternalWidgets();
        nudgeChatRight();
      });
      initMaliGuide.obs.observe(document.body, { childList: true, subtree: true });
    }
    if (!maliText || initMaliGuide.done) return;
    initMaliGuide.done = true;
    function setMali(text) { maliText.innerHTML = text; }

    if (tab) {
      tab.onclick = function (e) {
        e.stopPropagation();
        setMaliOpen(!drawer.classList.contains('is-open'));
      };
    }
    if (closeBtn) {
      closeBtn.onclick = function (e) {
        e.stopPropagation();
        setMaliOpen(false);
      };
    }
    if (dismissBtn) {
      dismissBtn.onclick = function (e) {
        e.stopPropagation();
        setMaliOpen(false);
      };
    }

    document.addEventListener('click', function (e) {
      var m = $('zmenu');
      if (m && m.classList.contains('mobile-open') && !m.contains(e.target)) closeMenu();
      if (drawer && drawer.classList.contains('is-open') && !drawer.contains(e.target)) {
        setMaliOpen(false);
      }
    });

    document.addEventListener('mouseover', function (e) {
      try {
        var target = e.target.closest('a, button, input, .zstat, .feat-card, .ztiles a, .zrow');
        if (!target || target.closest('#maliDrawer')) return;
        var href = target.getAttribute('href') || '';
        if (target.id === 'globalPortalSearch') {
          setMali("Usa questa barra per cercare rapidamente qualsiasi gioco o servizio nel portale (premi '/' sulla tastiera per attivarla).");
        } else if (target.id === 'bonusBtn') {
          setMali("Il <b>Bonus Giornaliero</b> non è ancora collegato al server.");
        } else if (href === '#licenza' || target.closest('#sec-licenza')) {
          setMali("La <b>Licenza</b>: attiva la prova gratuita o il piano, poi da qui puoi rinnovarlo o scrivere al <b>Supporto</b>.");
        } else if (target.tagName === 'A' && target.href) {
          setMali("Clicca per aprire: <b>" + E(target.innerText || 'questo link') + "</b>");
        }
      } catch (err) {}
    });

    var maliBtn = $('maliAvatarBtn');
    if (maliBtn) {
      maliBtn.onclick = function () {
        var tips = [
          "Sapevi che puoi premere il tasto <b>/</b> sulla tastiera per cercare subito un gioco?",
          "Hai un problema? Nella sezione Licenza trovi il pulsante <b>Supporto</b>.",
          "Puoi usare i tasti numerici <b>da 1 a 7</b> per cambiare sezione nel menu principale."
        ];
        setMali("💡 <b>Suggerimento:</b> " + tips[Math.floor(Math.random() * tips.length)]);
      };
    }
  }

  function show(user) {
    var nav = $('nav'); nav.innerHTML = '';
    S.user = user;
    var mt = $('menuToggleBtn'); if (mt) mt.style.display = user ? '' : 'none';
    if (!user) {
      if (window.ZeroSocial) window.ZeroSocial.stop();
      lbStop();
      $('authBox').style.display = ''; $('app').style.display = 'none'; $('zmenu').style.display = 'none';
      closeMenu(); setMaliOpen(false); syncHeadH();
      if (/login_required/.test(location.search)) msg("Effettua l'accesso per continuare.");
      return;
    }
    $('authBox').style.display = 'none'; $('app').style.display = ''; $('zmenu').style.display = '';
    if (window.ZeroSocial) {
      window.ZeroSocial.start(user);
      if (!S.zsHook) {
        S.zsHook = 1;
        window.ZeroSocial.on('update', function () {
          var z = window.ZeroSocial.state, n = 0;
          if (!z) return;
          n = z.requests | 0;
          for (var k in z.unread) n += z.unread[k];
          if (n !== S.amBadge && S.user) drawMenu();
        });
      }
    }
    nav.innerHTML = '<span class="chip">' + avatar(false) + '<b>' + E(user.username) + '</b></span>';
    if (ROLES.indexOf(user.role) >= ROLES.indexOf('mod')) nav.innerHTML += '<a class="btn btn-violet" href="/admin.php">Admin</a>';
    if (LIC_ADMIN.indexOf(user.role) >= 0) nav.innerHTML += '<a class="btn btn-violet" href="/license_admin.html">Licenze</a>';
    nav.innerHTML += '<button class="btn btn-red" type="button" id="btnOut">Esci</button>';
    $('btnOut').onclick = function () { var off = window.ZeroSocial ? window.ZeroSocial.offline() : Promise.resolve(); off.then(function () { logout(); }); };
    drawMenu(); route(); paintAvatars(); syncHeadH();
    if (window.ZeroAvatar) window.ZeroAvatar.load();
    initMaliGuide();
  }

  async function refresh() {
    var d = await api(AUTH + '?action=me');
    show(d && d.success ? d.user : null);
  }

  function drawMenu() {
    var items = [['home', '🏠 Home'], ['giochi', '🎮 Giochi'], ['dashboard', '📊 Dashboard'], ['classifiche', '🏆 Classifiche'], ['profilo', '👤 Profilo'], ['amici', '👥 Amici'], ['licenza', '🔑 Licenza']];
    var cur = curSec(), zs = window.ZeroSocial && window.ZeroSocial.state, bn = 0;
    if (zs) { bn = zs.requests | 0; for (var k in zs.unread) bn += zs.unread[k]; }
    S.amBadge = bn;
    $('zmenu').innerHTML = items.map(function (i) {
      return '<a href="#' + i[0] + '" class="' + (i[0] === cur ? 'on' : '') + '">' + i[1] + (i[0] === 'amici' && bn ? ' <span class="zs-badge">' + bn + '</span>' : '') + '</a>';
    }).join('');
    $('zmenu').querySelectorAll('a').forEach(function (a) { a.onclick = function () { closeMenu(); }; });
  }

  $('menuToggleBtn').onclick = function (e) {
    e.stopPropagation();
    if (!S.user) return;
    var open = $('zmenu').classList.toggle('mobile-open');
    this.setAttribute('aria-expanded', open ? 'true' : 'false');
    syncHeadH();
  };

  window.addEventListener('keydown', function (e) {
    var tag = (document.activeElement && document.activeElement.tagName) || '';
    var typing = tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT';
    if (e.key === 'Escape') { closeMenu(); setMaliOpen(false); return; }
    if (e.altKey && (e.key === 'm' || e.key === 'M')) {
      e.preventDefault();
      var dr = $('maliDrawer');
      if (dr) setMaliOpen(!dr.classList.contains('is-open'));
      return;
    }
    if (typing || e.ctrlKey || e.metaKey || e.altKey) return;
    if (e.key === '/') {
      e.preventDefault();
      var s = $('globalPortalSearch');
      if (s) { s.focus(); s.select(); }
    } else if (S.user && /^[1-7]$/.test(e.key)) {
      location.hash = '#' + SECS[+e.key - 1];
    }
  });

  var globalSearchInput = $('globalPortalSearch'), clearBtn = $('clearSearchBtn');
  if (globalSearchInput) {
    globalSearchInput.oninput = function () {
      if (!S.userSearch) { resetSearch(); return; }
      S.search = this.value.trim();
      if (clearBtn) clearBtn.style.display = S.search ? 'block' : 'none';
      if (curSec() !== 'giochi') location.hash = '#giochi';
      else renderGiochi();
    };
  }
  if (clearBtn) {
    clearBtn.onclick = function () {
      if (globalSearchInput) {
        globalSearchInput.value = '';
        S.search = '';
        clearBtn.style.display = 'none';
        if (curSec() === 'giochi') renderGiochi();
      }
    };
  }

  ['keydown', 'paste', 'compositionstart'].forEach(function (ev) {
    if (globalSearchInput) globalSearchInput.addEventListener(ev, function () { S.userSearch = true; });
  });
  function zwUnfill() {
    if (globalSearchInput && !S.userSearch && globalSearchInput.value) {
      resetSearch();
      if (S.user && curSec() === 'giochi') renderGiochi();
    }
  }
  window.addEventListener('load', function () { zwUnfill(); setTimeout(zwUnfill, 300); setTimeout(zwUnfill, 1200); setTimeout(zwUnfill, 3000); });
  window.addEventListener('pageshow', zwUnfill);
  function resetSearch() {
    if (globalSearchInput) globalSearchInput.value = '';
    S.search = '';
    if (clearBtn) clearBtn.style.display = 'none';
  }

  function curSec() { var h = (location.hash || '#home').slice(1); return SECS.indexOf(h) >= 0 ? h : 'home'; }
  var lastSec = null;
  function route() {
    if (!S.user) return;
    var s = curSec();
    closeMenu();
    if (s !== 'licenza' && licTimer) { clearInterval(licTimer); licTimer = null; }
    if (s !== 'classifiche') lbStop();
    SECS.forEach(function (k) { var el = $('sec-' + k); if (el) el.classList.toggle('on', k === s); });
    var zc = $('zcCard'); if (zc) zc.style.display = (s === 'classifiche') ? '' : 'none';
    drawMenu();
    var fn = { home: renderHome, giochi: renderGiochi, dashboard: renderDashboard, classifiche: renderClassifiche, profilo: renderProfilo, amici: renderAmici, licenza: renderLicenza }[s];
    if (fn) fn();
    paintAvatars();
    if (lastSec !== null && lastSec !== s) window.scrollTo({ top: 0 });
    lastSec = s;
  }
  window.addEventListener('hashchange', route);

  function loadDash(force) {
    if (!force && S.dash && Date.now() - S.dashAt < 30000) return Promise.resolve(S.dash);
    return jget(DASH + '?action=summary').then(function (d) { if (d && d.ok) { S.dash = d; S.dashAt = Date.now(); } return S.dash; });
  }
  function totals(d) {
    var t = { plays: 0, time: 0, kills: 0, best: 0, games: (d.games || []).length };
    (d.games || []).forEach(function (g) { t.plays += g.plays; t.time += g.time; t.kills += g.kills; t.best = Math.max(t.best, g.best); });
    return t;
  }
  var ZW = {
    S: S, GAMES: GAMES, gInfo: gInfo, E: E, num: num, fmtTime: fmtTime, fmtDate: fmtDate,
    loadDash: loadDash, jget: jget,
    stat: function (v, l) { return stat(v, l); },
    curSec: curSec, rerender: function () { route(); }, refresh: function () { return refresh(); }
  };
  window.ZW = ZW;
  function stat(v, l) { return '<div class="zstat"><b>' + v + '</b><span>' + l + '</span></div>'; }

  function lel(tag, cls, text) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (text != null) e.textContent = text;
    return e;
  }
  function lpad(n) { return n < 10 ? '0' + n : '' + n; }
  function lclock(expTs) {
    var s = Math.max(0, expTs - Math.floor(Date.now() / 1000));
    var d = Math.floor(s / 86400), h = Math.floor(s % 86400 / 3600), m = Math.floor(s % 3600 / 60), x = s % 60;
    return d + 'g ' + lpad(h) + 'h ' + lpad(m) + 'm ' + lpad(x) + 's';
  }
  function licBadge(lic) {
    var b = lel('span', 'zl-badge', '');
    if (!lic) { b.textContent = 'Nessuna licenza'; return b; }
    var trial = lic.type === 'trial';
    if (lic.state === 'active') { b.textContent = (trial ? 'Trial' : 'Licenza') + ' attiva'; b.className += lic.days_left <= 2 ? ' warn' : ' ok'; }
    else if (lic.state === 'expired') { b.textContent = trial ? 'Trial scaduto' : 'Scaduta'; b.className += ' bad'; }
    else { b.textContent = 'Revocata'; b.className += ' bad'; }
    return b;
  }

  function isLicenseActive(lic) {
    if (!lic || typeof lic !== 'object') return false;
    var nowSec = Math.floor(Date.now() / 1000);
    var notExpired = !lic.expires_ts || Number(lic.expires_ts) > nowSec;
    return lic.state === 'active' && notExpired;
  }

  function licActions(lic, goShop) {
    var box = lel('div', 'zl-dash-box');
    var info = lel('div');
    info.appendChild(lel('h3', '', '🔑 Gestione licenza'));
    info.appendChild(lel('div', 'zmuted', 'Rinnova o acquista un piano, oppure scrivi al supporto.'));
    box.appendChild(info);
    var actions = lel('div', 'zl-bot-actions');
    function add(label, cls, fn) {
      var b = lel('button', 'btn ' + cls, label);
      b.type = 'button';
      if (fn) b.onclick = fn;
      actions.appendChild(b);
      return b;
    }
    if (!lic || lic.state !== 'revoked') {
      var renew = add('🔄 Rinnova licenza', 'btn-cyan', goShop);
      if (!lic) { renew.disabled = true; renew.title = 'Non hai ancora una licenza da rinnovare'; }
      add('🛒 Acquista licenza', 'btn-cyan', goShop);
    }
    add('💬 Supporto', 'btn-violet').setAttribute('data-support', '');
    box.appendChild(actions);
    return box;
  }

  function renderLicenza() {
    var box = $('sec-licenza'); if (!box) return;
    if (licTimer) { clearInterval(licTimer); licTimer = null; }
    box.innerHTML = '<div class="card"><h2>🔑 Licenza Zero Script</h2><p class="zmuted">Caricamento…</p></div>';
    licFetch('status').then(function (d) {
      if (curSec() !== 'licenza') return;
      if (!d || !d.ok) {
        box.innerHTML = '<div class="card"><h2>🔑 Licenza Zero Script</h2><p class="status" style="color:#f43f5e">Licenza non disponibile: ' + E((d && d.error) || 'controlla che api/license_api.php sia sul server') + '</p></div>';
        return;
      }
      drawLicenza(box, d);
    });
  }

  function drawLicenza(box, d) {
    var lic = d.license, wasTrial = lic && lic.type === 'trial';
    box.textContent = '';
    var card = lel('div', 'card'), head = lel('h2', '', '🔑 Licenza Zero Script');
    head.appendChild(licBadge(lic));
    card.appendChild(head);
    var shopBox = null;
    function err(m) { card.appendChild(lel('div', 'zl-err', m)); }
    function goShop() { if (shopBox) shopBox.scrollIntoView({ behavior: 'smooth', block: 'center' }); }

    function drawShop(title) {
      shopBox = lel('div');
      if (d.shop_enabled === false || !d.plans.length) {
        shopBox.appendChild(lel('h3', '', title));
        shopBox.appendChild(lel('div', 'zmuted', 'Gli acquisti non sono disponibili al momento. Riprova più tardi.'));
        card.appendChild(shopBox);
        return;
      }
      shopBox.appendChild(lel('h3', '', title));
      shopBox.appendChild(lel('div', 'zmuted', 'Il tuo saldo: 💎 ' + num(d.balance) + ' ' + d.currency));
      var grid = lel('div', 'zl-plans');
      d.plans.forEach(function (p) {
        var c = lel('div', 'zl-plan');
        c.appendChild(lel('b', '', p.label));
        c.appendChild(lel('span', '', '💎 ' + num(p.price) + ' ' + d.currency));
        var b = lel('button', 'btn btn-cyan', 'Acquista');
        b.type = 'button';
        b.style.width = '100%';
        b.disabled = d.balance < p.price;
        if (b.disabled) b.title = 'Saldo insufficiente';
        b.onclick = function () {
          if (!confirm('Acquistare ' + p.label + ' per ' + p.price + ' ' + d.currency + '?')) return;
          b.disabled = true;
          licFetch('buy', { plan: p.id }).then(function (r) {
            if (!r || !r.ok) throw new Error((r && r.error) || 'Errore');
            S.dashAt = 0;
            refresh();
          }).catch(function (e) { b.disabled = false; err(e.message); });
        };
        c.appendChild(b);
        grid.appendChild(c);
      });
      shopBox.appendChild(grid);
      card.appendChild(shopBox);
    }

    if (!lic) {
      card.appendChild(lel('p', 'zmuted', 'Attiva la prova gratuita di ' + d.trial_days + ' giorni (si può usare una sola volta per account), poi incolla la chiave nello script.'));
      var tb = lel('button', 'btn btn-cyan', 'Attiva trial gratuito di ' + d.trial_days + ' giorni');
      tb.type = 'button';
      if (d.trial_enabled === false) { tb.style.display = 'none'; card.appendChild(lel('div', 'zmuted', 'La prova gratuita non è disponibile al momento.')); }
      tb.onclick = function () {
        tb.disabled = true;
        licFetch('generate_trial', {}).then(function (r) {
          if (!r || !r.ok) throw new Error((r && r.error) || 'Errore');
          renderLicenza();
        }).catch(function (e) { tb.disabled = false; err(e.message); });
      };
      card.appendChild(tb);
      drawShop('Oppure acquista direttamente');
    } else {
      if (lic.state === 'active') {
        card.appendChild(lel('div', 'zl-days', lic.days_left + (lic.days_left === 1 ? ' giorno rimasto' : ' giorni rimasti')));
        var clock = lel('div', 'zl-clock', lclock(lic.expires_ts));
        card.appendChild(clock);
        licTimer = setInterval(function () {
          if (curSec() !== 'licenza') { clearInterval(licTimer); licTimer = null; return; }
          if (lic.expires_ts <= Date.now() / 1000) { renderLicenza(); return; }
          clock.textContent = lclock(lic.expires_ts);
        }, 1000);
        var total = Math.max(1, (lic.expires_ts - lic.created_ts) / 86400);
        var bar = lel('div', 'zl-bar'), fill = lel('i');
        fill.style.width = Math.min(100, Math.max(2, lic.days_left / total * 100)) + '%';
        bar.appendChild(fill);
        card.appendChild(bar);
        card.appendChild(lel('div', 'zmuted', 'Iniziata il ' + fmtDate(lic.created_ts) + ' · scade il ' + fmtDate(lic.expires_ts)));
        if (lic.last_check_ts) card.appendChild(lel('div', 'zmuted', 'Ultimo utilizzo dello script: ' + fmtDate(lic.last_check_ts)));
        if (lic.days_left <= 2) {
          var w = lel('div', 'zl-alert warn');
          w.style.marginTop = '14px';
          w.appendChild(lel('b', '', 'La licenza sta per scadere'));
          w.appendChild(lel('div', 'zmuted', 'Prolungala ora: i giorni acquistati si sommano a quelli rimasti.'));
          card.appendChild(w);
        }
      } else if (lic.state === 'expired') {
        var al = lel('div', 'zl-alert');
        al.appendChild(lel('b', '', wasTrial ? 'La prova gratuita è terminata' : 'La licenza è scaduta'));
        al.appendChild(lel('div', 'zmuted', 'Scaduta il ' + fmtDate(lic.expires_ts) + '. Rinnova per riattivarla: la chiave resta la stessa.'));
        var buy = lel('button', 'btn btn-red', wasTrial ? 'Acquista adesso' : 'Rinnova adesso');
        buy.type = 'button';
        buy.style.cssText = 'width:100%;margin-top:12px;height:48px;font-size:16px';
        buy.onclick = goShop;
        al.appendChild(buy);
        card.appendChild(al);
      } else {
        card.appendChild(lel('div', 'zl-days', 'Licenza revocata'));
        card.appendChild(lel('div', 'zmuted', 'Contatta l’amministratore.'));
      }

      var row = lel('div', 'zl-key'), code = lel('code', '', lic.key), copy = lel('button', 'btn', 'Copia');
      copy.type = 'button';
      copy.onclick = function () {
        function done() { copy.textContent = 'Copiata'; setTimeout(function () { copy.textContent = 'Copia'; }, 1500); }
        if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(lic.key).then(done, function () {});
        else {
          var r = document.createRange(); r.selectNodeContents(code);
          var s = getSelection(); s.removeAllRanges(); s.addRange(r);
          try { document.execCommand('copy'); done(); } catch (e) {}
        }
      };
      row.appendChild(code); row.appendChild(copy);
      card.appendChild(row);

      if (lic.state !== 'revoked') {
        drawShop(lic.state === 'expired' ? (wasTrial ? 'Scegli un piano' : 'Rinnova ora') : 'Prolunga la licenza');
        if (lic.state === 'expired') setTimeout(goShop, 350);
      }
    }

    card.appendChild(licActions(lic, goShop));

    var how = lel('div');
    how.style.marginTop = '22px';
    how.appendChild(lel('h3', '', 'Come si usa'));
    var ol = lel('ol', 'zl-steps');
    ['Installa un gestore di userscript (es. Tampermonkey) sul tuo browser.', 'Clicca "Installa" qui sotto e conferma l\'installazione dello script.', 'Incolla nello script la tua chiave di licenza.'].forEach(function (t) { ol.appendChild(lel('li', '', t)); });
    how.appendChild(ol);
    var downloads = document.createElement('div');
    downloads.innerHTML = extensionDownloads();
    how.appendChild(downloads.firstElementChild);
    card.appendChild(how);

    box.appendChild(card);
  }

  function homeLicense() {
    var slot = $('homeLic'); if (!slot) return;
    licFetch('status').then(function (d) {
      slot = $('homeLic'); if (!slot || !d || !d.ok) return;
      var lic = d.license, html = '', trial = lic && lic.type === 'trial';
      if (!lic) {
        html = '<div class="zl-alert warn"><b>🔑 Licenza Zero Script</b><div class="zmuted">Prova gratis lo script per ' + d.trial_days + ' giorni.</div><a class="btn btn-cyan" href="#licenza" style="margin-top:12px">Attiva il trial</a></div>';
      } else if (lic.state === 'expired') {
        html = '<div class="zl-alert"><b>🔑 ' + (trial ? 'La prova gratuita è terminata' : 'La licenza è scaduta') + '</b><div class="zmuted">Rinnova per riattivarla: la chiave resta la stessa.</div><a class="btn btn-red" href="#licenza" style="margin-top:12px">' + (trial ? 'Acquista adesso' : 'Rinnova adesso') + '</a></div>';
      } else if (lic.state === 'active' && lic.days_left <= 2) {
        html = '<div class="zl-alert warn"><b>🔑 Licenza in scadenza</b><div class="zmuted">Ti restano ' + lic.days_left + (lic.days_left === 1 ? ' giorno' : ' giorni') + '.</div><a class="btn btn-cyan" href="#licenza" style="margin-top:12px">Prolunga</a></div>';
      }
      slot.innerHTML = html;
    });
  }

  function renderHome() {
    var u = S.user, box = $('sec-home'); if (!box) return;
    box.innerHTML =
      '<div id="homeLic"></div>' +
      '<div class="card" style="margin-bottom:24px"><div class="zhead">' + avatar(true) +
      '<div><h2>Ciao, ' + E(u.username) + '!</h2><div class="zmuted">Ruolo ' + E(u.role || 'user') + ' · Clan ' + E(u.clan || 'ZERO') + '</div></div></div>' +
      '<div class="zgrid" style="margin-top:20px">' +
      stat(u.level | 0, 'Livello') + stat(num(u.xp), 'XP') + stat('🪙 ' + num(u.coins), 'Coin') + stat('💎 ' + num(u.gems), 'Gemme') + '</div></div>' +
      '<div class="card"><h2>Esplora Sezioni</h2><div class="ztiles">' +
      '<a href="#giochi"><b>🎮 Giochi</b><span class="zmuted">Tutti i giochi, ultimi giocati, sfide e gioco del giorno.</span></a>' +
      '<a href="#dashboard"><b>📊 Dashboard</b><span class="zmuted">Progressi, acquisti e collezione.</span></a>' +
      '<a href="#classifiche"><b>🏆 Classifiche</b><span class="zmuted">Chi è in cima in ogni gioco, aggiornate ogni 50 minuti.</span></a>' +
      '<a href="#licenza"><b>🔑 Licenza</b><span class="zmuted">Trial di 7 giorni, scadenza, rinnovo e supporto.</span></a>' +
      '<a href="#profilo"><b>👤 Profilo</b><span class="zmuted">Il tuo avatar, dati e scorciatoie.</span></a>' +
      '<a href="#amici"><b>👥 Amici</b><span class="zmuted">Richieste, chat e giocatori online.</span></a></div></div>';
    box.insertAdjacentHTML('beforeend', '<div class="card" style="margin-top:24px"><h2>⬇ Scarica lo Script</h2><p class="zmuted">Un click e parte l\'installazione dello userscript.</p>' + extensionDownloads() + '</div>');
    homeLicense();
  }

  function gameOfDay() {
    var pool = GAMES.filter(function (g) { return g.url.indexOf('http') !== 0; });
    return pool[Math.floor(Date.now() / 86400000) % pool.length];
  }
  function lastPlayed() {
    var arr = (S.dash && S.dash.games || []).slice().sort(function (a, b) { return toTs(b.updated) - toTs(a.updated); });
    return arr.filter(function (g) { return GMAP[g.game]; });
  }

  function renderGiochi() {
    var box = $('sec-giochi'); if (!box) return;
    var cats = ['Tutti', '🕹️ Ultimi giocati'];
    GAMES.forEach(function (g) { if (cats.indexOf(g.tag) < 0) cats.push(g.tag); });
    if (cats.indexOf(S.cat) < 0) S.cat = 'Tutti';
    var played = lastPlayed(), playedKeys = {};
    played.forEach(function (g) { playedKeys[g.game] = 1; });
    var q = S.search.toLowerCase();
    var list = GAMES.filter(function (g) {
      var matchCat = S.cat === 'Tutti' || (S.cat === '🕹️ Ultimi giocati' ? !!playedKeys[g.key] : g.tag === S.cat);
      var matchSearch = !q || g.name.toLowerCase().indexOf(q) >= 0 || g.d.toLowerCase().indexOf(q) >= 0;
      return matchCat && matchSearch;
    });
    var best = {}; if (S.dash) (S.dash.games || []).forEach(function (g) { best[g.game] = g.best; });
    if (S.pmMe) best['piazza_monete'] = S.pmMe.total;
    if (!S.pmTried) { S.pmTried = 1; pmFetch(function () { if (curSec() === 'giochi') renderGiochi(); }); }
    var god = gameOfDay();
    var lastHtml = '';
    if (played.length) {
      lastHtml = '<div class="card" id="homeLast" style="margin-bottom:24px"><h2>🕹️ Ultimi Giocati</h2>' + played.slice(0, 3).map(function (g) {
        var i = gInfo(g.game);
        return '<div class="zrow"><div class="zl"><span class="ic">' + i.ic + '</span><div><b>' + E(i.name) + '</b><div class="zmuted">Record: ' + num(g.best) + '</div></div></div><a class="btn btn-cyan" href="' + E(i.url) + '">Gioca ora</a></div>';
      }).join('') + '</div>';
    }
    box.innerHTML =
      '<div class="feat-banner">' +
        '<div class="feat-card"><div><h3>🎁 Bonus Giornaliero</h3><p class="zmuted">Riscuoti monete ed XP una volta al giorno.</p></div><button class="btn btn-cyan" type="button" id="bonusBtn" style="margin-top:12px">Riscuoti ora</button></div>' +
        '<div class="feat-card"><div><h3>🎯 Gioco del Giorno</h3><p class="zmuted"><b>' + E(god.name) + '</b>: ' + E(god.d) + '</p></div><div style="display:flex;gap:10px;margin-top:12px;flex-wrap:wrap"><a class="btn btn-cyan" href="' + E(god.url) + '">Gioca</a><button class="btn" type="button" id="randGame">🎲 Sorprendimi</button></div></div>' +
      '</div>' + lastHtml +
      '<div class="card"><h2>🎮 Tutti i Giochi e Servizi</h2>' +
      '<div class="zchips">' + cats.map(function (c) { return '<button type="button" data-cat="' + E(c) + '" class="' + (c === S.cat ? 'on' : '') + '">' + E(c) + '</button>'; }).join('') + '</div>' +
      '<div class="ztiles" style="margin-top:20px">' + (list.length ? list.map(function (g) {
        return '<a href="' + E(g.url) + '"' + (g.url.indexOf('http') === 0 ? ' target="_blank" rel="noopener"' : '') + '><div style="font-size:32px;margin-bottom:10px">' + g.ic + '</div><b>' + E(g.name) + '</b><p class="zmuted" style="margin:8px 0 12px">' + E(g.d) + '</p><span class="znew" style="background:rgba(56,189,248,.2);color:#38bdf8">' + E(g.tag) + '</span>' +
          (g.isNew ? '<span class="znew">NEW</span>' : '') +
          (best[g.key] ? '<div class="zbest">Il tuo record: ' + num(best[g.key]) + '</div>' : '') + '</a>';
      }).join('') : '<div style="text-align:center;padding:20px;grid-column:1/-1"><p class="zmuted">' + (S.search ? 'Nessun gioco trovato per la ricerca.' : 'Nessun gioco in questa categoria.') + '</p><button class="btn btn-cyan" type="button" id="resetSearchBtn" style="margin-top:12px">Mostra tutti i giochi</button></div>') + '</div></div>';
    box.querySelectorAll('[data-cat]').forEach(function (b) { b.onclick = function () { S.cat = b.getAttribute('data-cat'); renderGiochi(); }; });
    var rBtn = $('resetSearchBtn');
    if (rBtn) rBtn.onclick = function () { resetSearch(); S.cat = 'Tutti'; renderGiochi(); };
    var rg = $('randGame');
    if (rg) rg.onclick = function () { var p = GAMES, g = p[Math.floor(Math.random() * p.length)]; zwGo(g.url, g.name); };
    var bb = $('bonusBtn');
    if (bb) bb.onclick = function () {
      var mText = $('maliText');
      if (mText) mText.innerHTML = "Il <b>Bonus Giornaliero</b> non è ancora collegato al server.";
      if (window.toast) toast('Il bonus giornaliero non è ancora collegato al server.');
    };
    if (!S.dash) loadDash(false).then(function (d) { if (d && curSec() === 'giochi') renderGiochi(); });
  }

  function histLabel(h) {
    var k = h.kind, d = h.detail || '', p = d.split(':'), t = p[0], id = p.slice(1).join(':');
    if (k === 'buy') {
      if (t === 'skin') return '🎨 Skin ' + skinName(id);
      if (t === 'upgrade') return '⚡ Potenziamento ' + (UPG_N[id] || id);
      if (t === 'bot') return '🤖 ' + (BOT_N[id] || 'Bot ' + id);
      if (t === 'shout') return '📢 Annuncio gigante';
      return '🛒 Acquisto ' + d;
    }
    if (k === 'pass') return '🎟️ Zero Pass Premium';
    if (k === 'purchase') return '🪙 Acquisto Zero Coin (' + d + ')';
    if (k === 'demo') return '🪙 Pacchetto Zero Coin (demo)';
    if (k === 'game') return '🎮 Ricompensa partita';
    if (k === 'admin') return '🎁 Premio dagli admin';
    if (k === 'welcome') return '👋 Regalo di benvenuto';
    if (k === 'round') return '🏆 Premio round (' + d + ')';
    return k + (d ? ' · ' + d : '');
  }

  function renderDashboard() {
    var box = $('sec-dashboard'); if (!box) return;
    box.innerHTML = '<div class="card"><h2>Dashboard</h2><p class="zmuted">Caricamento…</p></div>';
    loadDash(false).then(function (d) {
      if (curSec() !== 'dashboard') return;
      if (!d) { box.innerHTML = '<div class="card"><h2>Dashboard</h2><p class="status" style="color:#f43f5e">Dashboard non disponibile.</p></div>'; return; }
      var tabs = [['overview', 'Panoramica'], ['games', 'Progressi giochi'], ['buys', 'Acquisti'], ['coll', 'Collezione']];
      var html = '<div class="card"><div class="zhead">' + avatar(true) + '<div><h2>' + E(d.user.username) + '</h2><div class="zmuted">Tutti i tuoi progressi e acquisti, in un posto solo.</div></div></div>' +
        '<div class="ztabs">' + tabs.map(function (t) { return '<button type="button" data-tab="' + t[0] + '" class="' + (S.tab === t[0] ? 'on' : '') + '">' + t[1] + '</button>'; }).join('') + '</div></div>' +
        '<div class="card" style="margin-top:20px" id="dashBody"></div>';
      box.innerHTML = html;
      box.querySelectorAll('[data-tab]').forEach(function (b) { b.onclick = function () { S.tab = b.getAttribute('data-tab'); renderDashboard(); }; });
      var body = $('dashBody');
      if (S.tab === 'overview') body.innerHTML = dashOverview(d);
      else if (S.tab === 'games') body.innerHTML = dashGames(d);
      else if (S.tab === 'buys') { body.innerHTML = dashBuys(d); body.querySelectorAll('[data-h]').forEach(function (b) { b.onclick = function () { S.hist = b.getAttribute('data-h'); renderDashboard(); }; }); }
      else body.innerHTML = dashColl(d);
      paintAvatars();
    });
  }

  function zeropackCard() {
    return '<div class="browser-download-card chrome" style="max-width:640px">' +
      '<div class="browser-brand" style="font-size:26px">📦</div>' +
      '<div class="browser-download-copy"><b>0pack installer (ZeroPack.rar)</b>' +
      '<span>Archivio RAR da scaricare sul computer. Per aprirlo serve un programma come WinRAR o 7-Zip.</span></div>' +
      '<a class="btn browser-download-btn" download="ZeroPack.rar" href="' + ZEROPACK_URL + '">⬇ Scarica</a>' +
      '</div>';
  }

  function extensionDownloads() {
    return '<section class="extension-downloads" aria-labelledby="extension-downloads-title">' +
      '<div class="extension-downloads-head"><div><h3 id="extension-downloads-title">Scarica lo Userscript</h3>' +
      '<p class="zmuted">Funziona con Tampermonkey, Violentmonkey e Greasemonkey su qualsiasi browser.</p></div>' +
      '<span class="extension-release">v' + USERSCRIPT_VERSION + '</span></div>' +
      '<div class="browser-download-card chrome" style="max-width:640px">' +
        '<div class="browser-brand" style="font-size:26px">📜</div>' +
        '<div class="browser-download-copy"><b>Zero · Userscript (zero.user.js)</b>' +
        '<span>Clicca "Installa": il gestore di userscript apre la finestra di installazione.</span></div>' +
        '<a class="btn browser-download-btn" href="' + USERSCRIPT_URL + '">⬇ Installa</a>' +
        '<a class="btn browser-download-btn" style="background:#1a2942!important;color:#fff!important" download="zero.user.js" href="' + USERSCRIPT_URL + '">Salva file</a>' +
      '</div>' +
      zeropackCard() + '<p class="extension-download-note">Serve prima un gestore di userscript (es. Tampermonkey). Se il pulsante Installa scarica soltanto il file, controlla che l\'estensione sia attiva e che l\'URL finisca con <code>.user.js</code>.</p>' +
      '</section>';
  }

  function installRow() { return '<div class="zrow extension-download-row">' + extensionDownloads() + '</div>'; }

  function dashLicense(d) {
    var l = d.license, h = '<h3 style="margin-top:24px">Licenza Zero Script</h3>';
    if (!l) {
      return h + '<div class="zrow"><div class="zl"><span class="ic">🔑</span><div><b>Nessuna licenza</b><div class="zmuted">Prova gratis lo script per 7 giorni.</div></div></div><a class="btn btn-cyan" href="#licenza">Attiva il trial</a></div>';
    }
    var trial = l.type === 'trial', st, cta = '';
    if (l.state === 'active') {
      st = (trial ? 'Trial attivo' : 'Licenza attiva') + ' · ' + l.days_left + (l.days_left === 1 ? ' giorno rimasto' : ' giorni rimasti') + ' · scade il ' + fmtDate(l.expires_ts);
      cta = '<a class="btn btn-cyan" href="#licenza">Rinnova licenza</a>';
    } else if (l.state === 'expired') {
      st = (trial ? 'Trial scaduto' : 'Licenza scaduta') + ' il ' + fmtDate(l.expires_ts);
      cta = '<a class="btn btn-red" href="#licenza">' + (trial ? 'Acquista adesso' : 'Rinnova adesso') + '</a>';
    } else {
      st = 'Licenza revocata: contatta l’amministratore.';
    }
    return h + '<div class="zrow"><div class="zl"><span class="ic">🔑</span><div><b>' + E(l.key) + '</b><div class="zmuted">' + E(st) + '</div></div></div>' + cta + '</div>';
  }

  function dashOverview(d) {
    var t = totals(d), e = d.economy, u = d.user;
    var h = '<h3>Account Zero World</h3><div class="zgrid">' + stat(u.level, 'Livello') + stat(num(u.xp), 'XP') + stat('🪙 ' + num(u.coins), 'Coin portale') + stat('💎 ' + num(u.gems), 'Gemme') + '</div>' +
      '<h3 style="margin-top:24px">Tutti i giochi</h3><div class="zgrid">' + stat(t.games, 'Giochi giocati') + stat(num(t.plays), 'Partite totali') + stat(fmtTime(t.time), 'Tempo di gioco') + stat(num(t.kills), 'Kill totali') + stat(num(t.best), 'Miglior punteggio') + '</div>';
    h += '<div id="dashLic"></div>'; setTimeout(fillDashLic, 0);
    if (e) {
      var inT = e.pass.tier >= 30 ? 100 : (e.pass.points % 100);
      h += '<h3 style="margin-top:24px">ZeroAgar · economia</h3><div class="zgrid">' + stat('🪙 ' + num(e.coins), 'Zero Coin') + stat(e.level + '/1000', 'Livello ZeroAgar') + stat(e.pass.tier + '/30' + (e.pass.premium ? ' 👑' : ''), 'Zero Pass') + stat(e.skins.length + e.custom.length, 'Skin possedute') + stat(Object.keys(e.upgrades || {}).length, 'Potenziamenti') + stat(e.bots.length, 'Bot') + '</div>' +
        '<div class="zbar"><i style="width:' + inT + '%"></i></div><div class="zmuted">Avanzamento verso il prossimo livello del Pass</div>';
    }
    return h;
  }

  function dashGames(d) {
    if (!d.games.length) return '<p class="zmuted">Nessun progresso salvato ancora.</p>';
    return '<h3>Progressi per gioco</h3>' + d.games.map(function (g) {
      var i = gInfo(g.game);
      return '<div class="zrow"><div class="zl"><span class="ic">' + i.ic + '</span><div><b>' + E(i.name) + '</b><div class="zmuted">Ultimo salvataggio: ' + E(fmtDate(g.updated)) + '</div></div></div>' +
        '<div class="zm"><span>Record <b>' + num(g.best) + '</b></span><span>Ultimo <b>' + num(g.last) + '</b></span><span>Partite <b>' + num(g.plays) + '</b></span><span>Tempo <b>' + fmtTime(g.time) + '</b></span></div></div>';
    }).join('');
  }

  function dashBuys(d) {
    var all = d.history || [], ACQ = ['buy', 'pass', 'purchase', 'demo'];
    var rows = S.hist === 'acq' ? all.filter(function (h) { return ACQ.indexOf(h.kind) >= 0; }) : all;
    var spent = 0; all.forEach(function (h) { if (h.kind === 'buy' || h.kind === 'pass') spent += -h.amount; });
    var h = '<h3>Acquisti e movimenti</h3><div class="zchips"><button type="button" data-h="acq" class="' + (S.hist === 'acq' ? 'on' : '') + '">Acquisti</button><button type="button" data-h="all" class="' + (S.hist === 'all' ? 'on' : '') + '">Tutti i movimenti</button></div>' +
      '<div class="zmuted">Zero Coin spesi nello shop: <b>' + num(spent) + '</b></div>';
    if (!rows.length) return h + '<p class="zmuted" style="margin-top:12px">Nessun movimento da mostrare.</p>';
    return h + rows.map(function (r) {
      return '<div class="zrow"><div class="zl"><div><b>' + E(histLabel(r)) + '</b><div class="zmuted">' + E(fmtDate(r.ts)) + '</div></div></div>' +
        '<div class="' + (r.amount < 0 ? 'zminus' : 'zplus') + '">' + (r.amount > 0 ? '+' : '') + num(r.amount) + ' 🪙</div></div>';
    }).join('');
  }

  function dashColl(d) {
    var e = d.economy;
    if (!e) return '<p class="zmuted">Nessuna collezione ancora.</p>';
    var bgf = function (id) { return window.ZeroAvatar ? window.ZeroAvatar.bg({ type: 'skin', id: id }) : '#1db7ef'; };
    return '<h3>Skin</h3><div>' + (e.skins.concat([]).filter(function (id) { return !/^lv\d+$/.test(id); }).map(function (id) { return '<span class="zdot" title="' + E(skinName(id)) + '" style="background:' + bgf(id) + '"></span>'; }).join('') || '<span class="zmuted">Nessuna skin dello shop.</span>') + '</div>';
  }

  function lbStop() { pmStop(); if (lbTimer) { clearInterval(lbTimer); lbTimer = null; } lbTok++; }
  function lbRows(l) {
    return l.map(function (r, i) {
      var me = S.user && r.username === S.user.username, med = ['🥇', '🥈', '🥉'][i] || (i + 1) + '.';
      return '<div class="zrow"' + (me ? ' style="color:#38bdf8"' : '') + '><span>' + med + ' <b>' + E(r.username) + '</b></span><b>' + num(r.score) + '</b></div>';
    }).join('');
  }
  function lbFetch(key, limit) {
    return jget('/api/api.php?action=game_leaderboard&limit=' + limit + '&game=' + encodeURIComponent(key))
      .then(function (d) { return (d && d.leaders) || []; })
      .catch(function () { return []; });
  }
  function lbKeys() {
    var keys = GAMES.map(function (g) { return g.key; });
    if (S.dash) (S.dash.games || []).forEach(function (g) { if (keys.indexOf(g.game) < 0) keys.push(g.game); });
    return keys;
  }
  function lbTouch(tok) {
    var l = $('lbLive');
    if (l && tok === lbTok) l.lastChild.nodeValue = ' Aggiornamento automatico ogni 50 minuti · aggiornata alle ' + new Date().toLocaleTimeString('it-IT');
  }
  function lbLoad() {
    var b = $('lbBody');
    if (!b || curSec() !== 'classifiche') return;
    var tok = ++lbTok;
    if (S.lb === 'all') {
      var keys = lbKeys();
      Promise.all(keys.map(function (k) { return lbFetch(k, 5).then(function (l) { return { k: k, l: l }; }); })).then(function (res) {
        var body = $('lbBody'); if (tok !== lbTok || !body) return;
        lbTouch(tok);
        var sig = 'all|' + JSON.stringify(res);
        if (sig === lbSig) return;
        lbSig = sig;
        var shown = res.filter(function (x) { return x.l.length; });
        body.className = '';
        if (!shown.length) { body.className = 'zmuted'; body.textContent = 'Nessun punteggio ancora.'; return; }
        body.innerHTML = '<div class="lb-all">' + shown.map(function (x) {
          var i = gInfo(x.k);
          return '<div class="lb-game"><h3>' + i.ic + ' ' + E(i.name) + '</h3>' + lbRows(x.l) + '</div>';
        }).join('') + '</div>';
      });
    } else {
      lbFetch(S.lb, 20).then(function (l) {
        var body = $('lbBody'); if (tok !== lbTok || !body) return;
        lbTouch(tok);
        var sig = S.lb + '|' + JSON.stringify(l);
        if (sig === lbSig) return;
        lbSig = sig;
        if (!l.length) { body.className = 'zmuted'; body.textContent = 'Nessun punteggio ancora per questo gioco.'; return; }
        body.className = '';
        body.innerHTML = lbRows(l);
      });
    }
  }
  var PM_TOP = '/games/ZeroMoney/api.php?a=top', pmTimer = null;
  function pmStop() { if (pmTimer) { clearInterval(pmTimer); pmTimer = null; } }
  function pmFetch(cb) {
    jget(PM_TOP).then(function (d) {
      var l = (d && d.top) || [];
      S.pmMe = null;
      if (S.user) l.forEach(function (r) { if (r.name === S.user.username) S.pmMe = r; });
      if (cb) cb(l);
    }).catch(function () {});
  }
  function pmLoad() {
    pmFetch(function (l) {
      var b = $('pmBody'); if (!b) return;
      b.innerHTML = l.length ? l.map(function (r, i) {
        var me = S.user && r.name === S.user.username, med = ['🥇', '🥈', '🥉'][i] || (i + 1) + '.';
        return '<div class="zrow"' + (me ? ' style="color:#38bdf8"' : '') + '><span>' + med + ' <b>' + E(r.name) + '</b></span><b>' + num(r.xp) + ' XP · ' + num(r.total) + ' 🪙</b></div>';
      }).join('') : 'Nessun punteggio ancora.';
      var t = $('pmTime'); if (t) t.textContent = ' aggiornata alle ' + new Date().toLocaleTimeString('it-IT');
    });
  }
  function renderClassifiche() {
    var box = $('sec-classifiche'); if (!box) return;
    lbStop(); lbSig = '';
    var opts = '<option value="all"' + (S.lb === 'all' ? ' selected' : '') + '>🌐 Tutti i giochi</option>' +
      lbKeys().map(function (k) { var g = gInfo(k); return '<option value="' + E(k) + '"' + (k === S.lb ? ' selected' : '') + '>' + E(g.ic + ' ' + g.name) + '</option>'; }).join('');
    box.innerHTML = '<div class="card zlb"><h2>🏆 Classifiche</h2><p><select id="lbSel">' + opts + '</select></p>' +
      '<div class="lb-live" id="lbLive"><i></i> Aggiornamento automatico ogni 50 minuti</div><div id="lbBody" class="zmuted">Caricamento…</div></div>';
    var sel = $('lbSel');
    if (sel) sel.onchange = function () { S.lb = this.value; renderClassifiche(); };
    lbLoad();
    box.insertAdjacentHTML('beforeend', '<div class="card zlb"><h2>🪙 Piazza delle Monete · Live</h2><div class="lb-live"><i></i><span id="pmTime"> aggiornamento ogni 10 secondi</span></div><div id="pmBody" class="zmuted">Caricamento…</div></div>');
    pmStop(); pmLoad();
    pmTimer = setInterval(function () { if (curSec() !== 'classifiche' || document.hidden) return; pmLoad(); }, 10000);
    lbTimer = setInterval(function () {
      if (curSec() !== 'classifiche' || !S.user) { lbStop(); return; }
      if (document.hidden) return;
      lbLoad();
    }, LB_EVERY);
  }
  document.addEventListener('visibilitychange', function () { if (!document.hidden && lbTimer) lbLoad(); });

  function renderProfilo() {
    var u = S.user, box = $('sec-profilo'); if (!box) return;
    box.innerHTML = '<div class="card"><div class="zhead">' + avatar(true) + '<div><h2>' + E(u.username) + '</h2><div class="zmuted">Ruolo ' + E(u.role || 'user') + ' · Clan ' + E(u.clan || 'ZERO') + '</div></div></div>' +
      '<div class="zgrid" style="margin-top:20px">' + stat(u.level | 0, 'Livello') + stat(num(u.xp), 'XP') + stat('🪙 ' + num(u.coins), 'Coin') + stat('💎 ' + num(u.gems), 'Gemme') + '</div></div>';
  }

  function renderAmici() {
    var box = $('sec-amici'); if (!box) return;
    if (window.ZeroSocial) window.ZeroSocial.render(box);
    else box.innerHTML = '<div class="card"><h2>👥 Amici</h2><p class="zmuted">Manca il file /assets/js/zero-friends.js.</p></div>';
  }

  var tLog = $('tabLogin'), tReg = $('tabReg'), fLog = $('formLogin'), fReg = $('formReg');
  if (tLog && tReg) {
    tLog.onclick = function () { tLog.className = 'on'; tReg.className = ''; if (fLog) fLog.style.display = ''; if (fReg) fReg.style.display = 'none'; msg(''); };
    tReg.onclick = function () { tReg.className = 'on'; tLog.className = ''; if (fReg) fReg.style.display = ''; if (fLog) fLog.style.display = 'none'; msg(''); };
  }

  var btnLog = $('doLogin'), btnReg = $('doReg');
  if (btnLog) {
    btnLog.onclick = async function () {
      msg('Accesso in corso…', true);
      var d = await api(AUTH, { action: 'login', username: $('lUser').value.trim(), password: $('lPass').value });
      if (d && d.success) { msg(''); show(d.user); } else msg(d ? d.error : 'Accesso non riuscito.');
    };
  }
  if (btnReg) {
    btnReg.onclick = async function () {
      msg('Creazione account…', true);
      var d = await api(AUTH, { action: 'register', username: $('rUser').value.trim(), email: $('rMail').value.trim(), password: $('rPass').value, confirm_password: $('rPass2').value });
      if (d && d.success) { msg(''); show(d.user); } else msg(d ? d.error : 'Registrazione non riuscita.');
    };
  }

  ['lUser', 'lPass'].forEach(function (i) { var el = $(i); if (el) el.addEventListener('keydown', function (e) { if (e.key === 'Enter' && btnLog) btnLog.click(); }); });
  ['rUser', 'rMail', 'rPass', 'rPass2'].forEach(function (i) { var el = $(i); if (el) el.addEventListener('keydown', function (e) { if (e.key === 'Enter' && btnReg) btnReg.click(); }); });

  var yEl = $('zfYear'); if (yEl) yEl.textContent = new Date().getFullYear();
  var topEl = $('zfTop'); if (topEl) topEl.onclick = function (e) { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); };
  var langEl = $('zfLang'); if (langEl) langEl.onclick = function (e) { e.preventDefault(); if (window.ZeroLang) window.ZeroLang.open(); };
  var helpEl = $('zfHelp'); if (helpEl) helpEl.onclick = function (e) { e.preventDefault(); setMaliOpen(true); if (window.ZeroGuide) window.ZeroGuide.start(); };

  // Avviso lampeggiante: nuova versione dello script caricata sul sito (aggiornamenti/version.json)
  var UPD_TXT = {
    it: ['Nuovo aggiornamento dello script disponibile', 'Chi ha già lo script installato si aggiorna da solo (la pagina di gioco si ricarica). Gli altri possono scaricarlo qui.', 'Scarica', 'Chiudi'],
    en: ['New script update available', 'Anyone who already has the script updates automatically (the game page reloads). Others can download it here.', 'Download', 'Close'],
    zh: ['脚本有新更新', '已安装脚本的用户会自动更新（游戏页面将自动刷新）。其他用户可在此下载。', '下载', '关闭'],
    hi: ['स्क्रिप्ट का नया अपडेट उपलब्ध है', 'जिनके पास स्क्रिप्ट पहले से है वे अपने आप अपडेट हो जाते हैं (गेम पेज रीलोड होगा)। बाकी यहाँ से डाउनलोड कर सकते हैं।', 'डाउनलोड', 'बंद करें'],
    es: ['Nueva actualización del script disponible', 'Quien ya tiene el script se actualiza solo (la página del juego se recarga). Los demás pueden descargarlo aquí.', 'Descargar', 'Cerrar'],
    fr: ['Nouvelle mise à jour du script disponible', 'Ceux qui ont déjà le script se mettent à jour automatiquement (la page du jeu se recharge). Les autres peuvent le télécharger ici.', 'Télécharger', 'Fermer'],
    ar: ['تحديث جديد للسكربت متاح', 'من لديه السكربت مثبتًا يتحدّث تلقائيًا (تُعاد تحميل صفحة اللعبة). يمكن للآخرين تنزيله من هنا.', 'تنزيل', 'إغلاق'],
    bn: ['স্ক্রিপ্টের নতুন আপডেট এসেছে', 'যাদের স্ক্রিপ্ট ইনস্টল করা আছে তারা নিজে থেকেই আপডেট হয়ে যায় (গেম পেজ রিলোড হবে)। অন্যরা এখান থেকে ডাউনলোড করতে পারেন।', 'ডাউনলোড', 'বন্ধ করুন'],
    pt: ['Nova atualização do script disponível', 'Quem já tem o script atualiza sozinho (a página do jogo recarrega). Os outros podem baixá-lo aqui.', 'Baixar', 'Fechar'],
    ru: ['Доступно новое обновление скрипта', 'Те, у кого скрипт уже установлен, обновляются сами (страница игры перезагрузится). Остальные могут скачать его здесь.', 'Скачать', 'Закрыть'],
    ur: ['اسکرپٹ کی نئی اپ ڈیٹ دستیاب ہے', 'جن کے پاس اسکرپٹ پہلے سے ہے وہ خود بخود اپ ڈیٹ ہو جاتے ہیں (گیم پیج دوبارہ لوڈ ہوگا)۔ باقی یہاں سے ڈاؤن لوڈ کر سکتے ہیں۔', 'ڈاؤن لوڈ', 'بند کریں']
  };
  var updVer = '', updLang = '';
  function zwLang() {
    var c = [];
    try { var zl = window.ZeroLang; if (zl) c.push(typeof zl.get === 'function' ? zl.get() : null, zl.lang, zl.current, zl.code); } catch (e) {}
    try { for (var i = 0; i < localStorage.length; i++) { var k = localStorage.key(i); if (/lang/i.test(k)) c.push(localStorage.getItem(k)); } } catch (e) {}
    c.push(document.documentElement.lang);
    for (var j = 0; j < c.length; j++) {
      var m = typeof c[j] === 'string' && c[j].toLowerCase().match(/^["']?([a-z]{2})(?:[-_][a-z]+)?["']?$/);
      if (m && UPD_TXT[m[1]]) return m[1];
    }
    return 'it';
  }
  function zwSeen(v) { try { if (v) localStorage.setItem('zw-script-seen', v); return localStorage.getItem('zw-script-seen') || ''; } catch (e) { return ''; } }
  function zwRenderUpdate() {
    var el = document.getElementById('zwUpd');
    if (!updVer) { if (el) el.remove(); return; }
    var l = zwLang();
    if (el && updLang === l) return;
    updLang = l;
    var t = UPD_TXT[l];
    if (!el) {
      if (!document.getElementById('zwUpdCss')) {
        var st = document.createElement('style'); st.id = 'zwUpdCss';
        st.textContent = '#zwUpd{position:fixed;top:0;left:0;right:0;z-index:2147483000;display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:8px 16px;padding:10px 46px 10px 16px;color:#fff;font:600 14px/1.35 system-ui,sans-serif;text-align:center;box-shadow:0 6px 24px rgba(0,0,0,.5);animation:zwUpdBlink 1s steps(1) infinite}' +
          '#zwUpd b{font-size:15px}#zwUpd small{display:block;font-weight:500;opacity:.92}' +
          '#zwUpd a{padding:6px 14px;border-radius:9px;background:#fff;color:#111;font-weight:800;text-decoration:none}' +
          '#zwUpd button{position:absolute;top:50%;right:12px;transform:translateY(-50%);border:0;border-radius:8px;padding:4px 9px;background:rgba(0,0,0,.35);color:#fff;font:700 13px system-ui;cursor:pointer}' +
          '@keyframes zwUpdBlink{0%{background:#e11d2e}50%{background:#f5a300;color:#111}}' +
          '@media (prefers-reduced-motion:reduce){#zwUpd{animation:none;background:#e11d2e}}';
        document.head.appendChild(st);
      }
      el = document.createElement('div'); el.id = 'zwUpd'; el.setAttribute('role', 'alert');
      document.body.appendChild(el);
    }
    el.dir = (l === 'ar' || l === 'ur') ? 'rtl' : 'ltr';
    el.textContent = '';
    var txt = document.createElement('div'), b = document.createElement('b'), sm = document.createElement('small');
    b.textContent = '🔔 ' + t[0] + ' · v' + updVer; sm.textContent = t[1]; txt.appendChild(b); txt.appendChild(sm);
    var a = document.createElement('a'); a.href = USERSCRIPT_URL; a.textContent = '⬇ ' + t[2];
    a.onclick = function () { zwSeen(updVer); };
    var x = document.createElement('button'); x.type = 'button'; x.textContent = '✕ ' + t[3];
    x.onclick = function () { zwSeen(updVer); updVer = ''; zwRenderUpdate(); };
    var p = document.createElement('a'); p.href = ZEROPACK_URL; p.setAttribute('download', 'ZeroPack.rar'); p.textContent = '⬇ 0pack installer'; p.onclick = a.onclick;
    el.appendChild(txt); el.appendChild(a); el.appendChild(p); el.appendChild(x);
  }
  function zwCheckUpdate() {
    fetch('/aggiornamenti/version.json?t=' + Date.now(), { cache: 'no-store' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) {
        if (!d || !d.version) return;
        updVer = zwSeen() === String(d.version) ? '' : String(d.version);
        zwRenderUpdate();
      }).catch(function () {});
  }
  zwCheckUpdate();
  setInterval(zwCheckUpdate, 5 * 60 * 1000);
  setInterval(zwRenderUpdate, 3000);

  // Pagine mancanti: un link interno che risponde 404 porta alla pagina "in costruzione", che poi rimanda al portale
  var ZW_SOON = '/games/coming-soon.html', zwChecked = {};
  function zwExists(path) {
    if (zwChecked[path]) return zwChecked[path];
    return zwChecked[path] = new Promise(function (resolve) {
      var done = false;
      function fin(v) { if (!done) { done = true; resolve(v); } }
      setTimeout(function () { fin(true); }, 4000);
      function probe(method) {
        fetch(path, { method: method, credentials: 'same-origin', cache: 'no-store' }).then(function (r) {
          if (r.status === 404 || r.status === 410) return fin(false);
          if ((r.status === 405 || r.status === 501) && method === 'HEAD') return probe('GET');
          fin(true);
        }).catch(function () { fin(true); });
      }
      probe('HEAD');
    });
  }
  function zwSkip(a) {
    return a.origin !== location.origin || /^\/(api|assets)\//.test(a.pathname) || /\.user\.js$/.test(a.pathname) ||
      a.pathname === location.pathname || a.pathname === ZW_SOON;
  }
  function zwGo(url, label) {
    var a = document.createElement('a'); a.href = url;
    if (zwSkip(a)) { location.href = url; return; }
    zwExists(a.pathname + a.search).then(function (ok) {
      location.href = ok ? url : ZW_SOON + '?g=' + encodeURIComponent(label || '');
    });
  }
  document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || a.hasAttribute('download') || (a.target && a.target !== '_self')) return;
    var h = a.getAttribute('href');
    if (!h || h.charAt(0) === '#' || /^(mailto|tel|javascript):/i.test(h) || zwSkip(a)) return;
    e.preventDefault();
    var b = a.querySelector('b');
    zwGo(a.href, ((b ? b.textContent : a.textContent) || '').replace(/^[^\wÀ-ÿ]+/, '').trim());
  });

  syncHeadH();
  refresh();
})();
</script>
</body>
</html>