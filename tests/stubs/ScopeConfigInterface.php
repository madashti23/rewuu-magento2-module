<?php
/**
 * Standalone test stub for Magento's scope configuration contract.
 *
 * @category  Rewuu
 * @package   Rewuu_FeedbackForms
 * @copyright Copyright (c) 2026 Rewuu
 * @license   MIT
 */
declare(strict_types=1);

namespace Magento\Framework\App\Config;

interface ScopeConfigInterface
{
    public const SCOPE_TYPE_DEFAULT = 'default';

    /**
     * Read a configuration value.
     *
     * @param string $path
     * @param string $scopeType
     * @param int|string|null $scopeCode
     * @return mixed
     */
    public function getValue($path, $scopeType = self::SCOPE_TYPE_DEFAULT, $scopeCode = null);

    /**
     * Read a boolean configuration flag.
     *
     * @param string $path
     * @param string $scopeType
     * @param int|string|null $scopeCode
     * @return mixed
     */
    public function isSetFlag($path, $scopeType = self::SCOPE_TYPE_DEFAULT, $scopeCode = null);
}
