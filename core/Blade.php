<?php
declare(strict_types=1);

/**
 * Lightweight Blade-Style Template Engine
 * Supports: @extends, @section/@endsection, @yield, @include, {{ }}, {!! !!}, @if/@elseif/@else/@endif, @foreach/@endforeach, @php/@endphp
 */
final class Blade
{
    private static array $sections = [];
    private static array $sectionStack = [];
    private static array $resolvedPaths = [];

    public static function render(string $view, array $data = []): void
    {
        self::$sections = [];
        self::$sectionStack = [];
        echo self::evaluate($view, $data);
    }

    public static function evaluate(string $view, array $data = []): string
    {
        $viewFile = self::resolvePath($view);
        if (!is_file($viewFile)) {
            throw new RuntimeException("Blade view not found: {$view} ({$viewFile})");
        }

        if (!is_dir(CACHE_PATH)) {
            mkdir(CACHE_PATH, 0775, true);
        }

        $compiledFile = CACHE_PATH . DIRECTORY_SEPARATOR . md5($viewFile) . '.php';
        $latestMod = max(filemtime($viewFile), filemtime(__FILE__));
        if (!is_file($compiledFile) || filemtime($compiledFile) < $latestMod) {
            $source = file_get_contents($viewFile);
            $compiled = self::compile($source);
            file_put_contents($compiledFile, $compiled);
        }

        $__parentLayout = null;
        extract($data, EXTR_SKIP);

        ob_start();
        include $compiledFile;
        $output = ob_get_clean();

        if ($__parentLayout !== null) {
            return self::evaluate($__parentLayout, $data);
        }

        return $output;
    }

    public static function startSection(string $name): void
    {
        self::$sectionStack[] = $name;
        ob_start();
    }

    public static function endSection(): void
    {
        $name = array_pop(self::$sectionStack);
        if ($name !== null) {
            self::$sections[$name] = ob_get_clean();
        }
    }

    public static function yieldSection(string $name, string $default = ''): string
    {
        return self::$sections[$name] ?? $default;
    }

    public static function includePartial(string $view, array $data = []): string
    {
        return self::evaluate($view, $data);
    }

    private static function resolvePath(string $view): string
    {
        if (isset(self::$resolvedPaths[$view])) {
            return self::$resolvedPaths[$view];
        }
        $relative = str_replace('.', DIRECTORY_SEPARATOR, $view);
        $candidates = [];

        if (str_starts_with($view, 'admin.')) {
            $sub = substr($relative, 6);
            $candidates[] = ROOT_PATH . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $sub . '.blade.php';
        } elseif (str_starts_with($view, 'user.')) {
            $sub = substr($relative, 5);
            $candidates[] = ROOT_PATH . DIRECTORY_SEPARATOR . 'manager' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $sub . '.blade.php';
            $candidates[] = ROOT_PATH . DIRECTORY_SEPARATOR . 'staff' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $sub . '.blade.php';
        } elseif (str_starts_with($view, 'manager.')) {
            $sub = substr($relative, 8);
            $candidates[] = ROOT_PATH . DIRECTORY_SEPARATOR . 'manager' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $sub . '.blade.php';
        } elseif (str_starts_with($view, 'staff.')) {
            $sub = substr($relative, 6);
            $candidates[] = ROOT_PATH . DIRECTORY_SEPARATOR . 'staff' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $sub . '.blade.php';
        }

        // Shared / direct fallbacks (layouts.*, components.*, auth.*, etc.)
        $candidates[] = ROOT_PATH . DIRECTORY_SEPARATOR . 'staff' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $relative . '.blade.php';
        $candidates[] = ROOT_PATH . DIRECTORY_SEPARATOR . 'manager' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $relative . '.blade.php';
        $candidates[] = ROOT_PATH . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $relative . '.blade.php';
        $candidates[] = VIEWS_PATH . DIRECTORY_SEPARATOR . $relative . '.blade.php';

        foreach ($candidates as $path) {
            if (is_file($path)) {
                self::$resolvedPaths[$view] = $path;
                return $path;
            }
        }

        self::$resolvedPaths[$view] = $candidates[0];
        return $candidates[0];
    }

    private static function compile(string $code): string
    {
        // Strip Blade comments {{-- ... --}}
        $code = preg_replace('/\{\{--.*?--\}\}/s', '', $code);

        // Balanced parenthesis pattern (supports multi-line & nested calls)
        $paren = '((?:[^()]+|\((?-1)\))*)';

        // @extends('layouts.app')
        $code = preg_replace('/@extends\s*\(\s*[\'"]([^\'"]+)[\'"]\s*\)/', '<?php $__parentLayout = \'$1\'; ?>', $code);

        // @section('name', 'inline value') or @section('name')
        $code = preg_replace('/@section\s*\(\s*[\'"]([^\'"]+)[\'"]\s*,\s*' . $paren . '\s*\)/s', '<?php Blade::startSection(\'$1\'); echo $2; Blade::endSection(); ?>', $code);
        $code = preg_replace('/@section\s*\(\s*[\'"]([^\'"]+)[\'"]\s*\)/', '<?php Blade::startSection(\'$1\'); ?>', $code);
        $code = preg_replace('/@endsection\b/', '<?php Blade::endSection(); ?>', $code);

        // @yield('name') or @yield('name', 'default')
        $code = preg_replace_callback(
            '/@yield\s*\(\s*[\'"]([^\'"]+)[\'"]\s*(?:,\s*' . $paren . ')?\s*\)/s',
            static function (array $m): string {
                $default = isset($m[2]) && trim($m[2]) !== '' ? $m[2] : "''";
                return "<?= Blade::yieldSection('{$m[1]}', {$default}) ?>";
            },
            $code
        );

        // @include('partial') or @include('partial', ['a' => $b])
        $code = preg_replace_callback(
            '/@include\s*\(\s*[\'"]([^\'"]+)[\'"]\s*(?:,\s*' . $paren . ')?\s*\)/s',
            static function (array $m): string {
                $vars = isset($m[2]) && trim($m[2]) !== '' ? $m[2] : '[]';
                return "<?= Blade::includePartial('{$m[1]}', array_merge(get_defined_vars(), {$vars})) ?>";
            },
            $code
        );

        // @csrf
        $code = preg_replace('/@csrf\b/', '<?= Csrf::field() ?>', $code);

        // Control structures (supports both block and inline directives with nested parens)
        $code = preg_replace('/@if\s*\(' . $paren . '\)/', '<?php if ($1): ?>', $code);
        $code = preg_replace('/@elseif\s*\(' . $paren . '\)/', '<?php elseif ($1): ?>', $code);
        $code = preg_replace('/@else\b/', '<?php else: ?>', $code);
        $code = preg_replace('/@endif\b/', '<?php endif; ?>', $code);

        $code = preg_replace('/@foreach\s*\(' . $paren . '\)/', '<?php foreach ($1): ?>', $code);
        $code = preg_replace('/@endforeach\b/', '<?php endforeach; ?>', $code);

        $code = preg_replace('/@for\s*\(' . $paren . '\)/', '<?php for ($1): ?>', $code);
        $code = preg_replace('/@endfor\b/', '<?php endfor; ?>', $code);

        $code = preg_replace('/@php\b/', '<?php', $code);
        $code = preg_replace('/@endphp\b/', '?>', $code);

        // Raw output {!! $expr !!}
        $code = preg_replace('/\{!!\s*(.+?)\s*!!\}/s', '<?= $1 ?>', $code);

        // Escaped output {{ $expr }}
        $code = preg_replace('/\{\{\s*(.+?)\s*\}\}/s', '<?= e((string)($1)) ?>', $code);

        return $code;
    }
}
