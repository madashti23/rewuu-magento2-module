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
     * Matching pattern for a canonical published feedback form URL.
     */
    private const CANONICAL_PATTERN = '#\Ahttps://rewuu\.com/f/([a-zA-Z0-9][a-zA-Z0-9_-]{0,63})/?\z#i';

    /**
     * Normalise an admin-supplied Rewuu form URL.
     *
     * Accepts only https://rewuu.com/f/<slug> (an optional trailing slash is
     * tolerated). Returns an empty string for anything else, so a bad value
     * can never be rendered as a link.
     *
     * @param string $url
     * @return string
     */
    public function normalize(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }

        $matches = [];
        if (!preg_match(self::CANONICAL_PATTERN, $url, $matches)) {
            return '';
        }

        return 'https://' . self::HOST . self::PATH_PREFIX . $matches[1];
    }

    /**
     * Check whether a value is already a normalised form URL.
     *
     * @param string $url
     * @return bool
     */
    public function isValid(string $url): bool
    {
        $normalized = $this->normalize($url);

        return $normalized !== '' && $normalized === trim($url);
    }
}
