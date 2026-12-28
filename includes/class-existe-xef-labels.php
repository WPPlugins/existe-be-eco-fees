<?php
/**
 * Official wording of Recupel, word for word, in the language of the page or document.
 *
 * These labels are not translated through language files on purpose: they are the words published by Recupel
 * (recupel.be, “What is the Recupel contribution?”, French, Dutch and English pages) and must stay exact.
 *
 * @package Existe_BE_Eco_Fees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Labels and language.
 */
class Existe_XEF_Labels {

	/**
	 * “Recupel contribution included”, as published by Recupel.
	 */
	const RECUPEL_INCLUDED = array(
		'fr' => 'cotisation Recupel incluse',
		'nl' => 'Recupel-bijdrage inclusief',
		'en' => 'Recupel contribution included',
	);

	/**
	 * Official pages, for the settings screen.
	 */
	const SOURCES = array(
		'fr' => 'https://www.recupel.be/fr/mettre-des-appareils-sur-le-marche/quest-ce-que-la-cotisation-recupel',
		'nl' => 'https://www.recupel.be/nl/elektro-op-de-markt-brengen/wat-is-de-recupel-bijdrage',
		'en' => 'https://www.recupel.be/en/place-appliances-market/what-recupel-contribution',
	);

	/**
	 * Language of the current page or document: fr, nl or en.
	 *
	 * The PDF plugin and WooCommerce e-mails switch the locale to the language of the document when a
	 * multilingual plugin is used; the current locale is therefore the right one at the time of printing.
	 *
	 * @param string $locale Optional locale (e.g. nl_BE). Empty: the current one.
	 * @return string
	 */
	public static function lang( $locale = '' ) {
		$locale = $locale ? (string) $locale : determine_locale();
		$code   = strtolower( substr( $locale, 0, 2 ) );
		$code   = in_array( $code, array( 'fr', 'nl' ), true ) ? $code : 'en';
		/**
		 * Language of the Recupel and eco fee labels (fr, nl or en).
		 *
		 * @param string $code   Language code.
		 * @param string $locale Locale it comes from.
		 */
		$code = (string) apply_filters( 'existe_xef_label_language', $code, $locale );
		return in_array( $code, array( 'fr', 'nl', 'en' ), true ) ? $code : 'en';
	}

	/**
	 * “Recupel contribution included” in the given or current language.
	 *
	 * @param string $lang fr, nl or en. Empty: the current language.
	 * @return string
	 */
	public static function recupel_included( $lang = '' ) {
		$lang = $lang ? $lang : self::lang();
		return self::RECUPEL_INCLUDED[ $lang ] ?? self::RECUPEL_INCLUDED['en'];
	}
}
