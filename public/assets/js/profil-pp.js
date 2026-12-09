document.getElementById('photo').addEventListener('change', function () {
    const fichier = this.files[0];
    if (! fichier || ! fichier.type.startsWith('image/')) return;

    document.getElementById('apercu-photo').src = URL.createObjectURL(fichier);
});