<?php

namespace App\Models;

use CodeIgniter\Model;

class EnseignantModel extends Model
{
    /*----------------------------------*/
    /* ATTRIBUTS                        */
    /*----------------------------------*/
    protected $table            = 'enseignant';
    protected $primaryKey       = 'code';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = ['code', 'nom', 'prenom', 'email', 'motdepasse', 'fonction', 'reset_token', 'reset_expires', 'remember_token', 'remember_expires_at', 'photo'];
    protected array $casts      = [ 'reset_expires' => '?datetime'];

    /*----------------------------------*/
    /* GET                              */
    /*----------------------------------*/
    public function getByCodeOrMail(string $identifiant): ?array
    {
        return $this->groupStart()
                        ->where  ('code' , $identifiant)
                        ->orWhere('email', $identifiant)
                    ->groupEnd()
                    ->first();
    }

    public function getByJeton(string $jeton): ?array
    {
        return $this->where('reset_token', $jeton)->first();
    }

    public function getFonction(string $code): ?string
    {
        $enseignant = $this->select('fonction')->find($code);

        return $enseignant['fonction'] ?? null;
    }

    public function getEmail(string $code): ?string
    {
        $enseignant = $this->select('email')->find($code);

        return $enseignant['email'] ?? null;
    }

    public function getNomComplet(string $code): ?string
    {
        $enseignant = $this->avecNomComplet()->find($code);

        return $enseignant['nom_complet'] ?? null;
    }

    public function getPourSelect(): array
    {
        return $this->avecNomComplet()
                    ->ordreAlphabetique()
                    ->findAll();
    }

    public function getPagines(int $parPage, array $filtres = []): array
    {
        return $this->select('code, nom, prenom, email')
                    ->where('fonction', 'ENS')
                    ->appliquerFiltres($filtres)
                    ->orderBy('nom', 'ASC')
                    ->orderBy('prenom', 'ASC')
                    ->paginate($parPage, 'default');
    }

    public function getCodes(): array
    {
        return array_column($this->select('code')->findAll(), 'code');
    }

    public function getByRessource(string $codeRessource): array
    {
        return $this->avecNomComplet()
                    ->join ('enseignantRessource er', 'er.code_enseignant = enseignant.code')
                    ->where('er.code_ressource', $codeRessource)
                    ->ordreAlphabetique()
                    ->findAll();
    }

    public function getByRessourceSelect(string $codeRessource): array
    {
        $enseignants = $this->getByRessource($codeRessource);
        if (empty($enseignants)) $enseignants = $this->getPourSelect();

        return array_column($enseignants, 'nom_complet', 'code');
    }

    public function getRessources(string $codeEnseignant): array
    {
        return $this->db->table  ('enseignantRessource er')
                        ->select ('r.code_ressource, r.nom_ressource, r.id_semestre')
                        ->join   ('ressource r', 'r.code_ressource = er.code_ressource')
                        ->where  ('er.code_enseignant', $codeEnseignant)
                        ->orderBy('r.code_ressource', 'ASC')
                        ->get()
                        ->getResultArray();
    }

    public function getRessourcesBySemestre(string $codeEnseignant): array
    {
        $ressources = $this->db->table  ('enseignantRessource er')
                               ->select ('s.code AS semestre_code, r.code_ressource, r.nom_ressource')
                               ->join   ('ressource r', 'r.code_ressource = er.code_ressource')
                               ->join   ('semestre s' , 's.id_semestre = r.id_semestre')
                               ->where  ('er.code_enseignant', $codeEnseignant)
                               ->orderBy('s.code', 'ASC')
                               ->orderBy('r.code_ressource', 'ASC')
                               ->get()
                               ->getResultArray();

        $parSemestre = [];
        foreach ($ressources as $ressource)
        {
            $parSemestre[$ressource['semestre_code']][] = $ressource;
        }

        return $parSemestre;
    }

    /*----------------------------------*/
    /* SET                              */
    /*----------------------------------*/
    public function creer(array $donnees): bool
    {
        return $this->insert($donnees, false);
    }

    public function modifier(string $code, array $donnees): bool
    {
        unset($donnees['code']);

        return $this->update($code, $donnees);
    }

    public function ajouterRessource(string $codeEnseignant, string $codeRessource): bool
    {
        $lien = [
            'code_enseignant' => $codeEnseignant,
            'code_ressource'  => $codeRessource,
        ];

        $dejaPresent = $this->db->table('enseignantRessource')
                                ->where($lien)
                                ->countAllResults() > 0;

        if ($dejaPresent) return false;

        return $this->db->table('enseignantRessource')->insert($lien);
    }

    public function retirerRessource(string $codeEnseignant, string $codeRessource): bool
    {
        return $this->db->table('enseignantRessource')
                        ->where('code_enseignant', $codeEnseignant)
                        ->where('code_ressource' , $codeRessource)
                        ->delete();
    }

    public function remplacerRessources(string $codeEnseignant, array $codesRessources): bool
    {
        $lignes = [];
        foreach (array_unique($codesRessources) as $codeRessource)
        {
            $lignes[] = [
                'code_enseignant' => $codeEnseignant,
                'code_ressource'  => $codeRessource,
            ];
        }

        $this->db->transStart();

        $this->db->table('enseignantRessource')
                 ->where('code_enseignant', $codeEnseignant)
                 ->delete();

        if (! empty($lignes))
        {
            $this->db->table('enseignantRessource')->insertBatch($lignes);
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function compterDependances(string $codeEnseignant): array
    {
        $rattrapages = $this->db->table('rattrapage r')
                                ->join('ds', 'ds.id_ds = r.id_ds')
                                ->groupStart()
                                    ->where('r.code_enseignant', $codeEnseignant)
                                    ->orWhere('ds.code_enseignant', $codeEnseignant)
                                ->groupEnd()
                                ->countAllResults();

        $absences = $this->db->query(
            'SELECT COUNT(*) AS total FROM absence a
             WHERE a.id_ds IN (SELECT id_ds FROM ds WHERE code_enseignant = ?)
                OR a.id_rattrapage IN (
                    SELECT r.id_rattrapage
                    FROM rattrapage r
                    LEFT JOIN ds ON ds.id_ds = r.id_ds
                    WHERE r.code_enseignant = ? OR ds.code_enseignant = ?
                )',
            [$codeEnseignant, $codeEnseignant, $codeEnseignant]
        )->getRowArray()['total'];

        return [
            'ds'          => $this->db->table('ds')
                                      ->where('code_enseignant', $codeEnseignant)
                                      ->countAllResults(),
            'absences'    => $absences,
            'rattrapages' => $rattrapages,
            'ressources'  => $this->db->table('enseignantRessource')
                                      ->where('code_enseignant', $codeEnseignant)
                                      ->countAllResults(),
        ];
    }

    public function supprimer(string $code): bool
    {
        return (bool) $this->delete($code);
    }

    public function emailUtiliseParUnAutre(string $email, string $code): bool
    {
        return $this->where('email', $email)
                    ->where('code !=', $code)
                    ->countAllResults() > 0;
    }

    /*----------------------------------*/
    /* UTILITAIRES                      */
    /*----------------------------------*/
    private function appliquerFiltres(array $filtres): static
    {
        if (! empty($filtres['keyword']))
        {
            $this->groupStart()
                 ->like('code', $filtres['keyword'], 'both', null, true)
                 ->orLike('nom', $filtres['keyword'], 'both', null, true)
                 ->orLike('prenom', $filtres['keyword'], 'both', null, true)
                 ->orLike('email', $filtres['keyword'], 'both', null, true)
                 ->groupEnd();
        }

        return $this;
    }

    private function avecNomComplet(): static
    {
        return $this->select("enseignant.code, enseignant.nom, enseignant.prenom, enseignant.nom || ' ' || enseignant.prenom AS nom_complet", false);
    }

    private function ordreAlphabetique(): static
    {
        return $this->orderBy('enseignant.nom'   , 'ASC')
                    ->orderBy('enseignant.prenom', 'ASC');
    }
}