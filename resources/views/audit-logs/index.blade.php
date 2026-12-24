<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs</title>
</head>

<body>

    <h1>Riwayat Aktivitas</h1>
    <p>Catatan aktivitas pengguna dalam sistem sekolah.</p>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Pengguna</th>
                <th>Aktivitas</th>
                <th>Model</th>
                <th>ID Data</th>
                <th>Waktu</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($auditLogs as $log)
                <tr>
                    <td>{{ $auditLogs->firstItem() + $loop->index }}</td>

                    <td>
                        {{ $log->user?->name ?? 'System / Tinker' }}
                    </td>

                    <td>{{ ucfirst($log->action) }}</td>

                    <td>{{ class_basename($log->auditable_type) }}</td>

                    <td>{{ $log->auditable_id }}</td>

                    <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada aktivitas tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $auditLogs->links() }}

</body>

</html>