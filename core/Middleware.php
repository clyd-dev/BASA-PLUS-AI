<?php

/**
 * BASA-PLUS-AI Middleware Interface
 */

namespace Core;

abstract class Middleware
{
    abstract public function handle(Request $request): void;
}
