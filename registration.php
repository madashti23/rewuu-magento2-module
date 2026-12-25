<?php
/**
 * Rewuu Feedback Forms module registration.
 *
 * @category  Rewuu
 * @package   Rewuu_FeedbackForms
 * @copyright Copyright (c) 2026 Rewuu
 * @license   MIT
 */
declare(strict_types=1);

use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'Rewuu_FeedbackForms',
    __DIR__
);
