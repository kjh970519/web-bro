<?
  if (!$current_path) $current_path = 'list';
?>
<div class="d-flex">
  <nav id="sidebar" class="bg-dark">
    <div class="p-3">
      <h5 class="text-white">
        <a href="<?= site_url('/') ?>" class="text-white text-decoration-none">WinPlug</a>
      </h5>
      <ul class="nav flex-column">
        <? foreach ($menu as $item) { ?>
          <li class="nav-item">
            <? if (isset($item['url'])) { ?>
              <? $is_external = filter_var($item['url'], FILTER_VALIDATE_URL); ?>
              <a class="nav-link <?= check_active($item, $current_path) ? 'active' : '' ?>"
                 href="<?= $is_external ? $item['url'] : site_url($item['url']) ?>"
                 <?= $is_external ? 'target="_blank"' : '' ?>>
                <?= $item['title'] ?>
              </a>
            <? } else { ?>
              <a class="nav-link category submenu-toggle <?= check_active($item, $current_path) ? 'active' : '' ?>"
                 href="#"
                 role="button"
                 aria-expanded="<?= check_active($item, $current_path) ? 'true' : 'false' ?>">
                <?= $item['title'] ?>
              </a>
              <ul class="submenu nav flex-column <?= check_active($item, $current_path) ? 'show' : '' ?>">
                <? foreach ($item['children'] as $child) { ?>
                  <li class="nav-item">
                    <? if (isset($child['url'])) { ?>
                      <? $is_external = filter_var($child['url'], FILTER_VALIDATE_URL); ?>
                      <a class="nav-link <?= check_active($child, $current_path) ? 'active' : '' ?>"
                         href="<?= $is_external ? $child['url'] : site_url($child['url']) ?>"
                         <?= $is_external ? 'target="_blank"' : '' ?>>
                        <?= $child['title'] ?>
                      </a>
                    <? } else { ?>
                      <a class="nav-link subsubmenu-toggle <?= check_active($child, $current_path) ? 'active' : '' ?>"
                         href="#"
                         role="button"
                         aria-expanded="<?= check_active($child, $current_path) ? 'true' : 'false' ?>">
                        <?= $child['title'] ?>
                      </a>
                      <ul class="subsubmenu nav flex-column <?= check_active($child, $current_path) ? 'show' : '' ?>">
                        <? foreach ($child['children'] as $subchild) { ?>
                          <li class="nav-item">
                            <? $is_external = filter_var($subchild['url'], FILTER_VALIDATE_URL); ?>
                            <a class="nav-link <?= check_active($subchild, $current_path) ? 'active' : '' ?>"
                               href="<?= $is_external ? $subchild['url'] : site_url($subchild['url']) ?>"
                               <?= $is_external ? 'target="_blank"' : '' ?>>
                              <?= $subchild['title'] ?>
                            </a>
                          </li>
                        <? } ?>
                      </ul>
                    <? } ?>
                  </li>
                <? } ?>
              </ul>
            <? } ?>
          </li>
        <? } ?>
      </ul>
    </div>
  </nav>
  <button id="sidebarToggle" style="height: 36px;"><i class="fas fa-bars"></i></button>
</div>
<script>
  const sidebar = document.getElementById("sidebar");
  const content = document.getElementById("content");
  const sidebarState = localStorage.getItem("sidebar_state");
      if (sidebarState === "collapsed") {
        sidebar.classList.add("collapsed", "no-transition");
        content.classList.add("expanded");
      }
    </script>
    <div class="content-wrap">
      <? if (isset($site_title)) { ?>
        <div class="mb-2" style="background-color: #f2f2f2; padding: 10px; display: flex; justify-content: space-between; align-items: center;">
            <div><span style="font-size: 18px; font-weight: 700;"><?= $site_title ?></span></div>
            <div style="display: flex;">
<?php
                    $plan_name = $this->session->userdata('plan_name') ?: 'Free';
                    $badge_colors = [
                        'Free' => 'secondary',
                        'Basic' => 'info',
                        'Pro' => 'primary',
                        'Enterprise' => 'warning'
                    ];
                    $badge_color = $badge_colors[$plan_name] ?? 'secondary';
                ?>
                <div class="me-3 d-flex align-items-center">
                    <span class="badge bg-<?= $badge_color ?>" style="font-size: 12px; padding: 6px 12px; border-radius: 20px;">
                        <i class="fas fa-crown me-1"></i><?= $plan_name ?>
                    </span>
                </div>
                <div class="me-2 d-flex" style="align-items: end;"><span class="me-1" style="font-size: 17px; font-weight: 700;"><?= $this->session->userdata('staff_name') ?></span>님</div>
                <a href="/admin/logout" class="btn btn-danger btn-sm">로그아웃</a>
            </div>
        </div>
      <? } ?>