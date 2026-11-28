<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/*
 * CodeIgniter's own 404 template, used by show_404() (CI sets the 404 status
 * itself). Public 404s are rendered by Website::render_404() -> views/404.php;
 * this fallback mirrors that design without depending on loaded helpers.
 */
$nf_base = rtrim((string) config_item('base_url'), '/') . '/';
$nf_esc = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
?><!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, follow">
<title>Page not found | Insuraa</title>
<style>
	*, *::before, *::after { box-sizing: border-box; }
	body {
		margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
		font-family: "Manrope", system-ui, -apple-system, "Segoe UI", sans-serif; color: #344054;
		background: radial-gradient(60% 60% at 100% 0%, rgba(43, 67, 155, .10), transparent 70%), #fbfbf8;
	}
	main { max-width: 620px; text-align: center; }
	.code { margin: 0 0 16px; color: #2b439b; font-size: 12.5px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
	h1 { margin: 0; color: #0f1424; font-size: 40px; font-weight: 700; letter-spacing: -.03em; line-height: 1.1; }
	.msg { margin: 16px 0 0; color: #5b6478; font-size: 17px; line-height: 1.6; }
	.msg p { margin: 0; }
	.actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 28px; }
	a { display: inline-flex; align-items: center; min-height: 50px; padding: 0 24px; border-radius: 999px; font-weight: 700; text-decoration: none; border: 1px solid #e4e7ec; color: #0f1424; background: #fff; }
	a.primary { background: #2b439b; border-color: #2b439b; color: #fff; }
	a:focus-visible { outline: 3px solid #2b439b; outline-offset: 3px; }
</style>
</head>
<body>
	<main>
		<p class="code">Error 404 · Page not found</p>
		<h1><?php echo $nf_esc(strip_tags((string) $heading)); ?></h1>
		<div class="msg"><?php echo $message; ?></div>
		<div class="actions">
			<a class="primary" href="<?php echo $nf_esc($nf_base); ?>">Go to the homepage</a>
			<a href="<?php echo $nf_esc($nf_base . 'contact-us'); ?>">Contact us</a>
		</div>
	</main>
</body>
</html>
