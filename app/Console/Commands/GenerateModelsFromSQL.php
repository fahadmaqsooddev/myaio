<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GenerateModelsFromSQL extends Command
{
    protected $signature = 'models:generate-from-sql {sql_file}';
    protected $description = 'Generate Laravel models from SQL file';

    public function handle()
    {
        $sqlFile = $this->argument('sql_file');
        
        if (!File::exists($sqlFile)) {
            $this->error("SQL file not found: {$sqlFile}");
            return 1;
        }

        $this->info("Reading SQL file...");
        $sql = File::get($sqlFile);

        // Extract CREATE TABLE statements
        preg_match_all('/CREATE TABLE `?(\w+)`?\s*\(([^;]+)\)/i', $sql, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $tableName = $match[1];
            $columns = $match[2];

            // Skip migrations and other system tables
            if (Str::startsWith($tableName, ['migrations', 'failed_jobs', 'password_resets'])) {
                continue;
            }

            $this->generateModel($tableName, $columns);
        }

        $this->info("Models generated successfully!");
        return 0;
    }

    protected function generateModel($tableName, $columns)
    {
        $modelName = Str::studly(Str::singular($tableName));
        $modelPath = app_path("Models/{$modelName}.php");

        // Extract column information
        preg_match_all('/`?(\w+)`?\s+([^,]+)/', $columns, $columnMatches, PREG_SET_ORDER);
        
        $fillable = [];
        $casts = [];
        $dates = [];
        $primaryKey = 'id';
        $timestamps = true;

        foreach ($columnMatches as $column) {
            $columnName = $column[1];
            $columnType = $column[2];

            // Skip primary key
            if (Str::contains($columnType, 'PRIMARY KEY')) {
                if ($columnName !== 'id') {
                    $primaryKey = $columnName;
                }
                continue;
            }

            // Add to fillable
            $fillable[] = $columnName;

            // Determine casts
            if (Str::contains($columnType, 'int')) {
                $casts[$columnName] = 'integer';
            } elseif (Str::contains($columnType, 'decimal')) {
                $casts[$columnName] = 'float';
            } elseif (Str::contains($columnType, 'boolean')) {
                $casts[$columnName] = 'boolean';
            } elseif (Str::contains($columnType, 'json')) {
                $casts[$columnName] = 'array';
            }

            // Determine dates
            if (Str::contains($columnType, ['timestamp', 'datetime', 'date'])) {
                $dates[] = $columnName;
            }

            // Check for timestamps
            if (in_array($columnName, ['created_at', 'updated_at'])) {
                $timestamps = true;
            }
        }

        // Generate model content
        $content = "<?php\n\n";
        $content .= "namespace App\Models;\n\n";
        $content .= "use Illuminate\Database\Eloquent\Model;\n";
        $content .= "use Illuminate\Database\Eloquent\Factories\HasFactory;\n\n";
        $content .= "class {$modelName} extends Model\n";
        $content .= "{\n";
        $content .= "    use HasFactory;\n\n";
        
        // Table name
        $content .= "    protected \$table = '{$tableName}';\n\n";
        
        // Primary key
        if ($primaryKey !== 'id') {
            $content .= "    protected \$primaryKey = '{$primaryKey}';\n\n";
        }

        // Fillable
        $content .= "    protected \$fillable = [\n";
        foreach ($fillable as $field) {
            $content .= "        '{$field}',\n";
        }
        $content .= "    ];\n\n";

        // Casts
        if (!empty($casts)) {
            $content .= "    protected \$casts = [\n";
            foreach ($casts as $field => $type) {
                $content .= "        '{$field}' => '{$type}',\n";
            }
            $content .= "    ];\n\n";
        }

        // Dates
        if (!empty($dates)) {
            $content .= "    protected \$dates = [\n";
            foreach ($dates as $field) {
                $content .= "        '{$field}',\n";
            }
            $content .= "    ];\n\n";
        }

        // Timestamps
        if (!$timestamps) {
            $content .= "    public \$timestamps = false;\n\n";
        }

        $content .= "}\n";

        // Write model file
        File::put($modelPath, $content);
        $this->info("Generated model: {$modelName}");
    }
} 