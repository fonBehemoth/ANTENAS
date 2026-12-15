<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

// Создать или сбросить администратора: php artisan ironlink:admin
Artisan::command('ironlink:admin {--reset-2fa : Сбросить 2FA (если потерян телефон)}', function () {
    $email = text('Email администратора', required: true, validate: fn ($v) => filter_var($v, FILTER_VALIDATE_EMAIL) ? null : 'Неверный email');
    $user = User::firstOrNew(['email' => $email]);
    if (! $user->exists || $this->confirm('Пользователь есть. Сменить пароль?', false)) {
        $pass = password('Пароль (не меньше 12 символов)', required: true, validate: fn ($v) => mb_strlen($v) >= 12 ? null : 'Минимум 12 символов');
        $user->name = $user->name ?: 'Admin';
        $user->password = $pass;
    }
    if ($this->option('reset-2fa')) {
        $user->app_authentication_secret = null;
        $user->app_authentication_recovery_codes = null;
    }
    $user->save();
    $this->info('Готово. При первом входе админка попросит подключить Google Authenticator.');
})->purpose('Создать администратора IronLink');
