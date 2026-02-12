<?php

class Todo{
    public string $title;

    /**
     * Summary of item
     * @var Item[]
     */
    public array $item = [];

    public EmailSenderService $emailSenderService;

    public User $user;

    public function __construct(string $title, User $user){
        $this->title = $title;
        $this->user = $user;
    }

    public function addItem(string $title, string $description) : Item {
        
        if (!$this->user->isValid()) {
            throw new Exception("User non valide");
        }

        if(count($this->item) == 10){

            throw new Exception("Todo liste pleine");

        }
        if(count($this->item) > 0){

            $lastItem = end($this->item);

            if ( (time() - $lastItem->createdAt->getTimestamp()) < 30) {

                throw new Exception("Vous devez attendre 30 secondes entre chaque item");
            }
        }
        if( !preg_match('/^.{0,1000}$/', $this->item->content)){
            throw new Exception("Le contenu de l'item ne dois pas dépasser 1000 caractères");
        }
        foreach ($this->item as $item) {
            if ($item->name === $title) {
                throw new Exception("Le titre de l'item doit être unique dans la todo");
            }
        }
    
        $item = new Item($title, $description, $this);
        $this->item[] = $item;

        if (count($this->item) == 8) {
            $this->emailSenderService->sendEmail("Todo Liste Presque pleine");
        }

        return $item;
    }

    public function save(Item $item){
        throw new Exception("Error Processing Request", 1);
    }
}