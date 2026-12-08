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
    protected $allowedFields    = ['code', 'nom', 'prenom', 'email', 'password', 'fonction', 'reset_token', 'reset_expires', 'photo'];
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

    public function getCodes(): array
    {
        return array_column($this->select('code')->findAll(), 'code');
    }

    public function getByRessource(string $codeRessource): array
    {
        return $this->avecNomComplet()
                    ->join ('enseignant_ressource er', 'er.codeenseignant = enseignant.code')
                    ->where('er.coderessource', $codeRessource)
                    ->ordreAlphabetique()
                    ->findAll();
    }

    public function getByRessourceSelect(string $codeRessource): array
    {
        $enseignants = $this->getParRessource($codeRessource);
        if (empty($enseignants)) $enseignants = $this->getAll();

        return array_column($enseignants, 'nom_complet', 'code');
    }

    public function getRessources(string $codeEnseignant): array
    {
        return $this->db->table  ('enseignant_ressource er')
                        ->select ('r.coderessource, r.nomressource, r.id_semestre')
                        ->join   ('ressource r', 'r.coderessource = er.coderessource')
                        ->where  ('er.codeenseignant', $codeEnseignant)
                        ->orderBy('r.coderessource', 'ASC')
                        ->get()
                        ->getResultArray();
    }

    public function getRessourcesBySemestre(string $codeEnseignant): array
    {
        $ressources = $this->db->table  ('enseignant_ressource er')
                               ->select ('s.code AS semestre_code, r.coderessource, r.nomressource')
                               ->join   ('ressource r', 'r.coderessource = er.coderessource')
                               ->join   ('semestre s' , 's.id_semestre = r.id_semestre')
                               ->where  ('er.codeenseignant', $codeEnseignant)
                               ->orderBy('s.code', 'ASC')
                               ->orderBy('r.coderessource', 'ASC')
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
            'codeenseignant' => $codeEnseignant,
            'coderessource'  => $codeRessource,
        ];

        $dejaPresent = $this->db->table('enseignant_ressource')
                                ->where($lien)
                                ->countAllResults() > 0;

        if ($dejaPresent) return false;

        return $this->db->table('enseignant_ressource')->insert($lien);
    }

    public function retirerRessource(string $codeEnseignant, string $codeRessource): bool
    {
        return $this->db->table('enseignant_ressource')
                        ->where('codeenseignant', $codeEnseignant)
                        ->where('coderessource' , $codeRessource)
                        ->delete();
    }

    public function remplacerRessources(string $codeEnseignant, array $codesRessources): bool
    {
        $lignes = [];
        foreach (array_unique($codesRessources) as $codeRessource)
        {
            $lignes[] = [
                'codeenseignant' => $codeEnseignant,
                'coderessource'  => $codeRessource,
            ];
        }

        $this->db->transStart();

        $this->db->table('enseignant_ressource')
                 ->where('codeenseignant', $codeEnseignant)
                 ->delete();

        if (! empty($lignes))
        {
            $this->db->table('enseignant_ressource')->insertBatch($lignes);
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /*----------------------------------*/
    /* UTILITAIRES                      */
    /*----------------------------------*/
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