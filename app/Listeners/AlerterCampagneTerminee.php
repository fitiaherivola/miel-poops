<?php

namespace App\Listeners;

use App\Events\CampaignCompleted;
use App\Services\AlerteService;

class AlerterCampagneTerminee
{
    public function __construct(private readonly AlerteService $alertes) {}

    public function handle(CampaignCompleted $event): void
    {
        $this->alertes->campagneTerminee($event->campagne);
    }
}
