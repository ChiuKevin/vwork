<?php

namespace App\Services\Web;

use App\Constants\DirectorFee as DirectorFeeConstant;
use App\Constants\Employee as EmployeeConstant;
use App\Constants\EmployeeWorkDetail as EmployeeWorkDetailConstant;
use App\Constants\GainShareOption as GainShareOptionConstant;
use App\Constants\General;
use App\Constants\TaxForm as TaxFormConstant;
use App\Exceptions\NotFoundException;
use App\Helps\Response;
use App\Models\Company;
use App\Models\Employee;
use App\Models\TaxFormRecord;
use App\Traits\FindRecordTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use mikehaertl\pdftk\Pdf;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class TaxFormService
{
    use FindRecordTrait;

    public function getAllTaxFormRecords(array $data): JsonResponse
    {
        $company_id = app('company_id');

        $query = [];
        if (isset($data['tax_year']) && $data['tax_year']) {
            $query = array_merge($query, ['tax_year' => $data['tax_year']]);
        }

        if (isset($data['tax_form_category']) && $data['tax_form_category']) {
            $query = array_merge($query, ['tax_form_category' => TaxFormConstant::TAX_FORM_CATEGORY[$data['tax_form_category']]]);
        }

        if (isset($data['form_type']) && $data['form_type']) {
            $query = array_merge($query, ['form_type' => TaxFormConstant::FORM_TYPE[$data['form_type']]]);
        }

        if (isset($data['form_format']) && $data['form_format']) {
            $query = array_merge($query, ['form_format' => TaxFormConstant::FORM_FORMAT[$data['form_format']]]);
        }

        $record = TaxFormRecord::with([
            'employee',
            'employee.employeeAvatar'
        ])
            ->where('company_id', $company_id)
            ->where($query)
            ->get()
            ->groupBy(function ($record) {
                return $record->tax_year . '|' . $record->tax_form_category . '|' . $record->form_type . '|' . $record->form_format;
            })->map(function ($group, $key) {
                return [
                    'group_key'              => $key,
                    'tax_year'               => $group->first()->tax_year,
                    'tax_form_category'      => $group->first()->tax_form_category,
                    'tax_form_category_text' => $group->first()->tax_form_category_text,
                    'form_type'              => $group->first()->form_type,
                    'form_type_text'         => $group->first()->form_type_text,
                    'form_format'            => $group->first()->form_format,
                    'form_format_text'       => $group->first()->form_format_text,
                    'create_at'              => $group->first()->created_at->format('Y/m/d'),
                    'employee_avatars'       => $group->pluck('employee.employeeAvatar.url')->unique()->values()->toArray(),
                ];
            })->values();

        return Response::ok($record);
    }

    public function getTaxFormRecordById(string $group_key): JsonResponse
    {
        $company_id = app('company_id');
        $locale = app('locale');

        [$tax_year, $tax_form_category, $form_type, $form_format] = explode('|', $group_key);

        $records = TaxFormRecord::with([
            'employee',
            'employee.employeeAvatar',
            'employee.position',
        ])
            ->where('company_id', $company_id)
            ->where('tax_year', $tax_year)
            ->where('tax_form_category', $tax_form_category)
            ->where('form_type', $form_type)
            ->where('form_format', $form_format)
            ->get();

        $firstRecord = $records->first();

        $employees = $records->pluck('employee')->unique('id')->map(function ($employee) use ($locale) {
            $employee_name = $locale === 'zh'
                ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                : "{$employee->first_name_en} {$employee->last_name_en}";

            $position = $locale === 'zh' ? $employee->position->name_zh : $employee->position->name_en;

            return [
                'id'       => $employee->id,
                'name'     => $employee_name,
                'avatar'   => $employee->employeeAvatar->url,
                'position' => $position,
            ];
        })->values()->toArray();

        $detail = [
            'tax_year'               => $firstRecord->tax_year,
            'tax_form_category'      => $firstRecord->tax_form_category,
            'tax_form_category_text' => $firstRecord->tax_form_category_text,
            'form_type'              => $firstRecord->form_type,
            'form_type_text'         => $firstRecord->form_type_text,
            'form_format'            => $firstRecord->form_format,
            'form_format_text'       => $firstRecord->form_format_text,
            'created_at'             => $firstRecord->created_at->format('Y/m/d'),
            'employees'              => $employees,
        ];

        return Response::ok($detail);
    }

    public function generateAndDownloadTaxForms(array $data): StreamedResponse|BinaryFileResponse
    {
        $company_id = app('company_id');
        $locale = app('locale');
        $field_name = $locale == 'zh' ? 'name_zh' : 'name_en';

        $company = Company::with('primaryEmployer')->find($company_id);
        $employees = Employee::whereIn('id', $data['employee_ids'])
            ->with([
                'position',
                'workDetail',
                'salaryRecords',
                'allowances',
                'taxInfo',
                'hongKongLeave',
                'directorFees',
                'gainShareOptions',
            ])->get();

        $form_format = $data['form_format'];
        $format_is_xml = $form_format == TaxFormConstant::FORM_FORMAT_TEXT[TaxFormConstant::FORM_FORMAT_XML];

        $tax_form_category = $data['tax_form_category'];
        $tax_year = $data['tax_year'];
        $form_type = $data['form_type'];
        $type_of_form = strtoupper(substr($form_type, 0, 1));
        $common_date_format = $format_is_xml ? 'Ymd' : 'd/m/Y';
        $emp_date_format = $format_is_xml ? 'Ymd' : 'dmY';

        // 頂層資料
        $top_level_data = [
            'section'                   => substr($company['tax_number'], 0, 3),// 組別(僱主檔案號碼前3字元)
            'ern'                       => substr($company['tax_number'], -8), // 僱主檔案號碼後8字元
            'er_hkid'                   => $company->primaryEmployer->identity_number, // 僱主身分證號碼
            'yr_er_return'              => $tax_form_category == 'ir56b' && $type_of_form != 'O' && $format_is_xml ? '' : $tax_year, // 僱主報税表年份
            'comment_on_reporting_year' => '', // 僱主報税表年份文字敘述
            'replacement_date'          => '', // 被取代之表格的提交日期
            'replacement_sheet_no'      => '', // 被取代表格的次序編號
            'sub_date'                  => today()->format($common_date_format), // 遞交日期
            'er_name'                   => $company[$field_name], // 僱主(公司)名稱
            'er_address'                => $locale == 'zh' ? $company['address_zh'] : $company['address_en'], // 僱主(公司)地址
            'er_phone'                  => $company['phone'], // 僱主(公司)電話號碼
            'er_fax'                    => $company['fax'], // 僱主(公司)傳真號碼
            'name_of_signer'            => $locale == 'zh'
                ? "{$company->primaryEmployer->last_name_zh}{$company->primaryEmployer->first_name_zh}"
                : "{$company->primaryEmployer->last_name_en}, {$company->primaryEmployer->first_name_en}", // 簽署人姓名
            'designation'               => $locale == 'zh' ? '老闆' : 'Boss', // 簽署人職位
            'no_record_batch'           => str_pad(count($data['employee_ids']), 5, '0', STR_PAD_LEFT), // 組別紀錄總數
            'ir56_ver'                  => strtoupper(substr($tax_form_category, -1, 1)) . '0001', // 版本號碼
            "check_{$form_type}"        => 'Yes', // 附加或修訂表格勾選
        ];

        $sub_fields_data = [];
        $queries = [];
        $sub_fields_count = 0;
        $tot_income_batch = 0;

        // 子欄位資料
        foreach ($employees as $employee) {
            $sub_fields_count++;
            $has_provided_accommodation = $employee->taxInfo->has_provided_accommodation == General::YES_OR_NO_TEXT[General::YES];
            $income_paid_by_non_hk_company = $employee->taxInfo->income_paid_by_non_hk_company == General::YES_OR_NO_TEXT[General::YES];

            // 表格編號
            if ($tax_form_category == 'ir56m') {
                $sub_field_data['sheet_no'] = $format_is_xml
                    ? '9' . str_pad($sub_fields_count, 5, '0', STR_PAD_LEFT)
                    : str_pad($sub_fields_count, 5, '0', STR_PAD_LEFT);
            } elseif ($format_is_xml) {
                $sub_field_data['sheet_no'] = str_pad($sub_fields_count, 6, '0', STR_PAD_LEFT);
            } else {
                $sub_field_data['sheet_no'] = $sub_fields_count;
            }

            // 香港身份證及護照號碼選擇
            if ($employee['identity'] == EmployeeConstant::IDENTITY_TEXT[EmployeeConstant::IDENTITY_HK_IDENTITY]) {
                $sub_field_data['hkid'] = str_pad($employee['identity_number'], 9, ' ', STR_PAD_LEFT); // 僱員身分證號碼連核對碼
                $hkid_prefix_length = strlen($employee['identity_number']) - 7;
                $sub_field_data['hkid_prefix'] = substr($employee['identity_number'], 0, $hkid_prefix_length); // 僱員身分證號碼起首英文字母
                $sub_field_data['hkid_digits'] = substr($employee['identity_number'], -7, 6); // 僱員身分證號碼首6位數字
                $sub_field_data['hkid_check_digit'] = substr($employee['identity_number'], -1, 1); // 僱員身分證號碼括號內校驗碼
            } else {
                $sub_field_data['pp_num'] = $employee['passport_issue_place']
                    ? "{$employee['identity_number']} {$employee['passport_issue_place']}"
                    : $employee['identity_number']; // 僱員護照號碼及簽發地點
            }

            $sub_field_data['type_of_form'] = $type_of_form; // 表格類型 O:正本 A:附加 R:修訂 S:補充
            $sub_field_data['surname_ch'] = $employee['last_name_zh']; // 僱員姓氏(中文)
            $sub_field_data['given_name_ch'] = $employee['first_name_zh']; // 僱員名字(中文)
            $sub_field_data['surname_en'] = $employee['last_name_en']; // 僱員姓氏(英文)
            $sub_field_data['given_name_en'] = $employee['first_name_en']; // 僱員名字(英文)
            $sub_field_data['name_in_english'] = "{$employee['last_name_en']}, {$employee['first_name_en']}"; // 僱員英文全名
            $sub_field_data['name_in_chinese'] = "{$employee['last_name_zh']}{$employee['first_name_zh']}"; // 僱員中文全名
            $sub_field_data['sex'] = strtoupper(substr($employee['gender'], 0, 1)); // 僱員性別 M:男 F:女

            // 刪去不適用稱謂
            $sub_field_data['title_mr'] = $sub_field_data['title_mrs'] = $sub_field_data['title_ms'] = $sub_field_data['title_miss'] = 'Yes';
            if ($employee['salutation'] == EmployeeConstant::SALUTATION_TEXT[EmployeeConstant::SALUTATION_MRS] && $locale == 'zh') {
                $sub_field_data['title_ms'] = 'Off'; // 中文模板無"太太"的稱呼，因此用"女士"代替
            } else
                $sub_field_data["title_{$employee['salutation']}"] = 'Off';

            // 配偶資訊
            if ($employee['marital_status'] == EmployeeConstant::MARITAL_STATUS_TEXT[EmployeeConstant::MARITAL_STATUS_MARRIED]) {
                $sub_field_data['marital_status'] = 2; // 僱員婚姻狀況 2:已婚
                $sub_field_data['spouse_name'] = $locale == 'zh'
                    ? "{$employee['spouse_last_name_zh']}{$employee['spouse_first_name_zh']}"
                    : "{$employee['spouse_last_name_en']}, {$employee['spouse_first_name_en']}"; // 配偶姓名

                if ($employee['spouse_identity'] == EmployeeConstant::IDENTITY_TEXT[EmployeeConstant::IDENTITY_HK_IDENTITY]) {
                    $sub_field_data['spouse_hkid_pp_num'] = $sub_field_data['spouse_hkid'] = $employee['spouse_identity_number']; // 配偶香港身分證號碼連核對碼
                } else {
                    $sub_field_data['spouse_hkid_pp_num'] = $sub_field_data['spouse_pp_num'] = $employee['spouse_passport_issue_place']
                        ? "{$employee['spouse_identity_number']} {$employee['spouse_passport_issue_place']}"
                        : $employee['spouse_identity_number']; // 配偶護照號碼及簽發地點
                }
            } else {
                $sub_field_data['marital_status'] = 1; // 僱員婚姻狀況 1:未婚/喪偶/離婚/分居
            }

            // 地址資訊
            $sub_field_data['res_addr_line1'] = $locale == 'zh' ? $employee->address_zh : $employee->address_en; // 僱員住址第1行
            $sub_field_data['res_addr_line2'] = ''; // 僱員住址第2行
            $sub_field_data['res_addr_line3'] = ''; // 僱員住址第3行
            $sub_field_data['area_code_res_addr'] = $this->getRegionCode($sub_field_data['res_addr_line1']); // 僱員住址代碼 H:香港 K:九龍 N:新界 F:其他
            $sub_field_data['pos_addr_line1'] = $locale == 'zh' ? $employee->contact_address_zh : $employee->contact_address_en; // 僱員通訊地址第1行
            $sub_field_data['pos_addr_line2'] = ''; // 僱員通訊地址第2行
            $sub_field_data['pos_addr_line3'] = ''; // 僱員通訊地址第3行
            $sub_field_data['pos_addr'] = $sub_field_data['pos_addr_line1'] . $sub_field_data['pos_addr_line2'] . $sub_field_data['pos_addr_line3']; // 收款人通訊地址
            $sub_field_data['pos_addr_area'] = $this->getRegionCode($sub_field_data['pos_addr_line1']); // 僱員通訊地址代碼 H:香港 K:九龍 N:新界 F:其他
            $sub_field_data['phone_num'] = $employee->phone; // 收款人電話號碼

            // 工作資訊
            $sub_field_data['capacity'] = $employee->position->$field_name; // 受僱職位
            $sub_field_data['rtn_ass_yr'] = $tax_year; // 受僱期間的年度

            $join_date = Carbon::parse($employee->workDetail->join_date);
            $resignation_effective_date = $employee->workDetail->resignation_effective_date ? Carbon::parse($employee->workDetail->resignation_effective_date) : null;
            $start_date_of_tax_year = Carbon::create($tax_year - 1, 4, 1);
            $end_date_of_tax_year = Carbon::create($tax_year, 3, 31);

            $start_date_of_emp = $join_date->lt($start_date_of_tax_year) ? $start_date_of_tax_year : $join_date;

            if (in_array($tax_form_category, ['ir56b', 'ir56m'])) {
                if ($resignation_effective_date === null) {
                    $end_date_of_emp = $end_date_of_tax_year;
                } else {
                    $end_date_of_emp = $resignation_effective_date->gt($end_date_of_tax_year)
                        ? $end_date_of_tax_year
                        : $resignation_effective_date;
                }
            } else {
                $end_date_of_emp = $resignation_effective_date ?? Carbon::today();
            }

            $sub_field_data['start_date_of_emp'] = $start_date_of_emp->format($emp_date_format); // 開始受僱日期
            $sub_field_data['end_date_of_emp'] = $end_date_of_emp->format($emp_date_format); // 停止受僱日期

            // 僱主提供居所資訊
            $sub_field_data['place_of_res_ind'] = $has_provided_accommodation ? 1 : 0; // 居住地方指標

            // 第1提供居所資訊
            $sub_field_data['addr_of_place1'] = $has_provided_accommodation ? $employee->taxInfo->address : ''; // 第1提供居所地址
            $sub_field_data['nature_of_place1'] = $has_provided_accommodation ? $employee->taxInfo->accommodation_type : ''; // 第1提供居所類型
            $sub_field_data['start_date_of_place1'] = $has_provided_accommodation ? $start_date_of_emp->format($common_date_format) : ''; // 第1提供居所的開始日期
            $sub_field_data['end_date_of_place1'] = $has_provided_accommodation ? $end_date_of_emp->format($common_date_format) : ''; // 第1提供居所的結束日期
            $sub_field_data['per_of_place1'] = $has_provided_accommodation ? "{$sub_field_data['start_date_of_place1']} - {$sub_field_data['end_date_of_place1']}" : ''; // 第1提供居所計算期間
            $sub_field_data['rent_paid_er1'] = $has_provided_accommodation ? (int)$employee->taxInfo->employer_rent_to_landlord : ($format_is_xml ? 0 : ''); // 由僱主付給業主的第1提供居所租金
            $sub_field_data['rent_paid_ee1'] = $has_provided_accommodation ? (int)$employee->taxInfo->employee_rent_to_landlord : ($format_is_xml ? 0 : ''); // 由僱員付給業主的第1提供居所租金
            $sub_field_data['rent_refund1'] = $has_provided_accommodation ? (int)$employee->taxInfo->employer_reimburse_employee_rent : ($format_is_xml ? 0 : ''); // 由僱主發還給僱員的第1提供居所租金
            $sub_field_data['rent_paid_er_by_ee1'] = $has_provided_accommodation ? (int)$employee->taxInfo->employee_rent_to_employer : ($format_is_xml ? 0 : ''); // 由僱員付給僱主的第1提供居所租金

            // 第2提供居所資訊
            $sub_field_data['addr_of_place2'] = ''; // 第2提供居所地址
            $sub_field_data['nature_of_place2'] = ''; // 第2提供居所類型
            $sub_field_data['start_date_of_place2'] = ''; // 第2提供居所的開始日期
            $sub_field_data['end_date_of_place2'] = ''; // 第2提供居所的結束日期
            $sub_field_data['per_of_place2'] = ''; // 第2提供居所計算期間
            $sub_field_data['rent_paid_er2'] = $format_is_xml ? 0 : ''; // 由僱主付給業主的第2提供居所租金
            $sub_field_data['rent_paid_ee2'] = $format_is_xml ? 0 : ''; // 由僱員付給業主的第2提供居所租金
            $sub_field_data['rent_refund2'] = $format_is_xml ? 0 : ''; // 由僱主發還給僱員的第2提供居所租金
            $sub_field_data['rent_paid_er_by_ee2'] = $format_is_xml ? 0 : ''; // 由僱員付給僱主的第2提供居所租金

            // 非香港入息資訊
            $sub_field_data['oversea_inc_ind'] = $income_paid_by_non_hk_company ? 1 : 0; // 非香港入息指標
            $sub_field_data['name_of_oversea_co'] = $income_paid_by_non_hk_company ? $employee->taxInfo->non_hk_company_name : ''; // 非香港公司名稱
            $sub_field_data['addr_of_oversea_co'] = $income_paid_by_non_hk_company ? $employee->taxInfo->non_hk_company_address : ''; // 非香港公司地址
            $sub_field_data['amt_paid_oversea_co'] = $income_paid_by_non_hk_company ? (int)$employee->taxInfo->amount_if_known : ($format_is_xml ? 0 : ''); // 非香港公司支付的款額

            // 其他資訊
            $sub_field_data['ind_of_remark'] = 0; // 備註指標，固定為0
            $sub_field_data['remarks'] = ''; // 備註

            switch ($tax_form_category) {
                case 'ir56e':
                    // 僱員在受僱於香港工作前已獲有條件地授予股份認購權，並規定他要在香港提供了服務後才可行使
                    $sub_field_data['share_option'] = $employee->taxInfo->share_option_before_employment ? 1 : 0;
                    break;
                case 'ir56f':
                    // 停止受僱相關問題
                    $sub_field_data['cessation_reason'] = EmployeeWorkDetailConstant::RESIGNATION_REASON[$employee->workDetail->resignation_reason]; // 停止受僱原因 1:辭職 2:退休 3:解僱 4:身故 5:其他
                    $sub_field_data['cessation_reason_text'] = EmployeeWorkDetailConstant::getResignationReasonOptions()[$employee->workDetail->resignation_reason]; // 停止受僱原因文字敘述
                    $sub_field_data['cessation_reason_other'] = $sub_field_data['cessation_reason'] == 5
                        ? EmployeeWorkDetailConstant::getResignationReasonOptions()[$employee->workDetail->resignation_reason]
                        : ''; // 停止受僱原因(其他) 停止受僱原因為5時才要填寫
                    break;
                case 'ir56g':
                    // 離開香港資訊
                    $sub_field_data['date_leave_hk'] = Carbon::parse($employee->hongKongLeave->leave_hk_date)->format($common_date_format); // 離開香港日期
                    $sub_field_data['employee_tax_no'] = $employee['identity_number']; // 僱員於税務局的税務檔案號碼

                    // 僱員的薪俸稅是否由僱主支付
                    $sub_field_data['check_tax_borne_by_er'] = $sub_field_data['check_tax_not_borne_by_er'] = 'Off';
                    $employee->hongKongLeave->employer_pays_salary_tax == General::YES_OR_NO_TEXT[General::YES] ? $sub_field_data['check_tax_borne_by_er'] = 'Yes' : $sub_field_data['check_tax_not_borne_by_er'] = 'Yes';

                    // 是否有依據《税務條例》第52(7)條規定扣起任何款額(包括將會支付的款額)
                    $sub_field_data['check_money_held'] = $sub_field_data['check_money_not_held'] = 'Off';

                    if ($employee->hongKongLeave->deduction_under_tax_term == General::YES_OR_NO_TEXT[General::YES]) {
                        $sub_field_data['check_money_held'] = 'Yes';
                        $sub_field_data['amt_held'] = (int)$employee->hongKongLeave->estimated_amount; // 依據《稅務條例》第52(7)條規定扣起的款額
                    } else {
                        $sub_field_data['check_money_not_held'] = 'Yes';
                        $sub_field_data['reason_amt_not_held'] = $employee->hongKongLeave->non_deduction_reason; // 沒有依據《稅務條例》第52(7)條規定扣起任何款額的原因
                    }

                    // 離開香港的原因
                    $sub_field_data['check_return_to_homeland'] = $sub_field_data['check_secondment'] = $sub_field_data['check_emigration'] = $sub_field_data['check_other_reason'] = 'Off';
                    switch ($employee->hongKongLeave->leaving_reason) {
                        case 'to_origin': // 返回原居地
                            $sub_field_data['check_return_to_homeland'] = 'Yes';
                            break;
                        case 'secondment': // 借調往其他地方
                            $sub_field_data['check_secondment'] = 'Yes';
                            break;
                        case 'emigration': // 移民
                            $sub_field_data['check_emigration'] = 'Yes';
                            break;
                        default: // 其他
                            $sub_field_data['check_other_reason'] = 'Yes';
                            $sub_field_data['other_departure_reason'] = $employee->hongKongLeave->leaving_reason_other_remarks;
                    }

                    // 僱員會否返回香港
                    $sub_field_data['check_would_return_hk'] = $sub_field_data['check_would_not_return_hk'] = 'Off';
                    if ($employee->hongKongLeave->will_return_to_hk == General::YES_OR_NO_TEXT[General::YES]) {
                        $sub_field_data['check_would_return_hk'] = 'Yes';
                        $sub_field_data['probable_date_of_return'] = Carbon::parse($employee->hongKongLeave->estimated_return_date)->format($common_date_format);
                    } else {
                        $sub_field_data['check_would_not_return_hk'] = 'Yes';
                    }

                    // 僱員是否持有你或其他公司就其受僱而發給但未行使、轉讓或放棄的股份認購權
                    $sub_field_data['check_share_grant_but_not_yet_exercised'] = $sub_field_data['check_not_share_granted'] = 'Off';
                    if ($employee->hongKongLeave->has_unexercised_share_options == General::YES_OR_NO_TEXT[General::YES]) {
                        $sub_field_data['check_share_grant_but_not_yet_exercised'] = 'Yes';
                        $sub_field_data['number_of_shares_not_yet_exercised'] = $employee->hongKongLeave->unexercised_share_count;
                        $sub_field_data['date_of_grant'] = Carbon::parse($employee->hongKongLeave->share_option_granted_date)->format($common_date_format);
                    } else {
                        $sub_field_data['check_not_share_granted'] = 'Yes';
                    }
                    break;
                case 'ir56m':
                    // 收款人公司資訊
                    $sub_field_data['com_rec_name_eng'] = ''; // 收款人公司的英文姓名
                    $sub_field_data['com_rec_name_chi'] = ''; // 收款人公司的中文姓名
                    $sub_field_data['com_rec_name'] = $locale == 'zh' ? $sub_field_data['com_rec_name_chi'] : $sub_field_data['com_rec_name_eng']; // 收款人公司的姓名
                    $sub_field_data['com_rec_brn'] = ''; // 收款人公司的商業登記號碼

                    // 有否從上列須付的酬金預扣款額以支付收款人應繳之税款
                    $sub_field_data['ind_of_sum_withheld'] = 0; // 有否從付款預扣款額以支付收款人應繳之税款指標 0:沒有 1:有
                    $sub_field_data['amt_of_sum_withheld'] = $format_is_xml ? 0 : ''; // 預扣之款額
                    break;
            }

            // 入息資訊
            $sub_field_data['total_income'] = 0;
            switch ($tax_form_category) {
                case 'ir56e':
                    $sub_field_data['fixed_income'] = (int)$employee->workDetail->basic_salary; // 每月的固定入息
                    $sub_field_data['allowance'] = (int)$employee->allowances->where('payment_cycle', 'monthly')->sum('amount') ?: ''; // 每月的津貼
                    $sub_field_data['fluctuating_income'] = (int)$employee->allowances->where('payment_cycle', 'none')->sum('amount') ?: ''; // 非固定的入息
                    break;
                case 'ir56m':
                    $amt_of_type1 = 0;
                    $sub_field_data['amt_of_type1'] = $amt_of_type1 ?: ($format_is_xml ? 0 : ''); // 第1類:承判金款額
                    $amt_of_type2 = 0;
                    $sub_field_data['amt_of_type2'] = $amt_of_type2 ?: ($format_is_xml ? 0 : ''); // 第2類:佣金款額
                    $amt_of_type3 = 0;
                    $sub_field_data['amt_of_type3'] = $amt_of_type3 ?: ($format_is_xml ? 0 : ''); // 第3類:作家/投稿費款額
                    $amt_of_artist_fee = 0;
                    $sub_field_data['amt_of_artist_fee'] = $amt_of_artist_fee ?: ($format_is_xml ? 0 : ''); // 演藝費款額
                    $amt_of_copyright = 0;
                    $sub_field_data['amt_of_copyright'] = $amt_of_copyright ?: ($format_is_xml ? 0 : ''); // 版權/專利費款額
                    $amt_of_consult_fee = 0;
                    $sub_field_data['amt_of_consult_fee'] = $amt_of_consult_fee ?: ($format_is_xml ? 0 : ''); // 顧問/管理費款額
                    $amt_of_other_inc1 = 0;
                    $sub_field_data['nature_other_inc1'] = $amt_of_other_inc1 ? ($locale == 'zh' ? '服務費' : 'Services Fee') : ''; // 第1項其他收入/服務費性質
                    $sub_field_data['amt_of_other_inc1'] = $amt_of_other_inc1 ?: ($format_is_xml ? 0 : ''); // 第1項其他收入/服務費款額
                    $amt_of_other_inc2 = 0;
                    $sub_field_data['nature_other_inc2'] = $amt_of_other_inc2 ? ($locale == 'zh' ? '其他' : 'Others') : ''; // 第2項其他收入性質
                    $sub_field_data['amt_of_other_inc2'] = $amt_of_other_inc2 ?: ($format_is_xml ? 0 : ''); // 第2項其他收入款額

                    $sub_field_data['total_income'] += $amt_of_type1 + $amt_of_type2 + $amt_of_type3 + $amt_of_artist_fee
                        + $amt_of_copyright + $amt_of_consult_fee + $amt_of_other_inc1 + $amt_of_other_inc2;
                    break;
                default:
                    // 薪金/工資
                    $amt_of_salary = (int)$employee->salaryRecords()
                        ->whereBetween('payroll_date', [$start_date_of_emp, $end_date_of_emp])
                        ->sum('basic_salary');
                    $sub_field_data['start_date_of_salary'] = $amt_of_salary ? $start_date_of_emp->format($common_date_format) : ''; // 薪金/工資相關的開始日期
                    $sub_field_data['end_date_of_salary'] = $amt_of_salary ? $end_date_of_emp->format($common_date_format) : ''; // 薪金/工資相關的結束日期
                    $sub_field_data['per_of_salary'] = $amt_of_salary ? "{$sub_field_data['start_date_of_salary']} - {$sub_field_data['end_date_of_salary']}" : ''; // 薪金/工資計算期間
                    $sub_field_data['amt_of_salary'] = $amt_of_salary ?: ($format_is_xml ? 0 : ''); // 薪金/工資款額

                    // 假期工資
                    $amt_of_leave_pay = 0;
                    $sub_field_data['start_date_of_leave_pay'] = $amt_of_leave_pay ? $start_date_of_emp->format($common_date_format) : ''; // 假期工資的開始日期
                    $sub_field_data['end_date_of_leave_pay'] = $amt_of_leave_pay ? $end_date_of_emp->format($common_date_format) : ''; // 假期工資的結束日期
                    $sub_field_data['per_of_leave_pay'] = $amt_of_leave_pay ? "{$sub_field_data['start_date_of_leave_pay']} - {$sub_field_data['end_date_of_leave_pay']}" : ''; // 假期工資計算期間
                    $sub_field_data['amt_of_leave_pay'] = $amt_of_leave_pay ?: ($format_is_xml ? 0 : ''); // 有薪假期款額

                    // 董事袍金
                    $director_fee = $employee->directorFees()
                        ->where('tax_year', $tax_year)
                        ->where('status', DirectorFeeConstant::STATUS_ACTIVE)
                        ->first();

                    $amt_of_director_fee = $director_fee ? (int)$director_fee->amount : null;
                    $sub_field_data['start_date_of_director_fee'] = $director_fee ? Carbon::parse($director_fee->start_date)->format($common_date_format) : ''; // 董事袍金的開始日期
                    $sub_field_data['end_date_of_director_fee'] = $director_fee ? Carbon::parse($director_fee->end_date)->format($common_date_format) : ''; // 董事袍金的結束日期
                    $sub_field_data['per_of_director_fee'] = $director_fee ? "{$sub_field_data['start_date_of_director_fee']} - {$sub_field_data['end_date_of_director_fee']}" : ''; // 董事袍金計算期間
                    $sub_field_data['amt_of_director_fee'] = $director_fee ? (int)$director_fee->amount : ($format_is_xml ? 0 : ''); // 董事袍金款額

                    // 佣金/費用
                    $amt_of_comm_fee = 0;
                    $sub_field_data['start_date_of_comm_fee'] = $amt_of_comm_fee ? $start_date_of_emp->format($common_date_format) : ''; // 佣金/費用的開始日期
                    $sub_field_data['end_date_of_comm_fee'] = $amt_of_comm_fee ? $end_date_of_emp->format($common_date_format) : ''; // 佣金/費用的結束日期
                    $sub_field_data['per_of_comm_fee'] = $amt_of_comm_fee ? "{$sub_field_data['start_date_of_comm_fee']} - {$sub_field_data['end_date_of_comm_fee']}" : ''; // 佣金/費用計算期間
                    $sub_field_data['amt_of_comm_fee'] = $amt_of_comm_fee ?: ($format_is_xml ? 0 : ''); // 佣金/費用款額

                    // 花紅
                    $amt_of_bonus = (int)$employee->salaryRecords()
                        ->whereBetween('payroll_date', [$start_date_of_emp, $end_date_of_emp])
                        ->sum('bonus');
                    $sub_field_data['start_date_of_bonus'] = $amt_of_bonus ? $start_date_of_emp->format($common_date_format) : ''; // 花紅的開始日期
                    $sub_field_data['end_date_of_bonus'] = $amt_of_bonus ? $end_date_of_emp->format($common_date_format) : ''; // 花紅的結束日期
                    $sub_field_data['per_of_bonus'] = $amt_of_bonus ? "{$sub_field_data['start_date_of_bonus']} - {$sub_field_data['end_date_of_bonus']}" : ''; // 花紅計算期間
                    $sub_field_data['amt_of_bonus'] = $amt_of_bonus ?: ($format_is_xml ? 0 : ''); // 花紅款額

                    // 補發薪金、代通知金、退休或終止服務時的獎賞或酬金
                    $amt_of_bp_etc = 0;
                    $sub_field_data['start_date_of_bp_etc'] = $amt_of_bp_etc ? $start_date_of_emp->format($common_date_format) : ''; // 補發薪金、代通知金、退休或終止服務時的獎賞或酬金等的開始日期
                    $sub_field_data['end_date_of_bp_etc'] = $amt_of_bp_etc ? $end_date_of_emp->format($common_date_format) : ''; // 補發薪金、代通知金、退休或終止服務時的獎賞或酬金等的結束日期
                    $sub_field_data['per_of_bp_etc'] = $amt_of_bp_etc ? "{$sub_field_data['start_date_of_bp_etc']} - {$sub_field_data['end_date_of_bp_etc']}" : ''; // 補發薪金、代通知金、退休或終止服務時的獎賞或酬金等計算期間
                    $sub_field_data['amt_of_bp_etc'] = $amt_of_bp_etc ?: ($format_is_xml ? 0 : ''); // 補發薪金、代通知金、退休或終止服務時的獎賞或酬金等款額

                    // 從退休計劃支付的若干款項
                    $amt_of_pay_retire = 0;
                    $sub_field_data['start_date_of_pay_retire'] = $amt_of_pay_retire ? $start_date_of_emp->format($common_date_format) : ''; // 從退休計劃支付的若干款項的開始日期
                    $sub_field_data['end_date_of_pay_retire'] = $amt_of_pay_retire ? $end_date_of_emp->format($common_date_format) : ''; // 從退休計劃支付的若干款項的結束日期
                    $sub_field_data['per_of_pay_retire'] = $amt_of_pay_retire ? "{$sub_field_data['start_date_of_pay_retire']} - {$sub_field_data['end_date_of_pay_retire']}" : ''; // 從退休計劃支付的若干款項計算期間
                    $sub_field_data['amt_of_pay_retire'] = $amt_of_pay_retire ?: ($format_is_xml ? 0 : ''); // 從退休計劃支付的若干款項款額

                    // 僱主代付薪俸税
                    $amt_of_sal_tax_paid = 0;
                    $sub_field_data['start_date_of_sal_tax_paid'] = $amt_of_sal_tax_paid ? $start_date_of_emp->format($common_date_format) : ''; // 僱主代付薪俸税的開始日期
                    $sub_field_data['end_date_of_sal_tax_paid'] = $amt_of_sal_tax_paid ? $end_date_of_emp->format($common_date_format) : ''; // 僱主代付薪俸税的結束日期
                    $sub_field_data['per_of_sal_tax_paid'] = $amt_of_sal_tax_paid ? "{$sub_field_data['start_date_of_sal_tax_paid']} - {$sub_field_data['end_date_of_sal_tax_paid']}" : ''; // 僱主代付薪俸税的計算期間
                    $sub_field_data['amt_of_sal_tax_paid'] = $amt_of_sal_tax_paid ?: ($format_is_xml ? 0 : ''); // 僱主代付薪俸税的款額

                    // 教育費福利
                    $amt_of_edu_ben = 0;
                    $sub_field_data['start_date_of_edu_ben'] = $amt_of_edu_ben ? $start_date_of_emp->format($common_date_format) : ''; // 教育費福利的開始日期
                    $sub_field_data['end_date_of_edu_ben'] = $amt_of_edu_ben ? $end_date_of_emp->format($common_date_format) : ''; // 教育費福利的結束日期
                    $sub_field_data['per_of_edu_ben'] = $amt_of_edu_ben ? "{$sub_field_data['start_date_of_edu_ben']} - {$sub_field_data['end_date_of_edu_ben']}" : ''; // 教育費福利計算期間
                    $sub_field_data['amt_of_edu_ben'] = $amt_of_edu_ben ?: ($format_is_xml ? 0 : ''); // 教育費福利款額

                    // 在股份認購計劃中所賺取的收益
                    $gain_share_option = $employee->gainShareOptions()
                        ->where('tax_year', $tax_year)
                        ->where('status', GainShareOptionConstant::STATUS_ACTIVE)
                        ->first();

                    $amt_of_gain_share_option = $gain_share_option ? (int)$gain_share_option->amount : null;
                    $sub_field_data['start_date_of_gain_share_option'] = $gain_share_option ? Carbon::parse($gain_share_option->start_date)->format($common_date_format) : ''; // 在股份認購計劃中所賺取的收益的開始日期
                    $sub_field_data['end_date_of_gain_share_option'] = $gain_share_option ? Carbon::parse($gain_share_option->end_date)->format($common_date_format) : ''; // 在股份認購計劃中所賺取的收益的結束日期
                    $sub_field_data['per_of_gain_share_option'] = $gain_share_option ? "{$sub_field_data['start_date_of_gain_share_option']} - {$sub_field_data['end_date_of_gain_share_option']}" : ''; // 在股份認購計劃中所賺取的收益計算期間
                    $sub_field_data['amt_of_gain_share_option'] = $gain_share_option ? (int)$gain_share_option->amount : ($format_is_xml ? 0 : ''); // 在股份認購計劃中所賺取的收益款額

                    // 第1項其他報酬、津貼或額外賞賜
                    $amt_of_other_rap1 = (int)$employee->salaryRecords()
                        ->whereBetween('payroll_date', [$start_date_of_emp, $end_date_of_emp])
                        ->sum('total_allowance');
                    $sub_field_data['nature_other_rap1'] = $amt_of_other_rap1 ? '交通' : ''; // 第1項其他報酬、津貼或額外賞賜性質
                    $sub_field_data['per_of_other_rap1'] = $amt_of_other_rap1 ? "{$sub_field_data['start_date_of_emp']} - {$sub_field_data['end_date_of_emp']}" : ''; // 第1項其他報酬、津貼或額外賞賜計算期間
                    $sub_field_data['amt_of_other_rap1'] = $amt_of_other_rap1 ?: ($format_is_xml ? 0 : ''); // 第1項其他報酬、津貼或額外賞賜款額

                    // 第2項其他報酬、津貼或額外賞賜
                    $amt_of_other_rap2 = $income_paid_by_non_hk_company ? (int)$employee->taxInfo->amount_if_known : 0;
                    $sub_field_data['nature_other_rap2'] = $amt_of_other_rap2 ? '非香港入息' : ''; // 第2項其他報酬、津貼或額外賞賜性質
                    $sub_field_data['per_of_other_rap2'] = $amt_of_other_rap2 ? "{$sub_field_data['start_date_of_emp']} - {$sub_field_data['end_date_of_emp']}" : ''; // 第2項其他報酬、津貼或額外賞賜計算期間
                    $sub_field_data['amt_of_other_rap2'] = $amt_of_other_rap2 ?: ($format_is_xml ? 0 : ''); // 第2項其他報酬、津貼或額外賞賜款額

                    // 第3項其他報酬、津貼或額外賞賜
                    $amt_of_other_rap3 = 0;
                    $sub_field_data['nature_other_rap3'] = $amt_of_other_rap3 ? '其他入息' : ''; // 第3項其他報酬、津貼或額外賞賜性質
                    $sub_field_data['per_of_other_rap3'] = $amt_of_other_rap3 ? "{$sub_field_data['start_date_of_emp']} - {$sub_field_data['end_date_of_emp']}" : ''; // 第3項其他報酬、津貼或額外賞賜計算期間
                    $sub_field_data['amt_of_other_rap3'] = $amt_of_other_rap3 ?: ($format_is_xml ? 0 : ''); // 第3項其他報酬、津貼或額外賞賜款額

                    // 任何其他報酬、津貼或額外賞賜
                    $amt_of_other_rap_all = $amt_of_other_rap1 + $amt_of_other_rap2 + $amt_of_other_rap3;
                    $sub_field_data['nature_other_rap_all'] = $amt_of_other_rap_all ? "{$sub_field_data['nature_other_rap1']} {$sub_field_data['nature_other_rap2']} {$sub_field_data['nature_other_rap3']}" : ''; // 任何其他報酬、津貼或額外賞賜性質
                    $sub_field_data['start_date_of_other_rap_all'] = $amt_of_other_rap_all ? $start_date_of_emp->format($common_date_format) : ''; // 任何其他報酬、津貼或額外賞賜的開始日期
                    $sub_field_data['end_date_of_other_rap_all'] = $amt_of_other_rap_all ? $end_date_of_emp->format($common_date_format) : ''; // 任何其他報酬、津貼或額外賞賜的結束日期
                    $sub_field_data['amt_of_other_rap_all'] = $amt_of_other_rap_all ?: ($format_is_xml ? 0 : ''); // 任何其他報酬、津貼或額外賞賜款額

                    $sub_field_data['total_income'] += $amt_of_salary + $amt_of_leave_pay + $amt_of_director_fee
                        + $amt_of_comm_fee + $amt_of_bonus + $amt_of_bp_etc + $amt_of_pay_retire
                        + $amt_of_sal_tax_paid + $amt_of_edu_ben + $amt_of_gain_share_option
                        + $amt_of_other_rap1 + $amt_of_other_rap2 + $amt_of_other_rap3;

                    switch ($tax_form_category) {
                        case 'ir56b':
                            // 退休金
                            $amt_of_pension = 0;
                            $sub_field_data['start_date_of_pension'] = $amt_of_pension ? $start_date_of_emp->format($common_date_format) : ''; // 退休金的收益的開始日期
                            $sub_field_data['end_date_of_pension'] = $amt_of_pension ? $end_date_of_emp->format($common_date_format) : ''; // 退休金的收益的結束日期
                            $sub_field_data['per_of_pension'] = $amt_of_pension ? "{$sub_field_data['start_date_of_pension']} - {$sub_field_data['end_date_of_pension']}" : ''; // 退休金計算期間
                            $sub_field_data['amt_of_pension'] = $amt_of_pension ?: ($format_is_xml ? 0 : ''); // 退休金款額

                            $sub_field_data['total_income'] += $amt_of_pension;
                            break;
                        case 'ir56f':
                        case 'ir56g':
                            // 未於以上項目內填報，但於僱員離職後支付給僱員的款項
                            $other_payments_amt = 0;
                            $sub_field_data['nature_payment_left'] = $other_payments_amt ? '其他' : ''; // 未於以上項目內填報，但於僱員離職後支付給僱員的款項性質
                            $sub_field_data['other_payments_amt'] = $other_payments_amt ?: ($format_is_xml ? 0 : ''); // 未於以上項目內填報，但於僱員離職後支付給僱員的款項款額

                            $sub_field_data['total_income'] += $other_payments_amt;
                            break;
                    }
                    break;
            }

            // 計算入息總額
            $tot_income_batch += $sub_field_data['total_income']; // 組別總入息
            $sub_fields_data[] = $sub_field_data;

            // 紀錄查詢條件
            $query = [
                'employee_id'          => $employee->id,
                'company_id'           => $company->id,
                'tax_year'             => $tax_year,
                'tax_form_category'    => TaxFormConstant::TAX_FORM_CATEGORY[$tax_form_category],
                'form_type'            => TaxFormConstant::FORM_TYPE[$form_type],
                'form_format'          => TaxFormConstant::FORM_FORMAT[$form_format],
            ];

            $queries[] = $query;
        }
        $top_level_data['tot_income_batch'] = $tot_income_batch;

        // 插入 TaxFormRecord
        foreach ($queries as $query) {
            TaxFormRecord::firstOrCreate($query);
        }

        // 處理表格映射
        $mappings = array_merge_recursive(TaxFormConstant::getFieldMappings()[$form_format]['common'], TaxFormConstant::getFieldMappings()[$form_format][$tax_form_category]);

        if ($format_is_xml) {
            $fill_data = $top_level_data;
            $fill_data['employees'] = $sub_fields_data;

            $sub_field_mappings = $mappings['employees'];
            unset($mappings['employees']);

            foreach ($mappings as $key => $val) {
                $mappings[$key] = $fill_data[$val] ?? '';
            }

            foreach ($fill_data['employees'] as $sub_field_data) {
                $sub_field_mappings_temp = $sub_field_mappings;
                foreach ($sub_field_mappings_temp as $key => $val) {
                    $sub_field_mappings_temp[$key] = $sub_field_data[$val] ?? '';
                }
                $mappings['employees'][] = $sub_field_mappings_temp;
            }

            // 渲染 Blade 模板生成 XML 內容
            $xmlContent = view("xml.{$tax_form_category}", $mappings)->render();

            // 直接回傳 XML 檔案供下載
            return response()->streamDownload(function () use ($xmlContent) {
                echo $xmlContent;
            }, "{$tax_form_category}.xml", [
                'Content-Type' => 'application/xml',
            ]);
        } else {
            $template_name = $tax_form_category . '_' . $locale;
            $date_time = date('YmdHis');

            // 確保 temp 目錄存在
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            // 儲存生成的 PDF 檔案路徑
            $pdf_files = [];
            $count = 0;
            foreach ($sub_fields_data as $sub_field_data) {
                $count++;
                $fill_data = array_merge($top_level_data, $sub_field_data);
                $mappings_temp = $mappings;
                foreach ($mappings_temp as $key => $val) {
                    $mappings_temp[$key] = $fill_data[$val] ?? '';
                }

                $file_path = storage_path("app/temp/{$tax_form_category}_{$tax_year}_{$sub_field_data['type_of_form']}_{$sub_field_data['given_name_en']}_{$sub_field_data['surname_en']}_{$date_time}.pdf");

                $pdf = new Pdf("templates/{$template_name}.pdf");
                $pdf->fillForm($mappings_temp)
                    ->needAppearances()
                    ->saveAs($file_path);
                $pdf_files[] = $file_path;
            }

            // 根據檔案數量決定回傳方式
            if ($count === 1) {
                return response()->download($pdf_files[0])->deleteFileAfterSend();
            } else {
                $zipFileName = "{$tax_form_category}_{$tax_year}_{$date_time}.zip";
                $zipFilePath = storage_path("app/temp/{$zipFileName}");
                $zip = new ZipArchive();

                if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                    foreach ($pdf_files as $file) {
                        $zip->addFile($file, basename($file));
                    }
                    $zip->close();
                }

                // 清理臨時 PDF 檔案
                foreach ($pdf_files as $file) {
                    @unlink($file);
                }

                return response()->download($zipFilePath, $zipFileName)->deleteFileAfterSend();
            }
        }
    }

    public function downloadTaxForm(string $id): BinaryFileResponse|StreamedResponse
    {
        $result = $this->findRecordById(TaxFormRecord::class, $id, FALSE)->toArray();
        $result['employee_ids'] = [$result['employee_id']];

        return $this->generateAndDownloadTaxForms($result);
    }

    public function downloadTaxFormsTemplate(string $tax_form_category): BinaryFileResponse
    {
        if (!in_array($tax_form_category, TaxFormConstant::TAX_FORM_CATEGORY_TEXT)) {
            throw new NotFoundException("Tax form category {$tax_form_category} not found");
        }

        $template_name = $tax_form_category . '_' . app('locale');

        return response()->download("templates/{$template_name}.pdf");
    }

    private function getRegionCode($address): string
    {
        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->get('https://www.als.gov.hk/lookup', [
            'q' => $address,
        ])->json();

        // 香港 HK, 九龍 KLN, 新界 NT
        $region = $response['SuggestedAddress'][0]['Address']['PremisesAddress']['EngPremisesAddress']['Region'];
        $region_code = substr($region, 0, 1);

        return ($region_code);
    }
}
