<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper\FormHelper;

class SimcenFormHelper extends FormHelper
{
    use ActionIconTrait;

    public function postLink($title, $url = null, array $options = []): string
    {
        if ($title === null) {
            $title = '';
        }

        [$iconClass, $label] = $this->getActionIconMeta($title);

        if ($iconClass !== null && $label !== null) {
            $title = sprintf('<i class="%s" aria-hidden="true"></i>', $iconClass);
            $options['escape'] = false;
            $options['class'] = trim(($options['class'] ?? '') . ' simcen-action-link');
            $options['title'] = $options['title'] ?? $label;
            $options['aria-label'] = $options['aria-label'] ?? $label;
        }

        return parent::postLink((string)$title, $url, $options);
    }
}
