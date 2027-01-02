<?php

declare(strict_types=1);

namespace App\Tests\Model;

use App\Model\User;
use PHPUnit\Framework\TestCase;

final class UserTest extends TestCase
{
    public function testDefaultRoleIsUser(): void
    {
        $user = new User(1, 'Jan Kowalski', 'user@gran.local', 'hash');

        $this->assertSame(User::ROLE_USER, $user->getRole());
        $this->assertFalse($user->isAdmin());
    }

    public function testAdminRoleIsRecognized(): void
    {
        $user = new User(2, 'Administrator', 'admin@gran.local', 'hash', User::ROLE_ADMIN);

        $this->assertTrue($user->isAdmin());
        $this->assertSame('admin@gran.local', $user->getEmail());
    }
}
