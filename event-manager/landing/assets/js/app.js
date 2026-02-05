// GNB 스크롤 보정 로직 (최종 개선 버전)
document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', e => {
        const id = link.getAttribute('href');
        if (id.length > 1) {
            e.preventDefault();
            const target = document.querySelector(id);
            // CSS 변수에서 GNB 높이를 가져와 정확하게 보정
            const offset = parseFloat(getComputedStyle(document.body).getPropertyValue('--gnb-height'));

            if (target) {
                window.scrollTo({
                    top: target.offsetTop - offset - 1, // 1px 추가 보정으로 위치 정렬
                    behavior: 'smooth'
                });
            }
        }
    });
});