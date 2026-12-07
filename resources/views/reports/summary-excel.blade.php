<table border="1">
    <thead>
        <tr><th>Nama</th><th>Email</th><th>Role</th></tr>
    </thead>
    <tbody>
        @foreach ($reportData['users'] as $user)
            <tr>
                <td>{{ \App\Http\Controllers\Admin\ReportController::sanitizeSpreadsheetCell($user->name) }}</td>
                <td>{{ \App\Http\Controllers\Admin\ReportController::sanitizeSpreadsheetCell($user->email) }}</td>
                <td>{{ \App\Http\Controllers\Admin\ReportController::sanitizeSpreadsheetCell($user->role) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
