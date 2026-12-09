<?php

if (! function_exists('url_photo_profil'))
{
	function url_photo_profil(?string $chemin): string
	{
		if (! empty($chemin) && is_file(FCPATH . $chemin))
		{
			return base_url($chemin);
		}

		return base_url('assets/images/avatar-defaut.svg');
	}
}
