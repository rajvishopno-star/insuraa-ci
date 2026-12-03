<?php
/**
 * Runs first in <head>, before anything is drawn. If the visitor picked a language with the
 * header button (googtrans cookie, see _google_translate.php), the page stays invisible until
 * Google has translated it, so the English text never flashes. Safety: always shown after 3 s.
 * Visitors and crawlers without the cookie are not affected.
 */
?>
<style>html.gt-pending body{opacity:0!important}html.gt-reveal body{transition:opacity .2s ease}</style>
<script>(function(){try{var m=document.cookie.match(/(?:^|; )googtrans=([^;]*)/),l=m?decodeURIComponent(m[1]).split('/').pop():'';if(l&&l!=='en'){var d=document.documentElement;d.className+=' gt-pending';window.__gtSafety=setTimeout(function(){d.classList.remove('gt-pending')},3000);}}catch(e){}})();</script>
