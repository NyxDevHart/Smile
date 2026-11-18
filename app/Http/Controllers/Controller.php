<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

abstract class Controller
{
    // supprime seulement si rien n'est lie (A4), sinon on renvoie la raison
    // $liens = ['relation' => 'message a afficher']
    protected function supprimerSiPossible(Model $element, array $liens, string $routeListe, string $message): RedirectResponse
    {
        foreach ($liens as $relation => $raison) {
            if ($element->{$relation}()->exists()) {
                return back()->with('erreur', 'Suppression impossible : '.$raison.'.');
            }
        }

        try {
            $element->delete();
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') { // 23503 = cle etrangere (postgres)
                return back()->with('erreur', "Suppression impossible : cet élément est encore référencé par d'autres données.");
            }
            throw $e;
        }

        return redirect()->route($routeListe)->with('succes', $message);
    }

    // export CSV lisible directement dans Excel (separateur ; et BOM UTF-8)
    protected function exporterCsv(string $fichier, array $entetes, iterable $lignes): StreamedResponse
    {
        return response()->streamDownload(function () use ($entetes, $lignes) {
            $sortie = fopen('php://output', 'w');
            fwrite($sortie, "\xEF\xBB\xBF");
            fputcsv($sortie, $entetes, ';');
            foreach ($lignes as $ligne) {
                fputcsv($sortie, $ligne, ';');
            }
            fclose($sortie);
        }, $fichier.'_'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
