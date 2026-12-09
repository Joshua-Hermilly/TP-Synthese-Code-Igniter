<?php
namespace app\services;

use \App\Models\EnseignantModel;

class AuthentificationService
{
	private EnseignantModel $enseignantModel;

	public function __construct()
	{
		$this->enseignantModel = new EnseignantModel();
	}

	public function getParTokenConnexion(string $token): ?array
	{
		var_dump( hash('sha256', $token));
		return $this->enseignantModel
			->where('remember_token', hash('sha256', $token))
			->where('remember_expires_at >', gmdate('Y-m-d H:i:s'))
			->first();
	}

	public function getUtilisateur(string $mailOuCode): ?array
	{
		return $this->enseignantModel->getByCodeOrMail($mailOuCode);
	}

	public function majMotDePasse(string $code, string $motDePasse): bool
	{
		return $this->enseignantModel->modifier($code, [
			'motdepasse'            => password_hash($motDePasse, PASSWORD_DEFAULT),
			'reset_token'           => null,
			'reset_expires'         => null,
			'remember_token'        => null,
			'remember_expires_at'   => null,
		]);
	}

	public function majTokenRemember(string $code, ?string $token, ?int $expiration): bool
	{
		return $this->enseignantModel->modifier($code,
			['remember_token' => hash('sha256', $token),
				'remember_expires_at' => gmdate('Y-m-d H:i:s', $expiration),
			]);
	}

	public function majTokenReset(string $code, ?string $token, ?int $expiration): bool
	{
		return $this->enseignantModel->modifier($code, [
			'reset_token'   => $token,
			'reset_expires' => $expiration,
		]);
	}

	public function getParTokenReset(string $token): ?array
	{
		return $this->enseignantModel->getByJeton($token);
	}

}