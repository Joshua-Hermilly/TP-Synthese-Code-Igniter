<?php

namespace App\Services;

use App\Models\DsModel;
use App\Models\EnseignantModel;
use App\Models\RattrapageModel;
use App\Models\RessourceModel;
use App\Models\SemestreModel;

class BaseService
{
	private SemestreModel $semestreModel;
	private RessourceModel $ressourceModel;
	private EnseignantModel $enseignantModel;
	private RattrapageModel $rattrapageModel;
	private DsModel $dsModel;

	public function __construct()
	{
		$this->semestreModel   = new SemestreModel  ();
		$this->ressourceModel  = new RessourceModel ();
		$this->enseignantModel = new EnseignantModel();
		$this->rattrapageModel = new RattrapageModel();
		$this->dsModel         = new DsModel        ();
	}

	public function getSelects(): array
	{
		return [
			'semesters' => $this->semestreModel->getPourSelect(),
			'resources' => $this->ressourceModel->getPourSelect(),
			'teachers'  => $this->enseignantModel->getPourSelect(),
		];
	}

	public function majEtats(): void
	{
		$this->rattrapageModel->majEtats();
		$this->dsModel        ->majEtats();
	}

	protected function enMinutes(string $duree): int
	{
		[$heures, $minutes] = explode(':', $duree);

		return (int) $heures * 60 + (int) $minutes;
	}
}
