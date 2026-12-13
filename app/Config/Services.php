<?php

namespace Config;

use App\Libraries\Notifier;
use App\Services\AuthentificationService;
use App\Services\ElevesService;
use App\Services\EnseignantsService;
use App\Services\ProfilService;
use App\Services\RessourcesServices;
use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
	public static function notifier(bool $getShared = true) : Notifier
	{
		if ($getShared)
		{
			return static::getSharedInstance('notifier');
		}

		return new Notifier();
	}

	public static function eleves(bool $getShared = true): ElevesService
	{
		if ($getShared)
		{
			return static::getSharedInstance('eleves');
		}

		return new ElevesService();
	}

	public static function authentification(bool $getShared = true): AuthentificationService
	{
		if ($getShared)
		{
			return static::getSharedInstance('authentification');
		}

		return new AuthentificationService();
	}

	public static function enseignants(bool $getShared = true): EnseignantsService
	{
		if ($getShared)
		{
			return static::getSharedInstance('enseignants');
		}

		return new EnseignantsService();
	}

	public static function profil(bool $getShared = true): ProfilService
	{
		if ($getShared)
		{
			return static::getSharedInstance('profil');
		}

		return new ProfilService();
	}

	public static function ressources(bool $getShared = true): RessourcesServices
	{
		if ($getShared)
		{
			return static::getSharedInstance('ressources');
		}

		return new RessourcesServices();
	}
}
