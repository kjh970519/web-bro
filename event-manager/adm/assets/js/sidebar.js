$(document).ready(function () {
  // 초기 상태: .show가 있는 서브메뉴의 토글에 active, aria-expanded 세팅
  $(".submenu.show").each(function () {
    $(this)
      .prev(".submenu-toggle")
      .addClass("active")
      .attr("aria-expanded", "true");
  });
  $(".subsubmenu.show").each(function () {
    $(this)
      .prev(".subsubmenu-toggle")
      .addClass("active")
      .attr("aria-expanded", "true");
  });

  // 1단 토글
  $(".submenu-toggle").on("click", function (e) {
    e.preventDefault();
    var $btn = $(this);
    var $submenu = $btn.next(".submenu");

    // 토글 상태 반전
    var willOpen = !$submenu.is(":visible");

    // 닫히는 동작: siblings 정리
    $btn.parent().siblings().find(".submenu").slideUp(200);
    $btn
      .parent()
      .siblings()
      .find(".submenu-toggle")
      .removeClass("active")
      .attr("aria-expanded", "false");
    $btn.parent().siblings().find(".subsubmenu").slideUp(200);
    $btn
      .parent()
      .siblings()
      .find(".subsubmenu-toggle")
      .removeClass("active")
      .attr("aria-expanded", "false");

    // 현재 토글
    $submenu.stop(true, true).slideToggle(200, function () {
      // set aria and active based on visibility after animation
      var isVisible = $submenu.is(":visible");
      $btn.toggleClass("active", isVisible);
      $btn.attr("aria-expanded", isVisible ? "true" : "false");
      // 닫힐 때 내부 subsubmenu도 닫아둔 상태 유지
      if (!isVisible) {
        $submenu.find(".subsubmenu").slideUp(0);
        $submenu
          .find(".subsubmenu-toggle")
          .removeClass("active")
          .attr("aria-expanded", "false");
      }
    });
  });

  // 2단 토글
  $(".subsubmenu-toggle").on("click", function (e) {
    e.preventDefault();
    e.stopPropagation();
    var $btn = $(this);
    var $sub = $btn.next(".subsubmenu");

    // siblings 정리
    $btn.parent().siblings().find(".subsubmenu").slideUp(200);
    $btn
      .parent()
      .siblings()
      .find(".subsubmenu-toggle")
      .removeClass("active")
      .attr("aria-expanded", "false");

    $sub.stop(true, true).slideToggle(200, function () {
      var vis = $sub.is(":visible");
      $btn.toggleClass("active", vis);
      $btn.attr("aria-expanded", vis ? "true" : "false");
    });
  });

  // ===== 사이드바 접기/펼치기 =====
  var $sidebar = $("#sidebar");
  var $content = $("#content");

  // 버튼 클릭 시 토글
  $("#sidebarToggle").on("click", function () {
    $sidebar.removeClass("no-transition");
    $sidebar.show();

    $sidebar.toggleClass("collapsed");
    $content.toggleClass("expanded");

    // 상태 저장
    if ($sidebar.hasClass("collapsed")) {
      localStorage.setItem("sidebar_state", "collapsed");
    } else {
      localStorage.setItem("sidebar_state", "expanded");
    }
  });
});
