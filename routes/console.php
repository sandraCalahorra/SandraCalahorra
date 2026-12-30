<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('admin:user {email}', function (string $email) {
    $password = $this->secret('Contraseña (mínimo 12 caracteres; no se ve al escribir)');
    $validator = Validator::make(
        ['email' => $email, 'password' => $password, 'password_confirmation' => $this->secret('Repite la contraseña')],
        ['email' => ['required', 'email', 'max:255'], 'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed']],
        [
            'email' => 'El correo no es válido.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.max' => 'La contraseña no puede pasar de 72 caracteres.',
            'password.*' => 'La contraseña debe tener al menos 12 caracteres.',
        ],
    );

    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return 1;
    }

    User::updateOrCreate(['email' => $email], ['name' => 'Admin', 'password' => $password]);
    $this->info('Listo. Ya puedes entrar en /admin.');

    return 0;
})->purpose('Crea el acceso al panel o cambia su contraseña');
