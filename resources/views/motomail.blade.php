
</style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Facture du Garage</h1>
            <p><strong>Garage Auto Services</strong></p>
            <p>123 Rue de l'Atelier, 75000 Paris</p>
            <p>Tél: 01 23 45 67 89 | Email: contact@garageauto.com</p>
        </div>

        <div class="details">
            <p><strong>Facture N° : {{ $motoreparer->numero_facture }}</strong> </p>
            <p><strong>Date :</strong></p>
            <p><strong>Véhicule : {{ $motoreparer->type_vehicule }}</strong> </p>
            <p><strong>Véhicule : {{ $motoreparer->marque }}</strong> </p>
            <p><strong>Véhicule : {{ $motoreparer->immatriculation }}</strong> </p>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Descriptions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $motoreparer->services }}</td>
                </tr>
                
            </tbody>
        </table>

        <p class="total"><strong>Total à payer : {{ $motoreparer->montant_totale }}</strong></p>

        <div class="footer">
            <p>Merci pour votre confiance !</p>
            <p>Garage Auto Services - Votre expert en réparation automobile</p>
        </div>
    </div>
</body>
</html>
