<?php

namespace Tests\Unit;

use App\Rules\StrongPassword;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StrongPasswordTest extends TestCase
{
    /**
     * يُرجع true إذا رفضت القاعدة كلمة المرور.
     */
    private function isRejected(string $password): bool
    {
        return Validator::make(
            ['password' => $password],
            ['password' => [new StrongPassword()]],
        )->fails();
    }

    public function test_rejects_password_shorter_than_eight_characters(): void
    {
        // 6 أحرف فقط.
        $this->assertTrue($this->isRejected('short1'));
    }

    public function test_rejects_password_without_a_digit(): void
    {
        // 8 أحرف بدون أي رقم.
        $this->assertTrue($this->isRejected('abcdefgh'));
    }

    public function test_rejects_password_without_a_letter(): void
    {
        // 8 أرقام بدون أي حرف.
        $this->assertTrue($this->isRejected('12345678'));
    }

    public function test_rejects_common_password_with_trailing_digits(): void
    {
        // "Password123" تُحذف أرقامها من الآخر وتصير "password" وهي في القائمة.
        $this->assertTrue($this->isRejected('Password123'));
    }

    public function test_rejects_common_password_in_uppercase(): void
    {
        // "QWERTY123" تُحول لحروف صغيرة وتُحذف أرقامها فتصير "qwerty" وهي في القائمة.
        $this->assertTrue($this->isRejected('QWERTY123'));
    }

    public function test_accepts_strong_password(): void
    {
        // 14 خانة، فيها حروف وأرقام، وليست شائعة.
        $this->assertFalse($this->isRejected('Mawa2026secure'));
    }

    public function test_trims_surrounding_spaces_before_validating(): void
    {
        // المسافات حول كلمة المرور تُحذف قبل الفحص، فتُقبل كلمة قوية.
        $this->assertFalse($this->isRejected('  Mawa2026secure  '));
    }
}