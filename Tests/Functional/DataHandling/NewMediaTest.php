<?php

declare(strict_types=1);

namespace Sto\Html5mediakit\Tests\Functional\DataHandling;

use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

class NewMediaTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = ['typo3conf/ext/html5mediakit'];

    /**
     * Integrators can remove any field from the form, it is missing in the submitted data then.
     */
    public function testMediaIsSavedWithoutOptionalFields(): void
    {
        $this->getConnectionPool()->getConnectionForTable('pages')->insert('pages', ['uid' => 1, 'title' => 'Root']);
        $this->getConnectionPool()->getConnectionForTable('be_users')
            ->insert('be_users', ['uid' => 1, 'username' => 'admin', 'admin' => 1]);
        $backendUser = $this->setUpBackendUser(1);
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->createFromUserPreferences($backendUser);

        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start(['tx_html5mediakit_domain_model_media' => ['NEW1' => ['pid' => 1, 'type' => 'audio']]], []);
        $dataHandler->process_datamap();

        $this->assertSame([], $dataHandler->errorLog);
        $row = $this->getConnectionPool()->getConnectionForTable('tx_html5mediakit_domain_model_media')
            ->select(['caption', 'description'], 'tx_html5mediakit_domain_model_media')
            ->fetchAssociative();
        $this->assertSame(['caption' => '', 'description' => ''], $row);
    }
}
