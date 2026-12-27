<?php
/**
 * In-memory scope configuration used by the standalone smoke test.
 *
 * @category  Rewuu
 * @package   Rewuu_FeedbackForms
 * @copyright Copyright (c) 2026 Rewuu
 * @license   MIT
 */
declare(strict_types=1);

namespace Rewuu\FeedbackForms\Test;

use Magento\Framework\App\Config\ScopeConfigInterface;

class FakeScopeConfig implements ScopeConfigInterface
{
    /**
     * @var array<string, mixed>
     */
    private $values;

    /**
     * Constructor.
     *
     * @param array $values
     */
    public function __construct(array $values)
    {
        $this->values = $values;
    }

    /**
     * Read a configuration value.
     *
     * @param string $path
     * @param string $scopeType
     * @param int|string|null $scopeCode
     * @return mixed
     */
    public function getValue($path, $scopeType = self::SCOPE_TYPE_DEFAULT, $scopeCode = null)
    {
        return array_key_exists($path, $this->values) ? $this->values[$path] : '';
    }

    /**
     * Read a boolean configuration flag.
     *
     * @param string $path
     * @param string $scopeType
     * @param int|string|null $scopeCode
     * @return mixed
     */
    public function isSetFlag($path, $scopeType = self::SCOPE_TYPE_DEFAULT, $scopeCode = null)
    {
        return !empty($this->values[$path]);
    }
}
