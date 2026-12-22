<?php

use App\Services\EnvironmentSettingsService;

beforeEach(function () {
    $this->envPath = sys_get_temp_dir().'/test_env_'.uniqid().'.env';
    file_put_contents($this->envPath, "APP_NAME=Laravel\nAPP_KEY=base64:secret\nMAIL_HOST=127.0.0.1\n");
});

afterEach(function () {
    if (file_exists($this->envPath)) {
        unlink($this->envPath);
    }
});

test('it reads existing env values', function () {
    $service = new EnvironmentSettingsService($this->envPath);

    expect($service->get('APP_NAME'))->toBe('Laravel');
    expect($service->get('MAIL_HOST'))->toBe('127.0.0.1');
    expect($service->get('MISSING_KEY', 'fallback'))->toBe('fallback');
});

test('it updates an existing key without disturbing others', function () {
    $service = new EnvironmentSettingsService($this->envPath);

    $service->set(['MAIL_HOST' => 'smtp.example.com']);

    $service = new EnvironmentSettingsService($this->envPath);
    expect($service->get('MAIL_HOST'))->toBe('smtp.example.com');
    expect($service->get('APP_NAME'))->toBe('Laravel');
});

test('it appends a new key that does not already exist', function () {
    $service = new EnvironmentSettingsService($this->envPath);

    $service->set(['PAYSTACK_SECRET_KEY' => 'sk_test_123']);

    $service = new EnvironmentSettingsService($this->envPath);
    expect($service->get('PAYSTACK_SECRET_KEY'))->toBe('sk_test_123');
});

test('it quotes values containing spaces', function () {
    $service = new EnvironmentSettingsService($this->envPath);

    $service->set(['APP_NAME' => 'My Cool Store']);

    $service = new EnvironmentSettingsService($this->envPath);
    expect($service->get('APP_NAME'))->toBe('My Cool Store');
});

test('it refuses to change protected keys', function () {
    $service = new EnvironmentSettingsService($this->envPath);

    $service->set(['APP_KEY' => 'base64:hacked']);

    $service = new EnvironmentSettingsService($this->envPath);
    expect($service->get('APP_KEY'))->toBe('base64:secret');
    expect($service->isProtected('APP_KEY'))->toBeTrue();
});
