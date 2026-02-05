// list.js - 두 번째 document.addEventListener("DOMContentLoaded", ...) 블록 내에서 수정이 이루어졌습니다.

document.addEventListener("DOMContentLoaded", function () {
  // 💡 전역 변수에서 URL 가져오기
  const toggleUrl = window.AppConfig.toggleUseYnUrl;
  const deleteBaseUrl = window.AppConfig.deleteEventUrl;

  if (!toggleUrl || !deleteBaseUrl) {
    console.error(
      "Error: AppConfig URLs (toggleUseYnUrl or deleteEventUrl) not defined in the HTML."
    );
    return;
  } // 1. 사용유무 토글 핸들러

  const toggleSwitches = document.querySelectorAll(".use-yn-toggle");

  toggleSwitches.forEach(function (toggle) {
    toggle.addEventListener("change", function () {
      const eventKey = this.getAttribute("data-event-key");
      const newUseYn = this.checked ? "Y" : "N";
      const self = this;

      const formData = new FormData();
      formData.append("event_key", eventKey);
      formData.append("use_yn", newUseYn); // 💡 전역 변수 toggleUrl 사용

      fetch(toggleUrl, {
        method: "POST",
        body: formData,
      })
        .then((response) => {
          if (!response.ok) {
            throw new Error("네트워크 응답이 올바르지 않습니다.");
          }
          return response.json();
        })
        .then((response) => {
          if (response.success) {
            // Success handling
            // 여기에 성공 시 UI 업데이트 로직 (예: 메시지 표시)을 추가할 수 있습니다.
          } else {
            alert("상태 변경에 실패했습니다: " + response.message);
            self.checked = !self.checked; // 상태 되돌리기
          }
        })
        .catch((error) => {
          console.error("Fetch Error:", error);
          alert("서버와 통신하는 중 오류가 발생했습니다: " + error.message);
          self.checked = !self.checked; // 상태 되돌리기
        });
    });
  }); // 2. 삭제 버튼 핸들러

  const deleteButtons = document.querySelectorAll(".delete-event-btn");

  deleteButtons.forEach(function (button) {
    button.addEventListener("click", function (e) {
      e.preventDefault();
      const eventKey = this.getAttribute("data-event-key");

      if (
        confirm(
          "정말로 이 이벤트(Key: " +
            eventKey +
            ")를 삭제하시겠습니까? 이 작업은 되돌릴 수 없습니다."
        )
      ) {
        // 💡 전역 변수 deleteBaseUrl 사용
        window.location.href = deleteBaseUrl + "?event_key=" + eventKey;
      }
    });
  }); // 3. 상품 현황 보기 버튼 클릭 시 토글 기능

  const summaryButtons = document.querySelectorAll(".view-prize-summary-btn");

  summaryButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      const eventKey = this.getAttribute("data-event-key");
      const summaryRow = document.getElementById("prize-summary-" + eventKey);
      const eventRow = this.closest(".event-row");

      if (summaryRow) {
        if (summaryRow.style.display === "none") {
          summaryRow.style.display = "table-row";
          eventRow.classList.add("table-info");
          this.textContent = "현황 닫기";
          this.classList.replace("btn-info", "btn-secondary");
        } else {
          summaryRow.style.display = "none";
          eventRow.classList.remove("table-info");
          this.textContent = "현황 보기";
          this.classList.replace("btn-secondary", "btn-info");
        }
      }
    });
  });
});

// 두 번째 DOMContentLoaded 블록 (모달 관련 로직)
document.addEventListener("DOMContentLoaded", function () {
  const modalElement = document.getElementById("installCodeModal");
  const deviceButtonsContainer = document.getElementById("device-buttons");
  const codePreview = document.getElementById("code-preview");
  const modalTitleSpan = document.getElementById("modal-event-title");
  const copyMessage = document.getElementById("copy-message"); // **전역적으로 사용할 eventKey 변수**
  let currentEventKey = null; // 모달이 닫힐 때 메시지 숨기기 및 초기화

  if (modalElement) {
    modalElement.addEventListener("hidden.bs.modal", function () {
      copyMessage.style.display = "none";
      codePreview.textContent = "";
      modalTitleSpan.textContent = "";
      deviceButtonsContainer.innerHTML = "";
      currentEventKey = null; // 초기화
    });
  } // "설치 코드" 버튼 클릭 시

  document.querySelectorAll(".install-code-btn").forEach((button) => {
    button.addEventListener("click", function () {
      const eventKey = this.getAttribute("data-event-key"); // **eventKey를 currentEventKey에 저장**
      currentEventKey = eventKey;
      const eventRow = document.querySelector(
        `.event-row[data-event-key="${eventKey}"]`
      ); // data-resources 속성은 list.php에서 JSON 인코딩되어 전달됩니다.
      const resourcesJson = eventRow
        ? eventRow.getAttribute("data-resources")
        : null;
      const eventTitle = eventRow ? eventRow.children[2].textContent : "N/A";

      modalTitleSpan.textContent = eventTitle;
      let resources = {};

      console.log("--- Install Code Modal Open ---");

      if (!resourcesJson) {
        codePreview.textContent = "❌ 이벤트 리소스 데이터를 찾을 수 없습니다.";
        return;
      }

      try {
        // 이중 인코딩에 대비하여 안전하게 파싱을 시도합니다.
        resources = JSON.parse(resourcesJson);

        if (typeof resources === "string") {
          console.log(
            "Detected nested JSON string. Attempting second parse..."
          );
          resources = JSON.parse(resources);
        }

        console.log("Parsed Resources Object:", resources);
      } catch (e) {
        console.error("Failed to parse resources JSON:", e);
        codePreview.textContent =
          "❌ 이벤트 리소스 데이터를 가져오는 데 실패했습니다. JSON 형식을 확인해주세요.";
        return;
      } // resources.size 객체에서 디바이스 키를 가져옵니다.

      const deviceSizes = resources.size || {};
      const deviceKeys = Object.keys(deviceSizes);

      console.log("Device Keys Found:", deviceKeys); // 1. 디바이스 버튼 생성 및 추가

      deviceButtonsContainer.innerHTML = "";

      if (deviceKeys.length === 0) {
        codePreview.textContent =
          "선택 가능한 디바이스 리소스(PC, MOBILE 등)가 resources.size 객체에 없습니다. 리소스 설정을 확인해주세요.";
        return;
      }

      deviceKeys.forEach((deviceKey) => {
        const btn = document.createElement("button");
        btn.type = "button";
        btn.className = "btn btn-outline-primary btn-sm copy-code-trigger";
        btn.textContent = deviceKey;
        btn.setAttribute("data-device-key", deviceKey); // **eventKey를 버튼 데이터 속성으로 전달하여 handleCopyCode에서 사용할 수 있게 함**
        btn.setAttribute("data-event-key", eventKey); // 버튼 클릭 이벤트 핸들러 추가

        btn.addEventListener("click", handleCopyCode);
        deviceButtonsContainer.appendChild(btn);
      }); // 2. 초기 코드 미리보기 설정 (첫 번째 키 사용)

      const firstDeviceKey = deviceKeys[0];
      if (firstDeviceKey) {
        // 초기값으로 첫 번째 디바이스 코드를 미리 보여줍니다.
        // **currentEventKey를 사용하여 generateInstallCode 호출**
        const initialCode = generateInstallCode(
          firstDeviceKey,
          currentEventKey
        );
        codePreview.textContent = initialCode; // 첫 번째 버튼을 자동으로 활성화

        const firstButton = document.querySelector(
          `.copy-code-trigger[data-device-key="${firstDeviceKey}"]`
        );
        if (firstButton) {
          firstButton.classList.remove("btn-outline-primary");
          firstButton.classList.add("btn-primary");
        }
      }
    });
  });
  /**
   * 설치 코드 문자열을 생성합니다.
   * @param {string} deviceKey - 'PC', 'MOBILE' 등의 디바이스 키
   * @param {string} eventKey - 이벤트 키 (siteKey 대신 사용)
   * @returns {string} 복사할 HTML 코드
   */

  function generateInstallCode(deviceKey, eventKey) {
    // const siteKey = "10003"; // <-- 삭제됨
    const userKeyPlaceholder = "{회원고유값으로 변경해주세요}"; // 템플릿 리터럴을 사용하여 HTML 코드 생성 // **siteKey 대신 eventKey 사용**

    const divCode = `<div class="winplug-root" data-event-key="${eventKey}" data-user-key="${userKeyPlaceholder}" data-device="${deviceKey}"></div>`;
    const scriptCode = `<script type="module" src="https://play.winplug.com/assets/js/widget.js"></script>`; // 안내 문구에 맞춰 div와 script를 분리하여 표시합니다.

    return `${divCode}\n\n\n${scriptCode}`;
  }
  /**
   * 코드 복사 이벤트 핸들러
   */

  function handleCopyCode() {
    const deviceKey = this.getAttribute("data-device-key"); // **버튼의 data-event-key 속성에서 eventKey 가져오기**
    const eventKey = this.getAttribute("data-event-key"); // **eventKey를 generateInstallCode 함수에 전달**
    const codeToCopy = generateInstallCode(deviceKey, eventKey); // 미리보기 업데이트

    codePreview.textContent = codeToCopy; // 이전 활성화된 버튼 비활성화

    document.querySelectorAll(".copy-code-trigger").forEach((btn) => {
      btn.classList.remove("btn-primary");
      btn.classList.add("btn-outline-primary");
    }); // 현재 버튼 활성화

    this.classList.remove("btn-outline-primary");
    this.classList.add("btn-primary"); // 텍스트를 클립보드에 복사

    if (navigator.clipboard) {
      navigator.clipboard
        .writeText(codeToCopy)
        .then(() => {
          showCopyMessage(deviceKey);
        })
        .catch((err) => {
          console.error("클립보드 복사 실패 (clipboard API):", err); // 대안: execCommand 사용 (iframe 환경 대응)
          copyToClipboardFallback(codeToCopy, deviceKey);
        });
    } else {
      // 대안: execCommand 사용 (구형 브라우저 또는 iframe 환경 대응)
      copyToClipboardFallback(codeToCopy, deviceKey);
    }
  }
  /**
   * 클립보드 복사 대체 로직 (document.execCommand 사용)
   */

  function copyToClipboardFallback(text, deviceKey) {
    const tempTextarea = document.createElement("textarea");
    tempTextarea.value = text;
    tempTextarea.style.position = "fixed"; // 화면에서 보이지 않도록 고정
    tempTextarea.style.opacity = "0";
    document.body.appendChild(tempTextarea); // 텍스트 선택 및 복사 명령 실행

    tempTextarea.focus();
    tempTextarea.select();

    try {
      document.execCommand("copy");
      showCopyMessage(deviceKey);
    } catch (err) {
      console.error("클립보드 복사 실패 (execCommand):", err); // 사용자에게 직접 복사하도록 안내하는 메시지 표시 (필요 시)
    }

    document.body.removeChild(tempTextarea);
  }
  /**
   * 복사 성공 메시지 표시
   */

  function showCopyMessage(deviceKey) {
    copyMessage.textContent = `✅ ${deviceKey}용 설치 코드가 클립보드에 복사되었습니다.`;
    copyMessage.style.display = "block";
    setTimeout(() => {
      copyMessage.style.display = "none";
    }, 3000);
  }
});
