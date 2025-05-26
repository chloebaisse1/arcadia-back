<?php

namespace App\Command;

use App\Document\LikeCounter;
use Doctrine\ODM\MongoDB\DocumentManager;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'mongodb:create-like',
    description: 'Crée un test de like dans MongoDB'
)]
class CreateLikeCommand extends Command
{
    private DocumentManager $dm;

    public function __construct(DocumentManager $dm)
    {
        parent::__construct();
        $this->dm = $dm;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        try {
            // Utilise un entier pour correspondre à la classe LikeCounter
            $like = new LikeCounter(123); // ← ici on passe un int

            $like->increment();

            $this->dm->persist($like);
            $this->dm->flush();

            $io->success('Like ajouté avec succès à MongoDB.');
        } catch (\Exception $e) {
            $io->error('Erreur : ' . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}