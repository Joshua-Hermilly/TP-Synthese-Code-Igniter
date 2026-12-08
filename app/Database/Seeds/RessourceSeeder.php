<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Ressources R1.01 à R6.06, rattachées au semestre indiqué par leur code (R1 -> S1).
 */
class RessourceSeeder extends Seeder
{
	public function run()
	{
		$ressources = [
			[ 'code_ressource' => 'R1.01', 'nom_ressource' => 'Initiation au developpement'                                 ],
			[ 'code_ressource' => 'R1.02', 'nom_ressource' => 'Developpement interfaces Web'                                ],
			[ 'code_ressource' => 'R1.03', 'nom_ressource' => 'Introduction Architecture'                                   ],
			[ 'code_ressource' => 'R1.04', 'nom_ressource' => 'Introduction Systeme'                                        ],
			[ 'code_ressource' => 'R1.05', 'nom_ressource' => 'Introduction Base de donnees'                                ],
			[ 'code_ressource' => 'R1.06', 'nom_ressource' => 'Mathematiques discretes'                                     ],
			[ 'code_ressource' => 'R1.07', 'nom_ressource' => 'Outils mathematiques fondamentaux'                           ],
			[ 'code_ressource' => 'R1.08', 'nom_ressource' => 'Gestion de projet et des organisations'                      ],
			[ 'code_ressource' => 'R1.09', 'nom_ressource' => 'Economie durable et numerique'                               ],
			[ 'code_ressource' => 'R1.10', 'nom_ressource' => 'Anglais Technique'                                           ],
			[ 'code_ressource' => 'R1.11', 'nom_ressource' => 'Bases de la communication'                                   ],
			[ 'code_ressource' => 'R1.12', 'nom_ressource' => 'Projet Professionnel et Personnel'                           ],
			[ 'code_ressource' => 'R2.01', 'nom_ressource' => 'Developpement oriente objets'                                ],
			[ 'code_ressource' => 'R2.02', 'nom_ressource' => 'Developpement d applications avec IHM'                       ],
			[ 'code_ressource' => 'R2.03', 'nom_ressource' => 'Qualite de developpement'                                    ],
			[ 'code_ressource' => 'R2.04', 'nom_ressource' => 'Communication et fonctionnement bas niveau'                  ],
			[ 'code_ressource' => 'R2.05', 'nom_ressource' => 'Introduction aux services reseaux'                           ],
			[ 'code_ressource' => 'R2.06', 'nom_ressource' => 'Exploitation d une base de donnees'                          ],
			[ 'code_ressource' => 'R2.07', 'nom_ressource' => 'Graphes'                                                     ],
			[ 'code_ressource' => 'R2.08', 'nom_ressource' => 'Outils numeriques pour les statistiques'                     ],
			[ 'code_ressource' => 'R2.09', 'nom_ressource' => 'Methodes Numeriques'                                         ],
			[ 'code_ressource' => 'R2.10', 'nom_ressource' => 'Gestion de projet et des organisations'                      ],
			[ 'code_ressource' => 'R2.11', 'nom_ressource' => 'Droit'                                                       ],
			[ 'code_ressource' => 'R2.12', 'nom_ressource' => 'Anglais dentreprise'                                         ],
			[ 'code_ressource' => 'R2.13', 'nom_ressource' => 'Communication Technique'                                     ],
			[ 'code_ressource' => 'R2.14', 'nom_ressource' => 'Projet Professionnel et Personnel'                           ],
			[ 'code_ressource' => 'R3.01', 'nom_ressource' => 'Developpement WEB'                                           ],
			[ 'code_ressource' => 'R3.02', 'nom_ressource' => 'Developpement Efficace'                                      ],
			[ 'code_ressource' => 'R3.03', 'nom_ressource' => 'Analyse'                                                     ],
			[ 'code_ressource' => 'R3.04', 'nom_ressource' => 'Qualite de developpement 3'                                  ],
			[ 'code_ressource' => 'R3.05', 'nom_ressource' => 'Programmation Systeme'                                       ],
			[ 'code_ressource' => 'R3.06', 'nom_ressource' => 'Architecture des reseaux'                                    ],
			[ 'code_ressource' => 'R3.07', 'nom_ressource' => 'SQL dans un langage de programmation'                        ],
			[ 'code_ressource' => 'R3.08', 'nom_ressource' => 'Probabilites'                                                ],
			[ 'code_ressource' => 'R3.09', 'nom_ressource' => 'Cryptographie et securite'                                   ],
			[ 'code_ressource' => 'R3.10', 'nom_ressource' => 'Management des systemes dinformation'                        ],
			[ 'code_ressource' => 'R3.11', 'nom_ressource' => 'Droits des contrats et du numerique'                         ],
			[ 'code_ressource' => 'R3.12', 'nom_ressource' => 'Anglais 3'                                                   ],
			[ 'code_ressource' => 'R3.13', 'nom_ressource' => 'Communication professionnelle'                               ],
			[ 'code_ressource' => 'R3.14', 'nom_ressource' => 'PPP 3'                                                       ],
			[ 'code_ressource' => 'R4.01', 'nom_ressource' => 'Architecture logicielle'                                     ],
			[ 'code_ressource' => 'R4.02', 'nom_ressource' => 'Qualite de developpement 4'                                  ],
			[ 'code_ressource' => 'R4.03', 'nom_ressource' => 'Qualite et au dela du relationnel'                           ],
			[ 'code_ressource' => 'R4.04', 'nom_ressource' => 'Methodes d optimisation'                                     ],
			[ 'code_ressource' => 'R4.05', 'nom_ressource' => 'Anglais 4'                                                   ],
			[ 'code_ressource' => 'R4.06', 'nom_ressource' => 'Communication interne'                                       ],
			[ 'code_ressource' => 'R4.07', 'nom_ressource' => 'PPP 4'                                                       ],
			[ 'code_ressource' => 'R4.08', 'nom_ressource' => 'Virtualisation'                                              ],
			[ 'code_ressource' => 'R4.09', 'nom_ressource' => 'Management avance des Systemes dinformation'                 ],
			[ 'code_ressource' => 'R4.10', 'nom_ressource' => 'Complement web'                                              ],
			[ 'code_ressource' => 'R4.11', 'nom_ressource' => 'Developpement mobile'                                        ],
			[ 'code_ressource' => 'R4.12', 'nom_ressource' => 'Automates'                                                   ],
			[ 'code_ressource' => 'R5.01', 'nom_ressource' => 'Initiation au management dune equipe de projet informatique' ],
			[ 'code_ressource' => 'R5.02', 'nom_ressource' => 'Projet Personnel et Professionnel'                           ],
			[ 'code_ressource' => 'R5.03', 'nom_ressource' => 'Politique de communication'                                  ],
			[ 'code_ressource' => 'R5.04', 'nom_ressource' => 'Qualite algorithmique'                                       ],
			[ 'code_ressource' => 'R5.05', 'nom_ressource' => 'Programmation avancee'                                       ],
			[ 'code_ressource' => 'R5.06', 'nom_ressource' => 'Programmation multimedia'                                    ],
			[ 'code_ressource' => 'R5.07', 'nom_ressource' => 'Automatisation de la chaine de production'                   ],
			[ 'code_ressource' => 'R5.08', 'nom_ressource' => 'Qualite de developpement'                                    ],
			[ 'code_ressource' => 'R5.09', 'nom_ressource' => 'Virtualisation avancee'                                      ],
			[ 'code_ressource' => 'R5.10', 'nom_ressource' => 'Nouveaux paradigmes de base de donnees'                      ],
			[ 'code_ressource' => 'R5.11', 'nom_ressource' => 'Methodes d optimisation pour laide a la decision'            ],
			[ 'code_ressource' => 'R5.12', 'nom_ressource' => 'Modelisations mathematiques'                                 ],
			[ 'code_ressource' => 'R5.13', 'nom_ressource' => 'Economie durable et numerique'                               ],
			[ 'code_ressource' => 'R5.14', 'nom_ressource' => 'Anglais'                                                     ],
			[ 'code_ressource' => 'R6.01', 'nom_ressource' => 'Initiation a lentrepreneuriat'                               ],
			[ 'code_ressource' => 'R6.02', 'nom_ressource' => 'Droit du numerique et de la propriete intellectuelle'        ],
			[ 'code_ressource' => 'R6.03', 'nom_ressource' => 'Communication organisation et diffusion de linformation'     ],
			[ 'code_ressource' => 'R6.04', 'nom_ressource' => 'Projet Personnel et Professionnel'                           ],
			[ 'code_ressource' => 'R6.05', 'nom_ressource' => 'Developpement avance'                                        ],
			[ 'code_ressource' => 'R6.06', 'nom_ressource' => 'Maintenance applicative'                                     ],
		];

		$idsSemestres = $this->getIdsSemestres();

		foreach ($ressources as $i => $ressource)
		{
			$codeSemestre = 'S' . substr($ressource['code_ressource'], 1, 1);

			$ressources[$i]['id_semestre'] = $idsSemestres[$codeSemestre] ?? null;
		}

		$this->db->table('ressource')->insertBatch($ressources);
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
