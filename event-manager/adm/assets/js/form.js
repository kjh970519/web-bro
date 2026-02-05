// form.js

// prizeIndex 변수를 HTML에서 PHP를 통해 초기화했다고 가정 (예: let prizeIndex = 2;)
if (typeof prizeIndex === 'undefined') {
    let initialPrizesCount = document.querySelectorAll('.prize-item').length;
    prizeIndex = initialPrizesCount > 0 ? initialPrizesCount : 1;
}

let deviceIndex = 0;
// 초기 로드 시 고정되지 않은(data-fixed="0") 디바이스 항목 개수를 세어 인덱스 초기화
document.querySelectorAll('#device-wrapper .device-item[data-fixed="0"]').forEach(() => {
    deviceIndex++;
});


// ==========================================================
// 0. 상품 수량 무제한 체크박스 로직 (disabled -> readonly 수정)
// ==========================================================
function setupUnlimitedCheckbox(prizeItem) {
    // 총 수량 무제한 처리
    const totalCheck = prizeItem.querySelector('.unlimited-total-check');
    const totalInput = prizeItem.querySelector('.total-cnt-field');
    const READONLY_COLOR = '#e9ecef'; // 비활성화 상태 색상

    if (totalCheck && totalInput) {
        totalCheck.addEventListener('change', function() {
            if (this.checked) {
                totalInput.value = -1;
                // 💡 readonly로 설정하여 값은 전송되게 함
                totalInput.setAttribute('readonly', 'readonly');
                totalInput.style.backgroundColor = READONLY_COLOR;
            } else {
                totalInput.value = '';
                totalInput.removeAttribute('readonly');
                totalInput.style.backgroundColor = '';
                totalInput.focus();
            }
        });

        // 초기 로드 시 상태 적용 (PHP에서 값이 넘어왔을 경우)
        if (totalCheck.checked || totalInput.value === '-1') {
            totalCheck.checked = true;
            totalInput.value = -1;
            totalInput.setAttribute('readonly', 'readonly');
            totalInput.style.backgroundColor = READONLY_COLOR;
        } else {
            totalInput.removeAttribute('readonly');
            totalInput.style.backgroundColor = '';
        }
    }

    // 일 제한 무제한 처리
    const dailyCheck = prizeItem.querySelector('.unlimited-daily-check');
    const dailyInput = prizeItem.querySelector('.daily-cnt-field');

    if (dailyCheck && dailyInput) {
        dailyCheck.addEventListener('change', function() {
            if (this.checked) {
                dailyInput.value = -1;
                // 💡 readonly로 설정하여 값은 전송되게 함
                dailyInput.setAttribute('readonly', 'readonly');
                dailyInput.style.backgroundColor = READONLY_COLOR;
            } else {
                dailyInput.value = '';
                dailyInput.removeAttribute('readonly');
                dailyInput.style.backgroundColor = '';
                dailyInput.focus();
            }
        });

        // 초기 로드 시 상태 적용
        if (dailyCheck.checked || dailyInput.value === '-1') {
            dailyCheck.checked = true;
            dailyInput.value = -1;
            dailyInput.setAttribute('readonly', 'readonly');
            dailyInput.style.backgroundColor = READONLY_COLOR;
        } else {
            dailyInput.removeAttribute('readonly');
            dailyInput.style.backgroundColor = '';
        }
    }
}


// ==========================================================
// 1. 이벤트 유형 변경 핸들러
// ==========================================================
function handleEventTypeChange() {
    const eventTypeEl = document.getElementById('event_type');
    if (!eventTypeEl) return;

    const type = eventTypeEl.value;
    const scratchResources = document.getElementById('scratch-resources');
    const rouletteResources = document.getElementById('roulette-resources');
    const sizeNotes = document.querySelectorAll('#size-notes ol');

    if (scratchResources) scratchResources.style.display = 'none';
    if (rouletteResources) rouletteResources.style.display = 'none';

    if (type === 'scratch' && scratchResources) {
        scratchResources.style.display = 'block';
    } else if (type === 'roulette' && rouletteResources) {
        rouletteResources.style.display = 'block';
    }

    sizeNotes.forEach(note => {
        const dataType = note.getAttribute('data-type');
        note.style.display = (type === 'scratch' || type === 'roulette') && (type === dataType) ? 'block' : 'none';
    });
}

// ==========================================================
// 2. 로그인 사용 여부 변경 핸들러
// ==========================================================
function handleLoginUseChange() {
    const isUseSelect = document.getElementById('is_use_select');
    if (!isUseSelect) return;

    const isUse = isUseSelect.value;
    const loginOptions = document.querySelectorAll('.login-option');
    const targetField = document.querySelector('.target-field');

    // 1. '사용 여부'에 따라 전체 로그인 옵션 표시/숨김
    loginOptions.forEach(el => {
        el.style.display = (isUse === 'Y') ? 'block' : 'none';
    });

    // 2. '사용'일 때만 페이지 이동 방식에 따른 하위 필드 제어를 실행
    if (isUse === 'Y') {
        handlePageTypeChange();
    } else {
        // '사용 안 함'일 경우, 'target-field'는 무조건 숨깁니다.
        if (targetField) targetField.style.display = 'none';
    }
}

// ==========================================================
// 3. 페이지 이동 방식 변경 핸들러
// ==========================================================
function handlePageTypeChange() {
    const pageTypeSelect = document.getElementById('page_type_select');
    const targetField = document.querySelector('.target-field');
    const isUseSelect = document.getElementById('is_use_select');

    // '사용 여부'가 'Y'일 때만 하위 제어를 수행합니다.
    if (!pageTypeSelect || !targetField || !isUseSelect || isUseSelect.value !== 'Y') {
        if (targetField) targetField.style.display = 'none';
        return;
    }

    const pageType = pageTypeSelect.value;

    // '페이지 이동 방식'이 '전환(href)'일 때만 '열기 방식'을 표시
    targetField.style.display = (pageType === 'href') ? 'block' : 'none';
}


// ==========================================================
// 4. 디바이스 추가 함수
// ==========================================================
function addDevice() {
    deviceIndex++;
    const wrapper = document.getElementById('device-wrapper');
    if (!wrapper) return;

    const deviceName = `OTHER${deviceIndex}`;

    const templateHtml = `
            <div class="device-item mb-2 border rounded p-2" data-fixed="0">
                <div class="row g-2 align-items-end">
                    <div class="col-md-2">
                        <label class="form-label">디바이스명</label>
                        <input type="text" class="form-control form-control-sm" name="size[${deviceName}][name]" value="${deviceName}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Width</label>
                        <input type="text" class="form-control form-control-sm" name="size[${deviceName}][width]" placeholder="Width (예: 500px)" required>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">삭제</label>
                        <button type="button" class="btn btn-danger btn-sm w-100 remove-device-btn">삭제</button>
                    </div>
                </div>
            </div>
        `;

    wrapper.insertAdjacentHTML('beforeend', templateHtml);
    attachDeviceDeleteEvents();
}

// ==========================================================
// 5. 동적 생성 디바이스 항목 삭제 함수
// ==========================================================
function attachDeviceDeleteEvents() {
    document.querySelectorAll('.remove-device-btn').forEach(function(btn){
        btn.onclick = null;

        btn.onclick = function(){
            const item = this.closest('.device-item');
            if (item && item.getAttribute('data-fixed') === '0') {
                item.remove();
            }
        };
    });
}

// ==========================================================
// 6. 상품 추가 함수
// ==========================================================
function addPrize() {
    const wrapper = document.getElementById('prizes-wrapper');
    const templateSelector = wrapper.querySelector('.prize-item');
    if (!templateSelector || !wrapper) {
        console.error('상품 템플릿 또는 래퍼를 찾을 수 없습니다.');
        return;
    }

    const template = templateSelector.cloneNode(true);
    const newIndex = prizeIndex;

    template.querySelectorAll('input, select').forEach(function(input){
        const existingName = input.getAttribute('name');

        if (existingName) {
            // name 속성에서 인덱스 [숫자]를 [newIndex]로 교체
            const name = existingName.replace(/prizes\[\d+\]/, `prizes[${newIndex}]`);
            input.setAttribute('name', name);

            if (input.name.indexOf('[item_idx]') !== -1) {
                input.value = newIndex + 1;
            } else if (input.name.indexOf('[item_type]') !== -1) {
                input.value = 'prize';
            }
            // 💡 무제한 체크박스 로직 (새 항목은 기본적으로 무제한으로 설정)
            else if (input.classList.contains('unlimited-total-check') || input.classList.contains('unlimited-daily-check')) {
                input.checked = true;
            } else if (input.classList.contains('total-cnt-field') || input.classList.contains('daily-cnt-field')) {
                input.value = -1;
                // 💡 readonly 설정 및 스타일 적용
                input.setAttribute('readonly', 'readonly');
                input.style.backgroundColor = '#e9ecef';
            }
            // ------------------------------------
            else if (input.name.indexOf('[percent]') !== -1) {
                input.value = 25;
            } else if (input.type === 'file') {
                input.setAttribute('required', 'required');
                input.value = '';
            } else {
                input.value = '';
            }
        }
    });

    // 기존 이미지 표시 부분 및 미리보기 제거 (수정 모드에서 복제된 경우 대비)
    template.querySelectorAll('.image-preview-container, div.mb-1').forEach(div => div.remove());

    wrapper.appendChild(template);
    prizeIndex++;

    // 새로 추가된 상품에 무제한 체크박스 리스너 적용
    setupUnlimitedCheckbox(template);

    // 🚨 새로 추가된 상품에 콜백 이벤트 리스너 연결
    setupCallbackTestEvents(template);

    attachDeleteEvents();
    reorderPrizes();

    // 새로 추가된 상품의 파일 인풋에 리스너 연결
    setupImagePreview(template.querySelector('input[type="file"][name^="prizes"]'));
}

// ==========================================================
// 7. 상품 삭제 함수
// ==========================================================
function attachDeleteEvents() {
    document.querySelectorAll('.prize-item .remove-btn').forEach(function(btn){
        btn.onclick = null;

        btn.onclick = function(){
            const item = this.closest('.prize-item');
            if (document.querySelectorAll('.prize-item').length > 1) {
                item.remove();
                reorderPrizes();
                // 삭제 후 리스너 재연결
                attachCallbackTestEvents();
            } else {
                alert('상품 항목은 최소 1개 이상 존재해야 합니다.');
            }
        };
    });
}

// ==========================================================
// 8. 상품 순서 재배치 함수 (index 및 required 보장)
// ==========================================================
function reorderPrizes() {
    let currentMaxIndex = 0;
    document.querySelectorAll('.prize-item').forEach(function(item, i){
        const index = i;
        const idxField = item.querySelector('.idx-field');
        if(idxField) idxField.value = i + 1;

        item.querySelectorAll('input, select').forEach(function(input){
            const existingName = input.getAttribute('name');

            if (existingName) {
                // name 속성의 인덱스 업데이트
                const newName = existingName.replace(/prizes\[\d+\]/, `prizes[${index}]`);
                input.setAttribute('name', newName);
            }

            // 파일 input에 required 속성 보장
            if (input.type === 'file') {
                // 기존 이미지가 있는지 확인
                const hasImage = item.querySelector('.image-preview-container') || item.querySelector('div.mb-1 > img[src^="http"]');
                if (!hasImage) {
                    input.setAttribute('required', 'required');
                } else {
                    input.removeAttribute('required');
                }
            }
        });
        currentMaxIndex = i;
    });
    // 다음 추가될 상품의 인덱스 업데이트
    prizeIndex = currentMaxIndex + 1;
}

// ==========================================================
// 9. 파일 선택 시 이미지 미리보기 기능 (Preview)
// ==========================================================
function setupImagePreview(fileInput) {
    if (!fileInput) return;

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const container = fileInput.closest('.col-2') || fileInput.closest('.col-md-3');
        if (!container) return;

        // 기존 미리보기 및 이미지 제거
        container.querySelectorAll('.image-preview-container, div.mb-1').forEach(el => el.remove());

        if (file) {
            const reader = new FileReader();

            reader.onload = function(event) {
                const previewContainer = document.createElement('div');
                previewContainer.className = 'mb-1 image-preview-container';

                const img = document.createElement('img');
                img.src = event.target.result;
                img.style.maxHeight = '40px';
                img.maxWidth = '100%';
                img.style.border = '1px solid #ccc';

                previewContainer.appendChild(img);

                // 파일 인풋 앞에 미리보기 삽입
                fileInput.before(previewContainer);

                // 파일이 선택되었으므로 required 제거
                if (fileInput.closest('.prize-item')) {
                    fileInput.removeAttribute('required');
                }
            };

            reader.readAsDataURL(file);
        } else {
            // 파일이 선택 취소되었고, 기존 이미지도 없는 경우 required 복원
            if (fileInput.closest('.prize-item')) {
                const hasImage = fileInput.closest('.prize-item').querySelector('div.mb-1');
                if (!hasImage) {
                    fileInput.setAttribute('required', 'required');
                }
            }
        }
    });
}

// ==========================================================
// 10. 모든 파일 인풋에 리스너 연결
// ==========================================================
function attachAllFileInputListeners() {
    document.querySelectorAll('.resource-group input[type="file"]').forEach(setupImagePreview);
    document.querySelectorAll('#prizes-wrapper .prize-item input[type="file"]').forEach(setupImagePreview);
}


// ==========================================================
// 11. 콜백 테스트 이벤트 연결 및 모달 제어
// ==========================================================

// 개별 경품 항목에 콜백 이벤트 리스너를 설정하는 함수 (재사용 가능)
function setupCallbackTestEvents(prizeItem) {
    const btn = prizeItem.querySelector('.callback-btn');
    if (!btn) return;

    const modal = document.getElementById('callbackTestModal');
    const callbackUrlInput = document.getElementById('callbackUrl');
    const requestDataTextarea = document.getElementById('requestData');
    const resultPre = document.getElementById('callbackResult');

    // 기존 이벤트 핸들러 제거 후 새로 바인딩 (동적 추가 시 중복 방지)
    btn.onclick = null;

    btn.addEventListener('click', function() {
        const row = this.closest('.prize-item');

        // 1. 해당 상품의 item_type을 가져옵니다.
        // select[name*="[item_type]"] 요소를 찾습니다.
        const itemTypeSelect = row.querySelector('select[name*="[item_type]"]');
        const itemType = itemTypeSelect ? itemTypeSelect.value.toLowerCase() : null; // 소문자로 변환하여 비교

        // ==========================================================
        // 🚨 핵심 수정: '꽝' (item_type이 'boom') 상태 체크 및 테스트 차단 🚨
        // ==========================================================
        if (itemType === 'boom') {
            alert("⚠️ '꽝'(BOOM) 상품은 콜백 테스트를 수행할 수 없습니다. (콜백 요청 자체가 발생하지 않아야 합니다.)");
            return; // 이벤트 핸들러 즉시 종료
        }
        // ==========================================================

        const itemIdx = row.querySelector('input[name*="[item_idx]"]').value;
        // item_value는 여전히 콜백 JSON에 포함되어야 하므로 가져옵니다.
        const itemValue = row.querySelector('input[name*="[item_value]"]').value;

        // 콜백 URL 입력 필드와 event_key를 가져옵니다.
        const eventKey = document.getElementById('event_key')?.value || 'TEST_EVENT_KEY';
        const defaultCallbackUrl = document.getElementById('callback_url')?.value || 'http://test-callback-url/api/callback';
        const userKey = 'eab5c0a6-514d-4b36-8718-3691a895e888'; // 테스트용 임시 user_key

        const simplifiedData = {
            event_key: eventKey,
            user_key: userKey,
            item_value: itemValue, // 콜백 요청 시에는 item_value를 사용
            item_idx: itemIdx,
            item_type: itemType, // 테스트 목적으로 type도 포함 가능
            timestamp: Math.floor(Date.now() / 1000)
        };

        // 모달 내 필드에 값 설정
        callbackUrlInput.value = defaultCallbackUrl;
        requestDataTextarea.value = JSON.stringify(simplifiedData, null, 4);
        resultPre.textContent = '요청을 보내면 여기에 결과가 표시됩니다.';

        // Bootstrap 모달 표시
        if (modal && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modalInstance = bootstrap.Modal.getOrCreateInstance(modal);
            modalInstance.show();
        } else {
            console.error("Callback Modal 또는 Bootstrap JS를 찾을 수 없거나 Bootstrap Modal 초기화에 실패했습니다.");
        }
    });
}

// 모든 상품 항목에 이벤트 리스너를 연결 (페이지 로드 또는 재배치 시 사용)
function attachCallbackTestEvents() {
    // 🚨 핵심 수정: type="button"으로 변경된 전송 버튼에 click 이벤트 직접 연결
    const sendBtn = document.getElementById('sendCallbackBtn');

    // 중복 바인딩 방지
    if (sendBtn && !sendBtn.dataset.clickBound) {
        sendBtn.addEventListener('click', sendCallbackRequest);
        sendBtn.dataset.clickBound = 'true';
    }

    // 모든 상품 항목에 개별적으로 이벤트 연결 (콜백 버튼 클릭 시 모달 띄우기)
    document.querySelectorAll('.prize-item').forEach(setupCallbackTestEvents);
}


// 12. 콜백 요청 전송 함수 (fetch API 기반)
async function sendCallbackRequest(e) {
    // type="button"이므로 브라우저 기본 제출 동작은 없지만, 안전을 위해 호출 가능
    e.preventDefault();

    const resultPre = document.getElementById('callbackResult');
    const callbackUrlInput = document.getElementById('callbackUrl');
    const requestDataTextarea = document.getElementById('requestData');
    const sendBtn = document.getElementById('sendCallbackBtn');

    const url = callbackUrlInput.value;
    let data;

    try {
        data = JSON.parse(requestDataTextarea.value);
    } catch (error) {
        resultPre.textContent = '오류: Request Data JSON 포맷이 잘못되었습니다.';
        return;
    }

    resultPre.textContent = '요청 전송 중...';
    sendBtn.disabled = true;
    sendBtn.textContent = '전송 중...';

    try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000); // 10초 타임아웃

        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data),
            signal: controller.signal
        });

        clearTimeout(timeoutId);

        let responseText = await response.text();
        let formattedResponse = responseText;

        // JSON 응답일 경우 예쁘게 포맷팅 시도
        try {
            const jsonResponse = JSON.parse(responseText);
            formattedResponse = JSON.stringify(jsonResponse, null, 4);
        } catch {}

        if (response.ok) {
            resultPre.innerHTML = `<strong>[STATUS: SUCCESS / HTTP ${response.status}]</strong>\n` + formattedResponse;
        } else {
            resultPre.innerHTML = `<strong>[콜백 실패]</strong>\n` + `[STATUS: ERROR / HTTP ${response.status}]\n` + formattedResponse;
        }

    } catch (error) {
        let errorMessage = error.message;
        if (error.name === 'AbortError') {
            errorMessage = '요청 타임아웃 (10초 초과)';
        }

        resultPre.innerHTML = `<strong>[네트워크/전송 오류]</strong>\n` + errorMessage;

    } finally {
        sendBtn.disabled = false;
        sendBtn.textContent = '콜백 요청 전송';
    }
}


// ==========================================================
// 이벤트 리스너 연결 (DOM 로드 후 실행)
// ==========================================================
document.addEventListener('DOMContentLoaded', function() {
    const eventTypeEl = document.getElementById('event_type');
    const isUseSelect = document.getElementById('is_use_select');
    const pageTypeSelect = document.getElementById('page_type_select');

    if(eventTypeEl) {
        handleEventTypeChange();
        eventTypeEl.addEventListener('change', handleEventTypeChange);
    }

    if(isUseSelect) {
        handleLoginUseChange();
        isUseSelect.addEventListener('change', handleLoginUseChange);
    }

    if(pageTypeSelect) {
        handlePageTypeChange();
        pageTypeSelect.addEventListener('change', handlePageTypeChange);
    }


    // 기존 상품 항목에 무제한 체크박스 리스너 적용 (readonly 로직이 포함됨)
    document.querySelectorAll('.prize-item').forEach(setupUnlimitedCheckbox);

    // 🚨 콜백 테스트 이벤트 연결 (모든 기존 항목 및 전송 버튼 포함)
    attachCallbackTestEvents();

    // 동적 항목 이벤트 연결
    attachDeleteEvents();
    attachDeviceDeleteEvents();

    // 페이지 로드 시, 수정 모드에서 상품 이미지 required 상태를 점검/조정
    reorderPrizes();

    // 모든 파일 인풋에 미리보기 리스너 연결
    attachAllFileInputListeners();
});