/* Contrôles de saisie en JavaScript (sans HTML5) - FoodLoop */
document.addEventListener('DOMContentLoaded', () => {
  const tel8 = /^\d{8}$/;
  const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  const regles = {
    formRestaurant: {
      nom:       v => v.length < 3 ? 'Le nom doit contenir au moins 3 caractères.' : '',
      adresse:   v => v.length < 5 ? "L'adresse doit contenir au moins 5 caractères." : '',
      telephone: v => !tel8.test(v) ? 'Le téléphone doit contenir exactement 8 chiffres.' : '',
      type:      v => v === '' ? 'Choisissez un type.' : '',
      statut:    v => v === '' ? 'Choisissez un statut.' : ''
    },
    formAssociation: {
      nom:         v => v.length < 3 ? 'Le nom doit contenir au moins 3 caractères.' : '',
      responsable: v => v.length < 3 ? 'Le responsable doit contenir au moins 3 caractères.' : '',
      adresse:     v => v.length < 5 ? "L'adresse doit contenir au moins 5 caractères." : '',
      email:       v => !emailRe.test(v) ? 'Adresse email invalide.' : '',
      telephone:   v => !tel8.test(v) ? 'Le téléphone doit contenir exactement 8 chiffres.' : ''
    },
    formDon: {
      description:    v => v.length < 5 ? 'La description doit contenir au moins 5 caractères.' : '',
      date_don:       v => v === '' ? 'La date est obligatoire.' : (isNaN(Date.parse(v)) ? 'Date invalide.' : ''),
      quantite:       v => (!/^\d+$/.test(v) || parseInt(v, 10) <= 0) ? 'La quantité doit être un entier positif.' : '',
      id_restaurant:  v => v === '' ? 'Choisissez un restaurant.' : '',
      id_association: v => v === '' ? 'Choisissez une association.' : ''
    }
  };

  function afficher(form, champ, message) {
    const input = form.elements[champ];
    const zone = form.querySelector('[data-err="' + champ + '"]');
    if (input) input.classList.toggle('is-invalid', message !== '');
    if (zone) { zone.textContent = message; zone.style.display = message ? 'block' : 'none'; }
  }

  function verifierChamp(form, champ, fn) {
    const input = form.elements[champ];
    const msg = fn(input.value.trim());
    afficher(form, champ, msg);
    return msg === '';
  }

  Object.keys(regles).forEach(id => {
    const form = document.getElementById(id);
    if (!form) return;
    form.setAttribute('novalidate', 'novalidate');

    Object.keys(regles[id]).forEach(champ => {
      const input = form.elements[champ];
      if (!input) return;
      input.addEventListener('blur', () => verifierChamp(form, champ, regles[id][champ]));
      input.addEventListener('input', () => { if (input.classList.contains('is-invalid')) verifierChamp(form, champ, regles[id][champ]); });
    });

    form.addEventListener('submit', e => {
      let ok = true;
      Object.keys(regles[id]).forEach(champ => {
        if (!verifierChamp(form, champ, regles[id][champ])) ok = false;
      });
      if (!ok) e.preventDefault();
    });
  });

  // Confirmation de suppression
  document.querySelectorAll('.form-suppr').forEach(f => {
    f.addEventListener('submit', e => {
      if (!confirm('Voulez-vous vraiment supprimer cet élément ?')) e.preventDefault();
    });
  });
});
