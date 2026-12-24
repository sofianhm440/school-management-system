<?php

namespace App\Policies;

use App\Models\SchoolDocument;
use App\Models\User;

class SchoolDocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('school_documents.view');
    }

    public function view(User $user, SchoolDocument $schoolDocument): bool
    {
        // Admin dapat melihat semua dokumen
        if (
            $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('school_documents.view')
        ) {
            return true;
        }

        // Pengunggah dapat melihat dokumennya sendiri
        if ($schoolDocument->user_id === $user->id) {
            return true;
        }

        // Siswa hanya melihat dokumen miliknya
        if ($schoolDocument->student?->user_id === $user->id) {
            return true;
        }

        // Orang tua hanya melihat dokumen anaknya
        if (
            $user->parentRecord()
                ->whereHas('students', function ($query) use ($schoolDocument) {
                    $query->where('students.id', $schoolDocument->student_id);
                })
                ->exists()
        ) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('school_documents.create');
    }

    public function update(User $user, SchoolDocument $schoolDocument): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('school_documents.update');
    }

    public function delete(User $user, SchoolDocument $schoolDocument): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_sekolah'])
            && $user->hasPermission('school_documents.delete');
    }
}