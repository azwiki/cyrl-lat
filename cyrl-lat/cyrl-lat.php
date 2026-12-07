<?php
/**
 * Plugin Name: Cyrl-Lat Slugs
 * Plugin URI: https://github.com/azwiki/cyrl-lat
 * Description: Converts Belarusian, Ukrainian, Russian, and Polish titles to ASCII slugs.
 * Version: 1.1.0
 * Author: AZWiki
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'sanitize_title', 'cyrl_lat_slug', 9, 3 );

function cyrl_lat_slug( $title, $raw_title, $context ) {
	if ( 'save' !== $context ) {
		return $title;
	}

	// WordPress folds Polish accents already. Read the original text to keep
	// the Belarusian Latin letters that need a different ASCII equivalent.
	// Handle decomposed accents even on servers without the intl extension.
	$latin = strtr(
		$raw_title,
		array(
			'Č' => 'ch', 'č' => 'ch', 'Š' => 'sh', 'š' => 'sh',
			'Ž' => 'zh', 'ž' => 'zh', 'Ŭ' => 'w',  'ŭ' => 'w',
			"C\u{030C}" => 'ch', "c\u{030C}" => 'ch',
			"S\u{030C}" => 'sh', "s\u{030C}" => 'sh',
			"Z\u{030C}" => 'zh', "z\u{030C}" => 'zh',
			"U\u{0306}" => 'w',  "u\u{0306}" => 'w',
			"A\u{0328}" => 'a',  "a\u{0328}" => 'a',
			"E\u{0328}" => 'e',  "e\u{0328}" => 'e',
			"C\u{0301}" => 'c',  "c\u{0301}" => 'c',
			"N\u{0301}" => 'n',  "n\u{0301}" => 'n',
			"O\u{0301}" => 'o',  "o\u{0301}" => 'o',
			"S\u{0301}" => 's',  "s\u{0301}" => 's',
			"Z\u{0301}" => 'z',  "z\u{0301}" => 'z',
			"Z\u{0307}" => 'z',  "z\u{0307}" => 'z',
		)
	);
	if ( $latin !== $raw_title ) {
		$title = remove_accents( $latin );
	}

	// Skip stored percent-encoded slugs and handle only literal Cyrillic.
	if ( ! preg_match( '/[А-Яа-яЁёІіЎўЄєЇїҐґ]/u', $title ) ) {
		return $title;
	}

	$title = strtr(
		$title,
		array(
			"И\u{0306}" => 'Й', "и\u{0306}" => 'й',
			"У\u{0306}" => 'Ў', "у\u{0306}" => 'ў',
			"Е\u{0308}" => 'Ё', "е\u{0308}" => 'ё',
			"І\u{0308}" => 'Ї', "і\u{0308}" => 'ї',
		)
	);

	// Shared Cyrillic letters alone cannot identify the title's language.
	$ukrainian = preg_match( '/[ЄєЇїҐґ]/u', $title )
		|| ( preg_match( '/^uk(?:[_-]|$)/i', get_locale() )
			&& ! preg_match( '/[ЎўЁёЫыЭэЪъ]/u', $title ) );

	if ( $ukrainian ) {
		$title = cyrl_lat_ukrainian( $title );
	} else {
		// Use j at the start of a word, after a vowel, or after a separator.
		$iotated = array( 'е' => 'je', 'ё' => 'jo', 'ю' => 'ju', 'я' => 'ja' );
		$title = preg_replace_callback(
			'/(?<![бвгджзклмнпрстфхцчшщ])([еёюя])/iu',
			static function ( $match ) use ( $iotated ) {
				return $iotated[ strtr( $match[1], array( 'Е' => 'е', 'Ё' => 'ё', 'Ю' => 'ю', 'Я' => 'я' ) ) ];
			},
			$title
		);
		$title = preg_replace( '/(?<=[А-Яа-яЁёІіЎў])[\x{0027}\x{2019}\x{02BC}](?=[a-zА-Яа-яЁёІіЎў])/iu', '', $title );
	}

	return strtr(
		$title,
		array(
			'А' => 'a',  'Б' => 'b',  'В' => 'v',  'Г' => 'h',  'Д' => 'd',
			'Е' => 'e',  'Ё' => 'io', 'Ж' => 'zh', 'З' => 'z',  'И' => 'i',
			'І' => 'i',  'Й' => 'j',  'К' => 'k',  'Л' => 'l',  'М' => 'm',
			'Н' => 'n',  'О' => 'o',  'П' => 'p',  'Р' => 'r',  'С' => 's',
			'Т' => 't',  'У' => 'u',  'Ў' => 'w',  'Ф' => 'f',  'Х' => 'kh',
			'Ц' => 'c',  'Ч' => 'ch', 'Ш' => 'sh', 'Щ' => 'shch',
			'Ъ' => '',   'Ы' => 'y',  'Ь' => '',   'Э' => 'e',  'Ю' => 'iu', 'Я' => 'ia',
			'а' => 'a',  'б' => 'b',  'в' => 'v',  'г' => 'h',  'д' => 'd',
			'е' => 'e',  'ё' => 'io', 'ж' => 'zh', 'з' => 'z',  'и' => 'i',
			'і' => 'i',  'й' => 'j',  'к' => 'k',  'л' => 'l',  'м' => 'm',
			'н' => 'n',  'о' => 'o',  'п' => 'p',  'р' => 'r',  'с' => 's',
			'т' => 't',  'у' => 'u',  'ў' => 'w',  'ф' => 'f',  'х' => 'kh',
			'ц' => 'c',  'ч' => 'ch', 'ш' => 'sh', 'щ' => 'shch',
			'ъ' => '',   'ы' => 'y',  'ь' => '',   'э' => 'e',  'ю' => 'iu', 'я' => 'ia',
		)
	);
}

function cyrl_lat_ukrainian( $title ) {
	// A Ukrainian apostrophe is silent and does not start a new word.
	$title = preg_replace( '/(?<=\p{Cyrillic})[\x{0027}\x{2019}\x{02BC}](?=\p{Cyrillic})/u', '', $title );

	$title = preg_replace_callback(
		'/(?<!\p{Cyrillic})[єїйюя]/iu',
		static function ( $match ) {
			return strtr(
				$match[0],
				array( 'Є' => 'ye', 'Ї' => 'yi', 'Й' => 'y', 'Ю' => 'yu', 'Я' => 'ya',
					'є' => 'ye', 'ї' => 'yi', 'й' => 'y', 'ю' => 'yu', 'я' => 'ya' )
			);
		},
		$title
	);

	$title = preg_replace( '/зг/iu', 'zgh', $title );

	return strtr(
		$title,
		array(
			'Є' => 'ie', 'Ї' => 'i', 'Й' => 'i', 'Ю' => 'iu', 'Я' => 'ia',
			'є' => 'ie', 'ї' => 'i', 'й' => 'i', 'ю' => 'iu', 'я' => 'ia',
			'Ґ' => 'g', 'И' => 'y', 'Ц' => 'ts',
			'ґ' => 'g', 'и' => 'y', 'ц' => 'ts',
		)
	);
}
