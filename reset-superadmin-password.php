<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'superadmin@ss-data.com';
$password = 'SuperAdmin@2024!Secure';

$user = User::where('email', $email)->first();

if (!$user) {
    echo "ERROR: User with email {$email} not found!\n";
    echo "Please make sure you have run the database seeders: php artisan db:seed\n";
    exit(1);
}

$user->password = Hash::make($password);
$user->save();

echo "SUCCESS: Password reset successfully for {$email}\n";
echo "New password: {$password}\n";
echo "\nYou can now login with:\n";
echo "Email: {$email}\n";
echo "Password: {$password}\n";




















































