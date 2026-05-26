<?php
class CarRental
{
    private DateTime $pickupDate;
    private DateTime $returnDate;
    private float $pricePerDay;

    public function __construct(DateTime $pickupDate, DateTime $returnDate, float $pricePerDay)
    {
        $this->pickupDate = $pickupDate;
        $this->returnDate = $returnDate;
        $this->pricePerDay = $pricePerDay;
    }
    public function getDays(): int
    {
        $interval = $this->pickupDate->diff($this->returnDate);
        return (int)$interval->format('%a');
    }
    public function getTotalPrice(): float
    {
        return $this->getDays() * $this->pricePerDay;
    }
    public function isOverdue(): bool
    {
        return $this->returnDate < new DateTime();
    }
}