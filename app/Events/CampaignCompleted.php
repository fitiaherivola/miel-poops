<?php

namespace App\Events;

use App\Models\Campagne;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** Déclenché quand une campagne passe à « terminée ». */
class CampaignCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly Campagne $campagne) {}
}
