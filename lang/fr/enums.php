<?php

return [
    'post_status' => ['draft' => 'Brouillon', 'in_review' => 'En relecture', 'published' => 'Publié', 'archived' => 'Archivé'],
    'quote_status' => [
        'new' => 'Nouvelle', 'in_progress' => 'En cours', 'quoted' => 'Devis envoyé',
        'accepted' => 'Acceptée', 'rejected' => 'Refusée', 'closed' => 'Clôturée',
    ],
    'enrollment_status' => [
        'pending' => 'En attente', 'accepted' => 'Acceptée', 'waitlisted' => "Liste d'attente",
        'rejected' => 'Refusée', 'cancelled' => 'Annulée',
    ],
    'course_level' => ['beginner' => 'Débutant', 'intermediate' => 'Intermédiaire', 'advanced' => 'Avancé'],
    'category_type' => ['post' => 'Article', 'service' => 'Service', 'project' => 'Réalisation'],
    'client_status' => ['prospect' => "Prospect", 'active' => "Actif", 'inactive' => "Inactif"],
    'client_type' => ['company' => "Entreprise / organisation", 'individual' => "Particulier"],
    'project_status' => ['planned' => "Planifié", 'active' => "En cours", 'on_hold' => "En pause", 'completed' => "Terminé", 'cancelled' => "Annulé"],
    'priority' => ['low' => "Basse", 'medium' => "Moyenne", 'high' => "Haute", 'urgent' => "Urgente"],
    'task_status' => ['todo' => "À faire", 'in_progress' => "En cours", 'review' => "En relecture", 'done' => "Terminée"],
    'invoice_status' => ['draft' => "Brouillon", 'sent' => "Envoyée", 'paid' => "Payée", 'cancelled' => "Annulée"],
    'payment_method' => ['cash' => "Espèces", 'bank_transfer' => "Virement bancaire", 'mobile_money' => "Mobile money", 'cheque' => "Chèque", 'other' => "Autre"],
    'expense_category' => ['software' => "Logiciels et abonnements", 'hardware' => "Matériel", 'marketing' => "Marketing", 'transport' => "Transport", 'training' => "Formation", 'services' => "Prestations externes", 'other' => "Autre"],
    'document_category' => ['contract' => "Contrat", 'proposal' => "Proposition", 'invoice' => "Facture", 'report' => "Rapport", 'other' => "Autre"],
];
