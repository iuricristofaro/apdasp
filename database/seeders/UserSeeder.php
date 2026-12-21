<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     try {
    //         $startDate = Carbon::now()->subMonthsNoOverflow(11)->startOfMonth();
    //         $endDate = Carbon::now();
    //         $totalUsers = 1;
    //         $totalSeconds = $endDate->timestamp - $startDate->timestamp;

    //         $created = 0;

    //         for ($i = 0; $i < $totalUsers; $i++) {
    //             $progress = 1 - pow(($totalUsers - 1 - $i) / ($totalUsers - 1), 2);
    //             $secondsToAdd = (int) round($progress * $totalSeconds);
    //             $createdAt = (clone $startDate)->addSeconds($secondsToAdd);

    //             try {
    //               $userAdmin = User::create([
    //                     'name'       => "Iuri Cristofaro",
    //                     'email'      => "iuricristofaro@gmail.com",
    //                     'password'   => Hash::make('123456'),
    //                     'created_at' => $createdAt,
    //                     'updated_at' => $createdAt,
    //                 ]);
    //                 $created++;
    //             } catch (Exception $e) {
    //                 Log::notice("Falha ao criar usuário de teste .", ['error' => $e->getMessage()]);
    //             }
    //         }

            

    //         $userGerente = User::firstOrCreate(
    //             ['email' => 'amandacristofaro@gmail.com'],
    //             ['name' => 'Amanda Cristofaro', 'password' => Hash::make('123456')]
    //         );

    //         Log::info("Seeder finalizado: {$created}/{$totalUsers} usuários de teste criados.");
    //     } catch (Exception $e) {
    //         Log::notice('Erro geral no UserSeeder.', ['error' => $e->getMessage()]);
    //     }
    // }


    public function run(): void
    {
        try {
            $startDate = Carbon::now()->subMonthsNoOverflow(0)->startOfMonth();

            try {
                $userAdmin = User::firstOrCreate(
                    ['email' => 'iuricristofaro@gmail.com'],
                    [
                        'name' => 'Iuri Cristofaro',
                        'password' => Hash::make('123456'),
                        'created_at' => $startDate,
                        'updated_at' => $startDate,
                    ]
                );

                Log::info('Usuário admin criado/encontrado.', ['id' => $userAdmin->id, 'email' => $userAdmin->email]);
            } catch (Exception $e) {
                Log::notice('Falha ao criar usuário admin.', ['error' => $e->getMessage()]);
            }

            try {
                $userGerente = User::firstOrCreate(
                    ['email' => 'amandacristofaro@gmail.com'],
                    [
                        'name' => 'Amanda Cristofaro',
                        'password' => Hash::make('123456'),
                        'created_at' => $startDate,
                        'updated_at' => $startDate,
                    ]
                );

                Log::info('Usuário gerente criado/encontrado.', ['id' => $userGerente->id, 'email' => $userGerente->email]);
            } catch (Exception $e) {
                Log::notice('Falha ao criar usuário gerente.', ['error' => $e->getMessage()]);
            }

            Log::info('UserSeeder finalizado.');
        } catch (Exception $e) {
            Log::notice('Erro geral no UserSeeder.', ['error' => $e->getMessage()]);
        }
    }
}
