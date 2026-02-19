<?php
require_once 'User.php';
require_once 'Todo.php';
require_once 'Item.php';
require_once 'EmailSenderService.php';

use PHPUnit\Framework\TestCase;

class TodoTest extends TestCase
{
    private User $user;
    private $emailServiceMock;

    protected function setUp(): void
    {

        $this->user = new User();
        $this->user->email = "test@example.com";
        $this->user->fname = "Jean";
        $this->user->lname = "Dupont";
        $this->user->password = "Password123!";
        $this->user->bdate = "1998-01-01";

        $this->emailServiceMock = $this->createMock(EmailSenderService::class);
    }

    /**
     * @throws DateMalformedStringException
     * @throws Exception
     */
    public function testEmailAndSaveMock()
    {

        $this->emailServiceMock->expects($this->once())
            ->method('sendEmail')
            ->with($this->equalTo("Todo Liste Presque pleine"));

        $todoMock = $this->getMockBuilder(Todo::class)
            ->setConstructorArgs(["Ma Liste", $this->user])
            ->onlyMethods(['save']) 
            ->getMock();

 
        $todoMock->emailSenderService = $this->emailServiceMock;


        $todoMock->method('save')->willReturn(true);



        for ($i = 1; $i <= 8; $i++) {
            $item = $todoMock->addItem("Item $i", "Contenu $i");
            

            $item->createdAt = (new DateTime())->modify('-31 seconds');
            
            $result = $todoMock->save($item);
            $this->assertTrue($result);
        }
    }
}