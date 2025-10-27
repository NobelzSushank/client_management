<?php

namespace Modules\Core\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Nwidart\Modules\Facades\Module;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Illuminate\Support\Str;

class MakeModuleRepositoryCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'module:make-repository {name} {module} {--i|interface}';

    /**
     * The console command description.
     */
    protected $description = 'Create a new repository inside a module, optionally with its interface.';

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
        $name = $this->argument('name');
        $moduleName = $this->argument('module');
        $withInterface = $this->option('interface');

        $module = Module::find($moduleName);
        
        if (!$module) {
            $this->error("Module {$moduleName} doesn't exists.");
            return Command::FAILURE;
        }

        $repositoryName = $this->getRepositoryName($name);
        $repoInterfaceName = $repositoryName.'Interface';
        $modelName = str_replace('Repository', '', $repositoryName);
        $modelVariable = lcfirst($modelName);

        $repositoryDir = $module->getPath() . '/Repositories';
        $interfaceDir = $repositoryDir . '/Interfaces';
        $repositoryFile = "{$repositoryDir}/{$repositoryName}.php";
        $interfaceFile = "{$interfaceDir}/{$repositoryName}Interface.php";

        $this->createDirectory(
            repositoryDir: $repositoryDir,
            interfaceDir: $interfaceDir
        );

        $repositoryStubPath = $this->getRepositoryStub(
            moduleName: $moduleName,
            repositoryName: $repositoryName,
            repositoryFile: $repositoryFile
        );

        $repoInterfaceStubPath = $this->getInterfaceStub(
            moduleName: $moduleName,
            repoInterfaceName: $repoInterfaceName,
            repoInterfaceFile: $interfaceFile
        );

        $repoStub = File::get($repositoryStubPath);
        $repoStub = str_replace(
            ['{{moduleName}}', '{{repositoryName}}', '{{modelName}}', '{{modelVariable}}'],
            [$moduleName, $repositoryName, $modelName, $modelVariable],
            $repoStub
        );

        File::put($repositoryFile, $repoStub);
        $this->info("✅ Created Repository: Modules/{$moduleName}/Repositories/{$repositoryName}.php");

        if ($withInterface) {
            if (File::exists($interfaceFile)) {
                $this->warn("Interface already exists: {$interfaceFile}");
            } else {
                $interfaceStub = File::get($repoInterfaceStubPath);
                $interfaceStub = str_replace(
                    ['{{moduleName}}', '{{modelName}}'],
                    [$moduleName, $modelName],
                    $interfaceStub
                );

                File::put($interfaceFile, $interfaceStub);
                $this->info("✅ Created Interface: Modules/{$moduleName}/Repositories/Interfaces/{$modelName}RepositoryInterface.php");
            }
        }

    }

    private function getRepositoryStub(
        string $moduleName,
        string $repositoryName,
        string $repositoryFile
    ) {
        if (File::exists($repositoryFile)) {
            $this->error("Repository [{$repositoryName}] already exists in module [{$moduleName}].");
            return Command::FAILURE;
        }

        $repoStubPath = base_path('stubs/module-repository.stub');
        $interfaceStubPath = base_path('stubs/module-repository-interface.stub');
        if (!File::exists($repoStubPath)) {
            $this->error("Stub file not found at: {$repoStubPath}");
            return Command::FAILURE;
        }

        return $repoStubPath;
    }

    private function getInterfaceStub(
        string $moduleName,
        string $repoInterfaceName,
        string $repoInterfaceFile
    ) {
        if (File::exists($repoInterfaceFile)) {
            $this->error("Repository Interface [{$repoInterfaceName}] already exists in module [{$moduleName}].");
            return Command::FAILURE;
        }

        $interfaceStubPath = base_path('stubs/module-repository-interface.stub');
        if (!File::exists($interfaceStubPath)) {
            $this->error("Stub file not found at: {$interfaceStubPath}");
            return Command::FAILURE;
        }

        return $interfaceStubPath;
    }

    private function createDirectory(string $repositoryDir, string $interfaceDir)
    {
        if (!File::isDirectory($repositoryDir)) {
            File::makeDirectory($repositoryDir, 0755, true);
        }
        if (!File::isDirectory($interfaceDir)) {
            File::makeDirectory($interfaceDir, 0755, true);
        }
    }

    protected function getRepositoryName(string $repositoryName)
    {
        $repository = Str::studly($repositoryName);

        return Str::contains(strtolower($repository), 'repository') ? $repository : $repository . 'Repository';
    }

    /**
     * Get the console command arguments.
     */
    protected function getArguments(): array
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the repository class.'],
            ['module', InputArgument::OPTIONAL, 'The name of module will be used.'],
        ];
    }

    /**
     * Get the console command options.
     */
    protected function getOptions(): array
    {
        return [
            // ['interface', 'i', InputOption::VALUE_NONE, 'Create the repository interface.'],
        ];
    }
}
