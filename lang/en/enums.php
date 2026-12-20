<?php

return [
    'post_status' => ['draft' => 'Draft', 'in_review' => 'In review', 'published' => 'Published', 'archived' => 'Archived'],
    'quote_status' => [
        'new' => 'New', 'in_progress' => 'In progress', 'quoted' => 'Quote sent',
        'accepted' => 'Accepted', 'rejected' => 'Rejected', 'closed' => 'Closed',
    ],
    'enrollment_status' => [
        'pending' => 'Pending', 'accepted' => 'Accepted', 'waitlisted' => 'Waitlisted',
        'rejected' => 'Rejected', 'cancelled' => 'Cancelled',
    ],
    'course_level' => ['beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced'],
    'category_type' => ['post' => 'Post', 'service' => 'Service', 'project' => 'Project'],
    'client_status' => ['prospect' => 'Prospect', 'active' => 'Active', 'inactive' => 'Inactive'],
    'client_type' => ['company' => 'Company / organisation', 'individual' => 'Individual'],
    'project_status' => ['planned' => 'Planned', 'active' => 'In progress', 'on_hold' => 'On hold', 'completed' => 'Completed', 'cancelled' => 'Cancelled'],
    'priority' => ['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'],
    'task_status' => ['todo' => 'To do', 'in_progress' => 'In progress', 'review' => 'In review', 'done' => 'Done'],
    'invoice_status' => ['draft' => 'Draft', 'sent' => 'Sent', 'paid' => 'Paid', 'cancelled' => 'Cancelled'],
    'payment_method' => ['cash' => 'Cash', 'bank_transfer' => 'Bank transfer', 'mobile_money' => 'Mobile money', 'cheque' => 'Cheque', 'other' => 'Other'],
    'expense_category' => ['software' => 'Software and subscriptions', 'hardware' => 'Equipment', 'marketing' => 'Marketing', 'transport' => 'Transport', 'training' => 'Training', 'services' => 'External services', 'other' => 'Other'],
    'document_category' => ['contract' => 'Contract', 'proposal' => 'Proposal', 'invoice' => 'Invoice', 'report' => 'Report', 'other' => 'Other'],
];
