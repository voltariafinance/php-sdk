<?php

namespace Voltaria\BankConnections\Requests;

use Voltaria\Core\Json\JsonSerializableType;

class ExportClientBankTransactionsRequest extends JsonSerializableType
{
    /**
     * @var ?string $figure Only the transactions an insight figure was calculated from: the figure key the bank insights give, e.g. outgoings.fixed.rent_and_utilities.
     */
    public ?string $figure;

    /**
     * @var ?string $orderBy Field to order the rows by, e.g., 'date:desc' (the default)
     */
    public ?string $orderBy;

    /**
     * @var ?string $q Query string for filtering. Format: "field:operator:value;...". Supported fields: connection_id, account_id, amount, currency, date, authorized_date, description, merchant_name, category, pending. Supported operators: is, in, not_in, contains, not_contains, like, not_like, ilike, not_ilike, gt, gte, lt, lte, starts_with, ends_with, is_null, is_not_null.
     */
    public ?string $q;

    /**
     * @param array{
     *   figure?: ?string,
     *   orderBy?: ?string,
     *   q?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->figure = $values['figure'] ?? null;
        $this->orderBy = $values['orderBy'] ?? null;
        $this->q = $values['q'] ?? null;
    }
}
