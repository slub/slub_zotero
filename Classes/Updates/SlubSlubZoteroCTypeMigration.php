<?php

declare(strict_types=1);

namespace Slub\SlubZotero\Updates;

use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\AbstractListTypeToCTypeUpdate;

#[UpgradeWizard('slubSlubZoteroCTypeMigration')]
final class SlubSlubZoteroCTypeMigration extends AbstractListTypeToCTypeUpdate
{
    public function getTitle(): string
    {
        return 'Migrate "Slub SlubZotero" plugins to content elements.';
    }

    public function getDescription(): string
    {
        return 'The "Slub SlubZotero" plugins are now registered as content element. Update migrates existing records and backend user permissions.';
    }

    /**
     * This must return an array containing the "list_type" to "CType" mapping
     *
     * @return array<string, string>
     */
    protected function getListTypeToCTypeMapping(): array
    {
        return [
            'slubzotero_zoterobib' => 'slubzotero_zoterobib',
        ];
    }
}
