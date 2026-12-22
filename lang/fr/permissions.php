<?php

/*
 | Libellés des permissions. Pour chaque module CRUD : « gérer » (créer, modifier),
 | « consultation » (lecture seule) et « suppression ». Voir config/permissions.php.
 */
$modules = [
    'users' => 'Utilisateurs', 'departments' => 'Départements', 'members' => 'Membres', 'services' => 'Services',
    'categories' => 'Catégories', 'posts' => 'Articles', 'projects' => 'Réalisations', 'courses' => 'Formations',
    'enrollments' => 'Inscriptions', 'quotes' => 'Devis', 'media' => 'Médias', 'testimonials' => 'Témoignages',
    'clients' => 'Clients', 'agency_projects' => 'Projets internes', 'tasks' => 'Tâches', 'documents' => 'Documents',
    'invoices' => 'Factures', 'payments' => 'Paiements', 'expenses' => 'Dépenses',
];

$labels = [
    'dashboard.view' => 'Tableau de bord',
    'roles.manage' => 'Rôles',
    'settings.manage' => 'Paramètres',
    'site.manage' => 'Contenu du site',
    'finance.view' => 'Vue d\'ensemble financière',
    'reports.view' => 'Rapports',
    'analytics.view' => 'Statistiques',
    'activity.view' => 'Journal d\'activité',
    'posts.publish' => 'Publication des articles',
    'quotes.convert' => 'Conversion des devis en clients',
    'documents.download' => 'Téléchargement des documents',
    'tasks.update_own' => 'Tâches (modifier les siennes)',
    'posts.update_own' => 'Articles (modifier les siens)',
    'documents.update_own' => 'Documents (modifier les siens)',
];

foreach ($modules as $key => $name) {
    $labels["$key.manage"] = $name;
    $labels["$key.view"] = "$name (consultation)";
    $labels["$key.delete"] = "$name (suppression)";
}

return $labels;
