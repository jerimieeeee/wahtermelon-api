<?php

namespace App\Console\Commands;

use App\Models\V1\MaternalCare\PatientMcPreRegistration;
use Illuminate\Console\Command;

class FixMcGravidityParityCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mc-gp:fix';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix the initial gravidity and parity of maternal care records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fixing gravidity and parity...');

        $records = PatientMcPreRegistration::query()
            ->where('initial_gravidity', 0)
            ->get();
        $count = 0;
        foreach ($records as $record) {
            $postRegister = $record->postRegister;
            if (!$postRegister) {
                if ($record->initial_parity > 0) {
                    $record->update([
                        'initial_gravidity' => $record->initial_parity + 1,
                    ]);
                } else {
                    $record->update([
                        'initial_gravidity' => 1,
                    ]);
                }
                $count++;
                $this->info("Updated Record ID (no postRegister): {$record->id} | Gravidity: {$record->initial_gravidity} | Parity: {$record->initial_parity}");
                continue;
            }

            $updated = false;

            if ($postRegister->gravidity > 0) {
                $record->update([
                    'initial_gravidity' => $postRegister->gravidity,
                    'initial_parity' => max(0, $postRegister->parity - 1),
                ]);
                $updated = true;
            } elseif ($postRegister->gravidity == 0 && $postRegister->parity > 0) {
                $postRegister->update([
                    'gravidity' => $postRegister->parity,
                ]);

                $record->update([
                    'initial_gravidity' => $postRegister->parity,
                    'initial_parity' => max(0, $postRegister->parity - 1),
                ]);
                $updated = true;
            } elseif ($postRegister->gravidity == 0 && $postRegister->parity == 0) {
                $postRegister->update([
                    'gravidity' => 1,
                    'parity' => 1,
                ]);

                $record->update([
                    'initial_gravidity' => 1,
                    'initial_parity' => 0,
                ]);
                $updated = true;
            }

            if ($updated) {
                $count++;
                $this->info("Updated Record ID: {$record->id} | Gravidity: {$record->initial_gravidity} | Parity: {$record->initial_parity}");
            }
        }
        $this->info('Total records fixed: ' . $count);
        $this->info('Gravidity and parity fixed successfully.');
    }
}
