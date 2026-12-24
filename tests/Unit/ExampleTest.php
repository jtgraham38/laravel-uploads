<?php

declare(strict_types=1);

it('exposes a default max file size of five megabytes in kilobytes', function () {
    // Laravel file max rules are measured in kilobytes, so 5 MB is 5120.
    expect(config('uploads.validator.rules.file'))->toContain('max:5120')
        ->and(config('uploads.validator.rules.file'))->not->toContain('KB');
});
