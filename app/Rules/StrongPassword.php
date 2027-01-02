<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * قاعدة تحقق كلمة المرور (FR-01، NFR-05).
 *
 * 1) 8 خانات على الأقل.
 * 2) حرف واحد على الأقل، ورقم واحد على الأقل.
 * 3) غير موجودة في قائمة الكلمات الشائعة (بعد حذف الأرقام الزائدة في آخرها).
 *
 * لا يستخدم Laravel Password::uncompromised() لأنه يتصل بخدمة خارجية،
 * والنظام يعمل بدون إنترنت مستقر في الميدان (القسم 2 من الـ SRS).
 */
final class StrongPassword implements ValidationRule
{
    /** أقل عدد خانات مسموح. */
    private const MIN_LENGTH = 8;

    /**
     * كلمات مرور شائعة، بحروف صغيرة فقط.
     * لإضافة كلمة جديدة: اكتبها بحروف صغيرة هنا.
     */
    private const COMMON_PASSWORDS = [
        'password', 'passw0rd', 'p@ssw0rd', 'qwerty', 'qwertyuiop', 'qwerty123',
        'asdfghjkl', 'zxcvbnm', '1q2w3e4r', 'iloveyou', 'welcome', 'admin',
        'administrator', 'letmein', 'monkey', 'dragon', 'football', 'baseball',
        'master', 'sunshine', 'princess', 'shadow', 'superman', 'michael',
        'changeme', 'secret', 'default', 'guest', 'root', 'toor', 'abc123',
        'abcd1234', 'a1234567', '1234abcd', 'test1234', 'aaaaaaaa', 'mawa1234',
        '123456', '1234567', '12345678', '123456789', '1234567890', '123123',
        '111111', '000000', '654321',
    ];

    /**
     * يستدعيها Laravel عند فحص القيمة.
     * $fail: تُستدعى عند الرفض مع رسالة، وتوقف الفحص.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // الحقل الفارغ أو غير النصي تتولاه قاعدة required.
        if (! is_string($value)) {
            return;
        }

        // قص المسافات أولاً، حتى يكون الفحص كله على النص الفعلي.
        $password = trim($value);

        if (mb_strlen($password) < self::MIN_LENGTH) {
            $fail('يجب أن تتكون كلمة المرور من '.self::MIN_LENGTH.' أحرف على الأقل.');

            return;
        }

        // \p{L}: أي حرف بأي لغة (عربي أو لاتيني).
        if (preg_match('/\p{L}/u', $password) !== 1) {
            $fail('يجب أن تحتوي كلمة المرور على حرف واحد على الأقل.');

            return;
        }

        // \p{Nd}: أي رقم عشري.
        if (preg_match('/\p{Nd}/u', $password) !== 1) {
            $fail('يجب أن تحتوي كلمة المرور على رقم واحد على الأقل.');

            return;
        }

        // مقارنة بدون حساسية لحالة الأحرف، ومرة ثانية بعد حذف الأرقام الزائدة في آخرها.
        // مثال: "Password123" تُقارن بـ "password" فتُرفض.
        $normalized = mb_strtolower($password);
        $withoutTrailingDigits = rtrim($normalized, '0123456789');

        if (in_array($normalized, self::COMMON_PASSWORDS, true)
            || in_array($withoutTrailingDigits, self::COMMON_PASSWORDS, true)) {
            $fail('كلمة المرور هذه شائعة وسهلة التخمين، يرجى اختيار كلمة أخرى.');
        }
    }
}