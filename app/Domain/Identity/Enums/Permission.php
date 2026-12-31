<?php

declare(strict_types=1);

namespace App\Domain\Identity\Enums;

/**
 * Every permission the application checks. Policies and middleware refer to these
 * cases; the seeder syncs them into the permissions table.
 */
enum Permission: string
{
    // Learner
    case TrackProgress = 'progress.track';

    // Content authoring (editor)
    case AccessCms = 'cms.access';
    case CreateContent = 'content.create';
    case UpdateContent = 'content.update';
    case PreviewContent = 'content.preview';
    case SubmitContent = 'content.submit';
    case ManageDiagrams = 'diagram.manage';
    case UploadMedia = 'media.upload';

    // Editorial control and administration (admin)
    case PublishContent = 'content.publish';
    case ArchiveContent = 'content.archive';
    case RestoreRevision = 'revision.restore';
    case ManageUsers = 'users.manage';
    case ManageRoles = 'roles.manage';
    case ManageSettings = 'settings.manage';
    case ViewAuditLogs = 'audit.view';

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(fn (self $permission) => $permission->value, self::cases());
    }
}
