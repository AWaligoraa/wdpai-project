<?php

declare(strict_types=1);

namespace App\Tests\Dto;

use App\Dto\RegisterUserDTO;
use PHPUnit\Framework\TestCase;

final class RegisterUserDTOTest extends TestCase
{
    public function testTrimsNameAndEmailButKeepsPassword(): void
    {
        $dto = RegisterUserDTO::fromArray([
            'name' => '  Jan Kowalski  ',
            'email' => ' user@gran.local ',
            'password' => ' User12345 ',
        ]);

        $this->assertSame('Jan Kowalski', $dto->name);
        $this->assertSame('user@gran.local', $dto->email);
        $this->assertSame(' User12345 ', $dto->password);
    }
}
