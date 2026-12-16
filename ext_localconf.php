<?php

defined('TYPO3') || die('Access denied.');

call_user_func(
    static function () {

        \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
            'SlubZotero',
            'Zoterobib',
            [
                \Slub\SlubZotero\Controller\BibliografieController::class => 'list, show'
            ],
            // non-cacheable actions
            [

            ],
            \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
        );
    }
);
