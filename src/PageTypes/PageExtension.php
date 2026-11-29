<?php

namespace Sunnysideup\Glossary\PageTypes;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\FieldList;

class PageExtension extends Extension
{
    private static $db = [
        'NoAnnotationOnThisPage' => 'Boolean',
        'OneAnnotationPerTerm' => 'Boolean',
    ];

    private static $field_labels = [
        'NoAnnotationOnThisPage' => 'Do not annotate this page',
        'OneAnnotationPerTerm' => 'One annotation per term per page',
    ];

    /**
     * Modify the settings for a SiteTree.
     *
     * {@inheritDoc}
     */
    public function updateSettingsFields(FieldList $fields)
    {
        $fields->addFieldsToTab(
            'Root.Annotation',
            [
                CheckboxField::create('NoAnnotationOnThisPage', $this->getOwner()->fieldLabel('NoAnnotationOnThisPage')),
                CheckboxField::create('OneAnnotationPerTerm', $this->getOwner()->fieldLabel('OneAnnotationPerTerm'))
                    ->setDescription(_t($this->getOwner()->class . '.OneAnnotationPerTerm', 'Only annotate once per term for the whole page.'))
            ]
        );
    }
}
