<?php

class Delivery
{
    private DateTime $createdAt;
    private DateTime $estimatedAt;
    private ?DateTime $deliveredAt;

    public function __construct(DateTime $createdAt, DateTime $estimatedAt, ?DateTime $deliveredAt = null)
    {
        $this->createdAt = $createdAt;
        $this->estimatedAt = $estimatedAt;
        $this->deliveredAt = $deliveredAt;
    }
    public function isLate(): bool
    {
        if ($this->deliveredAt === null) {
            return false; 
        }
        return $this->deliveredAt > $this->estimatedAt;
    }

    public function getDelayMinutes(): int
    {
        if ($this->deliveredAt === null || !$this->isLate()) {
            return 0;
        }
        $interval = $this->estimatedAt->diff($this->deliveredAt);
        return ($interval->days * 24 * 60) + ($interval->h * 60) + $interval->i;
    }
    public function getDeliveryTime(): int
    {
        if ($this->deliveredAt === null) {
            return 0;
        }
        $interval = $this->createdAt->diff($this->deliveredAt);
        return ($interval->days * 24 * 60) + ($interval->h * 60) + $interval->i;
    }
}