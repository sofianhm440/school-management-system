<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('invoices.view');
    }


public function view(User $user, Invoice $invoice): bool
{
    // Admin dan Kepala Sekolah dapat melihat semua invoice
    if (
        $user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
            'kepala_sekolah',
        ])
        && $user->hasPermission('invoices.view')
    ) {
        return true;
    }

    // Siswa hanya dapat melihat invoice miliknya sendiri
    if ($invoice->student?->user_id === $user->id) {
        return true;
    }

    // Orang tua hanya dapat melihat invoice anaknya sendiri
    return $user->parentRecord()
        ->whereHas('students', function ($query) use ($invoice) {
            $query->where('students.id', $invoice->student_id);
        })
        ->exists();
}

    public function create(User $user): bool
    {
        return $user->hasPermission('invoices.create');
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->hasPermission('invoices.update');
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->hasPermission('invoices.delete');
    }
}
