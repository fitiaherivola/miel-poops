<?php

namespace App\Http\Controllers;

use App\Services\RapportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Réservé au responsable (middleware), limité à son exploitation. */
class RapportController extends Controller
{
    public function index(Request $request, RapportService $rapports): View
    {
        $annee = $this->annee($request);
        $exploitation = $request->user()->exploitation_id;

        return view('rapports.index', [
            'annee' => $annee,
            'bilan' => $rapports->annuel($exploitation, $annee),
            'classements' => $rapports->classements($exploitation, $annee),
            'campagnes' => $rapports->campagnes($exploitation, $annee),
            'rendements' => $rapports->rendements($exploitation, $annee),
            'autonomie' => $rapports->autonomie($exploitation),
        ]);
    }

    public function export(Request $request, RapportService $rapports): StreamedResponse
    {
        $annee = $this->annee($request);
        $bilan = $rapports->annuel($request->user()->exploitation_id, $annee);

        return response()->streamDownload(function () use ($annee, $bilan) {
            $sortie = fopen('php://output', 'w');
            fwrite($sortie, "\xEF\xBB\xBF"); // accents lisibles dans Excel
            $ligne = fn (array $valeurs) => fputcsv($sortie, $valeurs, ';', '"', '');

            $ligne(['Mois', "Chiffre d'affaires {$annee} (Ar)", "Chiffre d'affaires ".($annee - 1).' (Ar)']);
            foreach (range(1, 12) as $mois) {
                $ligne([sprintf('%02d', $mois), $bilan['ca_mensuel'][$mois - 1], $bilan['ca_mensuel_precedent'][$mois - 1]]);
            }
            $ligne([]);
            foreach (['ca' => "Chiffre d'affaires", 'recettes' => 'Recettes', 'depenses' => 'Dépenses', 'resultat' => 'Résultat'] as $cle => $libelle) {
                $ligne([$libelle, $bilan[$cle]]);
            }
            fclose($sortie);
        }, "rapport-{$annee}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function annee(Request $request): int
    {
        $annee = $request->integer('annee') ?: (int) today()->year;

        return max(2000, min($annee, (int) today()->year));
    }
}
