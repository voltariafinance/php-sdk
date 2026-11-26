<?php

namespace Voltaria\Types;

use Voltaria\Core\Json\JsonSerializableType;
use Voltaria\Core\Json\JsonProperty;
use DateTime;
use Voltaria\Core\Types\Date;

/**
 * A report as partners see it.
 */
class BankReportPortalResponse extends JsonSerializableType
{
    /**
     * @var string $id Report id.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $clientId Client the report is about.
     */
    #[JsonProperty('client_id')]
    public string $clientId;

    /**
     * @var value-of<BankReportTypeEnum> $reportType Kind of report. One of the following: asset_report
     */
    #[JsonProperty('report_type')]
    public string $reportType;

    /**
     * @var value-of<BankReportStatusEnum> $status pending while the provider builds it. One of the following: pending, ready, failed
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var int $daysRequested Days of history the report covers.
     */
    #[JsonProperty('days_requested')]
    public int $daysRequested;

    /**
     * @var ?string $fileUrl Temporary link to the report PDF, once it is ready.
     */
    #[JsonProperty('file_url')]
    public ?string $fileUrl;

    /**
     * @var ?DateTime $readyAt When the provider finished the report; the PDF is available once status is ready.
     */
    #[JsonProperty('ready_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $readyAt;

    /**
     * @var DateTime $createdAt When the report was requested.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @param array{
     *   id: string,
     *   clientId: string,
     *   reportType: value-of<BankReportTypeEnum>,
     *   status: value-of<BankReportStatusEnum>,
     *   daysRequested: int,
     *   createdAt: DateTime,
     *   fileUrl?: ?string,
     *   readyAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->clientId = $values['clientId'];
        $this->reportType = $values['reportType'];
        $this->status = $values['status'];
        $this->daysRequested = $values['daysRequested'];
        $this->fileUrl = $values['fileUrl'] ?? null;
        $this->readyAt = $values['readyAt'] ?? null;
        $this->createdAt = $values['createdAt'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
