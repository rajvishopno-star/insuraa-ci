<?php
$segment = $this->uri->segment(1);

include __DIR__ . '/_nav_items.php';

$ins_slugs = function ($items) {
    $out = [];
    foreach ($items as $item) {
        $out = array_merge($out, [$item[0]], $item[4]);
    }
    return $out;
};
$is_solution_active = in_array($segment, array_merge(['solutions'], $ins_slugs(array_merge(...array_values($ins_nav_solutions)))), true);
$is_features_active = in_array($segment, array_merge(['features'], $ins_slugs($ins_nav_features)), true);
$is_resources_active = in_array($segment, ['blog', 'blogs', 'about-us'], true);
?>

<div class="ins-header-wrap" id="insHeaderWrap">
    <!-- Top Announcement Bar -->
    <div class="ins-topbar">
        <a href="<?php echo lurl('book-demo'); ?>" class="ins-topbar-link">
            <span class="ins-topbar-sparkle" aria-hidden="true">✨</span>
            <span class="ins-topbar-text">
                <b><?php echo t('common.top.title'); ?></b><span class="ins-topbar-desc"><?php echo t('common.top.desc'); ?></span>
            </span>
            <span class="ins-topbar-cta"><?php echo t('common.top.cta'); ?></span>
        </a>
    </div>

    <!-- Main Sticky Glassmorphic Header -->
    <header class="header-area ins-header sticky-nav" id="insHeader">
        <div class="ins-nav-container">
            <a class="ins-brand header_logo" href="<?php echo lurl(''); ?>" aria-label="<?php echo t('common.nav.home_aria'); ?>">
                <img class="main_logo"
                    src="<?= !empty($setting['header_logo']) ? base_url($setting['header_logo']) : base_url('assets/insuraa.png'); ?>"
                    alt="Insuraa" width="118" height="34">
            </a>

            <nav class="ins-nav" aria-label="<?php echo t('common.nav.main_aria'); ?>">
                <div class="ins-dropdown-item" data-ins-dropdown="0">
                    <button type="button"
                        class="ins-nav-link <?php echo $is_features_active ? 'active' : ''; ?>"
                        aria-expanded="false" aria-controls="insMenuFeatures">
                        <span><?php echo t('common.nav.features'); ?></span>
                        <svg class="ins-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>
                    <div class="ins-mega-menu" id="insMenuFeatures">
                        <div class="ins-mega-card">
                            <div class="ins-mega-body">
                                <div class="ins-mega-col-title"><?php echo t('common.nav.what_title'); ?></div>
                                <div class="ins-mega-grid">
                                    <?php foreach ($ins_nav_features as $item) echo $ins_nav_item($item, $segment); ?>
                                </div>
                            </div>
                            <a href="<?php echo lurl('features'); ?>" class="ins-mega-footer">
                                <span><?php echo t('common.nav.all_features'); ?></span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="ins-dropdown-item" data-ins-dropdown="1">
                    <button type="button"
                        class="ins-nav-link <?php echo $is_solution_active ? 'active' : ''; ?>"
                        aria-expanded="false" aria-controls="insMenuSolutions">
                        <span><?php echo t('common.nav.solutions'); ?></span>
                        <svg class="ins-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>
                    <div class="ins-mega-menu ins-mega-menu--solutions" id="insMenuSolutions">
                        <div class="ins-mega-card">
                            <div class="ins-mega-body ins-mega-body--cols-3">
                                <?php foreach ($ins_nav_solutions as $group => $items): ?>
                                    <div>
                                        <div class="ins-mega-col-title"><?php echo htmlspecialchars($group, ENT_QUOTES, 'UTF-8'); ?></div>
                                        <div class="ins-mega-grid ins-mega-grid--single">
                                            <?php foreach ($items as $item) echo $ins_nav_item($item, $segment); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <a href="<?php echo lurl('solutions'); ?>" class="ins-mega-footer">
                                <span><?php echo t('common.nav.all_solutions'); ?></span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="<?php echo lurl('pricing'); ?>"
                    class="ins-nav-link <?php echo ($segment == 'pricing') ? 'active' : ''; ?>"><?php echo t('common.nav.pricing'); ?></a>

                <a href="<?php echo lurl('happy-clients'); ?>"
                    class="ins-nav-link <?php echo ($segment == 'happy-clients') ? 'active' : ''; ?>"><?php echo t('common.nav.customers'); ?></a>

                <div class="ins-dropdown-item" data-ins-dropdown="2">
                    <button type="button"
                        class="ins-nav-link <?php echo $is_resources_active ? 'active' : ''; ?>"
                        aria-expanded="false"
                        aria-haspopup="menu">
                        <span><?php echo t('common.nav.resources'); ?></span>
                        <svg class="ins-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>

                    <div class="ins-mega-menu ins-mega-menu--resources" role="menu">
                        <div class="ins-mega-card">
                            <div class="ins-mega-body">
                                <div class="ins-mega-col-title"><?php echo t('common.nav.learn'); ?></div>
                                <div class="ins-mega-grid ins-mega-grid--single">
                                    <a href="<?php echo lurl('blog'); ?>"
                                        class="ins-mega-item <?php echo ($segment == 'blog' || $segment == 'blogs') ? 'active' : ''; ?>"
                                        role="menuitem">
                                        <span class="ins-mega-icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                            </svg>
                                        </span>
                                        <span class="ins-mega-text">
                                            <span class="ins-mega-item-title"><?php echo t('common.nav.blog'); ?></span>
                                            <span class="ins-mega-item-desc"><?php echo t('common.nav.blog_desc'); ?></span>
                                        </span>
                                    </a>

                                    <a href="<?php echo lurl('about-us'); ?>"
                                        class="ins-mega-item <?php echo ($segment == 'about-us') ? 'active' : ''; ?>"
                                        role="menuitem">
                                        <span class="ins-mega-icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                            </svg>
                                        </span>
                                        <span class="ins-mega-text">
                                            <span class="ins-mega-item-title"><?php echo t('common.nav.about'); ?></span>
                                            <span class="ins-mega-item-desc"><?php echo t('common.nav.about_desc'); ?></span>
                                        </span>
                                    </a>

                                    <a href="<?php echo lurl('faq'); ?>"
                                        class="ins-mega-item"
                                        role="menuitem">
                                        <span class="ins-mega-icon" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                            </svg>
                                        </span>
                                        <span class="ins-mega-text">
                                            <span class="ins-mega-item-title"><?php echo t('common.nav.faq'); ?></span>
                                            <span class="ins-mega-item-desc"><?php echo t('common.nav.faq_desc'); ?></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Desktop Right Actions -->
            <div class="ins-nav-right">
                <?php $this->load->view('website/_lang_switcher', array('ls_variant' => 'desktop')); ?>
                <a href="<?php echo lurl('contact-us'); ?>"
                    class="ins-nav-text-link <?php echo ($segment == 'contact-us') ? 'active' : ''; ?>"><?php echo t('common.nav.contact'); ?></a>

                <a href="<?php echo lurl('distribution-partner'); ?>"
                    class="ins-btn-outline"><?php echo t('common.nav.partner'); ?></a>

                <a href="<?php echo lurl('book-demo'); ?>"
                    class="ins-btn-demo <?php echo ($segment == 'book-demo') ? 'active' : ''; ?>">
                    <span><?php echo t('common.nav.book_demo'); ?></span>
                    <span class="ins-btn-demo-arrow" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 6l6 6-6 6"></path>
                        </svg>
                    </span>
                </a>
            </div>

            <!-- Mobile / Tablet Right Actions -->
            <div class="ins-mobile-controls">
                <a href="<?php echo lurl('book-demo'); ?>"
                    class="ins-btn-demo ins-mobile-bar-cta">
                    <span><?php echo t('common.nav.book_demo'); ?></span>
                </a>
                <button type="button"
                    class="ins-mobile-toggle"
                    id="insMobileToggle"
                    aria-label="<?php echo t('common.nav.open_menu'); ?>"
                    aria-expanded="false">
                    <svg id="insIconOpen" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M3 6h18M3 12h18M3 18h18"></path>
                    </svg>
                    <svg id="insIconClose" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" style="display:none;">
                        <path d="M18 6 6 18M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div class="ins-mobile-drawer" id="insMobileDrawer">
            <nav class="ins-mobile-nav" aria-label="<?php echo t('common.nav.mobile_aria'); ?>">
                <?php $this->load->view('website/_lang_switcher', array('ls_variant' => 'mobile')); ?>
                <div>
                    <button type="button"
                        class="ins-mobile-accordion-btn"
                        data-ins-mobile-acc="features"
                        aria-controls="insMobileFeatures"
                        aria-expanded="false">
                        <span><?php echo t('common.nav.features'); ?></span>
                        <svg class="ins-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>
                    <div class="ins-mobile-sub" id="insMobileFeatures" data-ins-mobile-panel="features">
                        <?php foreach ($ins_nav_features as $item) echo $ins_nav_item($item, $segment, true); ?>
                        <a href="<?php echo lurl('features'); ?>" class="ins-mobile-sub-all"><?php echo t('common.nav.all_features'); ?> →</a>
                    </div>
                </div>

                <div>
                    <button type="button"
                        class="ins-mobile-accordion-btn"
                        data-ins-mobile-acc="solutions"
                        aria-controls="insMobileSolutions"
                        aria-expanded="false">
                        <span><?php echo t('common.nav.solutions'); ?></span>
                        <svg class="ins-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>
                    <div class="ins-mobile-sub" id="insMobileSolutions" data-ins-mobile-panel="solutions">
                        <?php foreach ($ins_nav_solutions as $group => $items): ?>
                            <div class="ins-mobile-sub-label"><?php echo htmlspecialchars($group, ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php foreach ($items as $item) echo $ins_nav_item($item, $segment, true); ?>
                        <?php endforeach; ?>
                        <a href="<?php echo lurl('solutions'); ?>" class="ins-mobile-sub-all"><?php echo t('common.nav.all_solutions'); ?> →</a>
                    </div>
                </div>

                <a href="<?php echo lurl('pricing'); ?>"
                    class="ins-mobile-link <?php echo ($segment == 'pricing') ? 'active' : ''; ?>"><?php echo t('common.nav.pricing'); ?></a>

                <a href="<?php echo lurl('happy-clients'); ?>"
                    class="ins-mobile-link <?php echo ($segment == 'happy-clients') ? 'active' : ''; ?>"><?php echo t('common.nav.customers'); ?></a>

          

                <a href="<?php echo lurl('distribution-partner'); ?>"
                    class="ins-mobile-link <?php echo ($segment == 'distribution-partner') ? 'active' : ''; ?>"><?php echo t('common.nav.partner'); ?></a>

                <a href="<?php echo lurl('contact-us'); ?>"
                    class="ins-mobile-link <?php echo ($segment == 'contact-us') ? 'active' : ''; ?>"><?php echo t('common.nav.contact'); ?></a>

                <div class="ins-mobile-actions">
                    <a href="<?php echo lurl('book-demo'); ?>"
                        class="ins-btn-demo"
                        data-ins-close-drawer>
                        <span><?php echo t('common.nav.book_demo'); ?></span>
                        <span class="ins-btn-demo-arrow" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </span>
                    </a>
                    <a href="<?php echo lurl('distribution-partner'); ?>" class="ins-btn-outline"><?php echo t('common.nav.partner'); ?></a>
                </div>
            </nav>
        </div>
    </header>
</div>

<script>
    (function () {
        "use strict";

        var header = document.getElementById('insHeader');
        var mainNav = header ? header.querySelector('nav.ins-nav') : null;
        var dropdowns = mainNav ? Array.prototype.slice.call(mainNav.querySelectorAll('.ins-dropdown-item')) : [];
        var openIndex = -1;
        var closeTimer = null;

        function onScrollHeader() {
            if (!header) return;
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        }
        window.addEventListener('scroll', onScrollHeader, { passive: true });
        onScrollHeader();

        function setMenu(index) {
            if (index === openIndex) return;
            dropdowns.forEach(function (wrap, i) {
                var btn = wrap.querySelector('button.ins-nav-link');
                var isOpen = i === index;
                wrap.classList.toggle('is-open', isOpen);
                if (btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
            openIndex = index;
        }

        dropdowns.forEach(function (wrap, i) {
            var btn = wrap.querySelector('button.ins-nav-link');
            wrap.addEventListener('mouseenter', function () {
                clearTimeout(closeTimer);
                setMenu(i);
            });
            wrap.addEventListener('mouseleave', function () {
                closeTimer = setTimeout(function () { setMenu(-1); }, 140);
            });
            if (btn) {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    setMenu(openIndex === i ? -1 : i);
                });
            }
            wrap.addEventListener('focusout', function (e) {
                if (openIndex === i && e.relatedTarget && !wrap.contains(e.relatedTarget)) setMenu(-1);
            });
            wrap.querySelectorAll('.ins-mega-menu a').forEach(function (link) {
                link.addEventListener('click', function () {
                    setMenu(-1);
                });
            });
        });

        document.addEventListener('mousedown', function (e) {
            if (openIndex !== -1 && mainNav && !mainNav.contains(e.target)) {
                setMenu(-1);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                var openWrap = dropdowns[openIndex];
                if (openWrap && openWrap.contains(document.activeElement)) {
                    openWrap.querySelector('button.ins-nav-link').focus();
                }
                setMenu(-1);
                if (mobileOpen) setMobileOpen(false);
            }
        });

        /* Mobile Drawer */
        var mobileToggle = document.getElementById('insMobileToggle');
        var mobileDrawer = document.getElementById('insMobileDrawer');
        var iconOpen = document.getElementById('insIconOpen');
        var iconClose = document.getElementById('insIconClose');
        var mobileOpen = false;

        function setMobileOpen(next) {
            mobileOpen = !!next;
            if (mobileDrawer) mobileDrawer.classList.toggle('is-open', mobileOpen);
            if (mobileToggle) {
                mobileToggle.setAttribute('aria-expanded', mobileOpen ? 'true' : 'false');
                mobileToggle.setAttribute('aria-label', mobileOpen ? <?php echo json_encode(t_raw('common.nav.close_menu'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?> : <?php echo json_encode(t_raw('common.nav.open_menu'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>);
            }
            if (iconOpen && iconClose) {
                iconOpen.style.display = mobileOpen ? 'none' : 'block';
                iconClose.style.display = mobileOpen ? 'block' : 'none';
            }
            document.body.style.overflow = mobileOpen ? 'hidden' : '';
        }

        if (mobileToggle && mobileDrawer) {
            mobileToggle.addEventListener('click', function () {
                setMobileOpen(!mobileOpen);
            });

            mobileDrawer.querySelectorAll('[data-ins-mobile-acc]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var key = btn.getAttribute('data-ins-mobile-acc');
                    var isCurrentlyOpen = btn.getAttribute('aria-expanded') === 'true';
                    mobileDrawer.querySelectorAll('[data-ins-mobile-acc]').forEach(function (otherBtn) {
                        var otherKey = otherBtn.getAttribute('data-ins-mobile-acc');
                        var panel = mobileDrawer.querySelector('[data-ins-mobile-panel="' + otherKey + '"]');
                        var openThis = (!isCurrentlyOpen && otherKey === key);
                        otherBtn.setAttribute('aria-expanded', openThis ? 'true' : 'false');
                        if (panel) panel.classList.toggle('is-open', openThis);
                    });
                });
            });

            mobileDrawer.querySelectorAll('[data-ins-close-drawer]').forEach(function (el) {
                el.addEventListener('click', function () {
                    setMobileOpen(false);
                });
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024 && mobileOpen) {
                    setMobileOpen(false);
                }
            });
        }
    })();
</script>