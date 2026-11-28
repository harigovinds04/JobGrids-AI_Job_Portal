<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

app()->instance('request', Request::create('/'));

echo "=== Test 1: Employee updating profile with employee guard ===" . PHP_EOL;

$employee = Login::where('role', 'employee')->first();
$session = app('session')->driver();
$session->start();

Auth::guard('employee')->login($employee);

$request = Request::create('/employee/profile/update', 'POST', [
    '_method' => 'PUT',
    '_token' => $session->token(),
    'full_name' => 'Hari Updated',
    'phone' => '9876543210',
]);
$request->setLaravelSession($session);

$response = $kernel->handle($request);
echo "Status: " . $response->getStatusCode() . PHP_EOL;
if ($response->getStatusCode() === 403) {
    echo "Content: " . $response->getContent() . PHP_EOL;
}
if ($response->getStatusCode() === 302) {
    echo "Redirect: " . $response->headers->get('Location') . PHP_EOL;
    $errors = $session->get('errors');
    if ($errors) {
        print_r($errors->all());
    }
}

echo PHP_EOL . "=== Test 2: When web guard has Admin and employee guard is empty ===" . PHP_EOL;
$session2 = app('session')->driver();
$session2->start();

$admin = Login::where('role', 'admin')->first();
Auth::guard('web')->login($admin);
// Employee guard is NOT logged in in session2

$request2 = Request::create('/employee/profile/update', 'POST', [
    '_method' => 'PUT',
    '_token' => $session2->token(),
    'full_name' => 'Hari Updated',
    'phone' => '9876543210',
]);
$request2->setLaravelSession($session2);

$response2 = $kernel->handle($request2);
echo "Status: " . $response2->getStatusCode() . PHP_EOL;
if ($response2->getStatusCode() === 403) {
    echo "403 Occurred as expected when session has Admin instead of Employee!" . PHP_EOL;
}
