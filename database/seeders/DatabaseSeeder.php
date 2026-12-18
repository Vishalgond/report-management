<?php

namespace Database\Seeders;

use App\Models\User;
use GeoSot\EnvEditor\Facades\EnvEditor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {        
        // run the seeders from sql file available in the database/sqls folder
        $sqlPath = base_path('database/sqls');
        if (is_dir($sqlPath)) {
            $files = glob($sqlPath . '/*.sql');
            foreach ($files as $file) {
                $content = file_get_contents($file);
                // Split content by ';' and filter out empty queries.
                $queries = array_filter(array_map('trim', explode(';', $content)));
                foreach ($queries as $query) {
                    // Append semicolon back if needed.
                    $query .= ';';
                    try {
                        DB::unprepared($query);
                    } catch (\Exception $e) {
                        $this->command->error("Error in file " . basename($file) . ": " . substr($query, 0, 50) . "...");
                        throw $e;
                    }
                }
                $this->command->info("Seeded: " . basename($file));
            }
        } else {
            $this->command->error("SQL folder not found: " . $sqlPath);
        }
        //  run the commands
        $this->commands();
    }


    // commands
    private function commands(){
        Artisan::call('shield:generate', ['--all' => true, '--panel'=> 'admin']);
        Artisan::call('shield:super-admin', ['--user' => 1]);
    }

    // check for the env file and if it exists, run the updateEnv function
    private function updateEnvSettingTable(){
       try {
        $envFileData = EnvEditor::getEnvFileContent() ;
        if ($envFileData) {
            foreach ($envFileData as  $env) {
                $key=  $env->key;
                $value = EnvEditor::getKey($env->key);
                if (is_string($value) && preg_match('/^"(.*)"$/', $value, $matches)) {
                    $value = $matches[1];
                }
                $settingGroup = explode('_',$key)[0];
                DB::table('settings')->updateOrInsert(
                    ['key' => $env->key],
                    [
                        'value' => $value ,
                        'group' => $settingGroup
                    ],

                );                
            }
        }
       } catch (\Throwable $th) {
        dump($th->getMessage());
       }
        

    }
}
