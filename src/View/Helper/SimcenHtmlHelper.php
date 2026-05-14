<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper\HtmlHelper;

class SimcenHtmlHelper extends HtmlHelper
{
    use ActionIconTrait;

    public function link($title, $url = null, array $options = []): string
    {
        [$iconClass, $label] = $this->getActionIconMeta($title);

        if ($iconClass !== null && $label !== null) {
            $title = sprintf('<i class="%s" aria-hidden="true"></i>', $iconClass);
            $options['escape'] = false;
            $options['class'] = trim(($options['class'] ?? '') . ' simcen-action-link');
            $options['title'] = $options['title'] ?? $label;
            $options['aria-label'] = $options['aria-label'] ?? $label;
        }

        return parent::link($title, $url, $options);
    }
}
