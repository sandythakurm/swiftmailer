<?php

class Swift_Bug118Test extends \PHPUnit_Framework_TestCase
{
    private $_message;

    public function setUp()
    {
        $this->_message = new Swift_Message();
    }

    public function testCallingGenerateIdChangesTheMessageId()
    {
        $currentId = $this->_message->getId();
        $this->_message->generateId();
        $newId = $this->_message->getId();

        $this->assertNotEquals($currentId, $newId);
    }
}

// Update 2023-03-15T14:53:00
