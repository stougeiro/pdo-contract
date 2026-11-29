<?php declare(strict_types=1);

use STDW\Contract\Pdo\QueryTree\Type\AggregateFunction;
use STDW\Contract\Pdo\QueryTree\Type\ConditionOperator;
use STDW\Contract\Pdo\QueryTree\Type\LogicOperator;
use STDW\Contract\Pdo\QueryTree\Type\NullOrdering;
use STDW\Contract\Pdo\QueryTree\Type\OrderDirection;


it('exposes the SQL aggregate function names', function (): void {
    expect(AggregateFunction::Count->value)->toBe('COUNT')
        ->and(AggregateFunction::Sum->value)->toBe('SUM')
        ->and(AggregateFunction::Avg->value)->toBe('AVG')
        ->and(AggregateFunction::Min->value)->toBe('MIN')
        ->and(AggregateFunction::Max->value)->toBe('MAX');
});

it('exposes the neutral condition operator keys', function (): void {
    expect(array_column(ConditionOperator::cases(), 'value'))->toBe([
        'eq', 'neq', 'gt', 'gte', 'lt', 'lte',
        'in', 'not_in', 'like', 'not_like', 'ilike', 'not_ilike',
        'is_null', 'is_not_null', 'between', 'not_between',
    ]);
});

it('exposes the SQL logic keywords', function (): void {
    expect(LogicOperator::And->value)->toBe('AND')
        ->and(LogicOperator::Or->value)->toBe('OR')
        ->and(LogicOperator::Not->value)->toBe('NOT');
});

it('exposes the null ordering intents', function (): void {
    expect(NullOrdering::First->value)->toBe('first')
        ->and(NullOrdering::Last->value)->toBe('last');
});

it('exposes the SQL order directions', function (): void {
    expect(OrderDirection::Asc->value)->toBe('ASC')
        ->and(OrderDirection::Desc->value)->toBe('DESC');
});
