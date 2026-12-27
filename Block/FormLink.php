<?php
/**
 * Rewuu Feedback Forms storefront block.
 *
 * Renders an accessible link to the merchant's published Rewuu feedback form.
 *
 * @category  Rewuu
 * @package   Rewuu_FeedbackForms
 * @copyright Copyright (c) 2026 Rewuu
 * @license   MIT
 */
declare(strict_types=1);

namespace Rewuu\FeedbackForms\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Rewuu\FeedbackForms\Model\Config;

class FormLink extends Template
{
    public const DEFAULT_CTA_LABEL = 'Share your feedback';

    /**
     * @var Config
     */
    private $rewuuConfig;

    /**
     * @param Context $context
     * @param Config $rewuuConfig
     * @param array $data
     */
    public function __construct(
        Context $context,
        Config $rewuuConfig,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->rewuuConfig = $rewuuConfig;
    }

    /**
     * Whether the module is enabled for the current store.
     */
    public function isEnabled(): bool
    {
        return $this->rewuuConfig->isEnabled();
    }

    /**
     * Whether the order-confirmation CTA is switched on.
     */
    public function shouldShowOnSuccess(): bool
    {
        return $this->rewuuConfig->showOnSuccess();
    }

    /**
     * Normalised published Rewuu feedback form URL (empty when unset/invalid).
     */
    public function getFormUrl(): string
    {
        return $this->rewuuConfig->getFormUrl();
    }

    /**
     * Whether a valid feedback form URL is configured.
     */
    public function hasFormUrl(): bool
    {
        return $this->getFormUrl() !== '';
    }

    /**
     * Whether the block should render at all.
     */
    public function isVisible(): bool
    {
        return $this->isEnabled() && $this->shouldShowOnSuccess() && $this->hasFormUrl();
    }

    /**
     * Button label, falling back to a safe default.
     */
    public function getCtaLabel(): string
    {
        $label = $this->rewuuConfig->getCtaLabel();

        return $label !== '' ? $label : (string) __('Share your feedback');
    }

    /**
     * Escaped feedback form URL, ready for an href attribute.
     */
    public function getEscapedFormUrl(): string
    {
        return $this->_escaper->escapeUrl($this->getFormUrl());
    }

    /**
     * Escaped button label, ready for HTML output.
     */
    public function getEscapedCtaLabel(): string
    {
        return $this->_escaper->escapeHtml($this->getCtaLabel());
    }

    /**
     * Accessible label for the link.
     */
    public function getAriaLabel(): string
    {
        return (string) __('Opens the Rewuu feedback form for this order in a new tab');
    }

    /**
     * Escaped accessible label for the link.
     */
    public function getEscapedAriaLabel(): string
    {
        return $this->_escaper->escapeHtml($this->getAriaLabel());
    }
}
