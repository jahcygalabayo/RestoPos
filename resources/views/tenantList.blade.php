<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RestoPOS | Central Admin</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6fa;
            color: #253047;
        }

        .topbar {
            background: #17243a;
            color: #fff;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .brand span {
            color: #62d6b2;
        }

        .topbar-label {
            color: #c4ccda;
            font-size: 13px;
        }

        .container {
            width: 88%;
            max-width: 1250px;
            margin: 42px auto;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            font-size: 28px;
            color: #17243a;
        }

        .page-heading p {
            margin: 0;
            color: #778197;
            font-size: 14px;
        }

        .add-button {
            display: inline-block;
            background: #087f6a;
            color: #fff;
            text-decoration: none;
            padding: 13px 19px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            transition: background .2s;
        }

        .add-button:hover {
            background: #066653;
        }

        .summary-card {
            background: #fff;
            border: 1px solid #e8ecf2;
            border-radius: 12px;
            padding: 22px 25px;
            width: 240px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
        }

        .summary-label {
            color: #778197;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .summary-number {
            color: #17243a;
            font-size: 30px;
            font-weight: 700;
        }

        .table-card {
            background: #fff;
            border: 1px solid #e8ecf2;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(20, 35, 60, .04);
        }

        .table-heading {
            padding: 21px 24px;
            border-bottom: 1px solid #edf0f5;
        }

        .table-heading h2 {
            margin: 0 0 5px;
            font-size: 17px;
            color: #17243a;
        }

        .table-heading p {
            margin: 0;
            color: #8992a3;
            font-size: 13px;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead {
            background: #f8f9fc;
        }

        th {
            padding: 15px 20px;
            text-align: left;
            color: #69758a;
            font-size: 11px;
            letter-spacing: .6px;
            text-transform: uppercase;
            font-weight: 700;
        }

        td {
            padding: 17px 20px;
            border-top: 1px solid #edf0f5;
            font-size: 13px;
            color: #46536a;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        .tenant-name {
            color: #17243a;
            font-weight: 700;
        }

        .tenant-id {
            color: #087f6a;
            font-weight: 700;
        }

        .domain {
            overflow-wrap: anywhere;
        }

        .empty-state {
            text-align: center;
            padding: 42px 20px;
            color: #778197;
        }

        .footer {
            text-align: center;
            color: #9aa3b2;
            font-size: 12px;
            padding: 25px 10px;
        }

        @media (max-width: 700px) {
            .topbar {
                padding: 18px 5%;
            }

            .container {
                width: 92%;
                margin: 28px auto;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .summary-card {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <header class="topbar">
        <div class="brand">Resto<span>POS</span></div>
        <div class="topbar-label">Central Administration</div>
    </header>

    <main class="container">
        <section class="page-heading">
            <div>
                <h1>Tenant Management</h1>
                <p>Manage and monitor your registered restaurant businesses.</p>
            </div>

            <a href="/add-new-client" class="add-button">+ Add New Client</a>
        </section>

        <section class="summary-card">
            <div class="summary-label">Registered Tenants</div>
            <div class="summary-number">{{ $tenants->count() }}</div>
        </section>

        <section class="table-card">
            <div class="table-heading">
                <h2>Registered Businesses</h2>
                <p>List of restaurant businesses registered in RestoPOS.</p>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Business Name</th>
                            <th>Database Name</th>
                            <th>Date Created</th>
                            <th>Domain</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tenants as $t)
                            <tr>
                                <td class="tenant-id">#{{ $t->id }}</td>
                                <td class="tenant-name">{{ $t->name }}</td>
                                <td>{{ $t->tenancy_db_name }}</td>
                                <td>{{ optional($t->created_at)->format('M d, Y') }}</td>
                                <td class="domain">{{ $t->domains->pluck('domain')->implode(', ') ?: 'No domain assigned' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">
                                    No registered businesses yet.
                                    Use "Add New Client" to register your first tenant.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="footer">
            RestoPOS Central Administration
        </footer>
    </main>

</body>
</html>
