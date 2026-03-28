<?php

/**
 * Stubs for Joomla\Event namespace.
 *
 * @copyright   Copyright (C) Wink Travel. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Event;

if (!interface_exists(SubscriberInterface::class)) {
    interface SubscriberInterface
    {
        public static function getSubscribedEvents(): array;
    }
}

if (!interface_exists(DispatcherInterface::class)) {
    interface DispatcherInterface {}
}

if (!class_exists(Event::class)) {
    class Event
    {
        private array $arguments = [];

        public function __construct(string $name = '', array $arguments = [])
        {
            $this->arguments = $arguments;
        }

        public function getArguments(): array
        {
            return $this->arguments;
        }
    }
}
