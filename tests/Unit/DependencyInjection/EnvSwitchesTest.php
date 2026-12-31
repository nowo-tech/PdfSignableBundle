<?php

declare(strict_types=1);

namespace Nowo\PdfSignableBundle\Tests\Unit\DependencyInjection;

use Nowo\PdfSignableBundle\DependencyInjection\PdfSignableExtension;
use Nowo\PdfSignableBundle\NowoPdfSignableBundle;
use Nowo\PdfSignableBundle\Security\AllowAllPdfSignableAccessChecker;
use Nowo\PdfSignableBundle\Security\ConfigurablePdfSignableAccessChecker;
use Nowo\PdfSignableBundle\Security\PdfSignableAccessCheckerInterface;
use PHPUnit\Framework\TestCase;
use stdClass;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * `security.allow_unauthenticated` chooses the access checker while the container is built, so it takes a literal; the
 * other switches are parameters and follow an environment variable. Compiled through the extension and the bundle's
 * passes: only then does Symfony hand env placeholders to `load()`.
 */
final class EnvSwitchesTest extends TestCase
{
    private const PLACEHOLDER = '%env(bool:NOWO_TEST_SWITCH)%';

    public function testAllowUnauthenticatedTakesALiteral(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"nowo_pdf_signable.security.allow_unauthenticated" must be a literal true or false');
        $container = $this->compile(['security' => ['allow_unauthenticated' => self::PLACEHOLDER]]);
        self::fail('Built with ' . $container->getAlias(PdfSignableAccessCheckerInterface::class));
    }

    public function testAParameterThatHoldsAVariableIsRefused(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"nowo_pdf_signable.security.allow_unauthenticated" must be a literal true or false (or a %parameter% that holds one)');
        $this->compile(['security' => ['allow_unauthenticated' => '%app.variable%']]);
    }

    public function testAVariableNextToAHostCheckerIsRefusedAndTheKeyCanGo(): void
    {
        $container = $this->compile(['security' => ['access_checker' => 'app.checker']]);
        self::assertSame('app.checker', (string) $container->getAlias(PdfSignableAccessCheckerInterface::class));

        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"nowo_pdf_signable.security.allow_unauthenticated" must be a literal true or false');
        $this->compile(['security' => ['access_checker' => 'app.checker', 'allow_unauthenticated' => self::PLACEHOLDER]]);
    }

    public function testLiteralsChooseTheAccessChecker(): void
    {
        foreach ([[true, AllowAllPdfSignableAccessChecker::class], [false, ConfigurablePdfSignableAccessChecker::class]] as [$literal, $checker]) {
            $container = $this->compile(['security' => ['allow_unauthenticated' => $literal]], debug: true);
            self::assertSame($checker, (string) $container->getAlias(PdfSignableAccessCheckerInterface::class));
        }
    }

    public function testAParameterCountsAsALiteral(): void
    {
        $container = $this->compile(['security' => ['allow_unauthenticated' => '%app.open%']]);
        self::assertSame(ConfigurablePdfSignableAccessChecker::class, (string) $container->getAlias(PdfSignableAccessCheckerInterface::class));
    }

    public function testTheOtherSwitchesFollowTheEnvironment(): void
    {
        $container = $this->compile([
            'proxy_enabled' => self::PLACEHOLDER,
            'debug'         => self::PLACEHOLDER,
            'signature'     => ['lock_box_width' => self::PLACEHOLDER, 'lock_box_height' => self::PLACEHOLDER],
            'audit'         => ['fill_from_request' => self::PLACEHOLDER],
            'acroform'      => ['enabled' => self::PLACEHOLDER, 'allow_pdf_modify' => self::PLACEHOLDER, 'show_field_rect' => self::PLACEHOLDER],
        ]);

        foreach (['proxy_enabled', 'debug', 'signature.lock_box_width', 'signature.lock_box_height', 'audit.fill_from_request', 'acroform.enabled', 'acroform.allow_pdf_modify', 'acroform.show_field_rect'] as $name) {
            self::assertSame(self::PLACEHOLDER, $container->resolveEnvPlaceholders($container->getParameter('nowo_pdf_signable.' . $name)), $name);
        }
    }

    public function testAnEmptyAllowlistIsStillRefusedWithEnvironmentSwitches(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('proxy_url_allowlist is empty');
        $this->compile(['proxy_enabled' => self::PLACEHOLDER, 'proxy_url_allowlist_required' => self::PLACEHOLDER, 'proxy_url_allowlist' => []]);
    }

    /**
     * @param array<string, mixed> $config
     */
    private function compile(array $config, bool $debug = false): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.debug', $debug);
        $container->setParameter('kernel.environment', 'staging');
        $container->setParameter('app.open', false);
        $container->setParameter('app.variable', self::PLACEHOLDER);
        $container->register('app.checker', stdClass::class);
        $container->register('security.authorization_checker', stdClass::class);
        $container->registerExtension(new PdfSignableExtension());
        (new NowoPdfSignableBundle())->build($container);
        $container->loadFromExtension('nowo_pdf_signable', $config + ['proxy_url_allowlist' => ['example.com']]);
        // load(), prepend() and the bundle passes run as in a kernel; the rest needs the services of an application.
        $container->getCompilerPassConfig()->setOptimizationPasses([]);
        $container->getCompilerPassConfig()->setRemovingPasses([]);
        $container->compile();

        return $container;
    }
}
