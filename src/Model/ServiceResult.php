<?php
namespace App\Model;

class ServiceResult
{
    private function __construct(
        private bool $success,
        private mixed $data = null,
        private ?string $errorMessage = null
    ) {}

    public static function success(mixed $data = null): self
    {
        return new self(true, $data);
    }

    public static function failure(string $errorMessage): self
    {
        return new self(false, null, $errorMessage);
    }

    public function isSuccess(): bool { return $this->success; }
    public function getData(): mixed { return $this->data; }
    public function getErrorMessage(): ?string { return $this->errorMessage; }
}
