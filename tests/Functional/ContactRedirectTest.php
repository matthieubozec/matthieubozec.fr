<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ContactRedirectTest extends WebTestCase
{
    public function testContactRedirectsTo4h04(): void
    {
        $client = self::createClient();
        $client->request('GET', '/contact');

        self::assertResponseRedirects('https://4h04.com/contact/', 301);
    }

    public function testLayoutLinksToContactAt4h04(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertCount(0, $crawler->filter('a[href$="/contact"]'));
        self::assertGreaterThan(0, $crawler->filter('a[href="https://4h04.com/contact/"]')->count());
    }
}
