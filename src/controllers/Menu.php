<?php

namespace Controller;

use Twig\Error\LoaderError;

/**
 * Class Menu (PHP version 8.6)
 *
 * @author Rudy Mas <rudy.mas@rudymas.be>
 * @copyright 2024-2026 Rudy Mas (https://www.rudymas.be)
 * @license Apache License 2.0 (https://www.apache.org/licenses/LICENSE-2.0)
 * @version 2026.12.01.0
 * @package Tigress\Menu
 */
class Menu
{
    public array $menu = [];
    public array $notifications = [];
    public string $output = '';

    /**
     * On which position the menu should be displayed
     * - top
     * - bottom
     * - both
     *
     * + SideMenu
     * - left
     * - right
     * - both
     *
     * @var string
     */
    private string $position = 'top';

    /**
     * Get the version of the DisplayHelper
     *
     * @return string
     */
    public static function version(): string
    {
        return '2026.12.01';
    }

    /**
     * @throws LoaderError
     */
    public function __construct()
    {
        TWIG->addPath('vendor/tigress/menu/src/views');
    }

    public function getPosition(): string
    {
        return $this->position;
    }

    public function setPosition(string $position): void
    {
        $this->position = $position;
    }

    public function addNotification(string $path, int $value): void
    {
        $this->notifications[$path] = $value;
    }

    public function getNotifications(): array
    {
        return $this->notifications;
    }
}