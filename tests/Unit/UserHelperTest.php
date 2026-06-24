<?php
namespace Tests\Unit;
use App\Models\User;
use PHPUnit\Framework\TestCase;
class UserHelperTest extends TestCase
{
    public function test_initials(): void
    {
        $u = new User(['name' => 'Andi Pratama']);
        $this->assertSame('AP', $u->initials);
    }
}
