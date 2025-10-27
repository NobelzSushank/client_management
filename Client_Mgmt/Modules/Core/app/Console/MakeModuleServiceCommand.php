<?php

namespace Modules\Core\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Nwidart\Modules\Facades\Module;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Illuminate\Support\Str;

class MakeModuleServiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'module:make-service {name} {module}';

    /**
     * The console command description.
     */
    protected $description = 'Create a new service class inside a module.';

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $nameInput = str_replace('\\', '/', $this->argument('name'));
        $pathParts = explode('/', $nameInput);
        $name = array_pop($pathParts);

        $moduleName = $this->argument('module');

        $module = Module::find($moduleName);
        
        if (!$module) {
            $this->error("Module {$moduleName} doesn't exists.");
            return Command::FAILURE;
        }

        $serviceName = $this->getServiceName($name);

        // $servicePath = $module->getPath() . '/Services';

        $relativeDir = implode('/', $pathParts);
        $servicePath = $this->getServicePath(
            module: $module,
            relativeDir: $relativeDir
        );
        $serviceFile = "{$servicePath}/{$serviceName}.php";
        $namespaceSuffix = $relativeDir ? '\\' . str_replace('/', '\\', $relativeDir) : '';

        $this->createDirectory($servicePath);

        $stubPath = $this->createFile(
            serviceFile: $serviceFile,
            serviceName: $serviceName,
            moduleName: $moduleName
        );

        $stub = File::get($stubPath);
        $classBase = str_replace('Service', '', $serviceName);
        $repositoryVariable = lcfirst($classBase) . 'Repository';

        $stub = str_replace(
            [
                '{{moduleName}}',
                '{{namespaceSuffix}}',
                '{{serviceName}}',
                '{{classBase}}',
                '{{repositoryVariable}}',
                '{{transModulePath}}'
            ],
            [
                $moduleName,
                $namespaceSuffix,
                $serviceName,
                $classBase,
                $repositoryVariable,
                strtolower($moduleName) . '::app'
            ],
            $stub
        );

        // Write the new service
        File::put($serviceFile, $stub);

        $this->info("✅ Service created: Modules/{$moduleName}/Services/{$serviceName}.php");

        return Command::SUCCESS;
    }

    private function createDirectory(string $servicePath)
    {
        if (!File::isDirectory($servicePath)) {
            File::makeDirectory($servicePath, 0755, true);
        }
    }

    private function createFile(string $serviceFile, string $serviceName, string $moduleName)
    {
        if (File::exists($serviceFile)) {
            $this->error("Service {$serviceName} already exists in module {$moduleName}.");
            return Command::FAILURE;
        }

        $stubPath = base_path('stubs/module-service.stub');
        if (!File::exists($stubPath)) {
            $this->error("Stub file not found at: {$stubPath}");
            return Command::FAILURE;
        }

        return $stubPath;
    }

    private function getServicePath($module, string $relativeDir): string
    {
        return $module->getPath() . '/Services' . ($relativeDir ? '/' . $relativeDir : '');
    }

    protected function getServiceName(string $serviceName): string
    {
        $service = Str::studly($serviceName);

        return Str::contains(strtolower($service), 'service') ? $service : $service . 'Service';
    }

    /**
     * Get the console command arguments.
     */
    protected function getArguments(): array
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the service class.'],
            ['module', InputArgument::OPTIONAL, 'The name of module will be used.'],
        ];
    }

    /**
     * Get the console command options.
     */
    protected function getOptions(): array
    {
        return [
            // ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
