<?php
/**
 * Rewuu Feedback Forms configuration reader.
 *
 * @category  Rewuu
 * @package   Rewuu_FeedbackForms
 * @copyright Copyright (c) 2026 Rewuu
 * @license   MIT
 */
declare(strict_types=1);

namespace Rewuu\FeedbackForms\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    public const XML_PATH_ENABLED = 'rewuu_feedback/general/enabled';
    public const XML_PATH_FORM_URL = 'rewuu_feedback/general/form_url';
    public const XML_PATH_SHOW_ON_SUCCESS = 'rewuu_feedback/general/show_on_success';
    public const XML_PATH_CTA_LABEL = 'rewuu_feedback/general/cta_label';

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @var FormUrl
     */
    private $formUrl;

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param FormUrl $formUrl
     */
    public function __construct(ScopeConfigInterface $scopeConfig, FormUrl $formUrl)
    {
        $this->scopeConfig = $scopeConfig;
        $this->formUrl = $formUrl;
    }

    /**
     * Whether the storefront feedback link is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Published Rewuu feedback form URL, or an empty string when unset/invalid.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getFormUrl(?int $storeId = null): string
    {
        $value = (string) $this->scopeConfig->getValue(
            self::XML_PATH_FORM_URL,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        return $this->formUrl->normalize($value);
    }

    /**
     * Whether to show the feedback link on the order confirmation page.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function showOnSuccess(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_SHOW_ON_SUCCESS,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Admin-configured button label (may be empty; the block supplies a default).
     *
     * @param int|null $storeId
     * @return string
     */
    public function getCtaLabel(?int $storeId = null): string
    {
        $value = $this->scopeConfig->getValue(
            self::XML_PATH_CTA_LABEL,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        return trim((string) $value);
    }
}
