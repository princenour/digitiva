<?php

namespace App\Enums;

enum RoleSlug: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case DepartmentManager = 'department_manager';
    case ContentEditor = 'content_editor';
    case CommunicationManager = 'communication_manager';
    case Member = 'member';
    case Treasurer = 'treasurer';
    case Trainer = 'trainer';
    case Observer = 'observer';
}
