<?php


class User
{
    public string $email;
    public string $fname;
    public string $lname;
    public string $password;
    public string $bdate;

    /**
     * @var Todo[]
     */
    public array $todo = [];

    public function addTodo(string $title){
        $todo = new Todo($title, $this);
        $this->todo[] = $todo;
    }

    public function isEmailValid(){
        return filter_var($this->email, FILTER_VALIDATE_EMAIL);
    }

    public function isPasswordValid(){
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,40}$/', $this->password) === 1;
    }

    public function isBdateValid(){
        $bdate = new DateTime($this->bdate);
        $now = new DateTime();
        return $now->diff($bdate)->y >= 13;
    }

    public function isFnameValid(){
        return strlen($this->fname) >= 2;
    }

    public function isLnameValid(){
        return strlen($this->lname) >= 2;
    }

    public function isValid(){
        return $this->isEmailValid() && $this->isPasswordValid() && $this->isBdateValid() && $this->isFnameValid() && $this->isLnameValid();
    }
}