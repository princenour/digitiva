<?php

namespace App\Enums;

enum RoleSlug: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case DepartmentManager = 'department_manager';
    case ContentEditor = 'content_editor';
}
