<?php

declare(strict_types=1);

namespace Sto\Html5mediakit\Tests\Functional\Controller\MediaController;

use Symfony\Component\DomCrawler\Crawler;

class AudioTest extends AbstractMediaControllerTestCase
{
    private array $formats = [
        'mpeg' => 'mp3',
        'ogg' => 'ogg',
    ];

    public function testMediaControllerRendersAudio(): void
    {
        $responseBody = $this->loadFixturesAndGetResponseBody('media/audio');

        $this->assertResponseContainsSources($responseBody);
        $this->assertResponseContainsFallbackLinks($responseBody);
        $this->assertStringContainsString('Testcaption', $responseBody);
        $this->assertStringContainsString('Testdescription', $responseBody);
    }

    public function testMediaControllerRendersAudioWithoutData(): void
    {
        $responseBody = $this->loadFixturesAndGetResponseBody('media/audio', 2);

        $crawler = new Crawler($responseBody);

        $audioContent = $this->getSingleElement($crawler, 'div.tx-html5mediakit-media-container')->text();

        $this->assertSame('No audio file is available in any format.', $audioContent);
    }

    public function testMediaControllerRendersAudioWithoutDescription(): void
    {
        $responseBody = $this->loadFixturesAndGetResponseBody('media/audio', 3);

        $this->assertStringContainsString('Caption only', $responseBody);
        $this->assertStringNotContainsString('tx-html5mediakit-media-description', $responseBody);
    }

    private function assertResponseContainsFallbackLinks(string $responseBody): void
    {
        foreach ($this->formats as $extension) {
            /** @noinspection HtmlUnknownTarget */
            $expectedSource = sprintf('<a href="/audio/media.%s">media.%1$s</a>', $extension);
            $this->assertStringContainsString($expectedSource, $responseBody);
        }
    }

    private function assertResponseContainsSources(string $responseBody): void
    {
        foreach ($this->formats as $mimeType => $extension) {
            /** @noinspection HtmlUnknownTarget */
            $expectedSource = sprintf('<source src="/audio/media.%s" type="audio/%s"/>', $extension, $mimeType);
            $this->assertStringContainsString($expectedSource, $responseBody);
        }
    }
}
