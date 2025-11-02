<?php

namespace App\Interfaces;

interface SchemaGeneratorInterface
{
     function generateSchema(): array;
     function toJson(): string;
     function toScript(): string;
}
