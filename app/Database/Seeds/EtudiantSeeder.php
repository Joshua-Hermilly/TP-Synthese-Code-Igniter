<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EtudiantSeeder extends Seeder
{
	public function run()
	{
		$idsSemestres = $this->getIdsSemestres();

		$etudiants = [
			[
				'code_etudiant' => 'ma000001',
				'nom'           => 'Martin',
				'prenom'        => 'Alice',
				'email'         => 'ma000001@etu.univ-lehavre.fr',
				'classe'        => 'A1',
				'id_semestre'   => $idsSemestres['S1'],
			],
			[
				'code_etudiant' => 'db000002',
				'nom'           => 'Dufour',
				'prenom'        => 'Bob',
				'email'         => 'db000002@etu.univ-lehavre.fr',
				'classe'        => 'A1',
				'id_semestre'   => $idsSemestres['S1'],
			],
			[
				'code_etudiant' => 'cc000003',
				'nom'           => 'Clement',
				'prenom'        => 'Claire',
				'email'         => 'cc000003@etu.univ-lehavre.fr',
				'classe'        => 'B1',
				'id_semestre'   => $idsSemestres['S1'],
			],
			[
				'code_etudiant' => 'rs000004',
				'nom'           => 'Rousseau',
				'prenom'        => 'Samuel',
				'email'         => 'rs000004@etu.univ-lehavre.fr',
				'classe'        => 'B1',
				'id_semestre'   => $idsSemestres['S1'],
			],
			[
				'code_etudiant' => 'ee000005',
				'nom'           => 'Evans',
				'prenom'        => 'Eva',
				'email'         => 'ee000005@etu.univ-lehavre.fr',
				'classe'        => 'C1',
				'id_semestre'   => $idsSemestres['S1'],
			],
			[
				'code_etudiant' => 'tg000006',
				'nom'           => 'Tanguy',
				'prenom'        => 'Guillaume',
				'email'         => 'tg000006@etu.univ-lehavre.fr',
				'classe'        => 'C2',
				'id_semestre'   => $idsSemestres['S1'],
			],
			[
				'code_etudiant' => 'ms000007',
				'nom'           => 'Moreau',
				'prenom'        => 'Sophie',
				'email'         => 'ms000007@etu.univ-lehavre.fr',
				'classe'        => 'B2',
				'id_semestre'   => $idsSemestres['S1'],
			],
			[
				'code_etudiant' => 'ph000008',
				'nom'           => 'Petit',
				'prenom'        => 'Hugo',
				'email'         => 'ph000008@etu.univ-lehavre.fr',
				'classe'        => 'A2',
				'id_semestre'   => $idsSemestres['S1'],
			],
			[
				'code_etudiant' => 'li000009',
				'nom'           => 'Leroy',
				'prenom'        => 'Isabelle',
				'email'         => 'li000009@etu.univ-lehavre.fr',
				'classe'        => 'B2',
				'id_semestre'   => $idsSemestres['S1'],
			],
			[
				'code_etudiant' => 'cj000010',
				'nom'           => 'Carpentier',
				'prenom'        => 'Julien',
				'email'         => 'cj000010@etu.univ-lehavre.fr',
				'classe'        => 'A2',
				'id_semestre'   => $idsSemestres['S1'],
			],
			[
				'code_etudiant' => 'dl000011',
				'nom'           => 'Delacroix',
				'prenom'        => 'Laura',
				'email'         => 'dl000011@etu.univ-lehavre.fr',
				'classe'        => 'E1',
				'id_semestre'   => $idsSemestres['S3'],
			],
			[
				'code_etudiant' => 'vt000012',
				'nom'           => 'Vuitton',
				'prenom'        => 'Thomas',
				'email'         => 'vt000012@etu.univ-lehavre.fr',
				'classe'        => 'E1',
				'id_semestre'   => $idsSemestres['S3'],
			],
			[
				'code_etudiant' => 'mn000013',
				'nom'           => 'Morel',
				'prenom'        => 'Nina',
				'email'         => 'mn000013@etu.univ-lehavre.fr',
				'classe'        => 'F1',
				'id_semestre'   => $idsSemestres['S3'],
			],
			[
				'code_etudiant' => 'cb000014',
				'nom'           => 'Carre',
				'prenom'        => 'Benoit',
				'email'         => 'cb000014@etu.univ-lehavre.fr',
				'classe'        => 'F2',
				'id_semestre'   => $idsSemestres['S3'],
			],
			[
				'code_etudiant' => 'jr000015',
				'nom'           => 'Jacquet',
				'prenom'        => 'Raphael',
				'email'         => 'jr000015@etu.univ-lehavre.fr',
				'classe'        => 'G1',
				'id_semestre'   => $idsSemestres['S3'],
			],
			[
				'code_etudiant' => 'sb000016',
				'nom'           => 'Sorel',
				'prenom'        => 'Baptiste',
				'email'         => 'sb000016@etu.univ-lehavre.fr',
				'classe'        => 'G2',
				'id_semestre'   => $idsSemestres['S3'],
			],
			[
				'code_etudiant' => 'lc000017',
				'nom'           => 'Lemoine',
				'prenom'        => 'Clara',
				'email'         => 'lc000017@etu.univ-lehavre.fr',
				'classe'        => 'E2',
				'id_semestre'   => $idsSemestres['S3'],
			],
			[
				'code_etudiant' => 'md000018',
				'nom'           => 'Martel',
				'prenom'        => 'David',
				'email'         => 'md000018@etu.univ-lehavre.fr',
				'classe'        => 'F2',
				'id_semestre'   => $idsSemestres['S3'],
			],
			[
				'code_etudiant' => 'hp000019',
				'nom'           => 'Hubert',
				'prenom'        => 'Paul',
				'email'         => 'hp000019@etu.univ-lehavre.fr',
				'classe'        => 'G2',
				'id_semestre'   => $idsSemestres['S3'],
			],
			[
				'code_etudiant' => 'nf000020',
				'nom'           => 'Nicolas',
				'prenom'        => 'Fanny',
				'email'         => 'nf000020@etu.univ-lehavre.fr',
				'classe'        => 'E2',
				'id_semestre'   => $idsSemestres['S3'],
			],
			[
				'code_etudiant' => 'kr000021',
				'nom'           => 'Klein',
				'prenom'        => 'Raphael',
				'email'         => 'kr000021@etu.univ-lehavre.fr',
				'classe'        => 'K1',
				'id_semestre'   => $idsSemestres['S5'],
			],
			[
				'code_etudiant' => 'ls000022',
				'nom'           => 'Leroux',
				'prenom'        => 'Sophie',
				'email'         => 'ls000022@etu.univ-lehavre.fr',
				'classe'        => 'K2',
				'id_semestre'   => $idsSemestres['S5'],
			],
			[
				'code_etudiant' => 'mb000023',
				'nom'           => 'Moreau',
				'prenom'        => 'Bastien',
				'email'         => 'mb000023@etu.univ-lehavre.fr',
				'classe'        => 'L1',
				'id_semestre'   => $idsSemestres['S5'],
			],
			[
				'code_etudiant' => 'cd000024',
				'nom'           => 'Charpentier',
				'prenom'        => 'Delphine',
				'email'         => 'cd000024@etu.univ-lehavre.fr',
				'classe'        => 'L2',
				'id_semestre'   => $idsSemestres['S5'],
			],
			[
				'code_etudiant' => 'nf000025',
				'nom'           => 'Neymar',
				'prenom'        => 'Florence',
				'email'         => 'nf000025@etu.univ-lehavre.fr',
				'classe'        => 'K1',
				'id_semestre'   => $idsSemestres['S5'],
			],
			[
				'code_etudiant' => 'gr000026',
				'nom'           => 'Gros',
				'prenom'        => 'Romain',
				'email'         => 'gr000026@etu.univ-lehavre.fr',
				'classe'        => 'L1',
				'id_semestre'   => $idsSemestres['S5'],
			],
			[
				'code_etudiant' => 'vl000027',
				'nom'           => 'Valentin',
				'prenom'        => 'Lise',
				'email'         => 'vl000027@etu.univ-lehavre.fr',
				'classe'        => 'K2',
				'id_semestre'   => $idsSemestres['S5'],
			],
			[
				'code_etudiant' => 'jm000028',
				'nom'           => 'Jacques',
				'prenom'        => 'Maxime',
				'email'         => 'jm000028@etu.univ-lehavre.fr',
				'classe'        => 'L2',
				'id_semestre'   => $idsSemestres['S5'],
			],
			[
				'code_etudiant' => 'pa000029',
				'nom'           => 'Petit',
				'prenom'        => 'Aurélie',
				'email'         => 'pa000029@etu.univ-lehavre.fr',
				'classe'        => 'L2',
				'id_semestre'   => $idsSemestres['S5'],
			],
			[
				'code_etudiant' => 'bc000030',
				'nom'           => 'Bernard',
				'prenom'        => 'Claire',
				'email'         => 'bc000030@etu.univ-lehavre.fr',
				'classe'        => 'K2',
				'id_semestre'   => $idsSemestres['S5'],
			],
		];

		$this->db->table('etudiant')->insertBatch($etudiants);
	}

	/*----------------------------------*/
	/* UTILITAIRES                      */
	/*----------------------------------*/
	private function getIdsSemestres(): array
	{
		$semestres = $this->db->table('semestre')->select('id_semestre, code')->get()->getResultArray();

		return array_column($semestres, 'id_semestre', 'code');
	}
}
