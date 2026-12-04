<?php

namespace App\Libraries;

use Illuminate\Container\Container;
use Illuminate\Contracts\Events\Dispatcher as EventsDispatcher;
use Illuminate\Contracts\View\Factory as FactoryContract;
use Illuminate\Contracts\View\ViewFinderInterface;
use Illuminate\Events\Dispatcher;
use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Engines\PhpEngine;
use Illuminate\View\Factory;
use Illuminate\View\FileViewFinder;

class Blade
{
    protected FactoryContract $factory;

    public function __construct(
        protected string $viewPath = '',
        protected string $cachePath = ''
    ) {
        $viewPath  = $viewPath !== '' ? $viewPath : APPPATH . 'Views';
        $cachePath = $cachePath !== '' ? $cachePath : WRITEPATH . 'cache/blade';

        $filesystem = new Filesystem();

        if (! is_dir($cachePath)) {
            $filesystem->makeDirectory($cachePath, 0775, true, true);
        }

        $compiler = new BladeCompiler($filesystem, $cachePath);

        // CI4 friendly Blade directives.
        $compiler->directive('csrf', static fn (): string => '<?= csrf_field() ?>');
        $compiler->directive('method', static fn ($method = 'POST'): string => "<?= method_field({$method}); ?>");

        $resolver = new EngineResolver();
        $resolver->register('blade', static fn (): CompilerEngine => new CompilerEngine($compiler, $filesystem));
        $resolver->register('php', static fn (): PhpEngine => new PhpEngine($filesystem));

        $finder = new FileViewFinder($filesystem, [$viewPath]);

        $events = new Dispatcher(new Container);

        $this->factory = new Factory($resolver, $finder, $events);
    }

    /**
     * Render a Blade view. Template names may carry the ".blade" style suffix
     * via the default finder extensions, e.g. "welcome" -> "welcome.blade.php".
     */
    public function render(string $view, array $data = []): string
    {
        $viewInstance = $this->factory->make($view, $data);

        return $viewInstance->render();
    }

    public function make($view, $data = []): \Illuminate\Contracts\View\View
    {
        return $this->factory->make($view, $data);
    }

    public function exists($view): bool
    {
        return $this->factory->exists($view);
    }

    public function share($key, $value = null)
    {
        return $this->factory->share($key, $value);
    }

    public function getFactory(): FactoryContract
    {
        return $this->factory;
    }
}
