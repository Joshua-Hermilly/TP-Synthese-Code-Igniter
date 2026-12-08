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
use App\Controllers\AuthController;

class DS extends BaseController
{
    protected $dsModel;
    protected $semesterModel;
    protected $resourceModel;
    protected $teacherModel;
    protected $studentModel;
    protected $absentModel;
    protected $authController;
    protected $emailController;

    public function __construct()
    {
        helper(['form']);

        $this->dsModel         = new DsModel();
        $this->semesterModel   = new SemestreModel();
        $this->resourceModel   = new RessourceModel();
        $this->teacherModel    = new EnseignantModel();
        $this->studentModel    = new EtudiantModel();
        $this->absentModel     = new AbsenceModel();
		$this->authController  = new AuthController();
        $this->emailController = new MailController();

        session()->set('role', $this->teacherModel->getFonction(session()->get('code') ?? ''));
    }

    /**
     * Liste des DS avec filtres
     */
    public function index()
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }

        // Rattrapages passés -> TERMINE, puis les DS concernés suivent
        model(RattrapageModel::class)->majEtats();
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

        $data['dsList' ] = $this->dsModel->getPagines($perPage, $filters);
        $data['pager'  ] = $this->dsModel->pager;
        $data['filters'] = $filters;

        $data['semesters'] = $this->semesterModel->getPourSelect();
        $data['resources'] = $this->resourceModel->getPourSelect();
        $data['teachers' ] = $this->teacherModel ->getPourSelect();

        return view('ds/index', $data);
    }

    /**
     * Détail d'un DS
     */
    public function detail($id = null)
    {
        if ($this->authController->isConnected())
        {
            session()->setTempdata('redirect_after_login', 'ds/detail/' . $id, 300);
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if (!$id)
        {
            return redirect()->to('ds')->with('error', 'ID du DS non spécifié');
        }

        $perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
        $keyword = $this->request->getGet('keyword') ?? '';

        $ds = $this->dsModel->getAvecDetails((int) $id);
        if (!$ds)
        {
            return redirect()->to('ds')->with('error', 'DS non trouvé');
        }

        $data['students'] = $this->studentModel->getAbsentsDuDs((int) $id, $perPage, $keyword);
        $data['pager'   ] = $this->studentModel->pager;
        $data['keyword' ] = $keyword;
        $data['ds'      ] = $ds;

        return view('ds/detail', $data);
    }

    /**
     * Formulaire d'ajout d'un DS
     */
    public function ajout()
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isDE())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        $perPage  = max((int) ($this->request->getGet('perPage') ?? 10), 1);
        $keyword  = $this->request->getGet('keyword') ?? '';

        $data['semesters'] = $this->semesterModel->getPourSelect();
        $selectedSemester  = $this->request->getGet('semester') ?? (array_key_first($data['semesters']) ?? '');

        $data['resources'] = $this->resourceModel->getParSemestrePourSelect($selectedSemester);
        $selectedResource  = array_key_first($data['resources']) ?? '';

        $data['teachers'] = $this->teacherModel->getByRessourceSelect($selectedResource);
        $data['types'   ] = TypeExam::pourSelect();

        $data['keyword' ] = $keyword;
        $data['students'] = $this->studentModel->getEtudiantsDuSemestrePagines($selectedSemester, $perPage, $keyword);
        $data['pager'   ] = $this->studentModel->pager;

        $data['semester'] = [$selectedSemester];
        $data['resource'] = [$selectedResource];
        $data['teacher' ] = [array_key_first($data['teachers']) ?? ''];
        $data['type'    ] = [array_key_first($data['types']) ?? ''];

        $data['validation'] = \Config\Services::validation();

        return view('ds/ajout', $data);
    }

    /**
     * Sauvegarde d'un nouveau DS
     */
    public function save()
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isDE())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        $rules = [
            'semester' => 'required|in_list[' . implode(',', $this->semesterModel->getCodes()) . ']',
            'resource' => 'required|in_list[' . implode(',', $this->resourceModel->getCodes()) . ']',
            'teacher'  => 'required|in_list[' . implode(',', $this->teacherModel ->getCodes()) . ']',
            'date'     => 'required|valid_date',
            'type'     => 'required|in_list[' . TypeExam::pourInList() . ']',
            'duration' => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]'
        ];

        if (!$this->validate($rules))
        {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $semesterCode = $this->request->getPost('semester');
        $resourceCode = $this->request->getPost('resource');
        $teacherCode  = $this->request->getPost('teacher');
        $date         = $this->request->getPost('date');
        $type         = $this->request->getPost('type');
        $dureeMinutes = $this->enMinutes($this->request->getPost('duration'));

        $dsId = $this->dsModel->creer([
            'id_semestre'    => $this->semesterModel->getIdParCode($semesterCode),
            'date_ds'        => $date,
            'duree_minutes'  => $dureeMinutes,
            'type_exam'      => $type,
            'code_ressource'  => $resourceCode,
            'code_enseignant' => $teacherCode,
            'etat'           => Etat::EN_ATTENTE->value,
        ]);

        if (!$dsId)
        {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la création du DS');
        }

        // Absences : les cases cochées arrivent sous la forme absent[code] = 1
        $absents   = array_keys($this->request->getPost('absent'  ) ?? []);
        $justifies = array_keys($this->request->getPost('justifie') ?? []);

        $this->absentModel->remplacerPourDs($dsId, $absents, $justifies);
        $this->dsModel->recalculerEtat($dsId);

        // Mail à l'enseignant
        $enseignant = $this->teacherModel->find($teacherCode);

        $message = "<p>Bonjour " . esc($enseignant['prenom']) . ",</p>"
            . "<p>Un nouveau DS a été ajouté avec succès.</p>"
            . "<p><b>Détails de l'examen :</b><br>"
            . "Date : " . esc($date) . "<br>"
            . "Ressource : " . esc($resourceCode) . "<br>"
            . "Type : " . esc(TypeExam::from($type)->libelle()) . "<br>"
            . "Durée : " . $dureeMinutes . " minutes<br><br>"
            . "Lien vers le DS : <a href=\"" . base_url('ds/detail/' . $dsId) . "\">Cliquez ici</a></p><br>"
            . "<p>Les participants aux rattrapages sont :</p><br>";

        foreach ($this->studentModel->getNomsComplets($absents) as $nomComplet)
        {
            $message .= "<p> - " . esc($nomComplet) . "</p><br>";
        }
        $message .= "<p>Cordialement,<br>L'équipe MYSGRDS.</p>";

        if (! empty($enseignant['email']))
        {
            $this->emailController->sendMail($enseignant['email'], 'Nouveau DS Ajouté', $message);
        }

        return redirect()->to('ds/detail/' . $dsId)->with('success', 'DS ajouté avec succès');
    }

    /**
     * Formulaire de modification d'un DS
     */
    public function modifier($id)
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isDE())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        $ds = $this->dsModel->getAvecDetails((int) $id);
        if (!$ds)
        {
            return redirect()->to('ds')->with('error', 'DS non trouvé');
        }

        $perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
        $keyword = $this->request->getGet('keyword') ?? '';

        $data['students'  ] = $this->studentModel->getEtudiantsDuSemestreAvecAbsencePagines($ds['semestre_code'], (int) $id, $perPage, $keyword);
        $data['pager'     ] = $this->studentModel->pager;
        $data['keyword'   ] = $keyword;
        $data['ds'        ] = $ds;
        $data['types'     ] = TypeExam::pourSelect();
        $data['validation'] = \Config\Services::validation();

        return view('ds/modifier', $data);
    }

    /**
     * Mise à jour d'un DS
     */
    public function update($id)
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isDE())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        $id = (int) $id;
        $ds = $this->dsModel->getAvecDetails($id);
        if (!$ds)
        {
            return redirect()->to('ds')->with('error', 'DS non trouvé');
        }

        $rules = [
            'date'     => 'required|valid_date',
            'type'     => 'required|in_list[' . TypeExam::pourInList() . ']',
            'duration' => 'required|regex_match[/^(?:[01]\d|2[0-3]):[0-5]\d$/]'
        ];

        if (!$this->validate($rules))
        {
            $perPage = max((int) ($this->request->getGet('perPage') ?? 10), 1);
            $keyword = $this->request->getGet('keyword') ?? '';

            $data['students'  ] = $this->studentModel->getEtudiantsDuSemestreAvecAbsencePagines($ds['semestre_code'], $id, $perPage, $keyword);
            $data['pager'     ] = $this->studentModel->pager;
            $data['keyword'   ] = $keyword;
            $data['ds'        ] = $ds;
            $data['types'     ] = TypeExam::pourSelect();
            $data['validation'] = $this->validator;

            return view('ds/modifier', $data);
        }

        $date         = $this->request->getPost('date');
        $type         = $this->request->getPost('type');
        $dureeMinutes = $this->enMinutes($this->request->getPost('duration'));

        $success = $this->dsModel->modifier($id, [
            'date_ds'       => $date,
            'duree_minutes' => $dureeMinutes,
            'type_exam'     => $type,
        ]);

        if (!$success)
        {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la modification du DS');
        }

        // Absences : on remplace toutes celles du DS, puis on recalcule son état
        $absents   = array_keys($this->request->getPost('absent'  ) ?? []);
        $justifies = array_keys($this->request->getPost('justifie') ?? []);

        $this->absentModel->remplacerPourDs($id, $absents, $justifies);
        $this->dsModel->recalculerEtat($id);

        // Mail à l'enseignant
        $message = "<p>Bonjour " . esc($ds['enseignant_prenom']) . ",</p>"
            . "<p>Le DS prévu le " . esc($ds['date_ds']) . " a été modifié.</p>"
            . "<p><b>Nouveaux détails de l'examen :</b><br>"
            . "Date : " . esc($date) . "<br>"
            . "Type : " . esc(TypeExam::from($type)->libelle()) . "<br>"
            . "Durée : " . $dureeMinutes . " minutes<br><br>"
            . "Lien vers le DS : <a href=\"" . base_url('ds/detail/' . $id) . "\">Cliquez ici</a></p><br>"
            . "<p>Les participants aux rattrapages sont :</p><br>";

        foreach ($this->studentModel->getNomsComplets($absents) as $nomComplet)
        {
            $message .= "<p> - " . esc($nomComplet) . "</p><br>";
        }
        $message .= "<p>Cordialement,<br>L'équipe MYSGRDS.</p>";

        if (! empty($ds['enseignant_email']))
        {
            $this->emailController->sendMail($ds['enseignant_email'], 'DS Modifié', $message);
        }

        return redirect()->to('ds/detail/' . $id)->with('success', 'DS modifié avec succès');
    }

    /**
     * Valider un rattrapage pour un DS
     */
    public function validerRattrapage($id)
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isENS())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }

        // TODO: Implémenter la validation de rattrapage
        return redirect()->to('ds/detail/' . $id)->with('success', 'Rattrapage validé');
    }

    /**
     * Refuser un rattrapage pour un DS
     */
    public function refuserRattrapage($id)
    {
        if ($this->authController->isConnected())
        {
            return redirect()->to('connecter')->with('error', 'Vous n\'êtes pas connecté.');
        }
        if ($this->authController->isENS())
        {
            return redirect()->to('rattrapage')->with('error', 'Vous n\'avez pas la permission d\'accéder à cette page.');
        }
        if (!$id)
        {
            return redirect()->to('ds')->with('error', 'ID du DS non spécifié');
        }

        if (!$this->dsModel->find($id))
        {
            return redirect()->to('ds')->with('error', 'DS non trouvé');
        }

        if (!$this->dsModel->modifierEtat((int) $id, Etat::REFUSE))
        {
            return redirect()->to('ds')->with('error', 'Erreur lors du refus du rattrapage.');
        }

        return redirect()->to('ds')->with('success', 'Rattrapage refusé avec succès. État du DS mis à jour.');
    }

    /**
     * API: Récupérer les ressources par semestre
     */
    public function getResourcesBySemester()
    {
        $semester  = $this->request->getGet('semester') ?? '';
        $resources = $this->resourceModel->getParSemestrePourAjax($semester);

        return $this->response->setJSON($resources);
    }

    /**
     * API: Récupérer les professeurs par ressource
     */
    public function getTeachersByResource()
    {
        $resource = $this->request->getGet('resource') ?? '';
        $teachers = $this->teacherModel->getByRessource($resource);

        $result = [];
        foreach ($teachers as $teacher)
        {
            $result[] = [
                'code'     => $teacher['code'],
                'fullname' => $teacher['nom_complet'],
            ];
        }

        return $this->response->setJSON($result);
    }

    /**
     * API: Récupérer les étudiants par semestre
     */
    public function getStudentsBySemester()
    {
        $semester = $this->request->getGet('semester') ?? '';
        $keyword  = $this->request->getGet('keyword' ) ?? '';
        $students = $this->studentModel->getEtudiantsDuSemestrePourAjax($semester, $keyword);

        return $this->response->setJSON($students);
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
