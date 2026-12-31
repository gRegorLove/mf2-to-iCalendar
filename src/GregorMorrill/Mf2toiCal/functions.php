<?php
/**
 * DEPRECATED
 *
 * Convenience functions to instantiate the Mf2toiCal object
 * and call its methods.
 *
 * Pattern initially borrowed from microformats/php-mf2, however
 * I think it is mostly unnecessary
 */

declare(strict_types=1);

namespace GregorMorrill\Mf2toiCal;

/**
 * DEPRECATED
 * Function to call Mf2toiCal::convert()
 */
function convert(
    string $url,
    string $lang = 'en',
    string $charset = 'utf-8'
) {
    trigger_error(
        sprintf('Function %s is deprecated. Please use the object-oriented method instead.', __METHOD__),
        E_USER_DEPRECATED
    );

    $Mf2toiCal = new Mf2toiCal($url, $lang, $charset);
    return $Mf2toiCal->convert();
}

/**
 * DEPRECATED
 * Function to call Mf2toiCal::convert() with direct HTML input
 *
 * This does not fetch the $url
 */
function convertHtmlInput(
    string $html,
    string $url,
    string $lang = 'en',
    string $charset = 'utf-8'
) {
    trigger_error(
        sprintf('Function %s is deprecated. Please use the object-oriented method instead.', __METHOD__),
        E_USER_DEPRECATED
    );

    $Mf2toiCal = new Mf2toiCal($url, $lang, $charset);
    $Mf2toiCal->setHtml($html);
    return $Mf2toiCal->convert();
}

