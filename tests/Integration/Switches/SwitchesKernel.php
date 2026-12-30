<?php

declare(strict_types=1);

namespace Nowo\PdfSignableBundle\Tests\Integration\Switches;

use Nowo\FormKitBundle\NowoFormKitBundle;
use Nowo\PdfSignableBundle\NowoPdfSignableBundle;
use Psr\Log\NullLogger;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\SecurityBundle\SecurityBundle;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Twig\Extra\TwigExtraBundle\TwigExtraBundle;

use function dirname;

/**
 * Host kernel configured by one YAML file with `when@<env>` blocks; every compiler pass runs and the container is
 * dumped, as in an application.
 */
final class SwitchesKernel extends Kernel
{
    use MicroKernelTrait;

    public function __construct(private readonly string $file, string $environment, bool $debug)
    {
        parent::__construct($environment, $debug);
    }

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new SecurityBundle();
        yield new TwigBundle();
        yield new TwigExtraBundle();
        yield new NowoFormKitBundle();
        yield new NowoPdfSignableBundle();
    }

    public function getProjectDir(): string
    {
        return dirname(__DIR__, 3);
    }

    public function getCacheDir(): string
    {
        return self::cacheRoot() . '/' . $this->file . '-' . $this->environment;
    }

    public function getLogDir(): string
    {
        return self::cacheRoot() . '/log';
    }

    public static function cacheRoot(): string
    {
        return sys_get_temp_dir() . '/pdf-signable-switches';
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret'                => 'switches-test',
            'test'                  => true,
            'http_method_override'  => false,
            'handle_all_throwables' => true,
            'router'                => ['utf8' => true],
            'session'               => ['storage_factory_id' => 'session.storage.factory.mock_file'],
            'form'                  => ['enabled' => true],
            'csrf_protection'       => ['enabled' => true],
            'http_client'           => ['enabled' => true],
            'php_errors'            => ['log' => true],
        ]);
        $container->extension('twig', ['default_path' => __DIR__ . '/../Routing/templates']);
        $container->extension('security', [
            'providers' => ['users' => ['memory' => null]],
            'firewalls' => ['main' => ['lazy' => true, 'provider' => 'users']],
        ]);
        $container->import(__DIR__ . '/config/' . $this->file . '.yaml');
        $container->services()->set('logger', NullLogger::class);
    }

    protected function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->import('@NowoPdfSignableBundle/Resources/config/routes.yaml')->prefix('/pdf-signable');
    }
}
