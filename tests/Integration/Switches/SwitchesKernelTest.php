<?php

declare(strict_types=1);

namespace Nowo\PdfSignableBundle\Tests\Integration\Switches;

use Nowo\PdfSignableBundle\Security\AllowAllPdfSignableAccessChecker;
use Nowo\PdfSignableBundle\Security\ConfigurablePdfSignableAccessChecker;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Filesystem\Filesystem;

use function file_get_contents;
use function glob;
use function str_contains;
use function str_replace;

/**
 * `security.allow_unauthenticated` with `when@<env>` overrides, on a container compiled and dumped by a real kernel:
 * only the value left after the merge counts, and only a literal builds.
 */
final class SwitchesKernelTest extends TestCase
{
    protected function setUp(): void
    {
        (new Filesystem())->remove(SwitchesKernel::cacheRoot());
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove(SwitchesKernel::cacheRoot());
    }

    /**
     * @return iterable<string, array{string, string, bool, class-string}>
     */
    public static function builds(): iterable
    {
        yield 'variable replaced by true (demo, debug on)' => ['literal_overrides_variable', 'demo', true, AllowAllPdfSignableAccessChecker::class];
        yield 'variable replaced by false' => ['literal_overrides_variable', 'closed', false, ConfigurablePdfSignableAccessChecker::class];
        yield 'literal, other environment' => ['variable_overrides_literal', 'other', false, ConfigurablePdfSignableAccessChecker::class];
    }

    /**
     * @param class-string $checker
     */
    #[DataProvider('builds')]
    public function testTheLiteralOfTheEnvironmentDecides(string $file, string $environment, bool $debug, string $checker): void
    {
        $dump = $this->build($file, $environment, $debug);

        foreach ([AllowAllPdfSignableAccessChecker::class, ConfigurablePdfSignableAccessChecker::class] as $class) {
            self::assertSame($class === $checker, str_contains($dump, 'new \\' . $class . '('), $class);
        }
        self::assertStringContainsString("getEnv('bool:NOWO_TEST_SWITCH')", $dump, 'acroform.allow_pdf_modify is read at run time');
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function refusals(): iterable
    {
        yield 'variable not replaced' => ['literal_overrides_variable', 'other'];
        yield 'literal replaced by a variable' => ['variable_overrides_literal', 'variable'];
    }

    #[DataProvider('refusals')]
    public function testAnEffectiveVariableStopsTheBuild(string $file, string $environment): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"nowo_pdf_signable.security.allow_unauthenticated" must be a literal true or false');
        $this->build($file, $environment, false);
    }

    public function testALiteralTrueNeedsDebug(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('refused unless kernel.debug is true');
        $this->build('literal_overrides_variable', 'demo', false);
    }

    /**
     * The code of the dumped container.
     */
    private function build(string $file, string $environment, bool $debug): string
    {
        $kernel = new SwitchesKernel($file, $environment, $debug);
        try {
            $kernel->boot();
        } finally {
            $kernel->shutdown();
        }
        $dump = '';
        foreach ((array) glob($kernel->getCacheDir() . '/Container*/*.php') as $path) {
            $dump .= str_replace('\\\\', '\\', (string) file_get_contents((string) $path));
        }

        return $dump;
    }
}
