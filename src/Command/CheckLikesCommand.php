<?php

namespace App\Command;

use App\Document\LikeCounter;
use Doctrine\ODM\MongoDB\DocumentManager;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:check-likes')]
class CheckLikesCommand extends Command
{
    public function __construct(private DocumentManager $dm)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $likes = $this->dm->getRepository(LikeCounter::class)->findAll();

        if (empty($likes)) {
            $output->writeln('Aucun like enregistré.');
        } else {
            foreach ($likes as $like) {
                $output->writeln(sprintf(
                    'ID image : %s - Nombre de likes : %d',
                    $like->getImageId(),
                    $like->getCount()
                ));
            }
        }

        return Command::SUCCESS;
    }
}