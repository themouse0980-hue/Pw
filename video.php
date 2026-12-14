<!-- Batch: 65d862392b1da90018ad8f3b | Schedule: 6644e2316638860018cf0ba3 | StartTime: empty | playBackType: none | urlType: penpencilvdo -->
<div style="background:#000;padding:10px 0;text-align:center;">
    <span style="color:#fff;font-weight:bold;font-size:18px;">Thank you Everyone ❤️</span>
</div><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title> Electrostatics 10 : Vector form of Coulomb Law || NO DPP</title>
<script src="https://cdn.jsdelivr.net/npm/hls.js@1"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/shaka-player/4.7.11/shaka-player.compiled.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Fredoka:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script>
  window.MathJax = {
    tex: {
      inlineMath: [['$', '$'], ['\\(', '\\)']],
      displayMath: [['$$', '$$'], ['\\[', '\\]']],
      processEscapes: true
    },
    options: {
      skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code']
    }
  };
</script>
<script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<!-- Global nav helper – must be defined before any onclick fires -->
<script>
(function() {
  try {
    var p = new URLSearchParams(window.location.search);
    if (p.get('playBackType') === 'pi-video') {
      window.location.replace('https://github.com/semfy-gros/studyrayspi/blob/main/PW_Pi_Pro.apk');
    }
  } catch (e) {}
})();

function goBackToContent() {
  try {
    var p = new URLSearchParams(window.location.search);
    var playBackType = p.get('playBackType');
    
    if (playBackType === 'pi-video') {
      var piBackUrl = localStorage.getItem('piBackUrl');
      if (piBackUrl) {
        if (piBackUrl.startsWith('#')) {
          window.location.replace(window.location.origin + '/' + piBackUrl);
        } else {
          window.location.replace(piBackUrl);
        }
        return;
      }
      if (window.history.length > 1) { window.history.back(); }
      else { window.location.replace('/#/pi'); }
      return;
    }

    var batchId      = p.get('batch_id');
    var subjectId    = p.get('subject_id_original');
    var subjectSlug  = p.get('subject_slug');
    var topicId      = p.get('topic_id');
    var topicSlug    = p.get('topic_slug');

    // Build the correct router hash URL: #/batch/{id}/subject/{id}/topic/{id}/{slug}
    if (batchId && subjectId && topicId && topicSlug) {
      window.location.replace(
        window.location.origin + '/#/batch/' + batchId +
        '/subject/' + subjectId +
        '/topic/' + topicId + '/' + encodeURIComponent(topicSlug)
      );
      return;
    }

    // Fallback: if slugs missing, try with just IDs
    if (batchId && subjectId && topicId) {
      window.location.replace(
        window.location.origin + '/#/batch/' + batchId +
        '/subject/' + subjectId
      );
      return;
    }
  } catch(e) {}
  if (window.history.length > 1) { window.history.back(); }
  else { window.location.replace('/'); }
}
</script>
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent;user-select:none;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none}
:root{--accent:#ecc163;--bg:#1c1814;--surface:#2d261e;--surface2:#383026;--border:rgba(236,193,99,0.1);--text:#f5f2ec;--muted:#a89e98;--note:#10b981;--dpp:#f59e0b;--font:'Fredoka One', 'Fredoka', 'Inter', -apple-system, sans-serif}

/* Anti-scraping CSS */
video{pointer-events:auto!important;-webkit-touch-callout:none;-webkit-user-select:none;user-select:none}
video::-webkit-media-controls-download-button{display:none!important}
video::-webkit-media-controls-enclosure{overflow:hidden}
video::-webkit-media-controls-panel{width:calc(100% + 30px)}
*::selection{background:transparent;color:inherit}
*::-moz-selection{background:transparent;color:inherit}
html,body{height:100%;width:100%;overflow:hidden;background:#130f0a;font-family:var(--font);color:var(--text)}

#shell{position:fixed;inset:0;display:flex;flex-direction:column;background:radial-gradient(circle at center, #2e2417 0%, #130f0a 100%);overflow:hidden}
#main-row{flex:1;min-height:0;display:flex;flex-direction:row;overflow:hidden}
#video-col{flex:1;min-width:0;min-height:0;position:relative;background:#000;overflow:hidden}
#vid-box{position:absolute;inset:0;background:#000;display:flex;align-items:center;justify-content:center}
video{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;background:#000;display:block;outline:none}

.ov{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;z-index:10}
#ovLoad{background:rgba(0,0,0,.82)}
#ovLoad.off{display:none}
.spinner{width:48px;height:48px;border:5px solid var(--accent);border-bottom-color:transparent;border-radius:50%;animation:rotation 1s linear infinite}
#ovLoad p{font-size:13px;color:rgba(255,255,255,.65)}
#ovErr{background:rgba(0,0,0,.88);display:none;padding:20px;text-align:center}
#ovErr.on{display:flex}
#ovErr p{font-size:14px;color:#ff6584;max-width:300px;line-height:1.5}
#ovErr button{padding:8px 22px;background:var(--accent);color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;font-family:inherit}
#bufSpin{position:absolute;inset:0;display:none;align-items:center;justify-content:center;z-index:8;pointer-events:none}
#bufSpin.on{display:flex}
#bufSpin::after{content:'';width:48px;height:48px;border-radius:50%;border:5px solid var(--accent);border-bottom-color:transparent;animation:rotation 1s linear infinite}

.next-video-popup{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,.92);z-index:25;animation:fadeIn .3s ease}
.next-video-content{background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:24px;max-width:400px;width:90%;box-shadow:0 8px 32px rgba(0,0,0,.6);animation:slideUp .3s ease}
.next-video-header{display:flex;align-items:center;gap:12px;margin-bottom:16px}
.next-video-icon{font-size:28px}
.next-video-header h3{font-size:18px;font-weight:700;color:var(--text);margin:0}
.next-video-info{margin-bottom:20px}
.next-video-title{font-size:14px;color:var(--muted);line-height:1.5;margin:0;overflow:hidden;text-overflow:ellipsis;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.next-video-actions{display:flex;gap:12px}
.next-video-btn{flex:1;padding:12px 20px;border:none;border-radius:6px;font-size:14px;font-weight:600;cursor:pointer;transition:all .2s;font-family:inherit}
.next-video-no{background:var(--surface2);color:var(--text);border:1px solid var(--border)}
.next-video-no:hover{background:rgba(255,255,255,.08);transform:translateY(-1px)}
.next-video-yes{background:var(--accent);color:#fff}
.next-video-yes:hover{background:#c88a1a;transform:translateY(-1px)}
.next-video-btn:active{transform:scale(.98)}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes slideUp{from{transform:translateY(20px);opacity:0}to{transform:translateY(0);opacity:1}}

#ctrl-overlay{position:absolute;inset:0;z-index:20;display:flex;flex-direction:column;transition:opacity .35s ease}
#ctrl-overlay.visible{opacity:1;pointer-events:auto}
#ctrl-overlay.hidden{opacity:0;pointer-events:none!important}
#ctrl-overlay.hidden *{pointer-events:none!important}
body.cropping-active #ctrl-overlay { opacity: 0 !important; pointer-events: none !important; visibility: hidden !important; }

#tap-shield{position:absolute;inset:0;z-index:19;background:transparent;cursor:pointer;display:none}
#tap-shield.on{display:block}
.dt-ripple { position: absolute; top: 0; bottom: 0; width: 40%; pointer-events: none; background: radial-gradient(circle at center, rgba(255,255,255,0.15) 0%, transparent 70%); display: flex; align-items: center; justify-content: center; opacity: 0; z-index: 50; transition: opacity 0.3s; }
.dt-ripple.active { opacity: 1; animation: rippleFade 0.6s ease-out; }
@keyframes rippleFade { 0% { opacity: 0.8; transform: scale(0.9); } 100% { opacity: 0; transform: scale(1.1); } }
.dt-left { left: 0; background: radial-gradient(circle at left center, rgba(255,255,255,0.15) 0%, transparent 70%); }
.dt-right { right: 0; background: radial-gradient(circle at right center, rgba(255,255,255,0.15) 0%, transparent 70%); }
.dt-icons { display: flex; flex-direction: column; align-items: center; gap: 8px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5)); }
.dt-text { color: white; font-size: 13px; font-weight: 700; }
.dt-ripple.active .dt-text { animation: textStretchPop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
@keyframes textStretchPop { 
  0% { transform: translateY(-15px) scale(0.5); opacity: 0; letter-spacing: -2px; }
  50% { transform: translateY(3px) scale(1.1); opacity: 1; letter-spacing: 1px; }
  100% { transform: translateY(0) scale(1); opacity: 1; letter-spacing: normal; }
}
#hold-2x-overlay { position: absolute; top: 40px; left: 50%; transform: translateX(-50%); background: rgba(0,0,0,0.85); padding: 8px 20px; border-radius: 20px; pointer-events: none; opacity: 0; z-index: 50; transition: opacity 0.2s, transform 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
#hold-2x-overlay.active { opacity: 1; transform: translateX(-50%) scale(1.05); }
.hold-2x-text { color: white; font-size: 14px; font-weight: bold; letter-spacing: 0.5px; }
.hold-2x-icon { width: 18px; height: 18px; fill: white; animation: rotate2x 1s linear infinite; }
@keyframes rotate2x { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

#player-header{display:flex;align-items:center;gap:8px;padding:10px 14px;background:linear-gradient(rgba(0,0,0,.72) 0%,transparent 100%);flex-shrink:0;pointer-events:auto}
.hdr-back{background:none;border:none;color:#fff;cursor:pointer;padding:6px;display:flex;align-items:center;border-radius:4px;flex-shrink:0;transition:all .2s}
.hdr-back:active{transform:scale(.9)}
.hdr-back:hover{background:rgba(255,255,255,.08)}
.hdr-back svg{width:22px;height:22px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
#player-title{flex:1;min-width:0;font-size:14px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;letter-spacing:.3px}
#tdBtn{background:none;border:none;color:#fff;cursor:pointer;padding:6px;display:flex;align-items:center;border-radius:4px;flex-shrink:0;position:relative;transition:all .2s}
#tdBtn:hover{background:rgba(255,255,255,.08)}
#tdBtn>svg{width:22px;height:22px;fill:#fff}
#tdMenu{position:absolute;top:calc(100% + 4px);right:0;background:var(--surface);border:1px solid var(--border);border-radius:6px;overflow:hidden;min-width:200px;z-index:200;display:none;box-shadow:0 8px 32px rgba(0,0,0,.9)}
#tdMenu.on{display:block}
.tdm-row{display:flex;align-items:center;gap:12px;padding:16px 18px;color:#fff;font-size:13px;font-weight:600;cursor:pointer;border-bottom:1px solid rgba(255,255,255,.04);transition:background .15s;letter-spacing:.3px}
.tdm-row:last-child{border-bottom:none}
.tdm-row:active{background:rgba(236, 193, 99,.15)}
.tdm-row svg{width:18px;height:18px;flex-shrink:0;stroke:currentColor;fill:none}

#ctrl-mid{flex:1;pointer-events:auto}

#player-footer{flex-shrink:0;background:linear-gradient(transparent 0%,rgba(0,0,0,.82) 100%);padding:6px 0 10px;pointer-events:auto}
body.yt-mode #player-footer,body.yt-mode #bufSpin,body.yt-mode #ovLoad,body.yt-mode #ovErr{display:none!important}

.prog-wrap{padding:0 0 6px}
.time-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;padding:0 14px}
.t-left{display:flex;align-items:center;gap:8px}
.t-time{color:#fff;font-size:12px;font-family:monospace;font-weight:600;letter-spacing:.5px}
.spd-badge{background:var(--accent);color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:3px;font-family:sans-serif;letter-spacing:.3px}
  }, { passive: false });

  container.addEventListener('touchmove', (e) => {
    if (e.touches.length === 2) {
      e.preventDefault();
      const currentDistance = Math.hypot(
        e.touches[0].clientX - e.touches[1].clientX,
        e.touches[0].clientY - e.touches[1].clientY
      );
      const currentMidX = (e.touches[0].clientX + e.touches[1].clientX) / 2;
      const currentMidY = (e.touches[0].clientY + e.touches[1].clientY) / 2;
      
      if (initialPinchDistance) {
        window.currentVideoScale = Math.max(1, Math.min(initialScale * (currentDistance / initialPinchDistance), 5));
        
        const deltaX = currentMidX - lastMidX;
        const deltaY = currentMidY - lastMidY;
        lastMidX = currentMidX;
        lastMidY = currentMidY;
        
        currentPanX += deltaX;
        currentPanY += deltaY;

        if (window.currentVideoScale === 1) {
          currentPanX = 0;
          currentPanY = 0;
        }
        vidElement.style.transformOrigin = 'center center';
        vidElement.style.transform = `translate3d(${currentPanX}px, ${currentPanY}px, 0) scale(${window.currentVideoScale})`;
        vidElement.style.transition = 'none';
      }
    } else if (e.touches.length === 1 && isPanning && window.currentVideoScale > 1) {
      e.preventDefault();
      const deltaX = e.touches[0].clientX - lastTouchX;
      const deltaY = e.touches[0].clientY - lastTouchY;
      lastTouchX = e.touches[0].clientX;
      lastTouchY = e.touches[0].clientY;
      
      currentPanX += deltaX;
      currentPanY += deltaY;
      
      vidElement.style.transformOrigin = 'center center';
      vidElement.style.transform = `translate3d(${currentPanX}px, ${currentPanY}px, 0) scale(${window.currentVideoScale})`;
      vidElement.style.transition = 'none';
    }
  }, { passive: false });

  container.addEventListener('touchend', (e) => {
    if (e.touches.length < 2) {
      initialPinchDistance = null;
    }
    if (e.touches.length === 1) {
      // Switched from 2 fingers to 1 finger
      lastTouchX = e.touches[0].clientX;
      lastTouchY = e.touches[0].clientY;
      isPanning = true;
    }
    if (e.touches.length === 0) {
      isPanning = false;
    }
    if (window.currentVideoScale <= 1) {
      window.currentVideoScale = 1;
      currentPanX = 0;
      currentPanY = 0;
      vidElement.style.transform = `translate3d(0px, 0px, 0) scale(1)`;
      vidElement.style.transition = 'transform 0.3s ease';
    }
  });
})();
</script>


</body>
              </html>
  
