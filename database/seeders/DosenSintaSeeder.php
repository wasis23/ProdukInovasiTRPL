<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Seeder;

class DosenSintaSeeder extends Seeder
{
    public function run(): void
    {
        Dosen::query()
            ->whereIn('email', [
                'dosen1@example.test',
                'dosen2@example.test',
                'dosen3@example.test',
            ])
            ->delete();

        $dosens = [
            ['name' => 'MUHAMMAD NURFAUZI SAHONO, M.Kom', 'sinta_id' => '6969506'],
            ['name' => 'DWI ISKANDAR, M.Kom', 'sinta_id' => '6130532'],
            ['name' => 'BASKORO ADI WICAKSONO, ST,M.Eng', 'sinta_id' => '7019904'],
            ['name' => 'NORMA PUSPITASARI M.Kom', 'sinta_id' => '6047987'],
            ['name' => 'EDY SUSENA, M.Kom', 'sinta_id' => '6044004'],
            ['name' => 'EDY SUSANTO, M.Kom', 'sinta_id' => '6091778'],
            ['name' => 'CANGGIH AJIKA PAMUNGKAS, M.Kom', 'sinta_id' => '6045732'],
        ];

        foreach ($dosens as $dosen) {
            Dosen::updateOrCreate(
                ['sinta_id' => $dosen['sinta_id']],
                ['name' => $dosen['name']],
            );
        }
    }
}
