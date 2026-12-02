<?php

namespace App\Services;

use App\Enums\StatutColonie;
use App\Enums\StatutRuche;
use App\Exceptions\RucheDejaOccupeeException;
use App\Models\Colonie;
use App\Models\Ruche;
use Illuminate\Support\Facades\DB;

class ColonieService
{
    /**
     * Installe une colonie dans une ruche. Une ruche n'a qu'une colonie active à la fois ;
     * les colonies précédentes restent conservées comme historique.
     */
    public function installer(Ruche $ruche, array $donnees): Colonie
    {
        return DB::transaction(function () use ($ruche, $donnees) {
            $ruche = Ruche::lockForUpdate()->findOrFail($ruche->id);

            if ($ruche->statut !== StatutRuche::Active) {
                throw RucheDejaOccupeeException::ruchePasActive($ruche->code);
            }

            if ($ruche->colonieActive()->exists()) {
                throw RucheDejaOccupeeException::pourRuche($ruche->code);
            }

            $colonie = new Colonie($donnees);
            $colonie->statut = StatutColonie::Active;
            $colonie->exploitation_id = $ruche->exploitation_id;
            $colonie->ruche()->associate($ruche);
            $colonie->save();

            return $colonie;
        });
    }

    /**
     * Met fin à une colonie (essaimée, morte, fusionnée). Elle reste dans l'historique de la ruche.
     */
    public function terminer(Colonie $colonie, StatutColonie $statut): Colonie
    {
        if ($statut === StatutColonie::Active) {
            throw new \InvalidArgumentException('Utilisez installer() pour créer une colonie active.');
        }

        $colonie->statut = $statut;
        $colonie->save();

        return $colonie;
    }
}
