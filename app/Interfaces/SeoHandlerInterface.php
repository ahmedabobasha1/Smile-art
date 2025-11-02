<?php

namespace App\Interfaces;

interface SeoHandlerInterface
{
     function getMetaTags(): array;
     function getSchema(): array;
     function getOpenGraph(): array;
     function getTwitterCard(): array;
     function getHreflangTags():array;
}
