<?php

namespace App\Libraries;

use eftec\bladeone\BladeOne;

class Blade
{
    protected BladeOne $blade;

    public function __construct(
        protected string $viewPath = '',
        protected string $cachePath = ''
    ) {
        $this->blade = BladeOne::getInstance(
            $viewPath !== '' ? $viewPath : APPPATH . 'Views',
            $cachePath !== '' ? $cachePath : WRITEPATH . 'cache/blade',
            BladeOne::MODE_AUTO,
            0
        );

        // CI4 friendly Blade directives.
        $this->blade->directive('csrf', static fn (?string $expression = null): string => '<?php echo csrf_field(); ?>');
        $this->blade->directive('method', static fn (?string $expression = null): string => '<?php echo method_field(' . ($expression ?: 'POST') . '); ?>');
    }

    /**
     * Render a Blade view. Template names use the ".blade" convention,
     * e.g. "welcome" -> "welcome.blade.php" or "blade.welcome" ->
     * "blade/welcome.blade.php".
     */
    public function render(string $view, array $data = []): string
    {
        return $this->blade->run($view, $data);
    }

    public function make(string $view, array $data = []): string
    {
        return $this->blade->run($view, $data);
    }

    public function exists(string $view): bool
    {
        try {
            return $this->blade->getTemplateFile($view) !== '';
        } catch (\Throwable) {
            return false;
        }
    }

    public function share(string|array $varname, mixed $value = null): BladeOne
    {
        return $this->blade->share($varname, $value);
    }

    public function getBlade(): BladeOne
    {
        return $this->blade;
    }
}
