<?php

namespace App\Services;

use App\Exceptions\CapaciteDepasseeException;
use App\Models\Exploitation;
use App\Models\Ruche;
use App\Models\Rucher;
use Illuminate\Support\Facades\DB;

class RucheService
{
    /**
     * Crée une ruche dans un rucher en respectant les capacités :
     * - capacité maximale du rucher ;
     * - capacité maximale de l'exploitation (si elle est renseignée, > 0).
     *
     * Les lignes du rucher et de l'exploitation sont verrouillées dans la transaction
     * pour éviter que deux créations simultanées dépassent la capacité.
     */
    public function creer(Rucher $rucher, array $donnees): Ruche
    {
        return DB::transaction(function () use ($rucher, $donnees) {
            $rucher = Rucher::lockForUpdate()->findOrFail($rucher->id);
            $exploitation = Exploitation::lockForUpdate()->findOrFail($rucher->exploitation_id);

            if ($rucher->ruches()->count() >= $rucher->capacite_max) {
                throw CapaciteDepasseeException::pourRucher($rucher->nom, $rucher->capacite_max);
            }

            if ($exploitation->capacite_ruches > 0) {
                $total = Ruche::where('exploitation_id', $exploitation->id)->count();

                if ($total >= $exploitation->capacite_ruches) {
                    throw CapaciteDepasseeException::pourExploitation($exploitation->capacite_ruches);
                }
            }

            $ruche = new Ruche($donnees);
            $ruche->exploitation_id = $rucher->exploitation_id;
            $ruche->rucher()->associate($rucher);
            $ruche->save();

            return $ruche;
        });
    }
}
