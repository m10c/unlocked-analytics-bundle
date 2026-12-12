<?php

declare(strict_types=1);

namespace M10c\UnlockedAnalyticsBundle\Tests;

use M10c\UnlockedAnalyticsBundle\ClickHouse\ClickHouseClient;
use M10c\UnlockedAnalyticsBundle\Command\InstallClickHouseSchemaCommand;
use M10c\UnlockedAnalyticsBundle\M10cUnlockedAnalyticsBundle;
use M10c\UnlockedAnalyticsBundle\Storage\ClickHouseEventStore;
use M10c\UnlockedAnalyticsBundle\Storage\DoctrineEventStore;
use M10c\UnlockedAnalyticsBundle\Storage\EventStoreInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class M10cUnlockedAnalyticsBundleTest extends TestCase
{
    public function testStorageServices(): void
    {
        $extension = (new M10cUnlockedAnalyticsBundle())->getContainerExtension();
        $this->assertNotNull($extension);

        // Doctrine storage gets no ClickHouse services, so it needs no ClickHouse DSN
        $doctrineContainer = new ContainerBuilder();
        $extension->load([[]], $doctrineContainer);
        $this->assertSame(DoctrineEventStore::class, (string) $doctrineContainer->getAlias(EventStoreInterface::class));
        $this->assertFalse($doctrineContainer->has(ClickHouseClient::class));
        $this->assertFalse($doctrineContainer->has(InstallClickHouseSchemaCommand::class));

        // ClickHouse storage gets the client, the store and the install command
        $clickHouseContainer = new ContainerBuilder();
        $extension->load([[
            'storage' => 'clickhouse',
            'clickhouse' => ['dsn' => 'http://default:secret@localhost:8123/analytics'],
        ]], $clickHouseContainer);
        $this->assertSame(ClickHouseEventStore::class, (string) $clickHouseContainer->getAlias(EventStoreInterface::class));
        $this->assertTrue($clickHouseContainer->has(ClickHouseClient::class));
        $this->assertTrue($clickHouseContainer->has(InstallClickHouseSchemaCommand::class));
    }
}
