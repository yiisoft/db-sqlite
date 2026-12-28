<?php

declare(strict_types=1);

namespace Yiisoft\Db\Sqlite\Builder;

use Yiisoft\Db\Expression\Function\ArrayMerge;
use Yiisoft\Db\Expression\Function\Builder\MultiOperandFunctionBuilder;
use Yiisoft\Db\Expression\Function\MultiOperandFunction;

use function implode;

/**
 * Builds SQL expressions which merge arrays for {@see ArrayMerge} objects.
 *
 * ```sql
 * (SELECT json_group_array(value) AS value FROM (
 *     SELECT value FROM json_each(operand1)
 *     UNION
 *     SELECT value FROM json_each(operand2)
 * ))
 * ```
 *
 * @extends MultiOperandFunctionBuilder<ArrayMerge>
 */
final class ArrayMergeBuilder extends MultiOperandFunctionBuilder
{
    protected function buildFromExpression(MultiOperandFunction $expression, array &$params): string
    {
        $selects = [];

        foreach ($expression->getOperands() as $operand) {
            $builtOperand = $this->buildOperand($operand, $params);

            $selects[] = "SELECT value FROM json_each($builtOperand)";
        }

        $unions = implode(' UNION ', $selects);

        if ($expression->getOrdered()) {
            $unions .= ' ORDER BY value';
        }

        return '(SELECT json_group_array(value) AS value FROM (' . $unions . '))';
    }
}
