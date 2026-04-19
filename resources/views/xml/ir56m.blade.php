<? xml version = "1.0" encoding = "UTF-8" ?>
<IR56M xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:noNamespaceSchemaLocation="ir56m.xsd">
    <Section>{{ $section }}</Section>
    <ERN>{{ $ern }}</ERN>
    <AssYr>{{ $ass_yr }}</AssYr>
    <SubDate>{{ $sub_date }}</SubDate>
    <PayerName>{{ $payer_name }}</PayerName>
    <Designation>{{ $designation }}</Designation>
    <NoRecordBatch>{{ $no_record_batch }}</NoRecordBatch>
    <TotIncomeBatch>{{ $tot_income_batch }}</TotIncomeBatch>
    @foreach ($employees as $employee)
    <Recipient>
        <SheetNo>{{ $employee['sheet_no'] }}</SheetNo>
        <ComRecNameEng>{{ $employee['com_rec_name_eng'] }}</ComRecNameEng>
        <ComRecNameChi>{{ $employee['com_rec_name_chi'] }}</ComRecNameChi>
        <ComRecBRN>{{ $employee['com_rec_brn'] }}</ComRecBRN>
        <HKID>{{ $employee['hkid'] }}</HKID>
        <NameInEnglish>{{ $employee['name_in_english'] }}</NameInEnglish>
        <NameInChinese>{{ $employee['name_in_chinese'] }}</NameInChinese>
        <Sex>{{ $employee['sex'] }}</Sex>
        <MaritalStatus>{{ $employee['marital_status'] }}</MaritalStatus>
        <SpouseName>{{ $employee['spouse_name'] }}</SpouseName>
        <SpouseHKID>{{ $employee['spouse_hkid'] }}</SpouseHKID>
        <SpousePpNum>{{ $employee['spouse_pp_num'] }}</SpousePpNum>
        <PosAddr>{{ $employee['pos_addr'] }}</PosAddr>
        <AreaCodePosAddr>{{ $employee['area_code_pos_addr'] }}</AreaCodePosAddr>
        <PhoneNum>{{ $employee['phone_num'] }}</PhoneNum>
        <Capacity>{{ $employee['capacity'] }}</Capacity>
        <StartDateOfService>{{ $employee['start_date_of_service'] }}</StartDateOfService>
        <EndDateOfService>{{ $employee['end_date_of_service'] }}</EndDateOfService>
        <AmtOfType1>{{ $employee['amt_of_type1'] }}</AmtOfType1>
        <AmtOfType2>{{ $employee['amt_of_type2'] }}</AmtOfType2>
        <AmtOfType3>{{ $employee['amt_of_type3'] }}</AmtOfType3>
        <AmtOfArtistFee>{{ $employee['amt_of_artist_fee'] }}</AmtOfArtistFee>
        <AmtOfCopyright>{{ $employee['amt_of_copyright'] }}</AmtOfCopyright>
        <AmtOfConsultFee>{{ $employee['amt_of_consult_fee'] }}</AmtOfConsultFee>
        <NatureOtherInc1>{{ $employee['nature_other_inc1'] }}</NatureOtherInc1>
        <AmtOfOtherInc1>{{ $employee['amt_of_other_inc1'] }}</AmtOfOtherInc1>
        <NatureOtherInc2>{{ $employee['nature_other_inc2'] }}</NatureOtherInc2>
        <AmtOfOtherInc2>{{ $employee['amt_of_other_inc2'] }}</AmtOfOtherInc2>
        <TotalIncome>{{ $employee['total_income'] }}</TotalIncome>
        <IndOfSumWithheld>{{ $employee['ind_of_sum_withheld'] }}</IndOfSumWithheld>
        <AmtOfSumWithheld>{{ $employee['amt_of_sum_withheld'] }}</AmtOfSumWithheld>
        <IndOfRemark>{{ $employee['ind_of_remark'] }}</IndOfRemark>
        <Remarks>{{ $employee['remarks'] }}</Remarks>
    </Recipient>
    @endforeach
</IR56M>
