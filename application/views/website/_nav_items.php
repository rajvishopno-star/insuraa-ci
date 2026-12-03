<?php
/**
 * One source for the Solutions and Features menus (desktop and mobile).
 * Each item: [slug, label, short line, icon paths, extra slugs that mark it active].
 * Labels come from application/language/<language>/common_lang.php (common.nav.*).
 *
 * Solutions = who you are / what you want to achieve. Features = what the product does.
 */
$ins_nav_solutions = [
    t_raw('common.nav.group_business') => [
        ['insurance-agent-software', t_raw('common.nav.s_agents'), t_raw('common.nav.s_agents_desc'), '<circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0"></path>', []],
        ['insurance-agency-management-software', t_raw('common.nav.s_agencies'), t_raw('common.nav.s_agencies_desc'), '<path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"></path>', []],
    ],
    t_raw('common.nav.group_line') => [
        ['life-insurance-crm-software', t_raw('common.nav.s_life'), t_raw('common.nav.s_life_desc'), '<path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z"></path>', []],
        ['health-insurance-crm-software', t_raw('common.nav.s_health'), t_raw('common.nav.s_health_desc'), '<path d="M12 5v14M5 12h14"></path>', []],
        ['motor-insurance-crm-software', t_raw('common.nav.s_motor'), t_raw('common.nav.s_motor_desc'), '<path d="M5 16l1.5-6h11L19 16M3 16h18v3H3z"></path>', []],
        ['general-insurance-agency-software', t_raw('common.nav.s_general'), t_raw('common.nav.s_general_desc'), '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>', []],
    ],
    t_raw('common.nav.group_goal') => [
        ['insurance-crm-software', t_raw('common.nav.s_crm'), t_raw('common.nav.s_crm_desc'), '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>', ['insurance-crm', 'crm-software']],
        ['insurance-renewal-management-software', t_raw('common.nav.s_renewals'), t_raw('common.nav.s_renewals_desc'), '<path d="M21 12a9 9 0 1 1-2.6-6.4M21 3v6h-6"></path>', []],
        ['insurance-commission-management-software', t_raw('common.nav.s_commission'), t_raw('common.nav.s_commission_desc'), '<path d="M6 4h12M6 9h12M6 4h4a5 5 0 0 1 0 10H6l8 7"></path>', []],
    ],
];

$ins_nav_features = [
    ['ai-policy-extraction', t_raw('common.nav.f_ai'), t_raw('common.nav.f_ai_desc'), '<path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z"></path>', []],
    ['insurance-policy-management', t_raw('common.nav.f_policy'), t_raw('common.nav.f_policy_desc'), '<path d="M6 2h9l5 5v15H6z"></path><path d="M14 2v6h6"></path>', []],
    ['insurance-whatsapp-automation', t_raw('common.nav.f_whatsapp'), t_raw('common.nav.f_whatsapp_desc'), '<path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"></path>', []],
    ['insurance-reports', t_raw('common.nav.f_reports'), t_raw('common.nav.f_reports_desc'), '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path>', ['insurance-dashboard']],
    ['insurance-agent', t_raw('common.nav.f_agent'), t_raw('common.nav.f_agent_desc'), '<rect x="7" y="2" width="10" height="20" rx="2"></rect><path d="M11 18h2"></path>', []],
    ['insurance-customer-app', t_raw('common.nav.f_customer'), t_raw('common.nav.f_customer_desc'), '<rect x="7" y="2" width="10" height="20" rx="2"></rect><path d="M10 11l2 2 3-4"></path>', []],
    ['insurance-customization', t_raw('common.nav.f_custom'), t_raw('common.nav.f_custom_desc'), '<path d="M4 7h10M18 7h2M4 17h2M10 17h10"></path><circle cx="16" cy="7" r="2"></circle><circle cx="8" cy="17" r="2"></circle>', []],
];

/** Renders one menu link. $mobile switches between the two existing link styles. */
$ins_nav_item = function ($item, $segment, $mobile = false) {
    $on = ($segment === $item[0] || in_array($segment, $item[4], true));
    $cur = ($segment === $item[0]) ? ' aria-current="page"' : '';
    $svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $item[3] . '</svg>';
    $label = htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8');
    $desc = htmlspecialchars($item[2], ENT_QUOTES, 'UTF-8');
    $href = lurl($item[0]);
    if ($mobile) {
        return '<a href="' . $href . '" class="ins-mobile-sub-link' . ($on ? ' active' : '') . '"' . $cur . '><span class="ins-mobile-sub-icon" aria-hidden="true">' . $svg . '</span>' . $label . '</a>';
    }
    return '<a href="' . $href . '" class="ins-mega-item' . ($on ? ' active' : '') . '"' . $cur . '><span class="ins-mega-icon" aria-hidden="true">' . $svg . '</span><span class="ins-mega-text"><span class="ins-mega-item-title">' . $label . '</span><span class="ins-mega-item-desc">' . $desc . '</span></span></a>';
};
