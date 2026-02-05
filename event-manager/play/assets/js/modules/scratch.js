const Scratch = {
    EVENT_SETTING: {
        eventKey: null,
        device: null,
    },
    USER_SETTING: {
        isLogin: true,
        userKey: null,
        gameCount: 0,
        isCheckLogin: {},
    },
    UI_SETTING: {
        brushSize: 25,
        scale: 1,
        coverImg: '',
    },

    init: function (parent, event) {
        this.parent = parent;
        this.self = event.self;

        this.EVENT_SETTING.eventKey = event.event_info.game_info.event_key;
        this.EVENT_SETTING.device = event.event_info.device;
        this.USER_SETTING.userKey = event.event_info.user_info.user_key;
        this.USER_SETTING.isCheckLogin = event.event_info.is_check_login;
        this.USER_SETTING.isLogin = (this.USER_SETTING.userKey === "none-user") ? false : true;
        this.USER_SETTING.gameCount = event.event_info.user_info.game_count;

        this.setScratch(event);
        this.setupGlobalEvents();
    },

    setupGlobalEvents: function () {
        this.handleClick();
        this.parent.updatePopupFontSize(this, this.self.querySelector(".result-popup-container"));
        this.parent.updateGameCountFont(this);
    },

    setScratch: function (event) {
        this.setGameUi(event.event_info.game_ui);

        this.USER_SETTING.gameCount = event.event_info.user_info.game_count;

        this.UI_SETTING.coverImg = event.event_info.resources.images["cover-img"];

        this.UI_SETTING.drawing = false;
        this.UI_SETTING.last = { x: 0, y: 0 };
        this.UI_SETTING.revealed = false;
        this.UI_SETTING.wrap = this.self.querySelector(".scratch-wrap");
        this.UI_SETTING.canvas = this.self.querySelector(".scratch-canvas");
        this.UI_SETTING.ctx = this.UI_SETTING.canvas.getContext("2d", { willReadFrequently: true });
        this.createScratchLottery();
    },

    setGameUi: function (gameUi) {
        this.self.insertAdjacentHTML("beforeend", gameUi);
        this.parent.updateGameCountFont(this);
    },

    createScratchLottery: function () {
        this.UI_SETTING.canvas.addEventListener("mousedown", this.begin.bind(this));
        this.UI_SETTING.canvas.addEventListener("touchstart", this.begin.bind(this), { passive: false });

        window.addEventListener("mousemove", this.move.bind(this));
        window.addEventListener("mouseup", this.end.bind(this));

        window.addEventListener("touchmove", this.move.bind(this), { passive: false });
        window.addEventListener("touchend", this.end.bind(this));

        window.addEventListener("resize", this.resizeCanvas.bind(this));

        this.resizeCanvas();
    },

    resizeCanvas: function () {
        const rect = this.UI_SETTING.wrap.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;

        this.UI_SETTING.canvas.width = rect.width * dpr;
        this.UI_SETTING.canvas.height = rect.height * dpr;

        this.UI_SETTING.canvas.style.width = rect.width + "px";
        this.UI_SETTING.canvas.style.height = rect.height + "px";

        this.UI_SETTING.ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const contents = this.self.querySelector(".scratch-container .scratch-content");
        // (this.USER_SETTING.gameCount > 0) ? this.drawCover() : contents.style.opacity = "1";
        this.drawCover();
    },

    drawCover: function () {
        const img = new Image();
        img.crossOrigin = "anonymous";
        img.src = this.UI_SETTING.coverImg;

        img.onload = () => {
            const cw = this.UI_SETTING.canvas.clientWidth;
            const ch = this.UI_SETTING.canvas.clientHeight;
            const iw = img.naturalWidth;
            const ih = img.naturalHeight;

            const scale = Math.max(cw / iw, ch / ih);
            const w = iw * scale;
            const h = ih * scale;

            const x = (cw - w) / 2;
            const y = (ch - h) / 2;

            this.UI_SETTING.ctx.globalCompositeOperation = "source-over";
            this.UI_SETTING.ctx.drawImage(img, x, y, w, h);

            this.UI_SETTING.ctx.globalCompositeOperation = "destination-out";

            const contents = this.self.querySelector(".scratch-container .scratch-content");
            contents.style.opacity = "1";
        };
    },

    getPos: function (e) {
        const rect = this.UI_SETTING.canvas.getBoundingClientRect();
        if (e.touches && e.touches.length) {
            const t = e.touches[0];
            return { x: t.clientX - rect.left, y: t.clientY - rect.top };
        }
        return { x: e.clientX - rect.left, y: e.clientY - rect.top };
    },

    begin: function (e) {
        e.preventDefault();

        const status = this.parent.checkStatus(this);
        if (!status) {
            this.parent.updatePopupFontSize(this, this.self.querySelector(".alert-popup-container"));
            return;
        }

        this.UI_SETTING.drawing = true;
        this.UI_SETTING.last = this.getPos(e);

        this.scratch(this.UI_SETTING.last.x, this.UI_SETTING.last.y, this.UI_SETTING.last.x, this.UI_SETTING.last.y);
    },

    move: function (e) {
        if (!this.UI_SETTING.drawing) return;

        e.preventDefault();
        const pos = this.getPos(e);
        this.scratch(this.UI_SETTING.last.x, this.UI_SETTING.last.y, pos.x, pos.y);
        this.UI_SETTING.last = pos;
    },

    end: function () {
        if (!this.UI_SETTING.drawing) return;

        this.UI_SETTING.drawing = false;
        this.checkReveal();
    },

    scratch: function (x1, y1, x2, y2) {
        this.UI_SETTING.ctx.save();
        this.UI_SETTING.ctx.globalCompositeOperation = "destination-out";

        const dx = x2 - x1;
        const dy = y2 - y1;

        const dist = Math.hypot(dx, dy);
        const angle = Math.atan2(dy, dx);

        const steps = Math.max(2, Math.floor(dist / 2));
        const brushSize = this.UI_SETTING.brushSize * this.UI_SETTING.scale;

        for (let i = 0; i < steps; i++) {
            const t = i / steps;
            const px = x1 + dx * t;
            const py = y1 + dy * t;
            const length = brushSize * (1.0 + Math.random() * 0.6);
            const width = brushSize * (0.8 + Math.random() * 0.4);
            const spikes = 6 + Math.floor(Math.random() * 5);

            this.UI_SETTING.ctx.beginPath();

            for (let s = 0; s <= spikes; s++) {
                const side = (s / spikes) * 2 - 1;
                const forward = (Math.random() - 0.5) * 0.4;

                const sx =
                    px +
                    Math.cos(angle) * length * forward +
                    Math.cos(angle + Math.PI / 2) * width * side;

                const sy =
                    py +
                    Math.sin(angle) * length * forward +
                    Math.sin(angle + Math.PI / 2) * width * side;

                if (s === 0) this.UI_SETTING.ctx.moveTo(sx, sy);
                else this.UI_SETTING.ctx.lineTo(sx, sy);
            }

            for (let s = spikes; s >= 0; s--) {
                const side = (s / spikes) * 2 - 1;
                const forward = (Math.random() - 0.5) * 0.4;

                const sx =
                    px +
                    Math.cos(angle) * length * forward +
                    Math.cos(angle - Math.PI / 2) * width * side;

                const sy =
                    py +
                    Math.sin(angle) * length * forward +
                    Math.sin(angle - Math.PI / 2) * width * side;

                this.UI_SETTING.ctx.lineTo(sx, sy);
            }

            this.UI_SETTING.ctx.closePath();
            this.UI_SETTING.ctx.globalAlpha = 0.6 + Math.random() * 0.4;
            this.UI_SETTING.ctx.fill();
        }

        this.UI_SETTING.ctx.restore();
    },

    checkReveal: function () {
        if (this.UI_SETTING.revealed) return;

        const img = this.UI_SETTING.ctx.getImageData(0, 0, this.UI_SETTING.canvas.width, this.UI_SETTING.canvas.height);
        const data = img.data;

        let transparent = 0;

        const step = 4 * 4;

        for (let i = 3; i < data.length; i += step) {
            if (data[i] === 0) transparent++;
        }

        const total = data.length / step;
        const ratio = transparent / total;


        if (ratio > 0.15) this.fadeReveal();
    },

    fadeReveal: function () {
        this.UI_SETTING.revealed = true;
        this.UI_SETTING.canvas.style.transition = "opacity 0.8s ease-out";
        this.UI_SETTING.canvas.style.opacity = 0;

        setTimeout(() => {
            this.result();
        }, 500);
    },

    result: async function() {
        const data = await this.parent.prizeProcess(this);
        if (data && data.status === 'success') {
            const popup = this.self.querySelector(".result-popup-container");
            if (popup) {
                setTimeout(() => {
                    this.parent.resetResultPopupHtml(this, popup, data);
                }, 500);
            }
        }
    },

    handleClick: function () {
        this.self.addEventListener('click', async (e) => {
            const btn = e.target.closest('.result-popup-container .btn-ok');
            if (!btn) return;

            const popup = e.target.closest('.result-popup-container');

            if (this.USER_SETTING.gameCount > 0) {
                const setData = {
                    event_key: this.EVENT_SETTING.eventKey,
                    user_key: this.USER_SETTING.userKey,
                    device: this.EVENT_SETTING.device,
                };

                const eventInfo = await this.parent.event.getEventInfo.call(this.parent, setData);

                if (eventInfo.status === "success") {
                    this.self.innerHTML = "";
                    this.setScratch({
                        event_info: eventInfo,
                        self: this.self
                    });
                }
            }
            else {
                this.parent.resetResultPopupHtml(this, popup);
            }
        });
    },
};

export default Scratch;