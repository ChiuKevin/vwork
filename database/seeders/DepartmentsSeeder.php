<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $now = now();

        $departments = [];

        $company_count = 0;
        foreach ($companies as $company) {
            $employees = DB::table('employees')->where(['type' => 0, 'company_id' => $company->id])->get();
            for ($i = 1; $i <= 10; $i++) {
                $department = [
                    'status'      => 1,
                    'company_id'  => $company->id,
                    'manager_id'  => $employees->random()->id,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
                switch ($i) {
                    case 1:
                        $department['code'] = 'Exe' . $company->id;
                        $department['is_independent'] = 1;
                        $department['name_zh'] = '執行長室' . $company->id;
                        $department['name_en'] = 'Executive Office ' . $company->id;
                        $department['parent_id'] = null;
                        break;
                    case 2:
                        $department['code'] = 'Mkt' . $company->id;
                        $department['is_independent'] = 0;
                        $department['name_zh'] = '市場處' . $company->id;
                        $department['name_en'] = 'Marketing Office ' . $company->id;
                        $department['parent_id'] = null;
                        break;
                    case 3:
                        $department['code'] = 'MktStr' . $company->id;
                        $department['is_independent'] = 0;
                        $department['name_zh'] = '行銷策略部' . $company->id;
                        $department['name_en'] = 'Marketing Strategy Department ' . $company->id;
                        $department['parent_id'] = $i - 1 + $company_count;
                        break;
                    case 4:
                        $department['code'] = 'BusDev' . $company->id;
                        $department['is_independent'] = 0;
                        $department['name_zh'] = '業務拓展部' . $company->id;
                        $department['name_en'] = 'Business Development Department ' . $company->id;
                        $department['parent_id'] = $i - 2 + $company_count;
                        break;
                    case 5:
                        $department['code'] = 'Adv' . $company->id;
                        $department['is_independent'] = 0;
                        $department['name_zh'] = '廣告組' . $company->id;
                        $department['name_en'] = 'Advertising Team ' . $company->id;
                        $department['parent_id'] = $i - 2 + $company_count;
                        break;
                    case 6:
                        $department['code'] = 'Brand' . $company->id;
                        $department['is_independent'] = 0;
                        $department['name_zh'] = '品牌推廣組' . $company->id;
                        $department['name_en'] = 'Brand Promotion Team ' . $company->id;
                        $department['parent_id'] = $i - 3 + $company_count;
                        break;
                    case 7:
                        $department['code'] = 'CusAnal' . $company->id;
                        $department['is_independent'] = 0;
                        $department['name_zh'] = '客戶分析組' . $company->id;
                        $department['name_en'] = 'Customer Analytics Team ' . $company->id;
                        $department['parent_id'] = $i - 4 + $company_count;
                        break;
                    case 8:
                        $department['code'] = 'ProdDev' . $company->id;
                        $department['is_independent'] = 0;
                        $department['name_zh'] = '產品開發組' . $company->id;
                        $department['name_en'] = 'Product Development Team ' . $company->id;
                        $department['parent_id'] = $i - 4 + $company_count;
                        break;
                    case 9:
                        $department['code'] = 'Sales' . $company->id;
                        $department['is_independent'] = 0;
                        $department['name_zh'] = '銷售組' . $company->id;
                        $department['name_en'] = 'Sales Team ' . $company->id;
                        $department['parent_id'] = $i - 5 + $company_count;
                        break;
                    case 10:
                        $department['code'] = 'PartRel' . $company->id;
                        $department['is_independent'] = 0;
                        $department['name_zh'] = '夥伴關係組' . $company->id;
                        $department['name_en'] = 'Partnerships Team ' . $company->id;
                        $department['parent_id'] = $i - 6 + $company_count;
                        break;
                }
                $departments[] = $department;
            }
            $company_count = $company_count + $i - 1;
        }

        DB::table('departments')->insert($departments);
    }
}
