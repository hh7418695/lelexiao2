<?php

namespace App\Contracts;

/**
 * 支付响应 DTO.
 */
final class PaymentResponse
{
    private function __construct(
        public readonly PaymentResponseType $type,
        public readonly mixed $data,
    ) {}

    public static function view(string $template, array $data, string $pageTitle = ''): self
    {
        return new self(PaymentResponseType::View, ['template' => $template, 'data' => $data, 'pageTitle' => $pageTitle]);
    }

    public static function redirect(string $url): self
    {
        return new self(PaymentResponseType::Redirect, $url);
    }

    public static function redirectAway(string $url): self
    {
        return new self(PaymentResponseType::RedirectAway, $url);
    }

    public static function html(string $html): self
    {
        return new self(PaymentResponseType::Html, $html);
    }

    public static function raw(mixed $data): self
    {
        return new self(PaymentResponseType::Raw, $data);
    }
}
