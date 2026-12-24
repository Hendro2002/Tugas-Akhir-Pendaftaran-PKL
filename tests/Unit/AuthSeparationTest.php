<?php

namespace Tests\Unit;

use App\Models\PesertaPkl;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Traits\HasRoles;
use Tests\TestCase;

class AuthSeparationTest extends TestCase
{
    public function test_staff_uses_spatie_and_student_uses_participant_table_guard(): void
    {
        self::assertContains(HasRoles::class, class_uses_recursive(User::class));
        self::assertSame('peserta', config('auth.guards.peserta.provider'));
        self::assertSame(PesertaPkl::class, config('auth.providers.peserta.model'));
        self::assertSame('tb_peserta_pkl', (new PesertaPkl())->getTable());

        $peserta = new PesertaPkl(['password' => 'sandi-uji']);
        self::assertTrue(Hash::check('sandi-uji', $peserta->getAuthPassword()));
    }
}
