<?php

namespace App\Command;

use Doctrine\ODM\MongoDB\DocumentManager;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'test-mongodb-connection',
    description: 'Test la connexion à MongoDB'
)]
class TestMongodbConnectionCommand extends Command
{
    private $documentManager;

    // Injecte DocumentManager pour accéder à MongoDB
    public function __construct(DocumentManager $documentManager)
    {
        parent::__construct();
        $this->documentManager = $documentManager;
    }

    protected function configure(): void
    {
        // Pas d'argument ou d'option nécessaires pour cette commande
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        try {
            // Essaie de récupérer une collection pour tester la connexion
            $testCollection = $this->documentManager->getRepository('App\Document\LikeCounter')->findAll();

            // Si aucune exception n'est lancée, la connexion est réussie
            $io->success('Connexion à MongoDB réussie.');
        } catch (\Exception $e) {
            // Si une erreur se produit, affiche un message d'erreur
            $io->error('Erreur de connexion à MongoDB : ' . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}