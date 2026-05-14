<?php
declare(strict_types=1);

namespace App;

use Cake\Console\CommandCollection;
use Cake\Core\Configure;
use Cake\Core\Exception\CakeException;
use Cake\Http\BaseApplication;
use Cake\Http\Middleware\BodyParserMiddleware;
use Cake\Http\Middleware\CsrfProtectionMiddleware;
use Cake\Http\MiddlewareQueue;
use Cake\Routing\Middleware\AssetMiddleware;
use Cake\Routing\Middleware\RoutingMiddleware;
use Cake\Error\Middleware\ErrorHandlerMiddleware;

class Application extends BaseApplication
{
    public function bootstrap(): void
    {
        parent::bootstrap();

        if (PHP_SAPI !== 'cli') {
            $this->addPlugin('CakePdf');
        }

        $this->addPlugin('Migrations');

        if (Configure::read('debug')) {
            $this->addPlugin('DebugKit');
        }
    }

    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        $middlewareQueue
            ->add(new ErrorHandlerMiddleware(Configure::read('Error')))
            ->add(new AssetMiddleware([
                'cacheTime' => Configure::read('Asset.cacheTime'),
            ]))
            ->add(new RoutingMiddleware($this))
            ->add(new BodyParserMiddleware())
            ->add(new CsrfProtectionMiddleware([
                'cookieName' => 'simcen_csrfToken',
                'httponly' => true,
                'samesite' => 'Lax',
            ]));

        return $middlewareQueue;
    }

    public function console(CommandCollection $commands): CommandCollection
    {
        $commands
            ->add('console', \App\Command\ConsoleCommand::class)
            ->add('simcen_setup', \App\Command\SimcenSetupCommand::class)
            ->add('simcen_backup', \App\Command\SimcenBackupCommand::class)
            ->add('simcen_restore', \App\Command\SimcenRestoreCommand::class);

        return $commands;
    }
}
