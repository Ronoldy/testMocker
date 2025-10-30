<?php

namespace App\Service;

interface EmailService
{
    public function send(string $to, string $subject, string $body): bool;
}