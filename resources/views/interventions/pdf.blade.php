<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Devis #{{ $intervention->id }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            font-size: 14px;
            line-height: 1.6;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #4f46e5;
            /* Indigo */
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #4f46e5;
            margin: 0;
            font-size: 28px;
        }

        .header .info {
            text-align: right;
            font-size: 12px;
            color: #666;
        }

        .client-info {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }

        .client-info h2 {
            font-size: 16px;
            margin-top: 0;
            color: #111;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }

        .details {
            margin-bottom: 30px;
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
        }

        .details th,
        .details td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        .details th {
            background-color: #f3f4f6;
            font-weight: bold;
            width: 30%;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
        }
    </style>
</head>

<body>

    <div class="header">
        <div>
            <h1>DEVIS</h1>
            <p>Réf : INT-{{ str_pad($intervention->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>
        <div class="info">
            <strong>{{ $intervention->user->name }}</strong><br>
            {{ $intervention->user->email }}<br>
            Date d'émission : {{ date('d/m/Y') }}
        </div>
    </div>

    <div class="client-info">
        <h2>Client concerné</h2>
        <strong>{{ $intervention->client->name }}</strong><br>
        @if($intervention->client->address)
            {{ $intervention->client->address }}<br>
        @endif
        @if($intervention->client->email)
            {{ $intervention->client->email }}<br>
        @endif
        @if($intervention->client->phone)
            Tél : {{ $intervention->client->phone }}
        @endif
    </div>

    <div class="details">
        <h2>Détails de l'intervention</h2>
        <table>
            <tr>
                <th>Prestation</th>
                <td><strong>{{ $intervention->title }}</strong></td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $intervention->description ?? 'Aucune description fournie.' }}</td>
            </tr>
            <tr>
                <th>Date prévue</th>
                <td>{{ \Carbon\Carbon::parse($intervention->intervention_date)->format('d/m/Y à H:i') }}</td>
            </tr>
            <tr>
                <th>Statut actuel</th>
                <td>{{ $intervention->status }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Ce document a été généré automatiquement par votre application Atelier.<br>
        Merci de votre confiance.
    </div>

</body>

</html>