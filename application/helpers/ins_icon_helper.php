<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Insuraa icon system (original artwork, drawn for Insuraa in December 2026).
 * Inventory and rules: docs/INSURAA_DESIGN_SYSTEM_VISUAL_IDENTITY_AND_SECURITY_AUDIT.md section 4.
 *
 * Grid 24 x 24 · stroke 1.75 · round caps and joins · drawn in currentColor.
 * Product icons are two-tone: shapes marked "a" are a soft fill of the same colour
 * (opacity set in insuraa-ds.css, --ins-icon-tint), so one icon works on white, sand
 * and the navy bands without a second colour. Interface icons are single-line.
 *
 *   echo ins_icon('renewal');                         // 24px, decorative (aria-hidden)
 *   echo ins_icon('policy', 20, 'Policy records');    // meaningful: role="img" + <title>
 *
 * No third-party icon set is copied here. Brand marks (WhatsApp, Google Play, App Store)
 * are not part of this set; they stay where they are, as the brands' own glyphs.
 */

if (!function_exists('ins_icon_paths')) {
    function ins_icon_paths()
    {
        static $p = null;
        if ($p !== null) {
            return $p;
        }
        $p = array(
            /* ---------------- Product icons (two-tone) ---------------- */
            // A customer record: a profile card with a person and two detail lines.
            'customer' => '<rect class="a" x="3" y="4.5" width="18" height="15" rx="3"/>'
                . '<rect x="3" y="4.5" width="18" height="15" rx="3"/><circle cx="9" cy="10.5" r="2.4"/>'
                . '<path d="M5.6 16.5c.6-1.7 1.9-2.6 3.4-2.6s2.8.9 3.4 2.6M15 10h3M15 13.5h3"/>',
            // A policy: a document with a folded corner and an approval tick.
            'policy' => '<path class="a" d="M6 4.5A1.5 1.5 0 0 1 7.5 3H14l4 4v12.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 19.5z"/>'
                . '<path d="M14 3H7.5A1.5 1.5 0 0 0 6 4.5v15A1.5 1.5 0 0 0 7.5 21h9a1.5 1.5 0 0 0 1.5-1.5V7zM14 3v4h4M9 10.5h6M9 13.5h3.5"/>'
                . '<path d="m12.8 17.3 1.3 1.3 2.4-2.6"/>',
            // A renewal: a calendar with a turning arrow.
            'renewal' => '<path class="a" d="M3 7.5A2.5 2.5 0 0 1 5.5 5h13A2.5 2.5 0 0 1 21 7.5V10H3z"/>'
                . '<rect x="3" y="5" width="18" height="16" rx="2.5"/><path d="M3 10h18M8 3v4M16 3v4"/>'
                . '<path d="M15.2 15.6a3.2 3.2 0 1 1-.9-2.6"/><path d="M14.6 11.9v1.6h-1.6"/>',
            // Commission: a rupee coin with a split marker.
            'commission' => '<circle class="a" cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="8.5"/>'
                . '<path d="M9.3 8h5.4M9.3 10.6h5.4M10.8 8a2.6 2.6 0 0 1 0 5.2H9.3l4.4 3.6"/>',
            // Agents and sub-agents: one owner over two team members.
            'team' => '<circle class="a" cx="12" cy="5.6" r="2.3"/><circle cx="12" cy="5.6" r="2.3"/>'
                . '<circle cx="5.8" cy="18.4" r="2.3"/><circle cx="18.2" cy="18.4" r="2.3"/>'
                . '<path d="M12 7.9v3.6M12 11.5H5.8v4.6M12 11.5h6.2v4.6"/>',
            // An insurance company: a building with columns.
            'insurer' => '<path class="a" d="M3.5 9.5 12 4l8.5 5.5z"/>'
                . '<path d="M3.5 9.5 12 4l8.5 5.5zM5 9.5v9M19 9.5v9M3 20.5h18M9.5 12v4.5M14.5 12v4.5"/>',
            // Business analytics: a framed bar chart.
            'analytics' => '<rect class="a" x="3" y="3" width="18" height="18" rx="3"/>'
                . '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 16.5v-4M12 16.5v-9M16 16.5V10"/>',
            // Documents: two stacked files.
            'documents' => '<rect class="a" x="4" y="7" width="12" height="14" rx="1.8"/>'
                . '<rect x="4" y="7" width="12" height="14" rx="1.8"/><path d="M8 3.5h8.5L20 7v10M7.5 12h5M7.5 15h5M7.5 18h3"/>',
            // Data protection: a shield with a lock.
            'protection' => '<path class="a" d="M12 3 19.5 6v5.5c0 4.6-3.2 8.2-7.5 9.5-4.3-1.3-7.5-4.9-7.5-9.5V6z"/>'
                . '<path d="M12 3 19.5 6v5.5c0 4.6-3.2 8.2-7.5 9.5-4.3-1.3-7.5-4.9-7.5-9.5V6z"/>'
                . '<rect x="9.4" y="11" width="5.2" height="4.4" rx="1"/><path d="M10.4 11V9.9a1.6 1.6 0 0 1 3.2 0V11"/>',
            // A message template: a chat bubble with lines of text.
            'message' => '<path class="a" d="M20 11.4a8 8 0 0 1-11.6 7.1L4 19.8l1.3-4.2A8 8 0 1 1 20 11.4z"/>'
                . '<path d="M20 11.4a8 8 0 0 1-11.6 7.1L4 19.8l1.3-4.2A8 8 0 1 1 20 11.4zM8.6 10h7M8.6 13.2h4.4"/>',
            // Family: an adult and a child.
            'family' => '<circle class="a" cx="9" cy="8" r="2.8"/><circle cx="9" cy="8" r="2.8"/><circle cx="16.6" cy="10.4" r="2"/>'
                . '<path d="M3.8 19.5c.4-3 2.5-4.9 5.2-4.9s4.8 1.9 5.2 4.9M14.6 15.2a3.6 3.6 0 0 1 2-.6c2 0 3.4 1.6 3.6 4"/>',
            // A quotation: a clipboard with a price line.
            'quotation' => '<rect class="a" x="9" y="2.6" width="6" height="3.4" rx="1"/>'
                . '<path d="M9 4.2H7A2 2 0 0 0 5 6.2v13.3a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6.2a2 2 0 0 0-2-2h-2"/>'
                . '<rect x="9" y="2.6" width="6" height="3.4" rx="1"/><path d="M8.6 10.5h6.8M8.6 13.6h6.8M8.6 16.7h3.6"/>',
            // A calendar of due dates.
            'calendar' => '<path class="a" d="M3 7.5A2.5 2.5 0 0 1 5.5 5h13A2.5 2.5 0 0 1 21 7.5V10H3z"/>'
                . '<rect x="3" y="5" width="18" height="16" rx="2.5"/><path d="M3 10h18M8 3v4M16 3v4"/>'
                . '<path d="M7.5 14h.01M12 14h.01M16.5 14h.01M7.5 17.5h.01M12 17.5h.01" stroke-width="2.4"/>',
            // AI policy extraction: a document inside scan brackets.
            'extract' => '<rect class="a" x="7.5" y="7.5" width="9" height="9" rx="1.2"/>'
                . '<path d="M4 8V5.5A1.5 1.5 0 0 1 5.5 4H8M16 4h2.5A1.5 1.5 0 0 1 20 5.5V8M20 16v2.5a1.5 1.5 0 0 1-1.5 1.5H16M8 20H5.5A1.5 1.5 0 0 1 4 18.5V16"/>'
                . '<path d="M8.5 10h7M8.5 12.5h7M8.5 15h4"/>',
            // A spreadsheet (Excel import and export).
            'sheet' => '<path class="a" d="M3 6.5A2.5 2.5 0 0 1 5.5 4h13A2.5 2.5 0 0 1 21 6.5V9H3z"/>'
                . '<rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M3 9h18M3 14.5h18M9.5 4v16"/>',
            // A reminder: a bell.
            'reminder' => '<path class="a" d="M6 16v-5a6 6 0 0 1 12 0v5l1.5 2h-15z"/>'
                . '<path d="M6 16v-5a6 6 0 0 1 12 0v5l1.5 2h-15zM10 20.5a2 2 0 0 0 4 0"/>',
            // The two apps: a phone with a policy card on screen.
            'app' => '<rect class="a" x="8.5" y="7" width="7" height="5" rx="1"/>'
                . '<rect x="6" y="2.5" width="12" height="19" rx="2.5"/><rect x="8.5" y="7" width="7" height="5" rx="1"/><path d="M11 18.5h2"/>',
            // The web platform: a monitor with a sidebar.
            'web' => '<path class="a" d="M2.5 6.5A2.5 2.5 0 0 1 5 4h3v13H5a2.5 2.5 0 0 1-2.5-2.5z"/>'
                . '<rect x="2.5" y="4" width="19" height="13" rx="2.5"/><path d="M8 4v13M8.5 21h7M12 17v4"/>',
            // Customised for you: a sliders panel.
            'customise' => '<circle class="a" cx="9" cy="8" r="2.2"/><circle class="a" cx="15" cy="16" r="2.2"/>'
                . '<path d="M4 8h2.8M11.2 8H20M4 16h8.8M17.2 16H20"/><circle cx="9" cy="8" r="2.2"/><circle cx="15" cy="16" r="2.2"/>',
            // Built in India: a location pin.
            'location' => '<path class="a" d="M19 10c0 5.5-7 11-7 11s-7-5.5-7-11a7 7 0 1 1 14 0z"/>'
                . '<path d="M19 10c0 5.5-7 11-7 11s-7-5.5-7-11a7 7 0 1 1 14 0z"/><circle cx="12" cy="10" r="2.6"/>',
            // Several insurance lines in one system: stacked layers.
            'lines' => '<path class="a" d="M12 3 2.5 8 12 13l9.5-5z"/>'
                . '<path d="M12 3 2.5 8 12 13l9.5-5zM2.5 12.5 12 17.5l9.5-5M2.5 17 12 22l9.5-5"/>',
            // A lead or enquiry: a funnel.
            'lead' => '<path class="a" d="M3.5 4.5h17l-6.5 7.8V19l-4 1.8v-8.5z"/>'
                . '<path d="M3.5 4.5h17l-6.5 7.8V19l-4 1.8v-8.5z"/>',
            // A missed date: a calendar with a cross (used on the "without" side).
            'missed' => '<rect x="3" y="5" width="18" height="16" rx="2.5"/><path d="M3 10h18M8 3v4M16 3v4M10 13.5l4 4M14 13.5l-4 4"/>',

            /* ---------------- Interface icons (single line) ---------------- */
            'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
            'check' => '<path d="M5 12.5 9.5 17 19 7"/>',
            'close' => '<path d="M18 6 6 18M6 6l12 12"/>',
            'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/>',
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'phone' => '<path d="M5 4h3.5l1.8 4.5-2.3 1.4a11 11 0 0 0 6.1 6.1l1.4-2.3L20 15.5V19a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
            'mail' => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/>',
            'play' => '<path d="M8 5.5v13l10.5-6.5z" fill="currentColor"/>',
            'upload' => '<path d="M12 16V4M7 9l5-5 5 5M4 20h16"/>',
            'download' => '<path d="M12 4v12M7 11l5 5 5-5M4 20h16"/>',
            'external' => '<path d="M14 4h6v6M20 4l-9 9M18 14v4.5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 4 18.5v-11A1.5 1.5 0 0 1 5.5 6H10"/>',
            'spark' => '<path d="M12 3.5l1.8 4.4 4.7 1.6-4.7 1.7L12 15.6l-1.8-4.4-4.7-1.7 4.7-1.6z"/><path d="M18.5 15.5l.8 1.9 1.9.7-1.9.8-.8 1.9-.8-1.9-1.9-.8 1.9-.7z"/>',
        );
        return $p;
    }
}

if (!function_exists('ins_icon')) {
    /**
     * @param string      $name  Key from ins_icon_paths().
     * @param int         $size  Pixel size (width = height).
     * @param string|null $label Accessible name. Null = decorative (hidden from screen readers).
     * @param string      $class Extra class names.
     */
    function ins_icon($name, $size = 24, $label = null, $class = '')
    {
        $paths = ins_icon_paths();
        if (!isset($paths[$name])) {
            return '';
        }
        $cls = trim('ins-i ins-i--' . $name . ' ' . $class);
        $a11y = $label === null
            ? ' aria-hidden="true" focusable="false"'
            : ' role="img" aria-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '"';
        return '<svg class="' . $cls . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24"'
            . ' fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"' . $a11y . '>'
            . ($label === null ? '' : '<title>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</title>')
            . str_replace('class="a"', 'class="a" fill="currentColor" fill-opacity=".14" stroke="none"', $paths[$name]) . '</svg>';
    }
}
