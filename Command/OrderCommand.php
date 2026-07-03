<?php

namespace App\Command;

// Command Pattern: Encapsulates operations for queuing, logging, undo/redo
interface OrderCommand
{
    public function execute(): void;
    public function undo(): void;
}
