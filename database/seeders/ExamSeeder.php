<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $prof = User::where('email', 'prof@est.ma')->firstOrFail();
        $etudiants = User::where('role', 'etudiant')->pluck('id');

        $qcms = [
            [
                'attrs' => [
                    'titre' => 'Examen Java',
                    'matiere' => 'Java',
                    'type' => 'Examen',
                    'description' => 'Examen de programmation Java.',
                    'duree' => 45,
                    'date_debut' => now()->subDay(),
                    'date_fin' => now()->addDays(7),
                    'tentatives' => 1,
                ],
                // [texte, note, options, index de la bonne réponse]
                'questions' => [
                    ['Quel mot-clé permet d\'hériter d\'une classe en Java ?', 2, ['implements', 'extends', 'inherits', 'super'], 1],
                    ['Quelle est la taille d\'un int en Java ?', 2, ['8 bits', '16 bits', '32 bits', '64 bits'], 2],
                    ['Quelle méthode est le point d\'entrée d\'un programme Java ?', 2, ['start()', 'main()', 'run()'], 1],
                    ['Quelle collection n\'accepte pas de doublons ?', 2, ['List', 'Set', 'ArrayList', 'Queue'], 1],
                    ['Quel mot-clé empêche la redéfinition d\'une méthode ?', 2, ['static', 'abstract', 'final'], 2],
                    ['Quelle classe représente une chaîne de caractères ?', 2, ['Char', 'String', 'Text'], 1],
                    ['Quel mot-clé crée une instance d\'une classe ?', 2.5, ['new', 'create', 'instance', 'make'], 0],
                    ['Quel opérateur compare deux valeurs primitives ?', 1.5, ['=', '==', 'equals', '==='], 1],
                    ['Quelle exception est levée lors d\'une division entière par zéro ?', 3, ['NullPointerException', 'ArithmeticException', 'IOException'], 1],
                    ['Quelle interface permet de trier avec compareTo ?', 1, ['Comparable', 'Iterable', 'Runnable'], 0],
                ],
            ],
            [
                'attrs' => [
                    'titre' => 'QCM 1 Laravel',
                    'matiere' => 'Laravel',
                    'type' => 'Exercice',
                    'description' => 'Exercice d\'entraînement sur Laravel.',
                    'duree' => null,
                    'date_debut' => null,
                    'date_fin' => null,
                    'tentatives' => null,
                ],
                'questions' => [
                    ['Quelle commande crée un modèle avec sa migration ?', 6, ['php artisan make:model Post -m', 'php artisan new:model Post', 'php artisan model:create Post'], 0],
                    ['Quel fichier contient les routes web ?', 4, ['routes/web.php', 'app/routes.php', 'config/routes.php'], 0],
                    ['Quel moteur de templates utilise Laravel ?', 4, ['Twig', 'Blade', 'Smarty', 'Mustache'], 1],
                    ['Quelle méthode définit une relation un-à-plusieurs ?', 4, ['hasMany', 'belongsToMany', 'hasOne'], 0],
                    ['Quel ORM est intégré à Laravel ?', 2, ['Doctrine', 'Eloquent', 'Propel'], 1],
                ],
            ],
            [
                'attrs' => [
                    'titre' => 'QCM Réseaux',
                    'matiere' => 'Réseaux',
                    'type' => 'Exercice',
                    'description' => 'Exercice sur les bases des réseaux.',
                    'duree' => 20,
                    'date_debut' => null,
                    'date_fin' => null,
                    'tentatives' => null,
                ],
                'questions' => [
                    ['Combien de couches a le modèle OSI ?', 6, ['4', '5', '7', '9'], 2],
                    ['Quel protocole attribue automatiquement les adresses IP ?', 4, ['DNS', 'DHCP', 'FTP'], 1],
                    ['Quel port utilise HTTPS par défaut ?', 4, ['80', '443', '21', '25'], 1],
                    ['Quel équipement relie des réseaux différents ?', 4, ['Switch', 'Hub', 'Routeur'], 2],
                    ['Que signifie DNS ?', 2, ['Domain Name System', 'Dynamic Network Service', 'Data Name Server'], 0],
                ],
            ],
            [
                'attrs' => [
                    'titre' => 'Examen Réseaux',
                    'matiere' => 'Réseaux',
                    'type' => 'Examen',
                    'description' => 'Examen de réseaux (clôturé).',
                    'duree' => 60,
                    'date_debut' => now()->subDays(10),
                    'date_fin' => now()->subDays(3),
                    'tentatives' => 1,
                ],
                'questions' => [
                    ['Quel protocole est orienté connexion ?', 6, ['UDP', 'TCP', 'ICMP'], 1],
                    ['Quelle adresse est une adresse privée ?', 4, ['192.168.1.10', '8.8.8.8', '172.15.0.1', '11.0.0.1'], 0],
                    ['Combien de bits compte une adresse IPv4 ?', 4, ['16', '32', '64', '128'], 1],
                    ['Quel protocole sert à envoyer des e-mails ?', 4, ['SMTP', 'HTTP', 'SSH'], 0],
                    ['Quelle commande teste la connectivité avec une machine ?', 2, ['ping', 'route', 'netstat'], 0],
                ],
            ],
        ];

        foreach ($qcms as $qcm) {
            $exam = Exam::updateOrCreate(
                ['user_id' => $prof->id, 'titre' => $qcm['attrs']['titre']],
                $qcm['attrs']
            );

            if ($exam->questions()->count() === 0) {
                foreach ($qcm['questions'] as $i => [$texte, $note, $options, $bonne]) {
                    $question = $exam->questions()->create([
                        'texte' => $texte,
                        'note' => $note,
                        'ordre' => $i + 1,
                    ]);

                    foreach ($options as $j => $optionTexte) {
                        $question->options()->create([
                            'texte' => $optionTexte,
                            'is_correct' => $j === $bonne,
                            'ordre' => $j + 1,
                        ]);
                    }
                }
            }

            $exam->etudiants()->syncWithoutDetaching($etudiants);
        }
    }
}
