<?php

declare(strict_types=1);

namespace M10c\UnlockedAnalyticsBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use M10c\UnlockedAnalyticsBundle\Doctrine\AnalyticsUuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'analytics_request')]
class AnalyticsRequest
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
    #[ORM\Column(type: AnalyticsUuidType::NAME, unique: true)]
    public Uuid $id;

    #[ORM\Column(type: 'boolean')]
    public bool $batch = false;

    #[ORM\Column(nullable: true)]
    public ?string $userId = null;

    public ?string $anonymousId = null;

    #[ORM\Column(nullable: true)]
    public ?string $ip = null;

    #[ORM\Column(nullable: true)]
    public ?string $userAgent = null;

    #[ORM\Column(nullable: true)]
    public ?string $acceptLanguage = null;

    #[ORM\Column(type: 'datetimetz')]
    public \DateTimeInterface $requestedAt;

    #[ORM\Column(type: 'text')]
    public string $content;
}
