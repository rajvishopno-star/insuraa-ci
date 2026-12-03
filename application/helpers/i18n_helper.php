<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Website text helpers.
 *
 * Page copy lives in application/language/english/*_lang.php under keys such as
 * 'common.nav.pricing'. The site is English only; visitors who want another
 * language use the Google Translate switcher (views/website/_google_translate.php).
 */

if ( ! function_exists('lurl'))
{
	/**
	 * Site URL for a path. Same as base_url(); kept because views call it.
	 *
	 * @param	string	$path	'features', 'contact-us?plan=1', '' for home
	 * @return	string
	 */
	function lurl($path = '')
	{
		return base_url((string) $path);
	}
}

if ( ! function_exists('i18n_load'))
{
	/**
	 * Load English language files, e.g. 'common' or array('common', 'home').
	 * Does not change $config['language'].
	 *
	 * @param	string|array	$files
	 * @return	void
	 */
	function i18n_load($files)
	{
		$CI =& get_instance();

		foreach ((array) $files as $file)
		{
			if (is_file(APPPATH.'language/english/'.$file.'_lang.php'))
			{
				$CI->lang->load($file, 'english');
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
