<?php
/**
 * Standalone test stub for Magento's template block base class.
 *
 * @category  Rewuu
 * @package   Rewuu_FeedbackForms
 * @copyright Copyright (c) 2026 Rewuu
 * @license   MIT
 */
declare(strict_types=1);

namespace Magento\Framework\View\Element;

class Template
{
    /**
     * @var \Magento\Framework\Escaper
     */
    protected $_escaper;

    /**
     * @var array
     */
    protected $_data = [];

    /**
     * Constructor.
     *
     * @param mixed $context
     * @param array $data
     */
    public function __construct($context, array $data = [])
    {
        $this->_escaper = $context->getEscaper();
        $this->_data = $data;
    }

    /**
     * Translate a string.
     *
     * @param string $text
     * @return string
     */
    public function __($text)
    {
        return (string) $text;
    }
}
