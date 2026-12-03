<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Website language helpers (English, Gujarati, Hindi).
 *
 * Settings: application/config/i18n.php. Prefix handling: application/core/MY_URI.php.
 * Strings: application/language/{english,gujarati,hindi}/*_lang.php, keys such as
 * 'common.nav.pricing'. English is the source; other languages overlay it, so a
 * missing translation shows the English text (the key check script reports it).
 *
 * For English pages every function here returns exactly what the site produced
 * before languages existed (base_url(), current_url(), no hreflang).
 */

if ( ! function_exists('i18n_config'))
{
	/**
	 * @param	string|null	$key	'languages', 'status', 'pages' or 'default'
	 * @return	mixed
	 */
	function i18n_config($key = NULL)
	{
		static $cfg = NULL;

		if ($cfg === NULL)
		{
			$CI =& get_instance();
			$CI->config->load('i18n', TRUE, TRUE);
			$cfg = $CI->config->item('i18n');
			if ( ! is_array($cfg))
			{
				$cfg = array();
			}
			$cfg += array(
				'default'   => 'en',
				'languages' => array('en' => array('label' => 'English', 'hreflang' => 'en-IN', 'html_lang' => 'en-IN', 'og_locale' => 'en_IN', 'idiom' => 'english')),
				'status'    => array(),
				'pages'     => array(),
			);
		}

		if ($key === NULL)
		{
			return $cfg;
		}

		return isset($cfg[$key]) ? $cfg[$key] : NULL;
	}
}

if ( ! function_exists('i18n_lang'))
{
	/**
	 * Language code of the current request ('en', 'gu' or 'hi').
	 *
	 * @return	string
	 */
	function i18n_lang()
	{
		$CI =& get_instance();
		$default = i18n_config('default');

		if (isset($CI->uri->lang_code) && $CI->uri->lang_code !== '' && i18n_language($CI->uri->lang_code) !== NULL)
		{
			return $CI->uri->lang_code;
		}

		return $default;
	}
}

if ( ! function_exists('i18n_language'))
{
	/**
	 * Settings for one language, or NULL if unknown.
	 *
	 * @param	string|null	$code	Defaults to the current language
	 * @return	array|null
	 */
	function i18n_language($code = NULL)
	{
		$code = ($code === NULL) ? i18n_lang() : $code;
		$languages = i18n_config('languages');

		return isset($languages[$code]) ? $languages[$code] : NULL;
	}
}

if ( ! function_exists('i18n_status'))
{
	/**
	 * 'live' for the default language; 'off', 'preview' or 'live' for others.
	 *
	 * @param	string	$code
	 * @return	string
	 */
	function i18n_status($code)
	{
		if ($code === i18n_config('default'))
		{
			return 'live';
		}

		$status = i18n_config('status');

		return isset($status[$code]) && in_array($status[$code], array('off', 'preview', 'live'), TRUE)
			? $status[$code]
			: 'off';
	}
}

if ( ! function_exists('i18n_has_page'))
{
	/**
	 * Whether a page exists in a language and that language is switched on.
	 *
	 * @param	string	$code
	 * @param	string	$uri	URI string without prefix ('' = homepage)
	 * @return	bool
	 */
	function i18n_has_page($code, $uri)
	{
		if ($code === i18n_config('default'))
		{
			return TRUE;
		}

		if (i18n_status($code) === 'off')
		{
			return FALSE;
		}

		$pages = i18n_config('pages');
		$uri = trim((string) $uri, '/');

		return isset($pages[$code]) && is_array($pages[$code]) && in_array($uri, $pages[$code], TRUE);
	}
}

if ( ! function_exists('i18n_is_indexable'))
{
	/**
	 * FALSE on /gu/ and /hi/ pages while that language is in 'preview'.
	 *
	 * @return	bool
	 */
	function i18n_is_indexable()
	{
		return i18n_status(i18n_lang()) === 'live';
	}
}

if ( ! function_exists('lurl'))
{
	/**
	 * Language-aware base_url(). On English pages it is exactly base_url().
	 * On a Gujarati or Hindi page it returns the /gu/ or /hi/ URL if that page
	 * is translated, otherwise the English URL (no redirect hop).
	 *
	 * @param	string		$path	'features', 'contact-us?plan=1', 'features#ai', '' for home
	 * @param	string|null	$code	Defaults to the current language
	 * @return	string
	 */
	function lurl($path = '', $code = NULL)
	{
		$code = ($code === NULL) ? i18n_lang() : $code;
		$path = (string) $path;

		if ($code === i18n_config('default'))
		{
			return base_url($path);
		}

		// Page part only (no query string or fragment) decides availability.
		$page = trim(preg_replace('/[?#].*$/', '', $path), '/');

		if ( ! i18n_has_page($code, $page))
		{
			return base_url($path);
		}

		$CI =& get_instance();

		return $CI->config->slash_item('base_url').$code.'/'.ltrim($path, '/');
	}
}

if ( ! function_exists('i18n_current_url'))
{
	/**
	 * Self-referencing URL of the current page (for canonical and og:url).
	 * English: exactly current_url(). Other languages: the /gu/ or /hi/ URL.
	 *
	 * @param	string|null	$code	Another language's URL for this page
	 * @return	string
	 */
	function i18n_current_url($code = NULL)
	{
		$current = i18n_lang();
		$code = ($code === NULL) ? $current : $code;

		if ($code === i18n_config('default') && $current === $code)
		{
			return current_url();
		}

		$CI =& get_instance();

		return lurl($CI->uri->uri_string(), $code);
	}
}

if ( ! function_exists('i18n_alternates'))
{
	/**
	 * hreflang alternates for the current page: array(hreflang => URL), with
	 * 'x-default' pointing to English. Only languages that are 'live' and have
	 * this page are listed, so nothing is output until a language goes live,
	 * and preview pages never get alternates.
	 *
	 * @return	array	Empty when the page exists in one language only
	 */
	function i18n_alternates()
	{
		$CI =& get_instance();
		$uri = $CI->uri->uri_string();
		$default = i18n_config('default');

		if ( ! i18n_is_indexable())
		{
			return array();
		}

		$out = array();
		foreach (i18n_config('languages') as $code => $lang)
		{
			if ($code !== $default && (i18n_status($code) !== 'live' OR ! i18n_has_page($code, $uri)))
			{
				continue;
			}
			$out[$lang['hreflang']] = ($code === $default)
				? ($code === i18n_lang() ? current_url() : base_url($uri))
				: lurl($uri, $code);
		}

		if (count($out) < 2)
		{
			return array();
		}

		$out['x-default'] = $out[i18n_language($default)['hreflang']];

		return $out;
	}
}

if ( ! function_exists('i18n_switcher'))
{
	/**
	 * Items for the language switcher, or an empty array when it should not
	 * be shown (no language is live, and this is an English page).
	 *
	 * Each item: code, label, hreflang, html_lang, url, current (bool),
	 * translated (bool; FALSE means the link goes to the English page).
	 *
	 * @return	array
	 */
	function i18n_switcher()
	{
		$CI =& get_instance();
		$uri = $CI->uri->uri_string();
		$current = i18n_lang();
		$default = i18n_config('default');
		$on_preview = ($current !== $default && i18n_status($current) === 'preview');

		$items = array();
		foreach (i18n_config('languages') as $code => $lang)
		{
			$status = i18n_status($code);
			// Live languages show everywhere; a preview language shows only on
			// its own preview pages, so English pages never link to it.
			if ($code !== $default && $status !== 'live' && ! ($on_preview && $code === $current))
			{
				continue;
			}

			$translated = i18n_has_page($code, $uri);
			$items[] = array(
				'code'       => $code,
				'label'      => $lang['label'],
				'hreflang'   => $lang['hreflang'],
				'html_lang'  => $lang['html_lang'],
				'url'        => $translated ? lurl($uri, $code) : base_url($uri),
				'current'    => ($code === $current),
				'translated' => $translated,
			);
		}

		return count($items) > 1 ? $items : array();
	}
}

if ( ! function_exists('i18n_load'))
{
	/**
	 * Load language files for the current language: English first, then the
	 * current language on top, so untranslated keys fall back to English.
	 * Does not change $config['language'], so CodeIgniter's own messages
	 * (form validation etc.) are unaffected.
	 *
	 * @param	string|array	$files	e.g. 'common' or array('common', 'home')
	 * @return	void
	 */
	function i18n_load($files)
	{
		$CI =& get_instance();
		$default_idiom = i18n_language(i18n_config('default'))['idiom'];
		$idiom = i18n_language()['idiom'];

		foreach ((array) $files as $file)
		{
			if (is_file(APPPATH.'language/'.$default_idiom.'/'.$file.'_lang.php'))
			{
				$CI->lang->load($file, $default_idiom);
			}
			if ($idiom !== $default_idiom && is_file(APPPATH.'language/'.$idiom.'/'.$file.'_lang.php'))
			{
				$CI->lang->load($file, $idiom);
			}
		}
	}
}

if ( ! function_exists('t'))
{
	/**
	 * Translated text, HTML-escaped. {name} placeholders are replaced after
	 * escaping the values.
	 *
	 * @param	string	$key
	 * @param	array	$vars
	 * @return	string
	 */
	function t($key, array $vars = array())
	{
		$text = htmlspecialchars(t_raw($key), ENT_QUOTES, 'UTF-8');

		foreach ($vars as $name => $value)
		{
			$text = str_replace('{'.$name.'}', htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'), $text);
		}

		return $text;
	}
}

if ( ! function_exists('t_html'))
{
	/**
	 * Translated text that may contain simple markup written in the language
	 * files themselves (for example <b>...</b> in headings). Not for user input.
	 *
	 * @param	string	$key
	 * @param	array	$vars	Values are escaped
	 * @return	string
	 */
	function t_html($key, array $vars = array())
	{
		$text = t_raw($key);

		foreach ($vars as $name => $value)
		{
			$text = str_replace('{'.$name.'}', htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'), $text);
		}

		return $text;
	}
}

if ( ! function_exists('t_raw'))
{
	/**
	 * Translated text without escaping (for JSON-LD, JS strings, attributes
	 * that are escaped by the caller). Missing keys return the key itself.
	 *
	 * @param	string	$key
	 * @return	string
	 */
	function t_raw($key)
	{
		$CI =& get_instance();
		$line = $CI->lang->line($key, FALSE);

		if ($line === FALSE)
		{
			log_message('error', 'i18n: missing language key "'.$key.'"');
			return $key;
		}

		return (string) $line;
	}
}
