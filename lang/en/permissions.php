<?php

/*
 | Permission labels. For each CRUD module: "manage" (create, edit), "view" (read-only)
 | and "delete". See config/permissions.php.
 */
$modules = [
    'users' => 'Users', 'departments' => 'Departments', 'members' => 'Members', 'services' => 'Services',
    'categories' => 'Categories', 'posts' => 'Posts', 'projects' => 'Projects', 'courses' => 'Courses',
    'enrollments' => 'Enrolments', 'quotes' => 'Quotes', 'media' => 'Media', 'testimonials' => 'Testimonials',
    'clients' => 'Clients', 'agency_projects' => 'Internal projects', 'tasks' => 'Tasks', 'documents' => 'Documents',
    'invoices' => 'Invoices', 'payments' => 'Payments', 'expenses' => 'Expenses',
];

$labels = [
    'dashboard.view' => 'Dashboard',
    'roles.manage' => 'Roles',
    'settings.manage' => 'Settings',
    'site.manage' => 'Site content',
    'finance.view' => 'Financial overview',
    'reports.view' => 'Reports',
    'analytics.view' => 'Statistics',
    'activity.view' => 'Activity log',
    'posts.publish' => 'Publishing posts',
    'quotes.convert' => 'Converting quotes into clients',
    'documents.download' => 'Downloading documents',
    'tasks.update_own' => 'Tasks (edit own)',
    'posts.update_own' => 'Posts (edit own)',
    'documents.update_own' => 'Documents (edit own)',
];

foreach ($modules as $key => $name) {
    $labels["$key.manage"] = $name;
    $labels["$key.view"] = "$name (view)";
    $labels["$key.delete"] = "$name (delete)";
}

return $labels;
