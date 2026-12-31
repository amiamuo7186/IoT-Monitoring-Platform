<? declare(strict_types=1);

class Device
{
    private int $id;
    private string $name;
    private string $serialNumber;
    private string $status;

    public function __construct(
        int $id,
        string $name,
        string $serialNumber,
        string $status
    ) {
        $this->id = $id;
        $this->setName($name);
        $this->setSerialNumber($serialNumber);
        $this->setStatus($status);
    }

    // Getters
    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSerialNumber(): string
    {
        return $this->serialNumber;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    // Setters avec validation
    public function setName(string $name): void
    {
        if (trim($name) === '') {
            throw new InvalidArgumentException("Nom invalide.");
        }

        $this->name = $name;
    }

    public function setSerialNumber(string $serialNumber): void
    {
        if (trim($serialNumber) === '') {
            throw new InvalidArgumentException(
                "Le numéro de série est obligatoire."
            );
        }

        $this->serialNumber = $serialNumber;
    }

    public function setStatus(string $status): void
    {
        $allowedStatuses = [
            "active",
            "inactive",
            "maintenance"
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException(
                "État invalide : " . $status
            );
        }

        $this->status = $status;
    }
}?>