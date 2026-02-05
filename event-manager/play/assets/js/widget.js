(() => {
    const wp_widget = {
        setting: {
            user_key: "DEMO-USER",
            domain: window.WINPLUG_DOMAIN || (window.location.protocol + "//" + window.location.host),
        },

        // 초기화
        init: function() {
            this.setApiUrl();
            this.loadCss(`${this.setting.domain}/assets/css/common.css`);
            this.checkSetRootTag();
            this.handleClick();
        },

        // API URL 세팅
        setApiUrl: function() {
            this.setting.api = {
                get_event_info: `${this.setting.domain}/getEventInfo`,
                prize_process: `${this.setting.domain}/prizeProcess`,
            };
        },

        // .winplug-root 존재 여부 확인 후 이벤트 처리
        checkSetRootTag: function() {
            const winplug_objs = document.querySelectorAll(".winplug-root");
            return winplug_objs.length ? this.checkEventKey(winplug_objs) : false;
        },

        // 각 root 요소별 이벤트 정보 조회
        checkEventKey: async function(objs) {
            for (const obj of objs) {
                const set_data = {
                    event_key: obj.dataset.eventKey,
                    user_key: obj.dataset.userKey == this.setting.user_key ? this.getDemoUserKey() : obj.dataset.userKey,
                    device: obj.dataset.device ? obj.dataset.device : 'PC'
                };
                // call(this)로 this = wp_widget 보장
                const event_data = {
                    event_info: await this.event.getEventInfo.call(this, set_data),
                    self: obj
                }
                if (event_data.event_info.status === "success") {
                    this.event.setEvent.call(this, event_data);
                } else {
                    obj.innerHTML = event_data.event_info.msg;
                }
            }
        },

        // event 객체
        event: {
            // 일반 함수로 정의 → 호출 시 this를 wp_widget으로 bind 가능
            getEventInfo: async function(set_data) {
                const apiUrl = this.setting.api.get_event_info;

                try {
                    const response = await fetch(apiUrl, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({
                            event_key: set_data.event_key,
                            user_key: set_data.user_key,
                            device: set_data.device,
                        }),
                    });

                    if (!response.ok) {
                        const errorBody = await response.text();
                        console.error(`HTTP Error ${response.status}: ${errorBody}`);
                        return {
                            status: "error",
                            message: `서버 응답 오류 (Status: ${response.status})`,
                        };
                    }
                    const data = await response.json();
                    return data;
                } catch (error) {
                    console.error("통신 또는 데이터 처리 중 오류 발생:", error);
                    return {
                        status: "error",
                        message: `네트워크 연결 오류: ${error.message}`,
                    };
                }
            },
            setEvent: async function(event_data) {
                this.loadCss(`${this.setting.domain}/assets/css/${event_data.event_info.game_info.type}.css`);
                const module = await import(`${this.setting.domain}/assets/js/modules/${event_data.event_info.game_info.type}.js`);
                const event = module.default;
                event.init(this, event_data);
            }
        },

        // DEMO USER KEY 생성/조회
        getDemoUserKey: function() {
            const key_name = "duk";
            let demo_key = localStorage.getItem(key_name);
            if (!demo_key) {
                if (typeof crypto !== "undefined" && typeof crypto.randomUUID === "function") {
                    demo_key = crypto.randomUUID();
                } else {
                    demo_key = "temp_" + Date.now().toString(36) + Math.random().toString(36).substring(2);
                }
                localStorage.setItem(key_name, demo_key);
            }
            return demo_key;
        },

        prizeProcess: async function(child) {
            const api = this.setting.api.prize_process;

            try {
                const response = await fetch(api, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        event_key: child.EVENT_SETTING.eventKey,
                        user_key: child.USER_SETTING.userKey,
                    }),
                });

                if (!response.ok) {
                    const errorBody = await response.text();
                    console.error("HTTP Error", response.status, errorBody);
                    return;
                }

                const data = await response.json();
                if (data.status === 'success') {
                    const target = child.self.querySelector(".game-count-wrap .game-count .game-count-number");
                    if (target) {
                        child.USER_SETTING.gameCount = data.game_count;
                        target.textContent = data.game_count;
                    }
                    return data;
                }
                else {
                    const status = this.checkStatus(child);
                    if (!status) {
                        this.updatePopupFontSize(this, child.self.querySelector(".alert-popup-container"));
                        return false;
                    }
                }
            } catch (err) {
                console.error("통신 오류", err);
                return false;
            }
        },

        // CSS 동적 로드
        loadCss: function(file_path) {
            if (!document.querySelector(`link[href="${file_path}"]`)) {
                const link = document.createElement("link");
                link.rel = "stylesheet";
                link.href = file_path;
                document.head.appendChild(link);
            }
        },

        checkStatus: function(child) {
            const popup = child.self.querySelector(".alert-popup-container");
            delete popup.dataset.isCheckLogin;
            // 로그인 체크
            if (child.USER_SETTING.isCheckLogin.is_use === 'Y' && !child.USER_SETTING.isLogin) {
                if (popup) {
                    popup.dataset.isCheckLogin = JSON.stringify(child.USER_SETTING.isCheckLogin);
                    this.resetAlertPopupHtml(popup, 'login', child.USER_SETTING.isCheckLogin);
                }
                return false;
            }
            // 게임기회 체크
            else if (child.USER_SETTING.gameCount < 1) {
                if (popup) {
                    const data = {
                        type: "gamecount",
                        content: "게임기회가 없습니다.",
                    };
                    this.resetAlertPopupHtml(popup, 'gamecount');
                }
                return false;
            }
            return true;
        },

        resetAlertPopupHtml: function(popup, type = null, is_check_login = null) {
            if (type) {
                switch (type) {
                    case "login":
                        popup.querySelector(".alert-content").innerText = "로그인 후 이용해주세요.";
                        if (is_check_login.login_url) {
                            popup.querySelector(".btn-login-wrap").style.display = "block";
                        }
                        break;
                    case "gamecount":
                        popup.querySelector(".alert-content").innerText = "남은 게임 횟수가 없습니다.";
                        break;
                }
                popup.classList.add('active');
            }
            else {
                popup.querySelector(".btn-login-wrap").style.display = "none";
                popup.classList.remove('active');
            }
        },

        resetResultPopupHtml: function(child, popup, data = null) {
            if (data) {
                popup.querySelector(".result-text").innerText = (data.item_type == 'boom')? '꽝..':'당첨!';
                popup.querySelector(".result-prize-image").innerHTML = `<img src="${data.image_path}">`;
                popup.querySelector(".result-prize-content").innerHTML = data.item_content;
                popup.classList.add('active');

                this.updatePopupFontSize(child, popup);
            }
            else {
                popup.querySelector(".result-text").innerText = '';
                popup.querySelector(".result-prize-image").innerHTML = '';
                popup.querySelector(".result-prize-content").innerHTML = '';
                popup.classList.remove('active');
            }
        },

        updatePopupFontSize: function(child, popup) {
            const width = popup.offsetWidth;
            popup.style.fontSize = (width * 0.06) + 'px';

            if (!child.popupResizeObserver) {
                child.popupResizeObserver = new ResizeObserver(entries => {
                    for (let entry of entries) {
                        const w = entry.contentRect.width;
                        entry.target.style.fontSize = (w * 0.06) + 'px';
                    }
                });
            }
            child.popupResizeObserver.observe(popup);
        },
        updateGameCountFont: function(child) {
            const wrap = child.self.querySelector('.game-count-wrap');
            if (!wrap) return;

            const width = wrap.offsetWidth;
            wrap.style.fontSize = (width * 0.1) + 'px';

            child.gameCountResizeObserver = new ResizeObserver(entries => {
                for (let entry of entries) {
                    const w = entry.contentRect.width;
                    entry.target.style.fontSize = (w * 0.1) + 'px';
                }
            });
            child.gameCountResizeObserver.observe(wrap);
        },
        handleClick: function() {
            document.addEventListener('click', (e) => {
                const target = e.target;
                if (target.closest('.alert-popup-container .btn-ok')) {
                    const popup = target.closest('.alert-popup-container')
                    this.resetAlertPopupHtml(popup);
                }

                if (target.closest('.alert-popup-container .btn-login')) {
                    const popup = target.closest('.alert-popup-container')
                    const isCheckLogin = JSON.parse(popup.dataset.isCheckLogin);
                    if (isCheckLogin.page_type === 'popup') {
                        const name = 'popupWindow';
                        const option = 'width=520,height=740,left=100,top=100,scrollbars=yes,resizable=yes';
                        window.open(isCheckLogin.login_url, name, option);
                    }
                    else {  // href
                        (isCheckLogin.target === '_blank')? window.open(isCheckLogin.login_url, isCheckLogin.target) : location.href = isCheckLogin.login_url;
                    }
                    this.parent.resetAlertPopupHtml(popup);
                }
            });
        }
    };

    // DOMContentLoaded 시 초기화
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", function () {
            if (!wp_widget.__is_init__) {
                wp_widget.__is_init__ = true;
                wp_widget.init();
            }
        });
    } else {
        if (!wp_widget.__is_init__) {
            wp_widget.__is_init__ = true;
            wp_widget.init();
        }
    }
})();
