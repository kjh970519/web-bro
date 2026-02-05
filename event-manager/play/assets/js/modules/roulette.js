const Roulette = {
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
        area: 0,
        rCnt: 4,
        panRotate: 0,
        isTouchBtn: 0,
        prizeList: [],
        isClick: false,
    },

    init: function (parent, event) {
        this.parent = parent;
        this.self = event.self;

        this.EVENT_SETTING.eventKey = event.event_info.game_info.event_key;
        this.EVENT_SETTING.device = event.event_info.device;
        this.USER_SETTING.userKey = event.event_info.user_info.user_key;
        this.USER_SETTING.isCheckLogin = event.event_info.is_check_login;
        this.USER_SETTING.isLogin = (this.USER_SETTING.userKey === "none-user")? false:true;
        this.USER_SETTING.gameCount = event.event_info.user_info.game_count;
        this.UI_SETTING.prizeList = event.event_info.prize_list;

        this.setGameUi(event.event_info.game_ui);

        this.setupGlobalEvents();
    },

    setupGlobalEvents: function() {
        this.handleClick();
        this.parent.updatePopupFontSize(this, this.self.querySelector(".result-popup-container"));
        this.parent.updateGameCountFont(this);
    },

    setGameUi: function (gameUi) {
        this.self.insertAdjacentHTML("beforeend", gameUi);
        this.createSegments();
    },

    createSegments: function () {
        const totalItems = this.UI_SETTING.prizeList.length;
        const segmentAngle = 360 / totalItems;

        const wheel = this.self.querySelector('.roulette-wheel');
        wheel.innerHTML = '';

        this.UI_SETTING.prizeList.forEach((product, idx) => {
            const segment = document.createElement('div');
            segment.className = 'segment';
            segment.style.transform = 'rotate(' + (idx * segmentAngle) + 'deg)';

            const img = document.createElement('img');
            img.className = 'segment-text';
            img.src = product.image_path;
            img.style.position = 'absolute';
            img.style.width = '20%';
            img.style.transform = 'translate(-50%, -50%)';
            img.style.pointerEvents = 'none';

            segment.appendChild(img);
            wheel.appendChild(segment);
        });
    },

    spinRoulette: function (data) {
        const rr = data.item_idx - 1;
        const spinBase = 360 * this.UI_SETTING.rCnt;
        const pieceDeg = 360 / this.UI_SETTING.prizeList.length;
        const spinDeg = spinBase - (pieceDeg * rr);

        const spinning = [
            { transform: 'rotate(0deg)' },
            { transform: 'rotate(' + spinDeg + 'deg)' }
        ];

        const timing = {
            duration: 4700,
            iterations: 1,
            easing: 'cubic-bezier(.17,.84,.41,.99)',
            fill: 'forwards'
        };

        const board = this.self.querySelector(".board-wrap");
        const animation = board.animate(spinning, timing);

        animation.onfinish = () => {
            board.style.transform = 'translate(-50%, -50%) rotate(' + spinDeg + 'deg)';

            const resultPopup = this.self.querySelector(".result-popup-container");
            if (resultPopup) {
                setTimeout(() => {
                    this.parent.resetResultPopupHtml(this, resultPopup, data);
                }, 500);
            }
        };
    },

    result: async function() {
        if (this.UI_SETTING.isClick) return;
        this.UI_SETTING.isClick = true;
        const data = await this.parent.prizeProcess(this);
        if (data && data.status === 'success') {
            this.spinRoulette(data);
        }
    },

    handleClick: function () {
        document.querySelector('.btn-start').addEventListener('click', () => {
            this.result();
        });

        this.self.querySelector('.result-popup-container .btn-ok').addEventListener('click', (e) => {
            const popup = e.target.closest('.result-popup-container');
            this.parent.resetResultPopupHtml(this, popup);
            this.UI_SETTING.isClick = false;
        });
    },
};

export default Roulette;