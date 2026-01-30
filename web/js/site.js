/**
 * Rechargement AJAX générique
 * - Intercepte la soumission des formulaires qui ont data-ajax="true"
 * - Envoie le formulaire en AJAX (POST)
 * - Met à jour un bloc de résultat + un message si data-target / data-message sont présents
 *
 * @listens submit
 * @param {Event} e Événement de soumission du formulaire
 *
 * @returns {void}
 */
$(document).on('submit', 'form[data-ajax="true"]', function (e) 
{
    // Empeche le rechargement de la page 
    e.preventDefault();

    /** @type {JQuery} */
    var form = $(this);

    /** @type {string|undefined} Sélecteur de la zone où injecter le HTML renvoyé */
    var targetResults = form.data('target');

    /** @type {string|undefined} Sélecteur de la zone où afficher un message texte */
    var targetMessage = form.data('message');

    /**
     * Structure attendue côté serveur (JSON)
     * @typedef {Object} AjaxResponse
     * @property {string=} status  Type de notif : 'success' | 'warning' | 'error' | 'info'
     * @property {string=} message Message à afficher
     * @property {string=} html    HTML à injecter dans targetResults
     */

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        dataType: 'json',

        /**
         * Avant l’envoi de la requête AJAX
         * @returns {void}
         */
        beforeSend: function () 
        {
            if (targetMessage) 
            {
                $(targetMessage).text('Chargement en cours...');
            }

            showNotification('info', 'Chargement en cours...');
        },

        /**
         * Succès de la requête AJAX
         * @param {AjaxResponse} reponse Réponse JSON renvoyée par le serveur
         * @returns {void}
         */
        success: function (reponse) 
        {   
            if (targetMessage && reponse.message) 
            {
                $(targetMessage).text(reponse.message);
            }

            if (targetResults && reponse.html) 
            {
                $(targetResults).html(reponse.html);
            }

            showNotification(reponse.status || 'success', reponse.message || '');
        },

        /**
         * Erreur de requête AJAX (timeout, 500, etc.)
         * @returns {void}
         */
        error: function () 
        {
            if (targetMessage) 
            {
                $(targetMessage).text('Erreur lors de la requête.');
            }

            showNotification('error', 'Erreur lors de la requête.');
        }
    });
});


//Affichage de la bannière de notification
$(function () 
{
    /**
     * Affiche une notification en haut de la page.
     * @param {string} type  'info' | 'success' | 'warning' | 'error'
     * @param {string} message  texte à afficher
     */
    window.showNotification = function(type, message) 
    {
        /** @type {JQuery} */
        var banner = $('#notification-banner');

        /** @type {JQuery} */
        var text   = $('#notification-text');

        if (!banner.length) {return;}

        /** @type {string} */
        var bg;

        /** @type {string} */
        var color;

        // Attribution de la couleur d'affichage selon le type de message à afficher
        if (type == 'info')
        {
            bg = '#322f30';
            color = '#ffffff'
        }

        else if (type == 'success') 
        {
            bg    = '#44aa00';
            color = '#000000';
        }
        
        else if (type == 'warning') 
        {
            bg    = '#fbbf24';
            color = '#000000';
        } 
        
        else if (type == 'error') 
        {
            bg    = '#b91c1c';
            color = '#ffffff';
        }

        // Écriture du message
        text.text(message);

        // Application des couleurs dans le css et arrêt de l'animation en cours
        banner
            .css({
                backgroundColor: bg,
                color: color
            })
            .stop(true, true)
            .fadeIn(200);

        // Fin de l'animation aprés 4s 
        setTimeout(function () 
        {
            banner.fadeOut(200);
        }, 4000);
    };
});


/**
 * Navigation AJAX 
 * - Charge une page en GET (HTML)
 * - Récupère uniquement la zone #ajax-content de la page reçue
 * - Remplace le contenu actuel sans recharger toute la page
 * - Met à jour l'historique via history.pushState si push=true
 *
 * @param {string} url URL à charger
 * @param {boolean} [push=true] Ajoute l'URL dans l'historique navigateur
 * @returns {void}
 */
function ajaxNavigate(url, push = true) 
{
    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'html',

        /**
         * Succès de chargement de page (HTML complet)
         * @param {string} html HTML renvoyé par le serveur
         * @returns {void}
         */
        success: function (html) 
        {
            // Parser la page reçue
            const $page = $('<div>').append($.parseHTML(html));

            // Récupérer uniquement la zone #ajax-content
            const $newContent = $page.find('#ajax-content');

            // Si on ne trouve pas la zone
            if (!$newContent.length) 
            {
                window.location.href = url;
                return;
            }

            // Remplacer le contenu
            $('#ajax-content').html($newContent.html());

            // Mettre à jour le titre
            const newTitle = $page.filter('title').text() || $page.find('title').text();
            if (newTitle) document.title = newTitle;

            if (push) history.pushState({ url: url }, '', url);
            window.scrollTo(0, 0);
        },

        /**
         * Erreur de chargement (404, 500, etc.)
         * @returns {void}
         */
        error: function () 
        {
            showNotification('error', 'Erreur lors du chargement de la page.');
        }
    });
}


// Utilisation de nav AJAX lors de clic sur un lien
/**
 * Intercepte les clics sur les liens internes marqués data-ajax-nav="1"
 * et déclenche ajaxNavigate() à la place du rechargement normal.
 *
 * @listens click
 * @param {Event} e Événement de clic
 * @returns {void}
 */
$(document).on('click', 'a[data-ajax-nav="1"]', function (e) 
{
    const url = $(this).attr('href');

    // Ignorer liens vides / ancres / externes
    if (!url || url.startsWith('#') || url.startsWith('http')) return;

    e.preventDefault();

    ajaxNavigate(url, true);
});


// Boutons retour / avancer navigateur
/**
 * Gère les boutons Retour / Avancer du navigateur.
 * Quand l’historique change (popstate), on recharge la bonne URL en AJAX.
 *
 * @listens popstate
 * @param {PopStateEvent} e Événement popstate (contient e.state)
 * @returns {void}
 */
window.addEventListener('popstate', function (e) 
{
    if (e.state && e.state.url) 
    {
        ajaxNavigate(e.state.url, false);
    }
});