<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Reads the language prefix of public pages (/gu/..., /hi/...) before routing.
 *
 * Settings: application/config/i18n.php. Plan: docs/INSURAA_HOMEPAGE_REDESIGN_PLAN.md, 4.1.
 *
 * - English requests are not changed in any way.
 * - A language whose status is 'off' (the default) is ignored completely, so
 *   /gu/... and /hi/... are routed exactly as before this class existed.
 * - For a language that is 'preview' or 'live', the prefix is recorded in
 *   $lang_code and removed, so /gu/features is routed exactly like /features.
 *   If that page is not listed as translated, the visitor is sent (302) to
 *   the English URL instead of seeing a half-translated page.
 */
class MY_URI extends CI_URI
{
	/**
	 * Language of the current request ('en', 'gu' or 'hi').
	 *
	 * @var string
	 */
	public $lang_code = 'en';

	/**
	 * English URL used when a /gu/ or /hi/ page has no translation. NULL otherwise.
	 *
	 * @var string|null
	 */
	public $i18n_fallback_url = NULL;

	/**
	 * Language settings from config/i18n.php (empty if the file is missing).
	 *
	 * @var array
	 */
	protected $_i18n = array();

	protected function _set_uri_string($str)
	{
		$this->_i18n_load_config();

		$path = trim(remove_invisible_characters((string) $str, FALSE), '/');
		$slash = strpos($path, '/');
		$first = ($slash === FALSE) ? $path : substr($path, 0, $slash);

		if ($first !== '' && in_array($first, $this->_i18n_active_codes(), TRUE))
		{
			$this->lang_code = $first;
			$rest = ($slash === FALSE) ? '' : trim(substr($path, $slash + 1), '/');

			if ( ! $this->_i18n_has_page($first, $rest))
			{
				$query = isset($_SERVER['QUERY_STRING']) ? (string) $_SERVER['QUERY_STRING'] : '';
				$this->i18n_fallback_url = $this->config->slash_item('base_url').$rest
					.($query !== '' ? '?'.$query : '');

				// Web requests go to the English page. CLI calls never carry a
				// language prefix in practice; they only record the target.
				if ( ! is_cli())
				{
					header('Location: '.$this->i18n_fallback_url, TRUE, 302);
					exit;
				}
			}

			$str = $rest;
		}

		parent::_set_uri_string($str);
	}

	/**
	 * Language codes whose status is 'preview' or 'live'.
	 *
	 * @return array
	 */
	protected function _i18n_active_codes()
	{
		$codes = array();
		$status = isset($this->_i18n['status']) && is_array($this->_i18n['status']) ? $this->_i18n['status'] : array();
		$default = isset($this->_i18n['default']) ? $this->_i18n['default'] : 'en';

		foreach ($status as $code => $state)
		{
			if ($code !== $default && ($state === 'preview' OR $state === 'live'))
			{
				$codes[] = (string) $code;
			}
		}

		return $codes;
	}

	/**
	 * Whether a page (URI string without the prefix) is listed as translated.
	 *
	 * @param	string	$code
	 * @param	string	$uri
	 * @return	bool
	 */
	protected function _i18n_has_page($code, $uri)
	{
		$pages = isset($this->_i18n['pages'][$code]) && is_array($this->_i18n['pages'][$code])
			? $this->_i18n['pages'][$code]
			: array();

		return in_array($uri, $pages, TRUE);
	}

	protected function _i18n_load_config()
	{
		if ( ! empty($this->_i18n))
		{
			return;
		}

		// Third argument: fail silently, so a missing file means "English only".
		if ($this->config->load('i18n', TRUE, TRUE))
		{
			$cfg = $this->config->item('i18n');
			$this->_i18n = is_array($cfg) ? $cfg : array();
		}
	}
}
