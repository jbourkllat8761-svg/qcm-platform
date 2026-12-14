@include('errors.layout', [
    'code' => 403,
    'titre' => 'Accès refusé',
    'message' => 'Vous n\'avez pas l\'autorisation d\'accéder à cette page.',
])