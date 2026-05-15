<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportCommunesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    

    public function run(): void
    {
        $file = database_path('data/algeria_cities.json');

        

        $json = file_get_contents($file);
        $data = json_decode($json, true);

        collect($data)->chunk(500)->each(function ($chunk) {
    foreach ($chunk as $item) {
        // نفس الكود هنا لإدخال البيانات
    
        


            $wilayaId = $item['wilaya_code'] ?? null;
            $wilayaName = $item['wilaya_name'] ?? null;
            $communeName = $item['commune_name'] ?? null;

            if (!$wilayaId || !$wilayaName) {
                continue; // إذا لم توجد بيانات كافية نتجاهل
            }

    // ✅ إدخال الولاية
            DB::table('wilayas')->updateOrInsert(
                ['id' => $wilayaId],
                ['name' => $wilayaName]
            );

            // ✅ إدخال البلدية
            if ($communeName) {
                DB::table('communes')->updateOrInsert(
                    ['name' => $communeName, 'wilaya_id' => $wilayaId],
                    []
                );
            }
    

    }
});
}
}