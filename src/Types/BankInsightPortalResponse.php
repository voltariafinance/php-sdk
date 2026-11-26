<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;
use Voltaria\Core\Types\ArrayType;

/**
 * Bank insights as the partner sees them.
 */
class BankInsightPortalResponse extends JsonSerializableType
{
    /**
     * @var string $clientId Client id.
     */
    #[JsonProperty('client_id')]
    public string $clientId;

    /**
     * @var DateTime $calculatedAt When the insights were last calculated.
     */
    #[JsonProperty('calculated_at'), Date(Date::TYPE_DATETIME)]
    public DateTime $calculatedAt;

    /**
     * @var bool $sharing Whether any connection still shares data.
     */
    #[JsonProperty('sharing')]
    public bool $sharing;

    /**
     * @var DateTime $asOf Date the figures are as of: the last sync when nothing shares.
     */
    #[JsonProperty('as_of'), Date(Date::TYPE_DATE)]
    public DateTime $asOf;

    /**
     * @var DateTime $historyStart Date of the earliest transaction.
     */
    #[JsonProperty('history_start'), Date(Date::TYPE_DATE)]
    public DateTime $historyStart;

    /**
     * @var int $historyDays Days of history up to the calculation.
     */
    #[JsonProperty('history_days')]
    public int $historyDays;

    /**
     * @var DateTime $insightsStart Date from which there is enough history.
     */
    #[JsonProperty('insights_start'), Date(Date::TYPE_DATE)]
    public DateTime $insightsStart;

    /**
     * @var bool $ready False until there are 30 days of history.
     */
    #[JsonProperty('ready')]
    public bool $ready;

    /**
     * @var DateTime $periodStart First day of the period.
     */
    #[JsonProperty('period_start'), Date(Date::TYPE_DATE)]
    public DateTime $periodStart;

    /**
     * @var DateTime $periodEnd Last day of the period.
     */
    #[JsonProperty('period_end'), Date(Date::TYPE_DATE)]
    public DateTime $periodEnd;

    /**
     * @var value-of<CurrencyEnum> $currency Currency of every amount.
     */
    #[JsonProperty('currency')]
    public string $currency;

    /**
     * @var ?DateTime $fxRateDate Date of the exchange rates used; null when nothing was converted.
     */
    #[JsonProperty('fx_rate_date'), Date(Date::TYPE_DATE)]
    public ?DateTime $fxRateDate;

    /**
     * @var array<string, string> $fxRates Rate used per converted currency.
     */
    #[JsonProperty('fx_rates'), ArrayType(['string' => 'string'])]
    public array $fxRates;

    /**
     * @var array<string> $unconvertedCurrencies Currencies left out of the figures: no exchange rate.
     */
    #[JsonProperty('unconverted_currencies'), ArrayType(['string'])]
    public array $unconvertedCurrencies;

    /**
     * @var ?BankInsightFigures $figures The insights; null until ready.
     */
    #[JsonProperty('figures')]
    public ?BankInsightFigures $figures;

    /**
     * @param array{
     *   clientId: string,
     *   calculatedAt: DateTime,
     *   sharing: bool,
     *   asOf: DateTime,
     *   historyStart: DateTime,
     *   historyDays: int,
     *   insightsStart: DateTime,
     *   ready: bool,
     *   periodStart: DateTime,
     *   periodEnd: DateTime,
     *   currency: value-of<CurrencyEnum>,
     *   fxRates: array<string, string>,
     *   unconvertedCurrencies: array<string>,
     *   fxRateDate?: ?DateTime,
     *   figures?: ?BankInsightFigures,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->clientId = $values['clientId'];
        $this->calculatedAt = $values['calculatedAt'];
        $this->sharing = $values['sharing'];
        $this->asOf = $values['asOf'];
        $this->historyStart = $values['historyStart'];
        $this->historyDays = $values['historyDays'];
        $this->insightsStart = $values['insightsStart'];
        $this->ready = $values['ready'];
        $this->periodStart = $values['periodStart'];
        $this->periodEnd = $values['periodEnd'];
        $this->currency = $values['currency'];
        $this->fxRateDate = $values['fxRateDate'] ?? null;
        $this->fxRates = $values['fxRates'];
        $this->unconvertedCurrencies = $values['unconvertedCurrencies'];
        $this->figures = $values['figures'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
