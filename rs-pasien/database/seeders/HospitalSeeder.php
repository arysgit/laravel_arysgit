<?php
namespace Database\Seeders;
use App\Models\Hospital;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder {
    public function run(): void {
        $data = [
            ['name'=>'RS Cibabat','address'=>'Jl. Mawar 1','email'=>'cibabat@rs.id','phone'=>'022-1111'],
            ['name'=>'RS Kasih Bunda','address'=>'Jl. Melati 2','email'=>'kasihbunda@rs.id','phone'=>'022-2222'],
            ['name'=>'RS Hasan Sadikin','address'=>'Jl. Kenanga 3','email'=>'hasansadikin@rs.id','phone'=>'022-3333'],
            ['name'=>'RS Dustira','address'=>'Jl. Anggrek 4','email'=>'dustira@rs.id','phone'=>'022-4444'],
            ['name'=>'RS Mitra Kasih','address'=>'Jl. Dahlia 5','email'=>'mitrakasih@rs.id','phone'=>'022-5555'],
        ];
        foreach ($data as $d) Hospital::updateOrCreate(['name'=>$d['name']], $d);
    }
}