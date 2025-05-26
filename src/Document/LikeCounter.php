<?php
namespace App\Document;

use Doctrine\ODM\MongoDB\Mapping\Annotations as MongoDB;

#[MongoDB\Document(collection: "LikeCounter")]
class LikeCounter
{
    #[MongoDB\Id]
    private ?string $id = null;

    #[MongoDB\Field]
    private int $animalId;

    #[MongoDB\Field(name: "likeCount", type: "int")]
    private int $count = 0;

    public function __construct(string $animalId)
    {
        $this->animalId = $animalId;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getAnimalId(): string
    {
        return $this->animalId;
    }

    public function getCount(): int
    {
        return $this->count;
    }

    public function increment(): void
    {
        $this->count++;
    }
}