<?php

namespace Payabli\Types;

use Payabli\Core\Json\JsonSerializableType;
use Payabli\Core\Json\JsonProperty;

/**
 * One device in a device list. Dates are returned in the caller's time
 * zone.
 */
class DeviceQueryRecord extends JsonSerializableType
{
    /**
     * @var ?string $deviceId Unique identifier for the cloud device.
     */
    #[JsonProperty('deviceId')]
    public ?string $deviceId;

    /**
     * @var ?int $idCloud Internal cloud device record ID.
     */
    #[JsonProperty('idCloud')]
    public ?int $idCloud;

    /**
     * @var ?string $description Description of the device.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $serialNumber Serial number of the device.
     */
    #[JsonProperty('serialNumber')]
    public ?string $serialNumber;

    /**
     * @var ?string $friendlyName Human-readable name for the device.
     */
    #[JsonProperty('friendlyName')]
    public ?string $friendlyName;

    /**
     * @var ?string $make Manufacturer of the device.
     */
    #[JsonProperty('make')]
    public ?string $make;

    /**
     * @var ?string $model Model name of the device.
     */
    #[JsonProperty('model')]
    public ?string $model;

    /**
     * @var ?string $appVersion Version of the Payabli app running on the device.
     */
    #[JsonProperty('appVersion')]
    public ?string $appVersion;

    /**
     * @var ?string $osVersion Version of the operating system running on the device.
     */
    #[JsonProperty('osVersion')]
    public ?string $osVersion;

    /**
     * Type of device, as an integer.
     *
     * - `0`: `None`
     * - `1`: `SemiIntegrated`
     * - `2`: `Standalone`
     * - `3`: `Softpos`
     *
     * @var ?int $deviceType
     */
    #[JsonProperty('deviceType')]
    public ?int $deviceType;

    /**
     * Lifecycle status of the device, as an integer.
     *
     * - `0`: Inactive
     * - `1`: Active. The device is registered to the paypoint and eligible to
     *   process transactions.
     * - `2`: Pending
     * - `3`: Superseded. A newer install replaced the device.
     * - `4`: Unregistering
     * - `5`: Unregistered
     *
     * An active device can be `online`, `busy`, or `offline`. This field
     * doesn't show whether the device can accept a transaction now. To check
     * that, use `operationalStatus`.
     *
     * @var ?int $deviceStatus
     */
    #[JsonProperty('deviceStatus')]
    public ?int $deviceStatus;

    /**
     * Shows whether the device can accept a transaction now. The value
     * reflects the device's state when you send the query.
     *
     * - `online`: The device is active, connected, and reachable. It isn't
     *   running a command and can accept a transaction.
     * - `busy`: The device is running a command that's pending, dispatched,
     *   or processing, and the command hasn't expired. A new transaction sent
     *   to the device fails with error `E7069` (Device busy). Wait for the
     *   command to finish or expire, then query the device again.
     * - `offline`: The device isn't reachable, so it can't accept
     *   transactions. Either the device isn't active, or it's active
     *   (`deviceStatus` of `1`) but disconnected or sleeping and has stopped
     *   communicating with Payabli.
     *
     * Check this field before you send a transaction to a device.
     *
     * @var value-of<DeviceQueryRecordOperationalStatus> $operationalStatus
     */
    #[JsonProperty('operationalStatus')]
    public string $operationalStatus;

    /**
     * Operating system of the device, as an integer.
     *
     * - `0`: None
     * - `1`: iOS
     * - `2`: Android
     *
     * @var ?int $deviceOs
     */
    #[JsonProperty('deviceOs')]
    public ?int $deviceOs;

    /**
     * @var ?string $macAddress MAC address of the device.
     */
    #[JsonProperty('macAddress')]
    public ?string $macAddress;

    /**
     * @var ?string $lastHealthCheck Timestamp of the last health check from the device.
     */
    #[JsonProperty('lastHealthCheck')]
    public ?string $lastHealthCheck;

    /**
     * @var ?string $registrationCode Registration code used to activate the device.
     */
    #[JsonProperty('registrationCode')]
    public ?string $registrationCode;

    /**
     * @var ?int $activationAttempts Number of activation attempts for the device.
     */
    #[JsonProperty('activationAttempts')]
    public ?int $activationAttempts;

    /**
     * @var ?string $activationCodeExpiry Expiration timestamp for the device activation code.
     */
    #[JsonProperty('activationCodeExpiry')]
    public ?string $activationCodeExpiry;

    /**
     * @var ?string $createdAt Timestamp when the device record was created.
     */
    #[JsonProperty('createdAt')]
    public ?string $createdAt;

    /**
     * @var ?string $updatedAt Timestamp when the device record was last updated.
     */
    #[JsonProperty('updatedAt')]
    public ?string $updatedAt;

    /**
     * @var ?int $paypointId Numeric identifier for the paypoint.
     */
    #[JsonProperty('paypointId')]
    public ?int $paypointId;

    /**
     * @var ?string $paypointDba DBA name for the paypoint.
     */
    #[JsonProperty('paypointDba')]
    public ?string $paypointDba;

    /**
     * @var ?string $paypointLegal Legal name for the paypoint.
     */
    #[JsonProperty('paypointLegal')]
    public ?string $paypointLegal;

    /**
     * @var ?string $paypointEntry Entry identifier for the paypoint.
     */
    #[JsonProperty('paypointEntry')]
    public ?string $paypointEntry;

    /**
     * @var ?string $paypointLogo URL of the paypoint's logo, when available.
     */
    #[JsonProperty('paypointLogo')]
    public ?string $paypointLogo;

    /**
     * @var ?string $externalPaypointId External identifier for the paypoint.
     */
    #[JsonProperty('externalPaypointId')]
    public ?string $externalPaypointId;

    /**
     * @var ?int $parentOrgId Numeric identifier for the parent organization.
     */
    #[JsonProperty('parentOrgId')]
    public ?int $parentOrgId;

    /**
     * @var ?string $parentOrgName Name of the parent organization.
     */
    #[JsonProperty('parentOrgName')]
    public ?string $parentOrgName;

    /**
     * @var ?string $parentOrgLogo URL of the parent organization's logo, when available.
     */
    #[JsonProperty('parentOrgLogo')]
    public ?string $parentOrgLogo;

    /**
     * @var int $transactionCount Total number of approved transactions processed by this device.
     */
    #[JsonProperty('transactionCount')]
    public int $transactionCount;

    /**
     * @var float $volumeProcessed Total volume processed by this device, as the sum of net amounts of approved transactions.
     */
    #[JsonProperty('volumeProcessed')]
    public float $volumeProcessed;

    /**
     * @param array{
     *   operationalStatus: value-of<DeviceQueryRecordOperationalStatus>,
     *   transactionCount: int,
     *   volumeProcessed: float,
     *   deviceId?: ?string,
     *   idCloud?: ?int,
     *   description?: ?string,
     *   serialNumber?: ?string,
     *   friendlyName?: ?string,
     *   make?: ?string,
     *   model?: ?string,
     *   appVersion?: ?string,
     *   osVersion?: ?string,
     *   deviceType?: ?int,
     *   deviceStatus?: ?int,
     *   deviceOs?: ?int,
     *   macAddress?: ?string,
     *   lastHealthCheck?: ?string,
     *   registrationCode?: ?string,
     *   activationAttempts?: ?int,
     *   activationCodeExpiry?: ?string,
     *   createdAt?: ?string,
     *   updatedAt?: ?string,
     *   paypointId?: ?int,
     *   paypointDba?: ?string,
     *   paypointLegal?: ?string,
     *   paypointEntry?: ?string,
     *   paypointLogo?: ?string,
     *   externalPaypointId?: ?string,
     *   parentOrgId?: ?int,
     *   parentOrgName?: ?string,
     *   parentOrgLogo?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->deviceId = $values['deviceId'] ?? null;
        $this->idCloud = $values['idCloud'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->serialNumber = $values['serialNumber'] ?? null;
        $this->friendlyName = $values['friendlyName'] ?? null;
        $this->make = $values['make'] ?? null;
        $this->model = $values['model'] ?? null;
        $this->appVersion = $values['appVersion'] ?? null;
        $this->osVersion = $values['osVersion'] ?? null;
        $this->deviceType = $values['deviceType'] ?? null;
        $this->deviceStatus = $values['deviceStatus'] ?? null;
        $this->operationalStatus = $values['operationalStatus'];
        $this->deviceOs = $values['deviceOs'] ?? null;
        $this->macAddress = $values['macAddress'] ?? null;
        $this->lastHealthCheck = $values['lastHealthCheck'] ?? null;
        $this->registrationCode = $values['registrationCode'] ?? null;
        $this->activationAttempts = $values['activationAttempts'] ?? null;
        $this->activationCodeExpiry = $values['activationCodeExpiry'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
        $this->paypointId = $values['paypointId'] ?? null;
        $this->paypointDba = $values['paypointDba'] ?? null;
        $this->paypointLegal = $values['paypointLegal'] ?? null;
        $this->paypointEntry = $values['paypointEntry'] ?? null;
        $this->paypointLogo = $values['paypointLogo'] ?? null;
        $this->externalPaypointId = $values['externalPaypointId'] ?? null;
        $this->parentOrgId = $values['parentOrgId'] ?? null;
        $this->parentOrgName = $values['parentOrgName'] ?? null;
        $this->parentOrgLogo = $values['parentOrgLogo'] ?? null;
        $this->transactionCount = $values['transactionCount'];
        $this->volumeProcessed = $values['volumeProcessed'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
