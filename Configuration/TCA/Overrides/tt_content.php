<?php

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') || die('Access denied.');

call_user_func(
    static function () {

        ExtensionUtility::registerPlugin(
            'SlubZotero',
            'Zoterobib',
            'SLUB: Zotero Bibliografie'
        );

        $pluginSignature = 'slubzotero_zoterobib';
        \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes('tt_content', '--div--;Configuration,pi_flexform,', $pluginSignature, 'after:subheader');
        ExtensionManagementUtility::addPiFlexFormValue(
            '*',
            'FILE:EXT:slub_zotero/Configuration/FlexForms/Slub_Zotero.xml',
            $pluginSignature
        );

    }
);
