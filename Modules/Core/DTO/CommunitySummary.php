<?php

namespace Modules\Core\DTO;

final readonly class CommunitySummary
{
    public function __construct(
        public int $id,
        public string $name,
        public string $slug,
    ) {}
}
