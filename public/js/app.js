// Smile - scripts de l'interface
(function () {
    'use strict';

    // menu latéral sur mobile
    const burger = document.querySelector('[data-burger]');
    const voile = document.querySelector('.voile');
    if (burger) burger.addEventListener('click', () => document.body.classList.toggle('menu-ouvert'));
    if (voile) voile.addEventListener('click', () => document.body.classList.remove('menu-ouvert'));

    // messages flash : fermeture manuelle + disparition automatique
    document.querySelectorAll('.flash').forEach((flash) => {
        const fermer = () => { flash.classList.add('sortie'); setTimeout(() => flash.remove(), 300); };
        flash.querySelector('.flash__fermer')?.addEventListener('click', fermer);
        if (!flash.classList.contains('flash--erreur')) setTimeout(fermer, 5000);
    });

    // confirmation avant suppression (A5 : on peut annuler)
    // il suffit de mettre data-confirmer="message" sur le formulaire
    const modale = document.getElementById('modale-confirmation');
    let formulaireEnAttente = null;

    if (modale) {
        const message = modale.querySelector('[data-message]');
        const titre = modale.querySelector('[data-titre]');
        const fermer = () => { modale.classList.remove('ouverte'); formulaireEnAttente = null; };

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!form.matches('[data-confirmer]') || form.dataset.confirme === '1') return;
            e.preventDefault();
            formulaireEnAttente = form;
            titre.textContent = form.dataset.titre || 'Confirmer la suppression';
            message.textContent = form.dataset.confirmer;
            modale.classList.add('ouverte');
            modale.querySelector('[data-valider]').focus();
        });

        modale.querySelector('[data-valider]').addEventListener('click', () => {
            if (!formulaireEnAttente) return;
            formulaireEnAttente.dataset.confirme = '1';
            formulaireEnAttente.submit();
        });
        modale.querySelectorAll('[data-annuler]').forEach((b) => b.addEventListener('click', fermer));
        modale.addEventListener('click', (e) => { if (e.target === modale) fermer(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') fermer(); });
    }

    // filtres : envoi automatique quand une liste déroulante change
    document.querySelectorAll('form[data-auto] select').forEach((select) => {
        select.addEventListener('change', () => select.form.submit());
    });

    // filtre instantané d'un tableau (data-filtre-tableau="#id")
    document.querySelectorAll('[data-filtre-tableau]').forEach((saisie) => {
        const tableau = document.querySelector(saisie.dataset.filtreTableau);
        if (!tableau) return;
        saisie.addEventListener('input', () => {
            const terme = saisie.value.trim().toLowerCase();
            tableau.querySelectorAll('tbody tr').forEach((tr) => {
                tr.classList.toggle('cache', terme !== '' && !tr.textContent.toLowerCase().includes(terme));
            });
        });
    });

    // listes de cases a cocher : filtre + compteur
    document.querySelectorAll('[data-filtre-choix]').forEach((saisie) => {
        const zone = document.querySelector(saisie.dataset.filtreChoix);
        saisie.addEventListener('input', () => {
            const t = saisie.value.trim().toLowerCase();
            zone.querySelectorAll('label').forEach((l) => l.classList.toggle('cache', t !== '' && !l.textContent.toLowerCase().includes(t)));
        });
    });
    document.querySelectorAll('[data-compter-choix]').forEach((compteur) => {
        const zone = document.querySelector(compteur.dataset.compterChoix);
        const maj = () => { compteur.textContent = zone.querySelectorAll('input:checked').length + ' sélectionné(s)'; };
        zone.addEventListener('change', maj); maj();
    });

    // formulaire de stock : libellé dynamique du bouton
    document.querySelectorAll('[data-operation-stock]').forEach((select) => {
        const bouton = select.form.querySelector('button[type=submit]');
        const libelles = { ajout: 'Ajouter au stock', retrait: 'Retirer du stock', inventaire: 'Fixer le stock' };
        const maj = () => { bouton.textContent = libelles[select.value]; };
        select.addEventListener('change', maj); maj();
    });

    // affiche 1 h 30 sous les champs en minutes
    document.querySelectorAll('input[data-minutes]').forEach((input) => {
        const aide = document.createElement('div');
        aide.className = 'aide';
        input.insertAdjacentElement('afterend', aide);
        const maj = () => {
            const m = parseInt(input.value, 10);
            aide.textContent = Number.isFinite(m) && m >= 60 ? '≈ ' + Math.floor(m / 60) + ' h ' + String(m % 60).padStart(2, '0') : '';
        };
        input.addEventListener('input', maj); maj();
    });

    // afficher / masquer le mot de passe
    document.querySelectorAll('[data-voir-mdp]').forEach((b) => {
        b.addEventListener('click', () => {
            const input = document.getElementById(b.dataset.voirMdp);
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    // inscription : le matricule ne sert que pour un operateur
    const role = document.querySelector('[data-role-inscription]');
    const blocMatricule = document.querySelector('[data-bloc-matricule]');
    if (role && blocMatricule) {
        const maj = () => {
            const op = role.value === 'OPERATEUR';
            blocMatricule.classList.toggle('cache', !op);
            blocMatricule.querySelector('input').required = op;
        };
        role.addEventListener('change', maj); maj();
    }

    // pendant l'envoi : bouton desactive + petit chargement (evite les doubles clics)
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (e.defaultPrevented) return;
        if (form.matches('[data-confirmer]') && form.dataset.confirme !== '1') return;
        modifie = false;
        const bouton = form.querySelector('button[type=submit]:not([data-libre])');
        if (bouton && form.method.toLowerCase() === 'post') {
            setTimeout(() => {
                bouton.disabled = true;
                bouton.classList.add('en-cours');
            }, 0);
        }
    });

    // si on quitte un formulaire rempli sans enregistrer, on previent
    let modifie = false;
    document.querySelectorAll('form.formulaire').forEach((form) => {
        form.addEventListener('input', () => { modifie = true; });
    });
    window.addEventListener('beforeunload', (e) => {
        if (modifie) { e.preventDefault(); e.returnValue = ''; }
    });

    // ligne de tableau cliquable quand elle contient un lien principal
    document.querySelectorAll('.tableau tbody tr').forEach((tr) => {
        const lien = tr.querySelector('a.lien-ligne');
        if (!lien) return;
        tr.classList.add('cliquable');
        tr.addEventListener('click', (e) => {
            if (e.target.closest('a, button, form, input, select, label')) return;
            if (window.getSelection().toString()) return; // l'utilisateur selectionne du texte
            window.location.href = lien.href;
        });
    });

    // bouton imprimer
    document.querySelectorAll('[data-imprimer]').forEach((b) => b.addEventListener('click', () => window.print()));

    // raccourci : touche / pour aller dans la recherche de la page
    document.addEventListener('keydown', (e) => {
        if (e.key !== '/' || e.target.closest('input, textarea, select')) return;
        const recherche = document.querySelector('.filtres input[type=search]');
        if (recherche) { e.preventDefault(); recherche.focus(); }
    });
})();
