<?php
/**
 * Rewuu Feedback Forms standalone smoke test.
 *
 * Stubs the small slice of Magento classes the module touches, then exercises
 * URL validation, configuration reads, the storefront block and the rendered
 * template (including XSS escape checks). Run: php tests/smoke-test.php
 *
 * @category  Rewuu
 * @package   Rewuu_FeedbackForms
 * @copyright Copyright (c) 2026 Rewuu
 * @license   MIT
 */
declare(strict_types=1);

namespace Magento\Framework\App\Config {
    interface ScopeConfigInterface
    {
        public const SCOPE_TYPE_DEFAULT = 'default';

        public function getValue($path, $scopeType = self::SCOPE_TYPE_DEFAULT, $scopeCode = null);

        public function isSetFlag($path, $scopeType = self::SCOPE_TYPE_DEFAULT, $scopeCode = null);
    }
}

namespace Magento\Store\Model {
    interface ScopeInterface
    {
        public const SCOPE_STORE = 'store';
    }
}

namespace Magento\Framework {
    class Escaper
    {
        public function escapeUrl($value): string
        {
            return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        public function escapeHtml($value): string
        {
            return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
    }
}

namespace Magento\Framework\View\Element {
    class Template
    {
        /** @var \Magento\Framework\Escaper */
        protected $_escaper;

        /** @var array */
        protected $_data = [];

        public function __construct($context, array $data = [])
        {
            $this->_escaper = $context->getEscaper();
            $this->_data = $data;
        }

        public function __($text)
        {
            return (string) $text;
        }
    }
}

namespace Magento\Framework\View\Element\Template {
    class Context
    {
        /** @var \Magento\Framework\Escaper */
        private $escaper;

        public function __construct()
        {
            $this->escaper = new \Magento\Framework\Escaper();
        }

        public function getEscaper(): \Magento\Framework\Escaper
        {
            return $this->escaper;
        }
    }
}

namespace {
    function __($text)
    {
        return (string) $text;
    }

    require dirname(__DIR__) . '/Model/FormUrl.php';
    require dirname(__DIR__) . '/Model/Config.php';
    require dirname(__DIR__) . '/Block/FormLink.php';

    use Magento\Framework\App\Config\ScopeConfigInterface;
    use Magento\Framework\View\Element\Template\Context;
    use Rewuu\FeedbackForms\Block\FormLink;
    use Rewuu\FeedbackForms\Model\Config;
    use Rewuu\FeedbackForms\Model\FormUrl;

    final class FakeScopeConfig implements ScopeConfigInterface
    {
        /** @var array<string, mixed> */
        private $values;

        /** @param array<string, mixed> $values */
        public function __construct(array $values)
        {
            $this->values = $values;
        }

        public function getValue($path, $scopeType = self::SCOPE_TYPE_DEFAULT, $scopeCode = null)
        {
            return array_key_exists($path, $this->values) ? $this->values[$path] : '';
        }

        public function isSetFlag($path, $scopeType = self::SCOPE_TYPE_DEFAULT, $scopeCode = null)
        {
            return !empty($this->values[$path]);
        }
    }

    $checks = 0;
    $failures = [];

    function check(bool $condition, string $label): void
    {
        global $checks, $failures;
        $checks++;
        if (!$condition) {
            $failures[] = $label;
        }
    }

    function renderBlock(array $values): string
    {
        $config = new Config(new FakeScopeConfig($values));
        $block = new FormLink(new Context(), $config);
        $escaper = (new Context())->getEscaper();
        ob_start();
        include dirname(__DIR__) . '/view/frontend/templates/form_link.phtml';

        return (string) ob_get_clean();
    }

    $valid = 'https://rewuu.com/f/order-feedback';

    // FormUrl::normalize
    check(FormUrl::normalize($valid) === $valid, 'accepts canonical https://rewuu.com/f/<slug>');
    check(FormUrl::normalize('  ' . $valid . '  ') === $valid, 'trims whitespace');
    check(FormUrl::normalize('https://rewuu.com/f/order-feedback/') === $valid, 'drops trailing slash');
    check(FormUrl::normalize('http://rewuu.com/f/order-feedback') === '', 'rejects http');
    check(FormUrl::normalize('https://evil.example/f/order-feedback') === '', 'rejects other hosts');
    check(FormUrl::normalize('https://rewuu.com.evil.example/f/order-feedback') === '', 'rejects host suffix');
    check(FormUrl::normalize('https://rewuu.com/other/order-feedback') === '', 'rejects non /f/ path');
    check(FormUrl::normalize('https://rewuu.com/f/') === '', 'rejects empty slug');
    check(FormUrl::normalize('https://rewuu.com/f/../admin') === '', 'rejects path traversal');
    check(FormUrl::normalize('https://rewuu.com/f/abc?next=https://evil.example') === '', 'rejects query');
    check(FormUrl::normalize('javascript:alert(1)') === '', 'rejects javascript scheme');
    check(FormUrl::normalize($valid . '#x') === '', 'rejects fragment');
    check(FormUrl::normalize('https://rewuu.com/f/' . str_repeat('a', 65)) === '', 'rejects overlong slug');
    check(FormUrl::isValid($valid) === true, 'isValid true for canonical URL');
    check(FormUrl::isValid('https://rewuu.com/f/x/') === false, 'isValid false for non-canonical URL');

    // Config
    $config = new Config(new FakeScopeConfig([
        Config::XML_PATH_ENABLED => '1',
        Config::XML_PATH_FORM_URL => '  https://rewuu.com/f/demo/ ',
        Config::XML_PATH_SHOW_ON_SUCCESS => '1',
        Config::XML_PATH_CTA_LABEL => '  Tell us more  ',
    ]));
    check($config->isEnabled() === true, 'config enabled reads flag');
    check($config->getFormUrl() === 'https://rewuu.com/f/demo', 'config normalises stored form URL');
    check($config->showOnSuccess() === true, 'config reads show_on_success');
    check($config->getCtaLabel() === 'Tell us more', 'config trims CTA label');

    // Block visibility
    $base = [
        Config::XML_PATH_ENABLED => '1',
        Config::XML_PATH_FORM_URL => $valid,
        Config::XML_PATH_SHOW_ON_SUCCESS => '1',
    ];
    $visible = new FormLink(new Context(), new Config(new FakeScopeConfig($base)));
    check($visible->isVisible() === true, 'block visible with valid config');
    check($visible->getEscapedFormUrl() === $valid, 'escaped URL matches canonical URL');
    check($visible->getCtaLabel() === 'Share your feedback', 'default CTA label');

    $disabled = new FormLink(new Context(), new Config(new FakeScopeConfig(
        [Config::XML_PATH_ENABLED => '0'] + $base
    )));
    check($disabled->isVisible() === false, 'block hidden when disabled');

    $successOff = new FormLink(new Context(), new Config(new FakeScopeConfig(
        [Config::XML_PATH_SHOW_ON_SUCCESS => '0'] + $base
    )));
    check($successOff->isVisible() === false, 'block hidden when show_on_success is off');

    $badUrl = new FormLink(new Context(), new Config(new FakeScopeConfig(
        [Config::XML_PATH_FORM_URL => 'https://evil.example/f/x'] + $base
    )));
    check($badUrl->isVisible() === false, 'block hidden for invalid URL');

    // Rendered template
    $html = renderBlock($base);
    check(strpos($html, 'href="' . $valid . '"') !== false, 'template renders canonical href');
    check(strpos($html, 'target="_blank"') !== false, 'template opens in a new tab');
    check(strpos($html, 'rel="noopener noreferrer"') !== false, 'template sets noopener noreferrer');
    check(strpos($html, 'Share your feedback') !== false, 'template renders CTA label');
    check(strpos($html, 'aria-label="') !== false, 'template renders aria-label');
    check(strpos($html, '<script') === false, 'template has no script tag');

    $xss = renderBlock([
        Config::XML_PATH_CTA_LABEL => '"><script>alert(1)</script>',
    ] + $base);
    check(strpos($xss, '<script>') === false, 'CTA label XSS is escaped');
    check(strpos($xss, '&lt;script&gt;') !== false, 'escaped label is present');

    $hidden = renderBlock([Config::XML_PATH_ENABLED => '0'] + $base);
    check(trim($hidden) === '', 'template renders nothing when disabled');

    $hiddenInvalid = renderBlock([Config::XML_PATH_FORM_URL => 'https://evil.example/f/x'] + $base);
    check(trim($hiddenInvalid) === '', 'template renders nothing for invalid URL');

    if ($failures !== []) {
        foreach ($failures as $failure) {
            fwrite(STDERR, ' - ' . $failure . "\n");
        }
        throw new \RuntimeException('rewuu-feedback-forms smoke test: FAIL');
    }

    fwrite(STDOUT, "rewuu-feedback-forms smoke test: PASS ({$checks} checks)\n");
}
