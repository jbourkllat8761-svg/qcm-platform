@include('errors.layout', [
    'code' => 500,
    'titre' => 'Erreur du serveur',
    'message' => 'Une erreur est survenue. Veuillez réessayer dans quelques instants.',
])