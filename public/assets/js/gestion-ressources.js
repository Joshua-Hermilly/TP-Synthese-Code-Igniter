document.addEventListener('DOMContentLoaded', function ()
{
	const form           = document.getElementById('resources-form');
	const semesterSelect = document.getElementById('semester-select');
	const resourcesList  = document.getElementById('resources-list');

	const urlRessources = form.dataset.urlRessources;
	const ressourcesEns = JSON.parse(form.dataset.ressources);

	function chargerRessources(semestre)
	{
		fetch(urlRessources + '?semester=' + encodeURIComponent(semestre))
			.then(function (response) { return response.json(); })
			.then(function (ressources)
			{
				resourcesList.innerHTML = '';

				if (ressources.length === 0)
				{
					resourcesList.innerHTML = '<li>Aucune ressource disponible pour ce semestre.</li>';
					return;
				}

				for (const ressource of ressources)
				{
					const li       = document.createElement('li');
					const label    = document.createElement('label');
					const checkbox = document.createElement('input');

					checkbox.type    = 'checkbox';
					checkbox.value   = ressource.code;
					checkbox.checked = ressourcesEns.includes(ressource.code);

					// Garde la sélection à jour quand on change de semestre
					checkbox.addEventListener('change', function ()
					{
						const index = ressourcesEns.indexOf(checkbox.value);

						if (checkbox.checked && index === -1)
						{
							ressourcesEns.push(checkbox.value);
						}
						else if (!checkbox.checked && index !== -1)
						{
							ressourcesEns.splice(index, 1);
						}
					});

					label.appendChild(checkbox);
					label.appendChild(document.createTextNode(' ' + ressource.code + ' - ' + ressource.nom));
					li.appendChild(label);
					resourcesList.appendChild(li);
				}
			})
			.catch(function (err)
			{
				console.error('Erreur chargement ressources :', err);
			});
	}

	form.addEventListener('submit', function ()
	{
		for (const code of ressourcesEns)
		{
			const input = document.createElement('input');
			input.type  = 'hidden';
			input.name  = 'resources[]';
			input.value = code;
			form.appendChild(input);
		}
	});

	semesterSelect.addEventListener('change', function ()
	{
		chargerRessources(semesterSelect.value);
	});

	chargerRessources(semesterSelect.value);
});
