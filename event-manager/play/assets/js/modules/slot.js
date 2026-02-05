const Slot = {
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
        isSpinning: false,
        isStopping: false,
        symbols: [],
        reels: [],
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

        this.UI_SETTING.symbols = event.event_info.prize_list.map(function(row) {
            return row.image_path;
        });

        this.setGameUi(event.event_info.game_ui);

        this.setupGlobalEvents();
    },

    setupGlobalEvents: function() {
        this.handleClick();
        this.parent.updatePopupFontSize(this, this.self.querySelector(".result-popup-container"));
        this.parent.updateGameCountFont(this);
    },

    setGameUi: function(gameUi) {
        this.self.insertAdjacentHTML("beforeend", gameUi);

        this.UI_SETTING.reels = [
            { el: this.self.querySelector(".reel1 .icons"), pos:0, speed:15, loop:null },
            { el: this.self.querySelector(".reel2 .icons"), pos:0, speed:15, loop:null },
            { el: this.self.querySelector(".reel3 .icons"), pos:0, speed:15, loop:null }
        ];

        this.initFirstScreen();
    },

    initFirstScreen: function() {
        const symbols = this.UI_SETTING.symbols;
        for (let i = 0; i < 3; i++){
            this.UI_SETTING.reels[i].el.innerHTML =
                '<div class="icon"><img src="' + symbols[i] + '"></div>' +
                '<div class="icon"><img src="' + symbols[i] + '"></div>' +
                '<div class="icon"><img src="' + symbols[i] + '"></div>';
            this.UI_SETTING.reels[i].el.style.transform = "translateY(0px)";
        }
    },

    getIconHeight: function() {
        const icon = this.self.querySelector(".icon");
        return icon ? icon.offsetHeight : 100;
    },

    prepareReel: function(reel) {
        if(reel.loop !== null) clearInterval(reel.loop);
        reel.loop = null;
        let html = "";
        const symbols = this.UI_SETTING.symbols;
        for(let i=0; i < 30; i++){
            const img = symbols[Math.floor(Math.random() * symbols.length)];
            html += '<div class="icon"><img src="'+ img +'"></div>';
        }
        reel.el.innerHTML = html;
        reel.pos = 0;
        reel.el.style.transform = "translateY(0px)";
    },

    startReel: function(reel) {
        if(reel.loop !== null) return;
        const self = this;
        reel.loop = setInterval(function(){
            const iconHeight = self.getIconHeight();
            const maxScroll = iconHeight * 30;
            reel.pos -= reel.speed;
            if(reel.pos <= -maxScroll) {
                reel.pos = 0;
            }
            reel.el.style.transform = "translateY(" + reel.pos + "px)";
        }, 10);
    },

    stopReel: function(reel, finalSymbol) {
        if(reel.loop !== null) clearInterval(reel.loop);
        reel.loop = null;
        reel.el.innerHTML =
            '<div class="icon"><img src="' + finalSymbol + '"></div>' +
            '<div class="icon"><img src="' + finalSymbol + '"></div>' +
            '<div class="icon"><img src="' + finalSymbol + '"></div>';
        reel.pos = 0;
        reel.el.style.transform = "translateY(0px)";
    },

    getRandomSymbol: function() {
        return this.UI_SETTING.symbols[Math.floor(Math.random() * this.UI_SETTING.symbols.length)];
    },

    result: async function() {
        const data = await this.parent.prizeProcess(this);
        if (data && data.status === 'success') {
            let result = [];
            if(data.item_type == 'prize') {
                const prizeSymbol = this.UI_SETTING.symbols[data.item_idx - 1];
                result = [prizeSymbol, prizeSymbol, prizeSymbol];
            }
            else {
                result = [this.getRandomSymbol(), this.getRandomSymbol(), this.getRandomSymbol()];
                if(result[0]===result[1] && result[1]===result[2]) {
                    while (result[0] === result[1] && result[1] === result[2]) {
                        result[2] = this.getRandomSymbol();
                    }
                }
            }
            this.stopReel(this.UI_SETTING.reels[0], result[0]);
            setTimeout(() => { this.stopReel(this.UI_SETTING.reels[1], result[1]); }, 800);
            setTimeout(() => { this.stopReel(this.UI_SETTING.reels[2], result[2]); }, 1600);
            setTimeout(() => {
                const resultPopup = this.self.querySelector(".result-popup-container");
                if (resultPopup) {
                    setTimeout(() => {
                        this.parent.resetResultPopupHtml(this, resultPopup, data);
                    }, 500);
                }
            }, 2400);
        }
    },

    handleClick: function () {
        this.self.querySelector('.btn-start').addEventListener('click', () => {
            if (this.UI_SETTING.isSpinning) return;
            if (this.UI_SETTING.isStopping) return;

            this.UI_SETTING.isSpinning = true;

            for(let i = 0; i < 3; i++){
                this.prepareReel(this.UI_SETTING.reels[i]);
                this.startReel(this.UI_SETTING.reels[i]);
            }
        });
        this.self.querySelector('.btn-stop').addEventListener('click', () => {
            if (!this.UI_SETTING.isSpinning) return;
            if (this.UI_SETTING.isStopping) return;

            this.UI_SETTING.isStopping = true;
            this.result();
        });

        this.self.querySelector('.result-popup-container .btn-ok').addEventListener('click', (e) => {
            const popup = e.target.closest('.result-popup-container');
            this.parent.resetResultPopupHtml(this, popup);

            this.UI_SETTING.isSpinning = false;
            this.UI_SETTING.isStopping = false;
        });
    },
}

export default Slot;