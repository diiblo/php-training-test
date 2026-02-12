<?php

class Item{
    public string $name;
    public string $content;

    public DateTime $createdAt;

    public Todo $todo;

    public function __construct(string $name, string $content, Todo $todo){
        $this->name = $name;
        $this->content = $content;
        $this->createdAt = new DateTime();
        $this->todo = $todo;
    }

}
