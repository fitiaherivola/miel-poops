<?php

namespace App\Listeners;

use App\Events\StockCritical;
use App\Services\AlerteService;

class AlerterStockCritique
{
    public function __construct(private readonly AlerteService $alertes) {}

    public function handle(StockCritical $event): void
    {
        $this->alertes->stockCritique($event->produit);
    }
}
