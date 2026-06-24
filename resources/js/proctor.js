/**
 * LMS Proctor Module
 * Usage:
 *   import Proctor from './proctor.js';
 *   const p = new Proctor({ sessionId: 12, interval: 30, csrf: '...' });
 *   p.start();   // request camera, begin snapshots + event logging
 *   p.stop();
 */
export default class Proctor {
    constructor({ sessionId, interval = 30, csrf }) {
        this.sessionId = sessionId;
        this.interval  = interval * 1000; // convert to ms
        this.csrf      = csrf;
        this._stream   = null;
        this._timer    = null;
        this._video    = null;
        this._canvas   = document.createElement('canvas');
    }

    async start() {
        await this._initCamera();
        this._bindBrowserEvents();
        if (this.interval > 0) {
            // Take first snapshot immediately, then on interval
            this._takeSnapshot();
            this._timer = setInterval(() => this._takeSnapshot(), this.interval);
        }
    }

    stop() {
        clearInterval(this._timer);
        this._stream?.getTracks().forEach(t => t.stop());
        this._video?.remove();
        this._stream = null;
    }

    async _initCamera() {
        try {
            this._stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
            this._video = document.createElement('video');
            this._video.srcObject = this._stream;
            this._video.setAttribute('playsinline', '');
            this._video.style.cssText = 'position:fixed;opacity:0;pointer-events:none;width:1px;height:1px;';
            document.body.appendChild(this._video);
            await this._video.play();
        } catch (err) {
            console.warn('[Proctor] Camera access denied:', err.message);
        }
    }

    _takeSnapshot() {
        if (!this._stream || !this._video?.readyState) return;
        const w = this._video.videoWidth  || 320;
        const h = this._video.videoHeight || 240;
        this._canvas.width  = w;
        this._canvas.height = h;
        this._canvas.getContext('2d').drawImage(this._video, 0, 0, w, h);
        const dataUrl = this._canvas.toDataURL('image/jpeg', 0.7);
        this._postJson(`/api/exam-sessions/${this.sessionId}/snapshot`, { image: dataUrl });
    }

    _bindBrowserEvents() {
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) this._logEvent('tab_switch');
        });
        document.addEventListener('copy',  () => this._logEvent('copy'));
        document.addEventListener('paste', () => this._logEvent('paste'));
        window.addEventListener('blur',    () => this._logEvent('blur'));
        document.addEventListener('fullscreenchange', () => {
            if (!document.fullscreenElement) this._logEvent('fullscreen_exit');
        });
    }

    _logEvent(event, meta = null) {
        this._postJson(`/api/exam-sessions/${this.sessionId}/event`, { event, meta });
    }

    _postJson(url, body) {
        fetch(url, {
            method:  'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrf },
            body:    JSON.stringify(body),
        }).catch(() => {});  // fire-and-forget
    }
}
