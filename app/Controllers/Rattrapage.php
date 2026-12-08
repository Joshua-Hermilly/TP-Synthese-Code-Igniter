<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Enums\Etat;
use App\Enums\TypeExam;
use App\Models\AbsenceModel;
use App\Models\DsModel;
use App\Models\EnseignantModel;
use App\Models\EtudiantModel;
use App\Models\RattrapageModel;
use App\Models\RessourceModel;
use App\Models\SemestreModel;

class Rattrapage extends BaseController
{
    protected $rattrapageModel;
    protected $dsModel;
    protected $teacherModel;
    protected $studentModel;
    protected $semesterModel;
    protected $resourceModel;
    protected $absenceModel;
    protected $authController;
    protected $emailControl;

    public function __construct()
    {
        helper(['form']);

        $this->rattrapageModel = new RattrapageModel();
        $this->dsModel         = new DsModel();
        $this->teacherModel    = new EnseignantModel();
        $this->studentModel    = new EtudiantModel();
        $this->semesterModel   = new SemestreModel();
        $this->resourceModel   = new RessourceModel();
        $this->absenceModel    = new AbsenceModel();
		$this->authController  = new AuthController();
        $this->emailControl    = new MailController();

        session()->set('role', $this->teacherModel->getFonction(session()->get('code') ?? ''));
    }

    /**
     * Liste des rattrapages avec filtres
     */
    public function index()
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }

        // Rattrapages passés -> TERMINE, puis les DS concernés suivent
        $this->rattrapageModel->majEtats();
        $this->dsModel->majEtatsParDate();

        $perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);

        $filters = [
            'keyword'    => $this->request->getGet('keyword'   ) ?? '',
            'resource'   => $this->request->getGet('resource'  ) ?? '',
            'semester'   => $this->request->getGet('semester'  ) ?? '',
            'teacher'    => $this->request->getGet('teacher'   ) ?? '',
            'date_debut' => $this->request->getGet('date_debut') ?? '',
            'date_fin'   => $this->request->getGet('date_fin'  ) ?? ''
        ];

        $data['rattrapagesList'] = $this->rattrapageModel->getPagines($perPage, $filters);
        $data['pager'          ] = $this->rattrapageModel->pager;
        $data['filters'        ] = $filters;

        $data['semesters'] = $this->semesterModel->getPourSelect();
        $data['resources'] = $this->resourceModel->getPourSelect();
        $data['teachers' ] = $this->teacherModel ->getPourSelect();

        return view('rattrapage/index', $data);
    }

    /**
     * Formulaire d'ajout d'un rattrapage (depuis un DS)
     */
    public function ajout($idDs)
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isENS())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        $ds = $this->dsModel->getAvecDetails((int) $idDs);
        if (!$ds)
        {
            return redirect()->to('ds')->with('error', 'DS non trouvé');
        }

        $perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
        $keyword = $this->request->getGet('keyword') ?? '';

        $data['DSInformation'] = $this->informationsDs($ds);
        $data['keyword'      ] = $keyword;
        $data['students'     ] = $this->studentModel->getAbsentsAvecConvocation((int) $idDs, $perPage, $keyword);
        $data['pager'        ] = $this->studentModel->pager;
        $data['types'        ] = TypeExam::pourSelect();

        return view('rattrapage/ajout', $data);
    }

    /**
     * Création d'un rattrapage + convocation des étudiants cochés
     */
    public function save($idDs)
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isENS())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        $idDs = (int) $idDs;
        $ds   = $this->dsModel->getAvecDetails($idDs);
        if (!$ds)
        {
            return redirect()->to('ds')->with('error', 'DS non trouvé');
        }

        // justify[code] = 'on' (coché) ou 'off' (champ caché)
        $justify = $this->request->getPost('justify') ?? [];

        $rules = [
            'date'     => 'required|valid_date',
            'hour'     => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]',
            'type'     => 'required|in_list[' . TypeExam::pourInList() . ']',
            'duration' => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]',
            'room'     => 'required|alpha_numeric|exact_length[3]',
            'justify.*'=> 'in_list[on,off]',
        ];

        if (!$this->validate($rules))
        {
            $perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
            $keyword = $this->request->getGet('keyword') ?? '';

            return view('rattrapage/ajout', [
                'validation'    => $this->validator,
                'DSInformation' => $this->informationsDs($ds),
                'types'         => TypeExam::pourSelect(),
                'students'      => $this->studentModel->getAbsentsAvecConvocation($idDs, $perPage, $keyword),
                'pager'         => $this->studentModel->pager,
                'keyword'       => $keyword,
                'old_justify'   => $justify,
            ]);
        }

        $post = $this->request->getPost();

        $idRattrapage = $this->rattrapageModel->creer([
            'id_ds'           => $idDs,
            'code_enseignant' => $ds['enseignant_code'],
            'date_rattrapage' => $post['date'],
            'duree_minutes'   => $this->enMinutes($post['duration']),
            'heure_debut'     => $post['hour'],
            'etat'            => Etat::PREVU->value,
            'mail_envoye'     => false,
            'type_exam'       => $post['type'],
            'salle'           => $post['room'],
        ]);

        if (!$idRattrapage)
        {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la création du rattrapage');
        }

        // Étudiants cochés -> convoqués à ce rattrapage
        $codesConvoques = [];
        foreach ($justify as $code => $valeur)
        {
            if ($valeur === 'on') $codesConvoques[] = $code;
        }

        $this->absenceModel->convoquer($idRattrapage, $idDs, $codesConvoques);
        $this->dsModel->recalculerEtat($idDs);

        // Mails aux convoqués
        foreach ($this->studentModel->getConvoquesDuRattrapage($idRattrapage) as $student)
        {
            $message = "<p>Bonjour " . esc($student['prenom']) . " " . esc($student['nom']) . ",</p>"
                . "<p>Un rattrapage a été programmé pour le DS initialement prévu le " . esc($ds['date_ds']) . ".</p>"
                . "<p><b>Détails du rattrapage :</b><br>"
                . "Date : " . esc($post['date']) . "<br>"
                . "Heure : " . esc($post['hour']) . "<br>"
                . "Durée : " . esc($post['duration']) . "<br>"
                . "Salle : " . esc($post['room']) . "<br>"
                . "Type : " . esc(TypeExam::from($post['type'])->libelle()) . "</p>"
                . "<p>Veuillez vous présenter à l'heure indiquée.</p>"
                . "<p>Cordialement,<br>L'équipe MySGRDS</p>";

            if (! empty($student['email']))
            {
                $this->emailControl->sendMail($student['email'], 'Nouveau Rattrapage le ' . $post['date'], $message);
            }
        }
        $this->rattrapageModel->marquerMailEnvoye($idRattrapage);

        return redirect()->to('rattrapage')->with('success', 'Rattrapage ajouté avec succès');
    }

    /**
     * Annulation d'un rattrapage
     */
    public function refuser($id)
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isENS())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        $id         = (int) $id;
        $rattrapage = $this->rattrapageModel->getAvecDetails($id);
        if (!$rattrapage)
        {
            return redirect()->to('rattrapage')->with('error', 'Rattrapage non trouvé');
        }

        // On récupère les convoqués AVANT de les retirer, pour les prévenir
        $convoques = $this->studentModel->getConvoquesDuRattrapage($id);

        $this->rattrapageModel->modifierEtat($id, Etat::REFUSE);
        $this->absenceModel->deconvoquer($id);
        $this->dsModel->recalculerEtat((int) $rattrapage['id_ds']);

        foreach ($convoques as $student)
        {
            if (empty($student['email'])) continue;

            $this->emailControl->sendMail($student['email'], 'Rattrapage ANNULÉ pour le DS du ' . $rattrapage['date_ds'],
                "<p>Bonjour " . esc($student['prenom']) . " " . esc($student['nom']) . ",</p>"
                . "<p>Le rattrapage initialement prévu le " . esc($rattrapage['date_rattrapage']) . " pour le DS du " . esc($rattrapage['date_ds']) . " a été annulé.</p>"
                . "<p>Cordialement,<br>L'équipe MySGRDS</p>"
            );
        }

        return redirect()->to('rattrapage')->with('success', 'Rattrapage annulé avec succès.');
    }

    /**
     * Détail d'un rattrapage
     */
    public function detail($id)
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }

        $rattrapage = $this->rattrapageModel->getAvecDetails((int) $id);
        if (!$rattrapage)
        {
            return redirect()->to('rattrapage')->with('error', 'Rattrapage non trouvé');
        }

        $perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
        $keyword = $this->request->getGet('keyword') ?? '';

        // Étudiants convoqués aux rattrapages de ce DS
        $data['students'  ] = $this->studentModel->getConvoquesDuDs((int) $rattrapage['id_ds'], $perPage, $keyword);
        $data['pager'     ] = $this->studentModel->pager;
        $data['keyword'   ] = $keyword;
        $data['rattrapage'] = $rattrapage;

        return view('rattrapage/detail', $data);
    }

    /**
     * Formulaire de modification d'un rattrapage
     */
    public function modifier($id)
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isENS())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        $rattrapage = $this->rattrapageModel->getAvecDetails((int) $id);
        if (!$rattrapage)
        {
            return redirect()->to('rattrapage')->with('error', 'Rattrapage non trouvé');
        }

        $perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
        $keyword = $this->request->getGet('keyword') ?? '';

        // Absents du DS, avec le rattrapage auquel ils sont convoqués
        $data['students'  ] = $this->studentModel->getAbsentsAvecConvocation((int) $rattrapage['id_ds'], $perPage, $keyword);
        $data['pager'     ] = $this->studentModel->pager;
        $data['keyword'   ] = $keyword;
        $data['rattrapage'] = $rattrapage;
        $data['types'     ] = TypeExam::pourSelect();
        $data['validation'] = \Config\Services::validation();

        return view('rattrapage/modifier', $data);
    }

    /**
     * Mise à jour d'un rattrapage
     */
    public function update($id)
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isENS())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        $id         = (int) $id;
        $rattrapage = $this->rattrapageModel->getAvecDetails($id);
        if (!$rattrapage)
        {
            return redirect()->to('rattrapage')->with('error', 'Rattrapage non trouvé');
        }

        $rules = [
            'date'     => 'required|valid_date',
            'hour'     => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]',
            'type'     => 'required|in_list[' . TypeExam::pourInList() . ']',
            'duration' => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]',
            'room'     => 'required|alpha_numeric|exact_length[3]',
        ];

        if (!$this->validate($rules))
        {
            $perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
            $keyword = $this->request->getGet('keyword') ?? '';

            $data['students'  ] = $this->studentModel->getAbsentsAvecConvocation((int) $rattrapage['id_ds'], $perPage, $keyword);
            $data['pager'     ] = $this->studentModel->pager;
            $data['keyword'   ] = $keyword;
            $data['rattrapage'] = $rattrapage;
            $data['types'     ] = TypeExam::pourSelect();
            $data['validation'] = $this->validator;

            return view('rattrapage/modifier', $data);
        }

        $post = $this->request->getPost();

        $success = $this->rattrapageModel->modifier($id, [
            'date_rattrapage' => $post['date'],
            'duree_minutes'   => $this->enMinutes($post['duration']),
            'heure_debut'     => $post['hour'],
            'salle'           => $post['room'],
            'type_exam'       => $post['type'],
            'etat'            => Etat::PREVU->value,
        ]);

        if (!$success)
        {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la modification du rattrapage');
        }

        // Cases cochées : rattrape[code] = 1
        $codesConvoques = array_keys($this->request->getPost('rattrape') ?? []);

        $this->absenceModel->synchroniserConvocations($id, (int) $rattrapage['id_ds'], $codesConvoques);
        $this->dsModel->recalculerEtat((int) $rattrapage['id_ds']);

        foreach ($this->studentModel->getConvoquesDuRattrapage($id) as $student)
        {
            if (empty($student['email'])) continue;

            $this->emailControl->sendMail($student['email'], 'Modification Rattrapage le ' . $post['date'],
                "<p>Bonjour " . esc($student['prenom']) . " " . esc($student['nom']) . ",</p>"
                . "<p>Le rattrapage initialement prévu a été modifié. Voici les nouveaux détails :</p>"
                . "<p><b>Détails du rattrapage :</b><br>"
                . "Ressource : " . esc($rattrapage['code_ressource'] . ' ' . $rattrapage['nom_ressource']) . "<br>"
                . "Date : " . esc($post['date']) . "<br>"
                . "Heure : " . esc($post['hour']) . "<br>"
                . "Durée : " . esc($post['duration']) . "<br>"
                . "Salle : " . esc($post['room']) . "<br>"
                . "Type : " . esc(TypeExam::from($post['type'])->libelle()) . "</p>"
                . "<p>Veuillez vous présenter à l'heure indiquée.</p>"
                . "<p>Cordialement,<br>L'équipe MySGRDS</p>"
            );
        }

        return redirect()->to('rattrapage/detail/' . $id)->with('success', 'Rattrapage modifié avec succès');
    }

    /**
     * Informations du DS affichées dans le formulaire d'ajout
     */
    private function informationsDs(array $ds): array
    {
        return [
            'idDs'           => $ds['id_ds'],
            'codeEnseignant' => $ds['enseignant_code'],
            'semester'       => $ds['semestre_code'],
            'resource'       => $ds['code_ressource'] . ' ' . $ds['nom_ressource'],
            'teacher'        => $ds['enseignant_complet'],
            'date'           => $ds['date_ds'],
            'type'           => $ds['type_exam'],
            'duration'       => $ds['duree_minutes'],
        ];
    }

    /**
     * "01:30" -> 90
     */
    private function enMinutes(string $duree): int
    {
        [$heures, $minutes] = explode(':', $duree);

        return ((int) $heures * 60) + (int) $minutes;
    }
}
