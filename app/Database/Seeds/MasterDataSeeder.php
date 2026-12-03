<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create('id_ID');
        $now = date('Y-m-d H:i:s');

        // Suppliers
        if ($this->db->table('suppliers')->countAllResults() === 0) {
            $suppliers = [];
            for ($i=1; $i<=5; $i++) {
                $suppliers[] = ['name'=>$faker->company(), 'phone'=>$faker->phoneNumber(), 'address'=>$faker->address(), 'created_at'=>$now,'updated_at'=>$now];
            }
            $this->db->table('suppliers')->insertBatch($suppliers);
        }

        // Services
        if ($this->db->table('services')->countAllResults() === 0) {
            $services = [
                ['name'=>'Ganti Oli Mesin','description'=>'Oli + filter','price'=>150000],
                ['name'=>'Tune Up','description'=>'Pemeriksaan & penyetelan','price'=>250000],
                ['name'=>'Servis Rem','description'=>'Pembersihan/cek rem','price'=>200000],
                ['name'=>'Ganti Ban','description'=>'Pemasangan ban','price'=>75000],
                ['name'=>'Cuci Mesin','description'=>'Pembersihan mesin','price'=>100000],
            ];
            foreach ($services as &$s) { $s['created_at']=$now; $s['updated_at']=$now; }
            $this->db->table('services')->insertBatch($services);
        }

        // Parts
        if ($this->db->table('parts')->countAllResults() === 0) {
            $parts = [
                ['name'=>'Oli Mesin 1L','sku'=>'OIL-001','description'=>'Oli sintetis','sell_price'=>85000,'stock_qty'=>20,'min_stock'=>5],
                ['name'=>'Filter Oli','sku'=>'FLT-001','description'=>'Filter oli standar','sell_price'=>45000,'stock_qty'=>15,'min_stock'=>5],
                ['name'=>'Kampas Rem Depan','sku'=>'BRK-001','description'=>'Kampas rem','sell_price'=>120000,'stock_qty'=>10,'min_stock'=>3],
                ['name'=>'Busi','sku'=>'SPK-001','description'=>'Busi standar','sell_price'=>35000,'stock_qty'=>25,'min_stock'=>5],
                ['name'=>'Aki MF','sku'=>'BAT-001','description'=>'Aki maintenance free','sell_price'=>450000,'stock_qty'=>4,'min_stock'=>2],
            ];
            foreach ($parts as &$p) { $p['created_at']=$now; $p['updated_at']=$now; }
            $this->db->table('parts')->insertBatch($parts);
            // create initial stock ledger for seeded parts
            $partRows = $this->db->table('parts')->get()->getResult();
            foreach ($partRows as $p) {
                if ((int)$p->stock_qty > 0) {
                    $this->db->table('inventory_transactions')->insert([
                        'part_id'=>$p->id,'type'=>'IN','qty'=>(int)$p->stock_qty,'stock_after'=>(int)$p->stock_qty,
                        'reference_type'=>'seed','reference_id'=>null,'note'=>'Stok awal seeder',
                        'transaction_date'=>$now,'created_by'=>null,'created_at'=>$now
                    ]);
                }
            }
        }

        // Customers & Vehicles
        if ($this->db->table('customers')->countAllResults() === 0) {
            for ($i=1; $i<=8; $i++) {
                $this->db->table('customers')->insert(['name'=>$faker->name(), 'phone'=>$faker->phoneNumber(), 'created_at'=>$now,'updated_at'=>$now]);
                $cid = $this->db->insertID();
                $this->db->table('vehicles')->insert([
                    'customer_id'=>$cid,
                    'plate_number'=>strtoupper($faker->bothify('B #### ??')),
                    'brand'=>$faker->randomElement(['Honda','Toyota','Suzuki','Yamaha','Daihatsu']),
                    'model'=>$faker->randomElement(['Avanza','Brio','Beat','Vario','Ertiga','Xenia']),
                    'created_at'=>$now,'updated_at'=>$now
                ]);
            }
        }
    }
}
