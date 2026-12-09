<?php

namespace Samplephp;

class Message
{
    public static function hello(?string $name = null): string
    {
        $name = trim($name ?? "");
        if ($name === "") {
            $name = "World";
        }
        return "Hello {$name}";
    }
}
