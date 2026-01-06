<?php

use App\Http\Controllers\Api\KnowledgeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\File;

test('writeLog writes entry when error occurs', function () {
    $tempLog = storage_path('logs/api-test-error.log');
    if (File::exists($tempLog)) {
        File::delete($tempLog);
    }

    $controller = new KnowledgeController();
    $logPathProperty = new ReflectionProperty($controller, 'apiLogPath');
    $logPathProperty->setAccessible(true);
    $logPathProperty->setValue($controller, 'logs/api-test-error.log');

    $request = Request::create('/api/knowledge', 'GET', [], [], [], ['REMOTE_ADDR' => '127.0.0.1']);

    Date::setTestNow('2026-01-05 14:02:05');
    $writeLog = new ReflectionMethod($controller, 'writeLog');
    $writeLog->setAccessible(true);
    $writeLog->invoke($controller, $request, 'GET', '/api/knowledge', 500, ['per_page' => 20], null);
    Date::setTestNow();

    expect(File::exists($tempLog))->toBeTrue();
    $contents = File::get($tempLog);

    expect($contents)->toContain('[2026-01-05 14:02:05]');
    expect($contents)->toContain('"method":"GET"');
    expect($contents)->toContain('"endpoint":"/api/knowledge"');
    expect($contents)->toContain('"status":500');
    expect($contents)->toContain('"per_page":20');

    File::delete($tempLog);
});

