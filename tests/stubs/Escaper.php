<?php
/**
 * Standalone test stub for Magento's escaper.
 *
 * @category  Rewuu
 * @package   Rewuu_FeedbackForms
 * @copyright Copyright (c) 2026 Rewuu
 * @license   MIT
 */
declare(strict_types=1);

namespace Magento\Framework;

class Escaper
{
    /**
     * Escape a URL for HTML output.
     *
     * @param mixed $value
     * @return string
     */
    public function escapeUrl($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Escape HTML content.
     *
     * @param mixed $value
     * @return string
     */
    public function escapeHtml($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Escape an HTML attribute value.
     *
     * @param mixed $value
     * @return string
     */
    public function escapeHtmlAttr($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
