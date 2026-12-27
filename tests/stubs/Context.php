<?php
/**
 * Standalone test stub for Magento's template context.
 *
 * @category  Rewuu
 * @package   Rewuu_FeedbackForms
 * @copyright Copyright (c) 2026 Rewuu
 * @license   MIT
 */
declare(strict_types=1);

namespace Magento\Framework\View\Element\Template;

class Context
{
    /**
     * @var \Magento\Framework\Escaper
     */
    private $escaper;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->escaper = new \Magento\Framework\Escaper();
    }

    /**
     * Get the escaper instance.
     *
     * @return \Magento\Framework\Escaper
     */
    public function getEscaper(): \Magento\Framework\Escaper
    {
        return $this->escaper;
    }
}
