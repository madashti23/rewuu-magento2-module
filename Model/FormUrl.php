<?php
/**
 * Rewuu Feedback Forms form URL helper.
 *
 * Pure-PHP validation/normalisation for published Rewuu feedback form URLs.
 * No Magento dependencies, so it can be unit-tested standalone.
 *
 * @category  Rewuu
 * @package   Rewuu_FeedbackForms
 * @copyright Copyright (c) 2026 Rewuu
 * @license   MIT
 */
declare(strict_types=1);

namespace Rewuu\FeedbackForms\Model;

class FormUrl
{
    /**
     * Canonical host for published Rewuu feedback forms.
     */
    public const HOST = 'rewuu.com';

    /**
     * Path prefix for published feedback forms.
     */
    public const PATH_PREFIX = '/f/';

    /**
     * Slug characters allowed in a published form URL.
     */
    private const SLUG_PATTERN = '/\A[a-zA-Z0-9][a-zA-Z0-9_-]{0,63}\z/';

    /**
     * Normalise an admin-supplied Rewuu form URL.
     *
     * Accepts only https://rewuu.com/f/<slug> (an optional trailing slash is
     * tolerated). Returns an empty string for anything else, so a bad value
     * can never be rendered as a link.
     */
    public static function normalize(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }

        $parts = parse_url($url);
        if ($parts === false || !isset($parts['scheme'], $parts['host'])) {
            return '';
        }

        if (strtolower($parts['scheme']) !== 'https') {
            return '';
        }

        $host = strtolower($parts['host']);
        if ($host !== self::HOST) {
            return '';
        }

        if (isset($parts['port'])
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['query'])
            || isset($parts['fragment'])
        ) {
            return '';
        }

        $path = $parts['path'] ?? '';
        if (strpos($path, self::PATH_PREFIX) !== 0) {
            return '';
        }

        $slug = substr($path, strlen(self::PATH_PREFIX));
        if (substr($slug, -1) === '/') {
            $slug = substr($slug, 0, -1);
        }

        if ($slug === '' || !preg_match(self::SLUG_PATTERN, $slug)) {
            return '';
        }

        return 'https://' . self::HOST . self::PATH_PREFIX . $slug;
    }

    /**
     * Check whether a value is already a normalised form URL.
     */
    public static function isValid(string $url): bool
    {
        $normalized = self::normalize($url);

        return $normalized !== '' && $normalized === trim($url);
    }
}
