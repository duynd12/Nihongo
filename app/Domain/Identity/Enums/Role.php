<?php

declare(strict_types=1);

namespace App\Domain\Identity\Enums;

/**
 * Roles are bundles of permissions. Guests are unauthenticated visitors and have no role.
 * The mapping below is the role/permission matrix from docs/architecture-proposal.md §5.
 */
enum Role: string
{
    case Student = 'student';
    case Editor = 'editor';
    case Admin = 'admin';

    /** @return list<Permission> */
    public function permissions(): array
    {
        $student = [Permission::TrackProgress];

        $editor = [
            ...$student,
            Permission::AccessCms,
            Permission::CreateContent,
            Permission::UpdateContent,
            Permission::PreviewContent,
            Permission::SubmitContent,
            Permission::ManageDiagrams,
            Permission::UploadMedia,
        ];

        return match ($this) {
            self::Student => $student,
            self::Editor => $editor,
            self::Admin => Permission::cases(),
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Student => 'Học viên',
            self::Editor => 'Biên tập viên',
            self::Admin => 'Quản trị viên',
        };
    }
}
