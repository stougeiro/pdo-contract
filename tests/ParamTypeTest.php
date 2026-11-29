<?php declare(strict_types=1);

use STDW\Contract\Pdo\Param\Type\ParamType;


it('binds each type to its PDO constant', function (): void {
    expect(ParamType::Null->value)->toBe(PDO::PARAM_NULL)
        ->and(ParamType::Bool->value)->toBe(PDO::PARAM_BOOL)
        ->and(ParamType::Int->value)->toBe(PDO::PARAM_INT)
        ->and(ParamType::String->value)->toBe(PDO::PARAM_STR)
        ->and(ParamType::Binary->value)->toBe(PDO::PARAM_LOB);
});

it('exposes exactly the five bind types', function (): void {
    expect(ParamType::cases())->toHaveCount(5);
});
