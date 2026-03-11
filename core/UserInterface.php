<?php

/**
 * BASA-PLUS-AI User Interface
 * 
 * Interface that User model must implement.
 */

namespace Core;

interface UserInterface
{
    public function getId();
    public function getDisplayName(): string;
}
