<?php

declare(strict_types=1);

namespace M10c\UnlockedAnalyticsBundle\Doctrine;

use Symfony\Bridge\Doctrine\Types\AbstractUidType;
use Symfony\Component\Uid\Uuid;

/**
 * Symfony's UUID type under the bundle's own name, so the bundle works whatever type the app maps to "uuid".
 */
final class AnalyticsUuidType extends AbstractUidType
{
    public const string NAME = 'unlocked_analytics_uuid';

    public function getName(): string
    {
        return self::NAME;
    }

    protected function getUidClass(): string
    {
        return Uuid::class;
    }
}
