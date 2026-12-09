<?php

use App\Models\User;

it('determines whether a user is an admin based on role value', function (mixed $role, bool $expected): void {
    $user = (new User)->forceFill(['role' => $role]);

    expect($user->isAdmin())->toBe($expected);
})->with([
    'integer admin role' => [1, true],
    'string admin role' => ['1', true],
    'zero role' => [0, false],
    'other numeric role' => [2, false],
    'null role' => [null, false],
]);

it('returns false when role is not set', function (): void {
    $user = new User;

    expect($user->isAdmin())->toBeFalse();
});
