<?php declare(strict_types=1);

use STDW\Contract\Pdo\Statement\Type\StatementKind;


it('exposes the four statement kinds', function (): void {
    expect(array_column(StatementKind::cases(), 'value'))
        ->toBe(['select', 'insert', 'update', 'delete']);
});
