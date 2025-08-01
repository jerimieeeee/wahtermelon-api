<?php

namespace App\Services\Fhsis2025\Morbidity;

use Illuminate\Support\Facades\DB;
use App\Services\ReportFilter\CategoryFilterService;

class MorbidityReportService
{
    protected $categoryFilterService;

    public function __construct(CategoryFilterService $categoryFilterService)
    {
        $this->categoryFilterService = $categoryFilterService;
    }

    public function get_morbidity_report($request)
    {
        return DB::table(function ($query) use ($request) {
            $query->selectRaw("
                        CASE
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A00' AND 'B99.99') THEN 'Certain Infectious and Parasitic Diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C00' AND 'D48.99') THEN 'Neoplasms'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D50' AND 'D89.99') THEN 'Diseases of the blood and blood-forming organs and certain disorders involving the immune mechanism'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E00' AND 'E90.99') THEN 'Endocrine, nutritional and metabolic diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F01' AND 'F99.99') THEN 'Mental and Behavioral Disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G00' AND 'G98.99') THEN 'Diseases of the nervous system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H00' AND 'H59.99') THEN 'Diseases of the eye and adnexa'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H60' AND 'H95.99') THEN 'Diseases of the ear and mastoid process'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I00' AND 'I99.99') THEN 'Diseases of the circulatory system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J00' AND 'J99.99') THEN 'Diseases of the respiratory system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K00' AND 'K93.99') THEN 'Diseases of the digestive system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L00' AND 'L99.99') THEN 'Diseases of the Skin and subcutaneous tissue'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M00' AND 'M99.99') THEN 'Diseases of the musculoskeletal system and connective tissue'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N00' AND 'N99.99') THEN 'Diseases of the genitourinary system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O00' AND 'O99.99') THEN 'Pregnancy, childbirth and the puerperium'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P00' AND 'P96.99') THEN 'Certain conditions originating in the perinatal period'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q00' AND 'Q99.99') THEN 'Congenital Malformations, Deformations and Chromosomal Abnormalities'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S00' AND 'T98.99') THEN 'Injury, poisoning and certain other consequences of external causes'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Z00' AND 'Z99.99') THEN 'Factors influencing health status and contact with health services'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'U00' AND 'U49.99') THEN 'Codes for Special Purposes'

                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A00' AND 'A00.99') THEN 'Cholera'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A01' AND 'A01.99') THEN 'Typhoid and paratyphoid fevers'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A03' AND 'A03.99') THEN 'Shigellosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A06' AND 'A06.99') THEN 'Amoebiasis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A09' AND 'A09.99') THEN 'Diarrhea and gastroenteritis of presumed infectious origin'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A02' AND 'A02.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A04' AND 'A05.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A07' AND 'A08.99') THEN 'Other intestinal infectious diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A15' AND 'A16.99') THEN 'Respiratory tuberculosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A17' AND 'A19.99') THEN 'Other tuberculosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A20' AND 'A20.99') THEN 'Plague'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A23' AND 'A23.99') THEN 'Brucellosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A30' AND 'A30.99') THEN 'Leprosy'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A34' AND 'A35.99') THEN 'Other tetanus'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A36' AND 'A36.99') THEN 'Diphtheria'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A37' AND 'A37.99') THEN 'Whooping cough'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A39' AND 'A39.99') THEN 'Meningococcal infection'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A40' AND 'A41.99') THEN 'Sepsis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A21' AND 'A22.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A24' AND 'A28.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A31' AND 'A32.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A38' AND 'A38.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A42' AND 'A49.99')
                            THEN 'Other bacterial diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A50' AND 'A50.99') THEN 'Congenital syphilis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A51' AND 'A51.99') THEN 'Early syphilis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A52' AND 'A53.99') THEN 'Other syphilis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A54' AND 'A54.99') THEN 'Gonococcal infection'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A55' AND 'A56.99') THEN 'Sexually transmitted chlamydial diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A57' AND 'A64.99') THEN 'Other infection with a predominantly sexual mode of transmission'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A68' AND 'A68.99') THEN 'Relapsing fevers'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A71' AND 'A71.99') THEN 'Trachoma'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A75' AND 'A75.99') THEN 'Typhus fever'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A80' AND 'A80.99') THEN 'Acute poliomyelitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A82' AND 'A82.99') THEN 'Rabies'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A83' AND 'A86.99') THEN 'Viral encephalitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A95' AND 'A95.99') THEN 'Yellow fever'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A92' AND 'A94.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A96' AND 'A99.99')
                            THEN 'Other arthropod-borne viral fever and viral haemorrhagic fevers'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B00' AND 'B00.99') THEN 'Herpesviral infections'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B01' AND 'B02.99') THEN 'Varicella and zoster'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B05' AND 'B05.99') THEN 'Measles'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B06' AND 'B06.99') THEN 'Rubella'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B16' AND 'B16.99') THEN 'Acute hepatitis B'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B15' AND 'B15.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B17' AND 'B19.99')
                            THEN 'Other viral hepatitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B20' AND 'B24.99') THEN 'Human immunodeficiency virus [HIV] disease'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B26' AND 'B26.99') THEN 'Mumps'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A81' AND 'A81.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A87' AND 'A89.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B03' AND 'B04.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B07' AND 'B09.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B25' AND 'B25.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B27' AND 'B34.99')
                            THEN 'Other viral diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B35' AND 'B49.99') THEN 'Mycoses'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B50' AND 'B54.99') THEN 'Malaria'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B55' AND 'B55.99') THEN 'Leishmaniasis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B56' AND 'B57.99') THEN 'Trypanosomiasis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B65' AND 'B65.99') THEN 'Schistosomiasis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B66' AND 'B66.99') THEN 'Other fluke infections'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B67' AND 'B67.99') THEN 'Echinococcosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B72' AND 'B72.99') THEN 'Dracunculiasis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B73' AND 'B73.99') THEN 'Onchocerciasis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B74' AND 'B74.99') THEN 'Filariasis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B76' AND 'B76.99') THEN 'Hookworm diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B68' AND 'B71.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B75' AND 'B75.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B77' AND 'B83.99') THEN 'Other helminthiases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B90' AND 'B90.99') THEN 'Sequelae of tuberculosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B91' AND 'B91.99') THEN 'Sequelae of poliomyelitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B92' AND 'B92.99') THEN 'Sequelae of leprosy'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A65' AND 'A67.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A69' AND 'A70.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A74' AND 'A74.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'A77' AND 'A79.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B58' AND 'B64.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B85' AND 'B89.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B94' AND 'B94.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'B99' AND 'B99.99') THEN 'Other infectious and parasitic diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C00' AND 'C14.99') THEN 'Malignant neoplasm of lip, oral cavity and pharynx'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C15' AND 'C15.99') THEN 'Malignant neoplasm of oesophagus'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C16' AND 'C16.99') THEN 'Malignant neoplasm of stomach'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C18' AND 'C18.99') THEN 'Malignant neoplasm of colon'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C19' AND 'C21.99') THEN 'Malignant neoplasm of rectosigmoid junction, rectum, anus and anal canal'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C22' AND 'C22.99') THEN 'Malignant neoplasm of liver and intrahepatic bile ducts'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C25' AND 'C25.99') THEN 'Malignant neoplasm of pancreas'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C17' AND 'C17.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'C23' AND 'C24.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'C26' AND 'C26.99') THEN 'Other malignant neoplasms of digestive organs'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C32' AND 'C32.99') THEN 'Malignant neoplasms of larynx'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C33' AND 'C34.99') THEN 'Malignant neoplasm of trachea, bronchus and lung'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C30' AND 'C31.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'C37' AND 'C39.99') THEN 'Other malignant neoplasms of respiratory and intrathoracic organs'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C40' AND 'C41.99') THEN 'Malignant neoplasm of bone and articular cartilage'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C43' AND 'C43.99') THEN 'Malignant melanoma of skin'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C44' AND 'C44.99') THEN 'Other malignant neoplasms of skin'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C45' AND 'C49.99') THEN 'Malignant neoplasms of mesothelial and soft tissue'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C50' AND 'C50.99') THEN 'Malignant neoplasm of breast'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C53' AND 'C53.99') THEN 'Malignant neoplasm of cervix uteri'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C54' AND 'C55.99') THEN 'Malignant neoplasm of other and unspecified parts of uterus'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C51' AND 'C52.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'C56' AND 'C58.99') THEN 'Other malignant neoplasms of female genital organs'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C61' AND 'C61.99') THEN 'Malignant neoplasm of prostate'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C60' AND 'C60.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'C62' AND 'C63.99') THEN 'Other malignant neoplasms of male genital organs'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C67' AND 'C67.99') THEN 'Malignant neoplasm of bladder'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C64' AND 'C66.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'C68' AND 'C68.99') THEN 'Other malignant neoplasms of urinary tract'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C69' AND 'C69.99') THEN 'Malignant neoplasm of eye and adnexa'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C71' AND 'C71.99') THEN 'Malignant neoplasm of brain'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C70' AND 'C70.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'C72' AND 'C72.99') THEN 'Malignant neoplasm of other parts of central nervous system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C73' AND 'C80.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'C97' AND 'C97.99') THEN 'Malignant neoplasm of other, ill-defined, secondary, unspecified, and multiple sites'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C81' AND 'C81.99') THEN 'Hodgkin disease'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C82' AND 'C85.99') THEN 'Non-Hodgkin lymphoma'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C91' AND 'C95.99') THEN 'Leukaemia'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C88' AND 'C90.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'C96' AND 'C96.99') THEN 'Other malignant neoplasms of lymphoid, hematopoietic, and related tissue'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D06' AND 'D06.99') THEN 'Carcinoma in situ of cervix uteri'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D22' AND 'D23.99') THEN 'Benign neoplasm of skin'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D24' AND 'D24.99') THEN 'Benign neoplasm of breast'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D25' AND 'D25.99') THEN 'Leiomyoma of uterus'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D27' AND 'D27.99') THEN 'Benign neoplasm of ovary'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D30' AND 'D30.99') THEN 'Benign neoplasm of urinary organs'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D33' AND 'D33.99') THEN 'Benign neoplasm of brain and other parts of central nervous system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D00' AND 'D05.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'D07' AND 'D21.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'D26' AND 'D26.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'D28' AND 'D29.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'D31' AND 'D32.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'D34' AND 'D48.99') THEN 'Other in situ and benign neoplasms and neoplasms of uncertain and unknown behavior'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D50' AND 'D50.99') THEN 'Iron deficiency anemia'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D51' AND 'D64.99') THEN 'Other anemias'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D65' AND 'D77.99') THEN 'Haemorrhagic conditions and other diseases of blood and blood-forming organs'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D80' AND 'D89.99') THEN 'Certain disorders involving the immune mechanism'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E00' AND 'E02.99') THEN 'Iodine-deficiency-related thyroid disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E05' AND 'E05.99') THEN 'Thyrotoxicosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E03' AND 'E04.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'E06' AND 'E07.99') THEN 'Other disorders of thyroid'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E10' AND 'E14.99') THEN 'Diabetes mellitus'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E40' AND 'E46.99') THEN 'Malnutrition'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E50' AND 'E50.99') THEN 'Vitamin A deficiency'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E51' AND 'E56.99') THEN 'Other vitamin deficiencies'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E64' AND 'E64.99') THEN 'Sequelae of malnutrition and other nutritional deficiencies'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E66' AND 'E66.99') THEN 'Obesity'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E86' AND 'E86.99') THEN 'Volume depletion'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E15' AND 'E35.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'E58' AND 'E63.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'E65' AND 'E65.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'E67' AND 'E85.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'E87' AND 'E90.99') THEN 'Other endocrine, nutritional and metabolic disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F00' AND 'F03.99') THEN 'Dementia'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F10' AND 'F10.99') THEN 'Mental and behavioral disorders due to use of alcohol'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F11' AND 'F19.99') THEN 'Mental and behavioral disorders due to other psychoactive substance use'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F20' AND 'F29.99') THEN 'Schizophrenia, schizotypal, and delusional disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F30' AND 'F39.99') THEN 'Mood [affective] disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F40' AND 'F48.99') THEN 'Neurotic, stress-related, and somatoform disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F70' AND 'F79.99') THEN 'Mental retardation'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F04' AND 'F09.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'F50' AND 'F69.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'F80' AND 'F99.99') THEN 'Other mental and behavioural disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G00' AND 'G09.99') THEN 'Inflammatory diseases of the central nervous system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G20' AND 'G20.99') THEN 'Parkinson disease'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G30' AND 'G30.99') THEN 'Alzheimer disease'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G35' AND 'G35.99') THEN 'Multiple sclerosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G40' AND 'G41.99') THEN 'Epilepsy'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G43' AND 'G44.99') THEN 'Migraine and other headache syndromes'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G45' AND 'G45.99') THEN 'Transient cerebral ischaemic attacks and related syndromes'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G50' AND 'G59.99') THEN 'Nerve, nerve root and plexus disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G80' AND 'G83.99') THEN 'Cerebral palsy and other paralytic syndromes'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G10' AND 'G14.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G21' AND 'G26.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G31' AND 'G32.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G36' AND 'G37.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G46' AND 'G47.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G60' AND 'G73.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G90' AND 'G99.99') THEN 'Other diseases of the nervous system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H00' AND 'H01.99') THEN 'Inflammation of eyelid'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H10' AND 'H13.99') THEN 'Conjunctivitis and other disorders of conjunctiva'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H15' AND 'H19.99') THEN 'Keratitis and other disorders of sclera and cornea'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H25' AND 'H28.99') THEN 'Cataract and other disorders of lens'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H33' AND 'H33.99') THEN 'Retinal detachments and breaks'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H40' AND 'H42.99') THEN 'Glaucoma'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H49' AND 'H50.99') THEN 'Strabismus'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H52' AND 'H52.99') THEN 'Disorders of refraction and accommodation'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H54' AND 'H54.99') THEN 'Blindness and low vision'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H02' AND 'H06.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H20' AND 'H22.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H30' AND 'H32.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H34' AND 'H36.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H43' AND 'H48.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H51' AND 'H51.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H53' AND 'H53.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H55' AND 'H59.99') THEN 'Other diseases of the eye and adnexa'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H65' AND 'H75.99') THEN 'Otitis media and other disorders of middle ear and mastoid'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H90' AND 'H91.99') THEN 'Hearing loss'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H60' AND 'H62.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H80' AND 'H83.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H92' AND 'H95.99') THEN 'Other diseases of the ear and mastoid process'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I00' AND 'I02.99') THEN 'Acute rheumatic fever'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I05' AND 'I09.99') THEN 'Chronic rheumatic heart disease'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I10' AND 'I10.99') THEN 'Essential (primary) hypertension'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I11' AND 'I15.99') THEN 'Other hypertensive diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I21' AND 'I22.99') THEN 'Acute myocardial infarction'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I20' AND 'I20.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'I23' AND 'I25.99') THEN 'Other ischaemic heart diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I26' AND 'I26.99') THEN 'Pulmonary embolism'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I44' AND 'I49.99') THEN 'Conduction disorders and cardiac arrhythmias'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I50' AND 'I50.99') THEN 'Heart failure'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I27' AND 'I43.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'I51' AND 'I52.99') THEN 'Other heart diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I60' AND 'I62.99') THEN 'Intracranial haemorrhage'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I63' AND 'I63.99') THEN 'Cerebral infarction'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I64' AND 'I64.99') THEN 'Stroke, not specified as haemorrhage or infarction'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I65' AND 'I69.99') THEN 'Other cerebrovascular diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I70' AND 'I70.99') THEN 'Atherosclerosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I73' AND 'I73.99') THEN 'Other peripheral vascular diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I74' AND 'I74.99') THEN 'Arterial embolism and thrombosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I71' AND 'I72.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'I77' AND 'I79.99') THEN 'Other diseases of arteries, arterioles and capillaries'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I80' AND 'I82.99') THEN 'Phlebitis, thrombophlebitis, venous embolism and thrombosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I83' AND 'I83.99') THEN 'Varicose veins of lower extremities'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I85' AND 'I99.99') THEN 'Other diseases of the circulatory system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J02' AND 'J03.99') THEN 'Acute pharyngitis and acute tonsillitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J04' AND 'J04.99') THEN 'Acute laryngitis and tracheitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J00' AND 'J01.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'J05' AND 'J06.99') THEN 'Other acute upper respiratory infections'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J09' AND 'J11.99') THEN 'Influenza'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J12' AND 'J18.99') THEN 'Pneumonia'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J20' AND 'J21.99') THEN 'Acute bronchitis and acute bronchiolitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J32' AND 'J32.99') THEN 'Chronic sinusitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J30' AND 'J31.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'J33' AND 'J34.99') THEN 'Other diseases of nose and nasal sinuses'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J35' AND 'J35.99') THEN 'Chronic disease of tonsils and adenoids'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J36' AND 'J39.99') THEN 'Other diseases of upper respiratory tract'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J40' AND 'J44.99') THEN 'Bronchitis, emphysema and other chronic obstructive pulmonary diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J45' AND 'J46.99') THEN 'Asthma'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J47' AND 'J47.99') THEN 'Bronchiectasis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J60' AND 'J65.99') THEN 'Pneumoconiosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J22' AND 'J22.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'J66' AND 'J99.99') THEN 'Other diseases of the respiratory system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K02' AND 'K02.99') THEN 'Dental caries'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K00' AND 'K01.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'K03' AND 'K08.99') THEN 'Other disorders of teeth and supporting structures'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K09' AND 'K14.99') THEN 'Other diseases of the oral cavity, salivary glands and jaws'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K25' AND 'K27.99') THEN 'Gastric and duodenal ulcer'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K29' AND 'K29.99') THEN 'Gastritis and duodenitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K20' AND 'K23.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'K28' AND 'K28.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'K30' AND 'K31.99') THEN 'Other diseases of oesophagus, stomach and duodenum'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K35' AND 'K38.99') THEN 'Diseases of appendix'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K40' AND 'K40.99') THEN 'Inguinal hernia'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K41' AND 'K46.99') THEN 'Other hernia'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K50' AND 'K51.99') THEN 'Crohn disease and ulcerative colitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K56' AND 'K56.99') THEN 'Paralytic ileus and intestinal obstruction without hernia'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K57' AND 'K57.99') THEN 'Diverticular disease of intestine'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K52' AND 'K55.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'K58' AND 'K67.99') THEN 'Other diseases of intestines and peritoneum'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K70' AND 'K70.99') THEN 'Alcoholic liver disease'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K71' AND 'K77.99') THEN 'Other diseases of liver'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K80' AND 'K81.99') THEN 'Cholelithiasis and cholecystitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K85' AND 'K86.99') THEN 'Acute pancreatitis and other diseases of the pancreas'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K64' AND 'K64.99') THEN 'Hemorrhoids'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K82' AND 'K83.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'K87' AND 'K93.99') THEN 'Other diseases of the digestive system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L00' AND 'L08.99') THEN 'Infections of the skin and subcutaneous tissue'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L10' AND 'L99.99') THEN 'Other diseases of the skin and subcutaneous'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M05' AND 'M14.99') THEN 'Rheumatoid arthritis and other inflammatory polyarthropathies'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M15' AND 'M19.99') THEN 'Arthrosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M20' AND 'M21.99') THEN 'Acquired deformities of limbs'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M00' AND 'M03.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'M22' AND 'M25.99') THEN 'Other disorders of joints'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M30' AND 'M36.99') THEN 'Systemic connective tissue disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M50' AND 'M51.99') THEN 'Cervical and other intervertebral disc disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M40' AND 'M49.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'M53' AND 'M54.99') THEN 'Other dorsopathies'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M60' AND 'M79.99') THEN 'Soft tissue disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M80' AND 'M85.99') THEN 'Disorders of bone density and structure'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M86' AND 'M86.99') THEN 'Osteomyelitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M87' AND 'M99.99') THEN 'Other diseases of the musculoskeletal system and connective tissue'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N00' AND 'N01.99') THEN 'Acute and rapidly progressive nephritic syndromes'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N02' AND 'N08.99') THEN 'Other glomerular diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N10' AND 'N16.99') THEN 'Renal tubulo–interstitial diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N17' AND 'N19.99') THEN 'Renal failure'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N20' AND 'N23.99') THEN 'Urolithiasis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N30' AND 'N30.99') THEN 'Cystitis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N25' AND 'N29.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N31' AND 'N39.99') THEN 'Other diseases of the urinary system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N40' AND 'N40.99') THEN 'Hyperplasia of prostate'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N41' AND 'N42.99') THEN 'Other disorders of prostate'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N43' AND 'N43.99') THEN 'Hydrocele and spermatocele'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N47' AND 'N47.99') THEN 'Redundant prepuce, phimosis and paraphimosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N44' AND 'N46.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N48' AND 'N51.99') THEN 'Other diseases of male genital organs'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N60' AND 'N64.99') THEN 'Disorders of the breast'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N70' AND 'N70.99') THEN 'Salpingitis and oophoritis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N72' AND 'N72.99') THEN 'Inflammatory disease of cervix uteri'
                            WHEN ((consult_notes_final_dxes.icd10_code BETWEEN 'N71' AND 'N71.99') OR (consult_notes_final_dxes.icd10_code BETWEEN 'N73' AND 'N77.99')) THEN 'Other inflammatory diseases of female pelvic organs'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N80' AND 'N80.99') THEN 'Endometriosis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N81' AND 'N81.99') THEN 'Female genital prolapse'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N83' AND 'N83.99') THEN 'Noninflammatory disorders of ovary, fallopian tube and broad ligament'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N91' AND 'N92.99') THEN 'Disorders of menstruation'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N95' AND 'N95.99') THEN 'Menopausal and other perimenopausal disorders'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N97' AND 'N97.99') THEN 'Female infertility'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N82' AND 'N82.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N84' AND 'N90.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N93' AND 'N94.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N96' AND 'N96.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N98' AND 'N99.99') THEN 'Other disorders of genitourinary tract'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O03' AND 'O03.99') THEN 'Spontaneous abortion'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O04' AND 'O04.99') THEN 'Medical abortion'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O00' AND 'O02.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O05' AND 'O08.99') THEN 'Other pregnancies with abortive outcome'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O10' AND 'O16.99') THEN 'Oedema, proteinuria and hypertensive disorders in pregnancy, childbirth and the puerperium'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O44' AND 'O46.99') THEN 'Placenta previa, premature separation of placenta and antepartum haemorrhage'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O30' AND 'O43.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O47' AND 'O48.99') THEN 'Other maternal care related to fetus and amniotic cavity and possible delivery problems'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O64' AND 'O66.99') THEN 'Obstructed labour'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O72' AND 'O72,99') THEN 'Postpartum haemorrhage'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O20' AND 'O29.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O60' AND 'O63.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O67' AND 'O71.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O73' AND 'O75.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O81' AND 'O84.99') THEN 'Other complications of pregnancy and delivery'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O80' AND 'O80.99') THEN 'Single spontaneous delivery'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O85' AND 'O99.99') THEN 'Complications predominantly related to the puerperium and other obstetric conditions, not elsewhere classified'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P00' AND 'P04.99') THEN 'Fetus and newborn affected by maternal factors and by complications of pregnancy, labour and delivery'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P05' AND 'P07.99') THEN 'Slow fetal growth, fetal malnutrition and disorders related to short gestation and low birth weight'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P10' AND 'P15.99') THEN 'Birth trauma'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P20' AND 'P21.99') THEN 'Intrauterine hypoxia and birth asphyxia'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P22' AND 'P28.99') THEN 'Other respiratory disorders originating in the perinatal period'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P35' AND 'P37.99') THEN 'Congenital infectious and parasitic diseases'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P38' AND 'P39.99') THEN 'Other infections specific to the perinatal period'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P55' AND 'P55.99') THEN 'Haemolytic disease of fetus and newborn'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P08' AND 'P08.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'P29' AND 'P29.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'P50' AND 'P54.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'P56' AND 'P96.99') THEN 'Other conditions originating in the perinatal period'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q05' AND 'Q05.99') THEN 'Spina bifida'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q00' AND 'Q04.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q06' AND 'Q07.99') THEN 'Other congenital malformations of the nervous system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q20' AND 'Q28.99') THEN 'Congenital malformations of the circulatory system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q35' AND 'Q37.99') THEN 'Cleft lip and cleft palate'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q41' AND 'Q41.99') THEN 'Absence, atresia and stenosis of small intestine'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q38' AND 'Q40.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q42' AND 'Q45.99') THEN 'Other congenital malformations of the digestive system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q53' AND 'Q53.99') THEN 'Undescended testicle'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q50' AND 'Q52.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q54' AND 'Q64.99') THEN 'Other malformations of the genitourinary system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q65' AND 'Q65.99') THEN 'Congenital deformities of hip'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q66' AND 'Q66.99') THEN 'Congenital deformities of feet'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q67' AND 'Q79.99') THEN 'Other congenital malformations and deformities of the musculoskeletal system'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q10' AND 'Q18.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q30' AND 'Q34.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q80' AND 'Q89.99') THEN 'Other congenital malformations'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q90' AND 'Q99.99') THEN 'Chromosomal abnormalities, not elsewhere classified'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R10' AND 'R10.99') THEN 'Abdominal and pelvic pain'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R50' AND 'R50.99') THEN 'Fever of unknown origin'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R54' AND 'R54.99') THEN 'Senility'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R00' AND 'R09.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'R11' AND 'R49.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'R51' AND 'R53.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'R55' AND 'R99.99') THEN 'Other symptoms, signs and abnormal clinical and laboratory findings, not elsewhere classified'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S02' AND 'S02.99') THEN 'Fracture of skull and facial bones'
                            WHEN (consult_notes_final_dxes.icd10_code  BETWEEN 'S12' AND 'S12.99')
                                OR (consult_notes_final_dxes.icd10_code  BETWEEN 'S22' AND 'S22.99')
                                OR (consult_notes_final_dxes.icd10_code  BETWEEN 'S32' AND 'S32.99')
                                OR (consult_notes_final_dxes.icd10_code  BETWEEN 'T08' AND 'T08.99')
                            THEN 'Fracture of neck, thorax or pelvis'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S72' AND 'S72.99') THEN 'Fracture of femur'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S42' AND 'S42.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S52' AND 'S52.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S62' AND 'S62.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S82' AND 'S82.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S92' AND 'S92.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T10' AND 'T10.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T12' AND 'T12.99')
                            THEN 'Fractures of other limb bones'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T02' AND 'T02.99') THEN 'Fractures involving multiple body regions'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S03' AND 'S03.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S13' AND 'S13.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S23' AND 'S23.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S43' AND 'S43.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S53' AND 'S53.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S63' AND 'S63.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S73' AND 'S73.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S83' AND 'S83.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S93' AND 'S93.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T03' AND 'T03.99')
                            THEN 'Dislocations, sprains and strains of specified and multiple body regions'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S05' AND 'S05.99') THEN 'Injury of eye and orbit'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S06' AND 'S06.99') THEN 'Intracranial injury'
                            WHEN ((consult_notes_final_dxes.icd10_code BETWEEN 'S26' AND 'S27.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S36' AND 'S37.99')) THEN 'Injury of other internal organs'
                            WHEN ((consult_notes_final_dxes.icd10_code BETWEEN 'S07' AND 'S08.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S17' AND 'S18.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S28' AND 'S28.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S38' AND 'S38.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S47' AND 'S48.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S57' AND 'S58.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S67' AND 'S68.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S77' AND 'S78.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S87' AND 'S88.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S97' AND 'S98.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T04' AND 'T05.99')) THEN 'Crushing injuries and traumatic amputations of specified and multiple body regions'
                            WHEN ((consult_notes_final_dxes.icd10_code BETWEEN 'S00' AND 'S01.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S04' AND 'S04.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S09' AND 'S11.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S14' AND 'S16.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S19' AND 'S21.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S24' AND 'S25.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S29' AND 'S31.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S34' AND 'S35.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S39' AND 'S41.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S44' AND 'S46.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S49' AND 'S51.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S54' AND 'S56.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S59' AND 'S61.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S64' AND 'S66.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S69' AND 'S71.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S74' AND 'S76.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S79' AND 'S81.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S84' AND 'S86.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S89' AND 'S91.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S94' AND 'S96.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'S99' AND 'S99.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T00' AND 'T01.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T06' AND 'T07.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T09' AND 'T09.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T11' AND 'T11.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T13' AND 'T14.99')) THEN 'Other injuries of specified, unspecified and multiple body regions'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T15' AND 'T19.99') THEN 'Effects of foreign body entering through natural orifice'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T20' AND 'T32.99') THEN 'Burns and corrosions'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T36' AND 'T50.99') THEN 'Poisoning by drugs and biological substances'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T51' AND 'T65.99') THEN 'Toxic effects of substances chiefly nonmedicinal as to source'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T74' AND 'T74.99') THEN 'Maltreatment syndromes'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T33' AND 'T35.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T66' AND 'T73.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'T75' AND 'T78.99') THEN 'Other and unspecified effects of external causes'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T79' AND 'T88.99') THEN 'Certain early complications of trauma and complications of surgical and medical care, not elsewhere classified'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T90' AND 'T98.99') THEN 'Sequelae of injuries, poisoning and of other consequences of external causes'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z00' AND 'Z13.99' THEN 'Persons encountering health services for examination and investigation'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z21' AND 'Z21.99' THEN 'Asymptomatic human immunodeficiency virus [HIV] infection status'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z20' AND 'Z20.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'Z22' AND 'Z29.99'THEN 'Other persons with potential health hazards related to communicable disease'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z30' AND 'Z30.99' THEN 'Contraceptive management'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z34' AND 'Z36.99' THEN 'Antenatal screening and other supervision of pregnancy'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z38' AND 'Z38.99' THEN 'Liveborn infants according to place of birth'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z39' AND 'Z39.99' THEN 'Postpartum care and examination'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z40' AND 'Z54.99' THEN 'Persons encountering health services for specific procedures and health care'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z31' AND 'Z33.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'Z37' AND 'Z37.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'Z55' AND 'Z99.99' THEN 'Persons encountering health services for other reasons'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U04' AND 'U04.99' THEN 'SARS'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.0' AND 'U07.0.99' THEN 'Vaping Disorder'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.1' AND 'U07.1.99' THEN 'COVID-19, virus identified'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.2' AND 'U07.2.99' THEN 'COVID-19, virus not identified'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U10' AND 'U10.99' THEN 'Multisystem inflammatory syndrome associated with COVID-19'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U11' AND 'U11.99' THEN 'Need for immunization against COVID-19'
                        ELSE lib_icd10s.icd10_desc
                        END AS icd10_desc,
                        CASE
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A00' AND 'B99.99') THEN 'A00-B99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C00' AND 'D48.99') THEN 'C00-D48'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D50' AND 'D89.99') THEN 'D50-D89'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E00' AND 'E90.99') THEN 'E00-E90'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F01' AND 'F99.99') THEN 'F01-F99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G00' AND 'G98.99') THEN 'G00-G98'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H00' AND 'H59.99') THEN 'H00-H59'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H60' AND 'H95.99') THEN 'H60-H95'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I00' AND 'I99.99') THEN 'I00-I99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J00' AND 'J99.99') THEN 'J00-J99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K00' AND 'K93.99') THEN 'K00-K93'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L00' AND 'L99.99') THEN 'L00–L99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M00' AND 'M99.99') THEN 'M00–M99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N00' AND 'N99.99') THEN 'N00–N99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O00' AND 'O99.99') THEN 'O00–O99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P00' AND 'P96.99') THEN 'P00–P96'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q00' AND 'Q99.99') THEN 'Q00-Q99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S00' AND 'T98.99') THEN 'S00-T98'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Z00' AND 'Z99.99') THEN 'Z00-Z99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'U00' AND 'U49.99') THEN 'U00-U49'

                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A00' AND 'B99.99' THEN 'A00-B99'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A00' AND 'A00.99' THEN 'A00'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A01' AND 'A01.99' THEN 'A01'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A03' AND 'A03.99' THEN 'A03'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A06' AND 'A06.99' THEN 'A06'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A09' AND 'A09.99' THEN 'A09'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A02' AND 'A02.99'
                              OR consult_notes_final_dxes.icd10_code BETWEEN 'A04' AND 'A05.99'
                              OR consult_notes_final_dxes.icd10_code BETWEEN 'A07' AND 'A08.99'
                            THEN 'A02, A04–A05, A07–A08'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A15' AND 'A16.99' THEN 'A15–A16'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A17' AND 'A19.99' THEN 'A17–A19'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A20' AND 'A20.99' THEN 'A20'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A23' AND 'A23.99' THEN 'A23'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A30' AND 'A30.99' THEN 'A30'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A33' AND 'A33.99' THEN 'A33'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A34' AND 'A35.99' THEN 'A34–A35'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A36' AND 'A36.99' THEN 'A36'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A37' AND 'A37.99' THEN 'A37'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A39' AND 'A39.99' THEN 'A39'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A40' AND 'A41.99' THEN 'A40–A41'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A21' AND 'A22.99'
                              OR consult_notes_final_dxes.icd10_code BETWEEN 'A24' AND 'A28.99'
                              OR consult_notes_final_dxes.icd10_code BETWEEN 'A31' AND 'A32.99'
                              OR consult_notes_final_dxes.icd10_code BETWEEN 'A38' AND 'A38.99'
                              OR consult_notes_final_dxes.icd10_code BETWEEN 'A42' AND 'A49.99'
                            THEN 'A21–A22, A24–A28, A31–A32, A38, A42–A49'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A50' AND 'A50.99' THEN 'A50'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A51' AND 'A51.99' THEN 'A51'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A52' AND 'A53.99' THEN 'A52–A53'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A54' AND 'A54.99' THEN 'A54'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A55' AND 'A56.99' THEN 'A55–A56'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A57' AND 'A64.99' THEN 'A57–A64'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A68' AND 'A68.99' THEN 'A68'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A71' AND 'A71.99' THEN 'A71'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A75' AND 'A75.99' THEN 'A75'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A80' AND 'A80.99' THEN 'A80'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A82' AND 'A82.99' THEN 'A82'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A83' AND 'A86.99' THEN 'A83–A86'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A95' AND 'A95.99' THEN 'A95'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A92' AND 'A94.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'A96' AND 'A99.99'
                            THEN 'A92–A94, A96–A99'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B00' AND 'B00.99' THEN 'B00'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B01' AND 'B02.99' THEN 'B01–B02'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B05' AND 'B05.99' THEN 'B05'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B06' AND 'B06.99' THEN 'B06'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B16' AND 'B16.99' THEN 'B16'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B15' AND 'B15.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B17' AND 'B19.99'
                            THEN 'B15, B17–B19'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B18' AND 'B19.99'
                            THEN 'B18–B19'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B20' AND 'B24.99'
                            THEN 'B20–B24'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B26' AND 'B26.99'
                            THEN 'B26'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A81' AND 'A81.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'A87' AND 'A89.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B03' AND 'B04.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B07' AND 'B09.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B25' AND 'B25.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B27' AND 'B34.99'
                            THEN 'A81, A87–A89, B03–B04, B07–B09, B25, B27–B34'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B35' AND 'B49.99' THEN 'B35–B49'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B50' AND 'B54.99' THEN 'B50–B54'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B55' AND 'B55.99' THEN 'B55'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B56' AND 'B57.99' THEN 'B56–B57'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B65' AND 'B65.99' THEN 'B65'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B66' AND 'B66.99' THEN 'B66'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B67' AND 'B67.99' THEN 'B67'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B72' AND 'B72.99' THEN 'B72'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B73' AND 'B73.99' THEN 'B73'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B74' AND 'B74.99' THEN 'B74'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B76' AND 'B76.99' THEN 'B76'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B68' AND 'B71.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B75' AND 'B75.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B77' AND 'B83.99'
                            THEN 'B68–B71, B75, B77–B83'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B90' AND 'B90.99' THEN 'B90'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B91' AND 'B91.99' THEN 'B91'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B92' AND 'B92.99' THEN 'B92'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A65' AND 'A67.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'A69' AND 'A70.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'A74' AND 'A74.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'A77' AND 'A79.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B58' AND 'B64.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B85' AND 'B89.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B94' AND 'B94.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'B99' AND 'B99.99'
                            THEN 'A65–A67, A69–A70, A74, A77–A79, B58–B64, B85–B89, B94, B99'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C00' AND 'C14.99' THEN 'C00–C14'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C15' AND 'C15.99' THEN 'C15'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C16' AND 'C16.99' THEN 'C16'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C18' AND 'C18.99' THEN 'C18'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C19' AND 'C21.99' THEN 'C19–C21'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C22' AND 'C22.99' THEN 'C22'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C25' AND 'C25.99' THEN 'C25'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C17' AND 'C17.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'C23' AND 'C24.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'C26' AND 'C26.99' THEN 'C17, C23–C24, C26'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C32' AND 'C32.99' THEN 'C32'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C33' AND 'C34.99' THEN 'C33–C34'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C30' AND 'C31.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'C37' AND 'C39.99' THEN 'C30–C31, C37–C39'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C40' AND 'C41.99' THEN 'C40–C41'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C43' AND 'C43.99' THEN 'C43'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C44' AND 'C44.99' THEN 'C44'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C45' AND 'C49.99' THEN 'C45–C49'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C50' AND 'C50.99' THEN 'C50'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C53' AND 'C53.99' THEN 'C53'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C54' AND 'C55.99' THEN 'C54–C55'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C51' AND 'C52.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'C56' AND 'C58.99' THEN 'C51–C52, C56–C58'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C61' AND 'C61.99' THEN 'C61'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C60' AND 'C60.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'C62' AND 'C63.99' THEN 'C60, C62–C63'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C67' AND 'C67.99' THEN 'C67'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C64' AND 'C66.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'C68' AND 'C68.99' THEN 'C64–C66, C68'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C69' AND 'C69.99' THEN 'C69'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C71' AND 'C71.99' THEN 'C71'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C70' AND 'C70.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'C72' AND 'C72.99' THEN 'C70, C72'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C73' AND 'C80.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'C97' AND 'C97.99' THEN 'C73–C80, C97'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C81' AND 'C81.99' THEN 'C81'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C82' AND 'C85.99' THEN 'C82–C85'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C91' AND 'C95.99' THEN 'C91–C95'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C88' AND 'C90.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'C96' AND 'C96.99' THEN 'C88–C90, C96'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D06' AND 'D06.99' THEN 'D06'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D22' AND 'D23.99' THEN 'D22–D23'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D24' AND 'D24.99' THEN 'D24'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D25' AND 'D25.99' THEN 'D25'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D27' AND 'D27.99' THEN 'D27'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D30' AND 'D30.99' THEN 'D30'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D33' AND 'D33.99'THEN 'D33'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D00' AND 'D05.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'D07' AND 'D21.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'D26' AND 'D26.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'D28' AND 'D29.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'D31' AND 'D32.99'
                                OR consult_notes_final_dxes.icd10_code BETWEEN 'D34' AND 'D48.99'
                            THEN 'D00–D05, D07–D21, D26, D28–D29, D31–D32, D34–D48'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D50' AND 'D50.99' THEN 'D50'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D51' AND 'D64.99' THEN 'D51–D64'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D65' AND 'D77.99' THEN 'D65–D77'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D80' AND 'D89.99' THEN 'D80–D89'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E00' AND 'E02.99' THEN 'E00–E02'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E05' AND 'E05.99' THEN 'E05'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E03' AND 'E04.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'E06' AND 'E07.99')
                            THEN 'E03–E04,E06–E07'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E10' AND 'E14.99' THEN 'E10–E14'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E40' AND 'E46.99' THEN 'E40–E46'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E50' AND 'E50.99' THEN 'E50'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E51' AND 'E56.99' THEN 'E51–E56'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E64' AND 'E64.99' THEN 'E64'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E66' AND 'E66.99' THEN 'E66'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E86' AND 'E86.99' THEN 'E86'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E15' AND 'E35.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'E58' AND 'E63.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'E65' AND 'E65.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'E67' AND 'E85.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'E87' AND 'E90.99')
                            THEN 'E15-E35,E58-E63,E65,E67-E85,E87-E90'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F00' AND 'F03.99') THEN 'F00-F03'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F10' AND 'F10.99') THEN 'F10'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F11' AND 'F19.99') THEN 'F11-F19'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F20' AND 'F29.99') THEN 'F20-F29'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F30' AND 'F39.99') THEN 'F30-F39'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F40' AND 'F48.99') THEN 'F40-F48'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F70' AND 'F79.99') THEN 'F70-F79'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F04' AND 'F09.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'F50' AND 'F69.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'F80' AND 'F99.99') THEN 'F04-F09,F50-F69,F80-F99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G00' AND 'G09.99') THEN 'G00-G09'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G20' AND 'G20.99') THEN 'G20'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G30' AND 'G30.99') THEN 'G30'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G35' AND 'G35.99') THEN 'G35'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G40' AND 'G41.99') THEN 'G40-G41'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G43' AND 'G44.99') THEN 'G43-G44'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G45' AND 'G45.99') THEN 'G45'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G50' AND 'G59.99') THEN 'G50-G59'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G80' AND 'G83.99') THEN 'G80-G83'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G10' AND 'G14.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G21' AND 'G26.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G31' AND 'G32.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G36' AND 'G37.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G46' AND 'G47.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G60' AND 'G73.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'G90' AND 'G99.99') THEN 'G10-G14,G21-G26,G31-G32,G36-G37,G46-G47,G60-G73,G90-G99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H00' AND 'H01.99') THEN 'H00-H01'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H10' AND 'H13.99') THEN 'H10-H13'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H15' AND 'H19.99') THEN 'H15-H19'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H25' AND 'H28.99') THEN 'H25-H28'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H33' AND 'H33.99') THEN 'H33'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H40' AND 'H42.99') THEN 'H40-H42'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H49' AND 'H50.99') THEN 'H49-H50'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H52' AND 'H52.99') THEN 'H52'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H54' AND 'H54.99') THEN 'H54'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H02' AND 'H06.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H20' AND 'H22.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H30' AND 'H32.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H34' AND 'H36.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H43' AND 'H48.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H51' AND 'H51.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H53' AND 'H53.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H55' AND 'H59.99') THEN 'H02-H06,H20-H22,H30-H32,H34-H36,H43-H48,H51,H53,H55-H59'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H65' AND 'H75.99') THEN 'H65-H75'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H90' AND 'H91.99') THEN 'H90-H91'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H60' AND 'H62.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H80' AND 'H83.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'H92' AND 'H95.99') THEN 'H60-H62,H80-H83,H92-H95'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I00' AND 'I02.99') THEN 'I00-I02'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I05' AND 'I09.99') THEN 'I05-I09'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I10' AND 'I10.99') THEN 'I10'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I11' AND 'I15.99') THEN 'I11-I15'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I21' AND 'I22.99') THEN 'I21-I22'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I20' AND 'I20.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'I23' AND 'I25.99') THEN 'I20,I23-I25'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I26' AND 'I26') THEN 'I26'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I44' AND 'I49.99') THEN 'I44-I49'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I50' AND 'I50.99') THEN 'I50'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I27' AND 'I43.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'I51' AND 'I52.99') THEN 'I27-I43,I51-I52'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I60' AND 'I62.99') THEN 'I60-I62'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I63' AND 'I63.99') THEN 'I63'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I64' AND 'I64.99') THEN 'I64'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I65' AND 'I69.99') THEN 'I65-I69'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I70' AND 'I70.99') THEN 'I70'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I73' AND 'I73.99') THEN 'I73'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I74' AND 'I74.99') THEN 'I74'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I71' AND 'I72.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'I77' AND 'I79.99') THEN 'I71-I72,I77-I79'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I80' AND 'I82.99') THEN 'I80-I82'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I83' AND 'I83.99') THEN 'I83'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I85' AND 'I99.99') THEN 'I85-I99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J02' AND 'J03.99') THEN 'J02–J03'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J04' AND 'J04.99') THEN 'J04'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J00' AND 'J01.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'J05' AND 'J06.99') THEN 'J00–J01,J05–J06'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J09' AND 'J11.99') THEN 'J09–J11'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J12' AND 'J18.99') THEN 'J12–J18'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J20' AND 'J21.99') THEN 'J20–J21'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J32' AND 'J32.99') THEN 'J32'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J30' AND 'J31.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'J33' AND 'J34.99') THEN 'J30–J31,J33–J34'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J35' AND 'J35.99') THEN 'J35'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J36' AND 'J39.99') THEN 'J36–J39'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J40' AND 'J44.99') THEN 'J40–J44'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J45' AND 'J46.99') THEN 'J45–J46'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN'J47' AND 'J47.99') THEN 'J47'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J60' AND 'J65.99') THEN 'J60–J65'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J22' AND 'J22.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'J66' AND 'J99.99') THEN 'J22,J66–J99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K02' AND 'K02.99') THEN 'K02'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K00' AND 'K01.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'K03' AND 'K08.99') THEN 'K00–K01,K03–K08'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K09' AND 'K14.99') THEN 'K09–K14'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K25' AND 'K27.99') THEN 'K25–K27'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K29' AND 'K29.99') THEN 'K29'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K20' AND 'K23.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'K28' AND 'K28.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'K30' AND 'K31.99') THEN 'K20–K23,K28,K30–K31'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K35' AND 'K38.99') THEN 'K35–K38'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K40' AND 'K40.99') THEN 'K40'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K41' AND 'K46.99') THEN 'K41–K46'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K50' AND 'K51.99') THEN 'K50–K51'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K56' AND 'K56.99') THEN 'K56'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K57' AND 'K57.99') THEN 'K57'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K52' AND 'K55.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'K58' AND 'K67.99') THEN 'K52–K55,K58–K67'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K70' AND 'K70.99') THEN 'K70'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K71' AND 'K77.99') THEN 'K71–K77'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K80' AND 'K81.99') THEN 'K80–K81'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K85' AND 'K86.99') THEN 'K85–K86'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K64' AND 'K64.99') THEN 'K64'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K82' AND 'K83.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'K87' AND 'K93.99') THEN 'K82–K83,K87–K93'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L00' AND 'L08.99') THEN 'L00–L08'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L10' AND 'L99.99') THEN 'L10–L99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M05' AND 'M14.99') THEN 'M05–M14'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M15' AND 'M19.99') THEN 'M15–M19'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M20' AND 'M21.99') THEN 'M20–M21'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M00' AND 'M03.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'M22' AND 'M25.99') THEN 'M00–M03, M22–M25'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M30' AND 'M36.99') THEN 'M30–M36'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M50' AND 'M51.99') THEN 'M50–M51'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M40' AND 'M49.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'M53' AND 'M54.99') THEN 'M40–M49, M53–M54'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M60' AND 'M79.99') THEN 'M60–M79'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M80' AND 'M85.99') THEN 'M80–M85'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M86' AND 'M86.99') THEN 'M86'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M87' AND 'M99.99') THEN 'M87–M99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N00' AND 'N01.99') THEN 'N00–N01'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N02' AND 'N08.99') THEN 'N02–N08'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N10' AND 'N16.99') THEN 'N10–N16'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N17' AND 'N19.99') THEN 'N17–N19'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N20' AND 'N23.99') THEN 'N20–N23'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N30' AND 'N30.99') THEN 'N30'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N25' AND 'N29.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N31' AND 'N39.99') THEN 'N25–N29, N31–N39'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N40' AND 'N40.99') THEN 'N40'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N41' AND 'N42.99') THEN 'N41–N42'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N43' AND 'N43.99') THEN 'N43'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N47' AND 'N47.99') THEN 'N47'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N44' AND 'N46.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N48' AND 'N51.99') THEN 'N44–N46, N48–N51'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N60' AND 'N64.99') THEN 'N60–N64'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N70' AND 'N70.99') THEN 'N70'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N72' AND 'N72.99') THEN 'N72'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N71' AND 'N71.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N73' AND 'N77.99') THEN 'N71, N73–N77'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N80' AND 'N80.99') THEN 'N80'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N81' AND 'N81.99') THEN 'N81'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N83' AND 'N83.99') THEN 'N83'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N91' AND 'N92.99') THEN 'N91–N92'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N95' AND 'N95.99') THEN 'N95'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N97' AND 'N97.99') THEN 'N97'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N82' AND 'N82.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N84' AND 'N90.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N93' AND 'N94.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N96' AND 'N96.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'N98' AND 'N99.99') THEN 'N82, N84–N90, N93–N94, N96, N98–N99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O03' AND 'O03.99') THEN 'O03'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O04' AND 'O04.99') THEN 'O04'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O00' AND 'O02.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O05' AND 'O08.99') THEN 'O00–O02, O05–O08'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O10' AND 'O16.99') THEN 'O10–O16'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O44' AND 'O46.99') THEN 'O44–O46'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O30' AND 'O43.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O47' AND 'O48.99') THEN 'O30–O43, O47–O48'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O64' AND 'O66.99') THEN 'O64–O66'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O72' AND '072.99') THEN 'O72'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O20' AND 'O29.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O60' AND 'O63.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O67' AND 'O71.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O73' AND 'O75.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'O81' AND 'O84.99') THEN 'O20–O29, O60–O63, O67–O71, O73–O75, O81–O84'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O80' AND 'O80.99') THEN 'O80'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O85' AND 'O99.99') THEN 'O85–O99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P00' AND 'P04.99') THEN 'P00–P04'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P05' AND 'P07.99') THEN 'P05–P07'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P10' AND 'P15.99') THEN 'P10–P15'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P20' AND 'P21.99') THEN 'P20–P21'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P22' AND 'P28.99') THEN 'P22–P28'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P35' AND 'P37.99') THEN 'P35–P37'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P38' AND 'P39.99') THEN 'P38–P39'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P55' AND 'P55.99') THEN 'P55'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P08' AND 'P08.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'P29' AND 'P29.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'P50' AND 'P54.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'P56' AND 'P96.99') THEN 'P08, P29, P50–P54, P56–P96'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q05' AND 'Q05.99') THEN 'Q05'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q00' AND 'Q04.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q06' AND 'Q07.99') THEN 'Q00–Q04, Q06–Q07'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q20' AND 'Q28.99') THEN 'Q20-Q28'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q35' AND 'Q37.99') THEN 'Q35-Q37'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q41' AND 'Q41.99') THEN 'Q41'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q38' AND 'Q40.99')
                                OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q42' AND 'Q45.99') THEN 'Q38–Q40, Q42-Q45'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q53' AND 'Q53.99') THEN 'Q53'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q50' AND 'Q52.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q54' AND 'Q64.99') THEN 'Q50–Q52, Q54–Q64'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q65' AND 'Q65.99') THEN 'Q65'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q66' AND 'Q66.99') THEN 'Q66'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q67' AND 'Q79.99') THEN 'Q67–Q79'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q10' AND 'Q18.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q30' AND 'Q34.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q80' AND 'Q89.99') THEN 'Q10–Q18, Q30–Q34, Q80–Q89'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q90' AND 'Q99.99') THEN 'Q90–Q99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R10' AND 'R10.99') THEN 'R10'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R50' AND 'R50.99') THEN 'R50'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R54' AND 'R54.99') THEN 'R54'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R00' AND 'R09.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'R11' AND 'R49.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'R51' AND 'R53.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'R55' AND 'R99.99') THEN 'R00–R09, R11–R49, R51–R53, R55–R99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S02' AND 'S02.99') THEN 'S02'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S12' AND 'S12.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S22' AND 'S22.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S32' AND 'S32.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T08' AND 'T08.99') THEN 'S12, S22, S32, T08'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S72' AND 'S72.99') THEN 'S72'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S42' AND 'S42.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S52' AND 'S52.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S62' AND 'S62.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S82' AND 'S82.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S92' AND 'S92.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T10' AND 'T10.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T12' AND 'T12.99') THEN 'S42, S52, S62, S82, S92, T10, T12'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T02' AND 'T02.99') THEN 'T02'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S03' AND 'S03.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S13' AND 'S13.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S23' AND 'S23.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S33' AND 'S33.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S43' AND 'S43.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S53' AND 'S53.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S63' AND 'S63.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S73' AND 'S73.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S83' AND 'S83.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S93' AND 'S93.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T03' AND 'T03.99') THEN 'S03, S13, S23, S33, S43, S53, S63, S73, S83, S93, T03'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S05' AND 'S05.99') THEN 'S05'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S06' AND 'S06.99') THEN 'S06'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S26' AND 'S27.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S36' AND 'S37.99') THEN 'S26–S27, S36–S37'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S07' AND 'S08.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S17' AND 'S18.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S28' AND 'S28.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S38' AND 'S38.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S47' AND 'S48.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S57' AND 'S58.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S67' AND 'S68.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S77' AND 'S78.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S87' AND 'S88.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S97' AND 'S98.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T04' AND 'T05.99') THEN 'S07–S08, S17–S18, S28, S38, S47–S48, S57–S58, S67–S68, S77–S78, S87–S88, S97–S98, T04–T05'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S00' AND 'S01.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S04' AND 'S04.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S09' AND 'S11.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S14' AND 'S16.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S19' AND 'S21.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S24' AND 'S25.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S29' AND 'S31.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S34' AND 'S35.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S39' AND 'S41.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S44' AND 'S46.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S49' AND 'S51.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S54' AND 'S56.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S59' AND 'S61.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S64' AND 'S66.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S69' AND 'S71.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S74' AND 'S76.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S79' AND 'S81.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S84' AND 'S86.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S89' AND 'S91.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S94' AND 'S96.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'S99' AND 'S99.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T00' AND 'T01.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T06' AND 'T07.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T09' AND 'T09.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T11' AND 'T11.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T13' AND 'T14.99') THEN 'S00–S01, S04, S09–S11, S14–S16, S19–S21, S24–S25, S29–S31, S34–S35, S39–S41, S44–S46, S49–S51, S54–S56, S59–S61, S64–S66, S69–S71, S74–S76, S79–S81, S84–S86, S89–S91, S94–S96, S99, T00–T01, T06–T07, T09, T11, T13–T14'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T15' AND 'T19.99') THEN 'T15–T19'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T20' AND 'T32.99') THEN 'T20–T32'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T36' AND 'T50.99') THEN 'T36–T50'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T51' AND 'T65.99') THEN 'T51–T65'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T74' AND 'T74.99') THEN 'T74'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T33' AND 'T35.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T66' AND 'T73.99')
                              OR (consult_notes_final_dxes.icd10_code BETWEEN 'T75' AND 'T78.99') THEN 'T33–T35, T66–T73, T75–T78'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T79' AND 'T88.99') THEN 'T79–T88'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T90' AND 'T98.99') THEN 'T90–T98'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z00' AND 'Z13.99' THEN 'Z00–Z13'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z21' AND 'Z21.99' THEN 'Z21'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z20' AND 'Z20.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'Z22' AND 'Z29.99'THEN 'Z20, Z22–Z29'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z30' AND 'Z30.99' THEN 'Z30'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z34' AND 'Z36.99' THEN 'Z34–Z36'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z38' AND 'Z38.99' THEN 'Z38'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z39' AND 'Z39.99' THEN 'Z39'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z40' AND 'Z54.99' THEN 'Z40–Z54'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z31' AND 'Z33.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'Z37' AND 'Z37.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'Z55' AND 'Z99.99' THEN 'Z31–Z33, Z37, Z55–Z99'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U04' AND 'U04.99' THEN 'U04'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.0' AND 'U07.0.99' THEN 'U07.0'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.1' AND 'U07.1.99' THEN 'U07.1'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.2' AND 'U07.2.99' THEN 'U07.2'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U10' AND 'U10.99' THEN 'U10.9'
                            WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U11' AND 'U11.99' THEN 'U11.9'
                        ELSE lib_icd10s.icd10_code
                        END AS icd10_code,
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 0 AND 6  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_0_to_6_days',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 0 AND 6  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_0_to_6_days',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 0 AND 6  THEN 1
                                ELSE 0
                            END
                        ) + SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 0 AND 6  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_0_to_6_days',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 7 AND 28  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_7_to_28_days',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 7 AND 28  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_7_to_28_days',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 7 AND 28  THEN 1
                                ELSE 0
                            END
                        ) + SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 7 AND 28  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_7_to_28_days',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 29 AND 364  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_29_days_to_11_months',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 29 AND 364  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_29_days_to_11_months',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 29 AND 364  THEN 1
                                ELSE 0
                            END
                        ) + SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date) BETWEEN 29 AND 364  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_29_days_to_11_months',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 1 AND 4  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_1_to_4_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 1 AND 4  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_1_to_4_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 1 AND 4  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_1_to_4_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 5 AND 9  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_5_to_9_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 5 AND 9  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_5_to_9_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 5 AND 9  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_5_to_9_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_10_to_14_years',
                        -- Age group: 15-19
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_15_to_19_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 20 AND 24  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_20_to_24_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 20 AND 24  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_20_to_24_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 20 AND 24  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_20_to_24_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 25 AND 29  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_25_to_29_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 25 AND 29  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_25_to_29_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 25 AND 29  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_25_to_29_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 30 AND 34  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_30_to_34_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 30 AND 34  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_30_to_34_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 30 AND 34  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_30_to_34_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 35 AND 39  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_35_to_39_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 35 AND 39  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_35_to_39_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 35 AND 39  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_35_to_39_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 40 AND 44  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_40_to_44_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 40 AND 44  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_40_to_44_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 40 AND 44  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_40_to_44_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 45 AND 49  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_45_to_49_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 45 AND 49  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_45_to_49_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 45 AND 49  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_45_to_49_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 50 AND 54  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_50_to_54_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 50 AND 54  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_50_to_54_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 50 AND 54  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_50_to_54_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 55 AND 59  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_55_to_59_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 55 AND 59  THEN 1
                                ELSE 0
                            END
                        ) AS 'female_55_to_59_years',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 55 AND 59  THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_55_to_59_years',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) >= 60 THEN 1
                                ELSE 0
                            END
                        ) AS 'male_60_above',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) >= 60 THEN 1
                                ELSE 0
                            END
                        ) AS 'female_60_above',
                        SUM(
                            CASE
                                WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) >= 60 THEN 1
                                ELSE 0
                            END
                        ) AS 'male_female_60_above',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M' THEN 1
                                ELSE 0
                            END
                        ) AS 'grand_total_male',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F' THEN 1
                                ELSE 0
                            END
                        ) AS 'grand_total_female',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M' THEN 1
                                ELSE 0
                            END
                        ) + SUM(
                            CASE
                                WHEN patients.gender = 'F' THEN 1
                                ELSE 0
                            END
                        ) AS 'grand_total_both_sexes'
                ")
                ->from('patients')
                ->join('consults', 'patients.id', '=', 'consults.id')
                ->join('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
                ->join('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
                ->join('lib_icd10s', 'consult_notes_final_dxes.icd10_code', '=', 'lib_icd10s.icd10_code')
                ->tap(function ($query) use ($request) {
                    $this->categoryFilterService->applyCategoryFilter($query, $request, 'consults.facility_code', 'consults.patient_id');
                })
                ->where('consult_notes_final_dxes.icd10_code', '<>', '000')
                ->whereBetween(DB::raw('DATE(consult_date)'), [$request->start_date, $request->end_date])
                ->groupBy(DB::raw("
                	CASE
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A00' AND 'B99.99') THEN 'Certain Infectious and Parasitic Diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C00' AND 'D48.99') THEN 'Neoplasms'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D50' AND 'D89.99') THEN 'Diseases of the blood and blood-forming organs and certain disorders involving the immune mechanism'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E00' AND 'E90.99') THEN 'Endocrine, nutritional and metabolic diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F01' AND 'F99.99') THEN 'Mental and Behavioral Disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G00' AND 'G98.99') THEN 'Diseases of the nervous system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H00' AND 'H59.99') THEN 'Diseases of the eye and adnexa'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H60' AND 'H95.99') THEN 'Diseases of the ear and mastoid process'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I00' AND 'I99.99') THEN 'Diseases of the circulatory system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J00' AND 'J99.99') THEN 'Diseases of the respiratory system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K00' AND 'K93.99') THEN 'Diseases of the digestive system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L00' AND 'L99.99') THEN 'Diseases of the Skin and subcutaneous tissue'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M00' AND 'M99.99') THEN 'Diseases of the musculoskeletal system and connective tissue'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N00' AND 'N99.99') THEN 'Diseases of the genitourinary system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O00' AND 'O99.99') THEN 'Pregnancy, childbirth and the puerperium'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P00' AND 'P96.99') THEN 'Certain conditions originating in the perinatal period'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q00' AND 'Q99.99') THEN 'Congenital Malformations, Deformations and Chromosomal Abnormalities'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S00' AND 'T98.99') THEN 'Injury, poisoning and certain other consequences of external causes'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Z00' AND 'Z99.99') THEN 'Factors influencing health status and contact with health services'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'U00' AND 'U49.99') THEN 'Codes for Special Purposes'

                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A00' AND 'A00.99') THEN 'Cholera'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A01' AND 'A01.99') THEN 'Typhoid and paratyphoid fevers'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A03' AND 'A03.99') THEN 'Shigellosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A06' AND 'A06.99') THEN 'Amoebiasis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A09' AND 'A09.99') THEN 'Diarrhea and gastroenteritis of presumed infectious origin'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A02' AND 'A02.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A04' AND 'A05.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A07' AND 'A08.99') THEN 'Other intestinal infectious diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A15' AND 'A16.99') THEN 'Respiratory tuberculosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A17' AND 'A19.99') THEN 'Other tuberculosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A20' AND 'A20.99') THEN 'Plague'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A23' AND 'A23.99') THEN 'Brucellosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A30' AND 'A30.99') THEN 'Leprosy'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A34' AND 'A35.99') THEN 'Other tetanus'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A36' AND 'A36.99') THEN 'Diphtheria'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A37' AND 'A37.99') THEN 'Whooping cough'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A39' AND 'A39.99') THEN 'Meningococcal infection'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A40' AND 'A41.99') THEN 'Sepsis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A21' AND 'A22.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A24' AND 'A28.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A31' AND 'A32.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A38' AND 'A38.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A42' AND 'A49.99')
                        THEN 'Other bacterial diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A50' AND 'A50.99') THEN 'Congenital syphilis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A51' AND 'A51.99') THEN 'Early syphilis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A52' AND 'A53.99') THEN 'Other syphilis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A54' AND 'A54.99') THEN 'Gonococcal infection'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A55' AND 'A56.99') THEN 'Sexually transmitted chlamydial diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A57' AND 'A64.99') THEN 'Other infection with a predominantly sexual mode of transmission'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A68' AND 'A68.99') THEN 'Relapsing fevers'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A71' AND 'A71.99') THEN 'Trachoma'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A75' AND 'A75.99') THEN 'Typhus fever'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A80' AND 'A80.99') THEN 'Acute poliomyelitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A82' AND 'A82.99') THEN 'Rabies'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A83' AND 'A86.99') THEN 'Viral encephalitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A95' AND 'A95.99') THEN 'Yellow fever'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A92' AND 'A94.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A96' AND 'A99.99')
                        THEN 'Other arthropod-borne viral fever and viral haemorrhagic fevers'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B00' AND 'B00.99') THEN 'Herpesviral infections'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B01' AND 'B02.99') THEN 'Varicella and zoster'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B05' AND 'B05.99') THEN 'Measles'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B06' AND 'B06.99') THEN 'Rubella'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B16' AND 'B16.99') THEN 'Acute hepatitis B'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B15' AND 'B15.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B17' AND 'B19.99')
                        THEN 'Other viral hepatitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B20' AND 'B24.99') THEN 'Human immunodeficiency virus [HIV] disease'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B26' AND 'B26.99') THEN 'Mumps'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A81' AND 'A81.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A87' AND 'A89.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B03' AND 'B04.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B07' AND 'B09.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B25' AND 'B25.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B27' AND 'B34.99')
                        THEN 'Other viral diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B35' AND 'B49.99') THEN 'Mycoses'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B50' AND 'B54.99') THEN 'Malaria'
                        --
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B55' AND 'B55.99') THEN 'Leishmaniasis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B56' AND 'B57.99') THEN 'Trypanosomiasis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B65' AND 'B65.99') THEN 'Schistosomiasis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B66' AND 'B66.99') THEN 'Other fluke infections'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B67' AND 'B67.99') THEN 'Echinococcosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B72' AND 'B72.99') THEN 'Dracunculiasis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B73' AND 'B73.99') THEN 'Onchocerciasis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B74' AND 'B74.99') THEN 'Filariasis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B76' AND 'B76.99') THEN 'Hookworm diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B68' AND 'B71.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B75' AND 'B75.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B77' AND 'B83.99') THEN 'Other helminthiases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B90' AND 'B90.99') THEN 'Sequelae of tuberculosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B91' AND 'B91.99') THEN 'Sequelae of poliomyelitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'B92' AND 'B92.99') THEN 'Sequelae of leprosy'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A65' AND 'A67.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A69' AND 'A70.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A74' AND 'A74.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'A77' AND 'A79.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B58' AND 'B64.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B85' AND 'B89.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B94' AND 'B94.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'B99' AND 'B99.99') THEN 'Other infectious and parasitic diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C00' AND 'C14.99') THEN 'Malignant neoplasm of lip, oral cavity and pharynx'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C15' AND 'C15.99') THEN 'Malignant neoplasm of oesophagus'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C16' AND 'C16.99') THEN 'Malignant neoplasm of stomach'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C18' AND 'C18.99') THEN 'Malignant neoplasm of colon'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C19' AND 'C21.99') THEN 'Malignant neoplasm of rectosigmoid junction, rectum, anus and anal canal'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C22' AND 'C22.99') THEN 'Malignant neoplasm of liver and intrahepatic bile ducts'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C25' AND 'C25.99') THEN 'Malignant neoplasm of pancreas'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C17' AND 'C17.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'C23' AND 'C24.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'C26' AND 'C26.99') THEN 'Other malignant neoplasms of digestive organs'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C32' AND 'C32.99') THEN 'Malignant neoplasms of larynx'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C33' AND 'C34.99') THEN 'Malignant neoplasm of trachea, bronchus and lung'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C30' AND 'C31.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'C37' AND 'C39.99') THEN 'Other malignant neoplasms of respiratory and intrathoracic organs'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C40' AND 'C41.99') THEN 'Malignant neoplasm of bone and articular cartilage'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C43' AND 'C43.99') THEN 'Malignant melanoma of skin'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C44' AND 'C44.99') THEN 'Other malignant neoplasms of skin'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C45' AND 'C49.99') THEN 'Malignant neoplasms of mesothelial and soft tissue'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C50' AND 'C50.99') THEN 'Malignant neoplasm of breast'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C53' AND 'C53.99') THEN 'Malignant neoplasm of cervix uteri'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C54' AND 'C55.99') THEN 'Malignant neoplasm of other and unspecified parts of uterus'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C51' AND 'C52.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'C56' AND 'C58.99') THEN 'Other malignant neoplasms of female genital organs'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C61' AND 'C61.99') THEN 'Malignant neoplasm of prostate'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C60' AND 'C60.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'C62' AND 'C63.99') THEN 'Other malignant neoplasms of male genital organs'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C67' AND 'C67.99') THEN 'Malignant neoplasm of bladder'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C64' AND 'C66.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'C68' AND 'C68.99') THEN 'Other malignant neoplasms of urinary tract'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C69' AND 'C69.99') THEN 'Malignant neoplasm of eye and adnexa'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C71' AND 'C71.99') THEN 'Malignant neoplasm of brain'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C70' AND 'C70.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'C72' AND 'C72.99') THEN 'Malignant neoplasm of other parts of central nervous system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C73' AND 'C80.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'C97' AND 'C97.99') THEN 'Malignant neoplasm of other, ill-defined, secondary, unspecified, and multiple sites'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C81' AND 'C81.99') THEN 'Hodgkin disease'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C82' AND 'C85.99') THEN 'Non-Hodgkin lymphoma'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C91' AND 'C95.99') THEN 'Leukaemia'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C88' AND 'C90.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'C96' AND 'C96.99') THEN 'Other malignant neoplasms of lymphoid, hematopoietic, and related tissue'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D06' AND 'D06.99') THEN 'Carcinoma in situ of cervix uteri'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D22' AND 'D23.99') THEN 'Benign neoplasm of skin'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D24' AND 'D24.99') THEN 'Benign neoplasm of breast'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D25' AND 'D25.99') THEN 'Leiomyoma of uterus'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D27' AND 'D27.99') THEN 'Benign neoplasm of ovary'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D30' AND 'D30.99') THEN 'Benign neoplasm of urinary organs'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D33' AND 'D33.99') THEN 'Benign neoplasm of brain and other parts of central nervous system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D00' AND 'D05.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'D07' AND 'D21.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'D26' AND 'D26.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'D28' AND 'D29.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'D31' AND 'D32.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'D34' AND 'D48.99') THEN 'Other in situ and benign neoplasms and neoplasms of uncertain and unknown behavior'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D50' AND 'D50.99') THEN 'Iron deficiency anemia'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D51' AND 'D64.99') THEN 'Other anemias'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D65' AND 'D77.99') THEN 'Haemorrhagic conditions and other diseases of blood and blood-forming organs'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D80' AND 'D89.99') THEN 'Certain disorders involving the immune mechanism'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E00' AND 'E02.99') THEN 'Iodine-deficiency-related thyroid disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E05' AND 'E05.99') THEN 'Thyrotoxicosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E03' AND 'E04.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'E06' AND 'E07.99') THEN 'Other disorders of thyroid'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E10' AND 'E14.99') THEN 'Diabetes mellitus'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E40' AND 'E46.99') THEN 'Malnutrition'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E50' AND 'E50.99') THEN 'Vitamin A deficiency'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E51' AND 'E56.99') THEN 'Other vitamin deficiencies'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E64' AND 'E64.99') THEN 'Sequelae of malnutrition and other nutritional deficiencies'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E66' AND 'E66.99') THEN 'Obesity'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E86' AND 'E86.99') THEN 'Volume depletion'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E15' AND 'E35.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'E58' AND 'E63.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'E65' AND 'E65.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'E67' AND 'E85.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'E87' AND 'E90.99') THEN 'Other endocrine, nutritional and metabolic disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F00' AND 'F03.99') THEN 'Dementia'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F10' AND 'F10.99') THEN 'Mental and behavioral disorders due to use of alcohol'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F11' AND 'F19.99') THEN 'Mental and behavioral disorders due to other psychoactive substance use'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F20' AND 'F29.99') THEN 'Schizophrenia, schizotypal, and delusional disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F30' AND 'F39.99') THEN 'Mood [affective] disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F40' AND 'F48.99') THEN 'Neurotic, stress-related, and somatoform disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F70' AND 'F79.99') THEN 'Mental retardation'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F04' AND 'F09.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'F50' AND 'F69.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'F80' AND 'F99.99') THEN 'Other mental and behavioural disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G00' AND 'G09.99') THEN 'Inflammatory diseases of the central nervous system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G20' AND 'G20.99') THEN 'Parkinson disease'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G30' AND 'G30.99') THEN 'Alzheimer disease'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G35' AND 'G35.99') THEN 'Multiple sclerosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G40' AND 'G41.99') THEN 'Epilepsy'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G43' AND 'G44.99') THEN 'Migraine and other headache syndromes'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G45' AND 'G45.99') THEN 'Transient cerebral ischaemic attacks and related syndromes'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G50' AND 'G59.99') THEN 'Nerve, nerve root and plexus disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G80' AND 'G83.99') THEN 'Cerebral palsy and other paralytic syndromes'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G10' AND 'G14.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G21' AND 'G26.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G31' AND 'G32.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G36' AND 'G37.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G46' AND 'G47.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G60' AND 'G73.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G90' AND 'G99.99') THEN 'Other diseases of the nervous system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H00' AND 'H01.99') THEN 'Inflammation of eyelid'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H10' AND 'H13.99') THEN 'Conjunctivitis and other disorders of conjunctiva'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H15' AND 'H19.99') THEN 'Keratitis and other disorders of sclera and cornea'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H25' AND 'H28.99') THEN 'Cataract and other disorders of lens'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H33' AND 'H33.99') THEN 'Retinal detachments and breaks'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H40' AND 'H42.99') THEN 'Glaucoma'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H49' AND 'H50.99') THEN 'Strabismus'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H52' AND 'H52.99') THEN 'Disorders of refraction and accommodation'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H54' AND 'H54.99') THEN 'Blindness and low vision'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H02' AND 'H06.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H20' AND 'H22.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H30' AND 'H32.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H34' AND 'H36.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H43' AND 'H48.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H51' AND 'H51.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H53' AND 'H53.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H55' AND 'H59.99') THEN 'Other diseases of the eye and adnexa'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H65' AND 'H75.99') THEN 'Otitis media and other disorders of middle ear and mastoid'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H90' AND 'H91.99') THEN 'Hearing loss'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H60' AND 'H62.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H80' AND 'H83.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H92' AND 'H95.99') THEN 'Other diseases of the ear and mastoid process'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I00' AND 'I02.99') THEN 'Acute rheumatic fever'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I05' AND 'I09.99') THEN 'Chronic rheumatic heart disease'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I10' AND 'I10.99') THEN 'Essential (primary) hypertension'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I11' AND 'I15.99') THEN 'Other hypertensive diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I21' AND 'I22.99') THEN 'Acute myocardial infarction'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I20' AND 'I20.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'I23' AND 'I25.99') THEN 'Other ischaemic heart diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I26' AND 'I26.99') THEN 'Pulmonary embolism'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I44' AND 'I49.99') THEN 'Conduction disorders and cardiac arrhythmias'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I50' AND 'I50.99') THEN 'Heart failure'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I27' AND 'I43.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'I51' AND 'I52.99') THEN 'Other heart diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I60' AND 'I62.99') THEN 'Intracranial haemorrhage'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I63' AND 'I63.99') THEN 'Cerebral infarction'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I64' AND 'I64.99') THEN 'Stroke, not specified as haemorrhage or infarction'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I65' AND 'I69.99') THEN 'Other cerebrovascular diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I70' AND 'I70.99') THEN 'Atherosclerosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I73' AND 'I73.99') THEN 'Other peripheral vascular diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I74' AND 'I74.99') THEN 'Arterial embolism and thrombosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I71' AND 'I72.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'I77' AND 'I79.99') THEN 'Other diseases of arteries, arterioles and capillaries'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I80' AND 'I82.99') THEN 'Phlebitis, thrombophlebitis, venous embolism and thrombosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I83' AND 'I83.99') THEN 'Varicose veins of lower extremities'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I85' AND 'I99.99') THEN 'Other diseases of the circulatory system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J02' AND 'J03.99') THEN 'Acute pharyngitis and acute tonsillitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J04' AND 'J04.99') THEN 'Acute laryngitis and tracheitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J00' AND 'J01.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'J05' AND 'J06.99') THEN 'Other acute upper respiratory infections'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J09' AND 'J11.99') THEN 'Influenza'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J12' AND 'J18.99') THEN 'Pneumonia'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J20' AND 'J21.99') THEN 'Acute bronchitis and acute bronchiolitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J32' AND 'J32.99') THEN 'Chronic sinusitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J30' AND 'J31.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'J33' AND 'J34.99') THEN 'Other diseases of nose and nasal sinuses'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J35' AND 'J35.99') THEN 'Chronic disease of tonsils and adenoids'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J36' AND 'J39.99') THEN 'Other diseases of upper respiratory tract'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J40' AND 'J44.99') THEN 'Bronchitis, emphysema and other chronic obstructive pulmonary diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J45' AND 'J46.99') THEN 'Asthma'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J47' AND 'J47.99') THEN 'Bronchiectasis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J60' AND 'J65.99') THEN 'Pneumoconiosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J22' AND 'J22.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'J66' AND 'J99.99') THEN 'Other diseases of the respiratory system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K02' AND 'K02.99') THEN 'Dental caries'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K00' AND 'K01.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'K03' AND 'K08.99') THEN 'Other disorders of teeth and supporting structures'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K09' AND 'K14.99') THEN 'Other diseases of the oral cavity, salivary glands and jaws'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K25' AND 'K27.99') THEN 'Gastric and duodenal ulcer'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K29' AND 'K29.99') THEN 'Gastritis and duodenitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K20' AND 'K23.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'K28' AND 'K28.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'K30' AND 'K31.99') THEN 'Other diseases of oesophagus, stomach and duodenum'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K35' AND 'K38.99') THEN 'Diseases of appendix'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K40' AND 'K40.99') THEN 'Inguinal hernia'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K41' AND 'K46.99') THEN 'Other hernia'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K50' AND 'K51.99') THEN 'Crohn disease and ulcerative colitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K56' AND 'K56.99') THEN 'Paralytic ileus and intestinal obstruction without hernia'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K57' AND 'K57.99') THEN 'Diverticular disease of intestine'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K52' AND 'K55.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'K58' AND 'K67.99') THEN 'Other diseases of intestines and peritoneum'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K70' AND 'K70.99') THEN 'Alcoholic liver disease'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K71' AND 'K77.99') THEN 'Other diseases of liver'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K80' AND 'K81.99') THEN 'Cholelithiasis and cholecystitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K85' AND 'K86.99') THEN 'Acute pancreatitis and other diseases of the pancreas'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K64' AND 'K64.99') THEN 'Hemorrhoids'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K82' AND 'K83.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'K87' AND 'K93.99') THEN 'Other diseases of the digestive system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L00' AND 'L08.99') THEN 'Infections of the skin and subcutaneous tissue'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L10' AND 'L99.99') THEN 'Other diseases of the skin and subcutaneous'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M05' AND 'M14.99') THEN 'Rheumatoid arthritis and other inflammatory polyarthropathies'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M15' AND 'M19.99') THEN 'Arthrosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M20' AND 'M21.99') THEN 'Acquired deformities of limbs'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M00' AND 'M03.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'M22' AND 'M25.99') THEN 'Other disorders of joints'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M30' AND 'M36.99') THEN 'Systemic connective tissue disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M50' AND 'M51.99') THEN 'Cervical and other intervertebral disc disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M40' AND 'M49.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'M53' AND 'M54.99') THEN 'Other dorsopathies'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M60' AND 'M79.99') THEN 'Soft tissue disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M80' AND 'M85.99') THEN 'Disorders of bone density and structure'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M86' AND 'M86.99') THEN 'Osteomyelitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M87' AND 'M99.99') THEN 'Other diseases of the musculoskeletal system and connective tissue'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N00' AND 'N01.99') THEN 'Acute and rapidly progressive nephritic syndromes'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N02' AND 'N08.99') THEN 'Other glomerular diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N10' AND 'N16.99') THEN 'Renal tubulo–interstitial diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N17' AND 'N19.99') THEN 'Renal failure'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N20' AND 'N23.99') THEN 'Urolithiasis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N30' AND 'N30.99') THEN 'Cystitis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N25' AND 'N29.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N31' AND 'N39.99') THEN 'Other diseases of the urinary system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N40' AND 'N40.99') THEN 'Hyperplasia of prostate'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N41' AND 'N42.99') THEN 'Other disorders of prostate'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N43' AND 'N43.99') THEN 'Hydrocele and spermatocele'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N47' AND 'N47.99') THEN 'Redundant prepuce, phimosis and paraphimosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N44' AND 'N46.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N48' AND 'N51.99') THEN 'Other diseases of male genital organs'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N60' AND 'N64.99') THEN 'Disorders of the breast'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N70' AND 'N70.99') THEN 'Salpingitis and oophoritis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N72' AND 'N72.99') THEN 'Inflammatory disease of cervix uteri'
                        WHEN ((consult_notes_final_dxes.icd10_code BETWEEN 'N71' AND 'N71.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N73' AND 'N77.99'))
                        THEN 'Other inflammatory diseases of female pelvic organs'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N80' AND 'N80.99') THEN 'Endometriosis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N81' AND 'N81.99') THEN 'Female genital prolapse'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N83' AND 'N83.99') THEN 'Noninflammatory disorders of ovary, fallopian tube and broad ligament'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N91' AND 'N92.99') THEN 'Disorders of menstruation'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N95' AND 'N95.99') THEN 'Menopausal and other perimenopausal disorders'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N97' AND 'N97.99') THEN 'Female infertility'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N82' AND 'N82.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N84' AND 'N90.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N93' AND 'N94.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N96' AND 'N96.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N98' AND 'N99.99') THEN 'Other disorders of genitourinary tract'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O03' AND 'O03.99') THEN 'Spontaneous abortion'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O04' AND 'O04.99') THEN 'Medical abortion'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O00' AND 'O02.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O05' AND 'O08.99') THEN 'Other pregnancies with abortive outcome'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O10' AND 'O16.99') THEN 'Oedema, proteinuria and hypertensive disorders in pregnancy, childbirth and the puerperium'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O44' AND 'O46.99') THEN 'Placenta previa, premature separation of placenta and antepartum haemorrhage'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O30' AND 'O43.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O47' AND 'O48.99') THEN 'Other maternal care related to fetus and amniotic cavity and possible delivery problems'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O64' AND 'O66.99') THEN 'Obstructed labour'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O72' AND 'O72,99') THEN 'Postpartum haemorrhage'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O20' AND 'O29.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O60' AND 'O63.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O67' AND 'O71.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O73' AND 'O75.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O81' AND 'O84.99') THEN 'Other complications of pregnancy and delivery'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O80' AND 'O80.99') THEN 'Single spontaneous delivery'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O85' AND 'O99.99') THEN 'Complications predominantly related to the puerperium and other obstetric conditions, not elsewhere classified'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P00' AND 'P04.99') THEN 'Fetus and newborn affected by maternal factors and by complications of pregnancy, labour and delivery'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P05' AND 'P07.99') THEN 'Slow fetal growth, fetal malnutrition and disorders related to short gestation and low birth weight'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P10' AND 'P15.99') THEN 'Birth trauma'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P20' AND 'P21.99') THEN 'Intrauterine hypoxia and birth asphyxia'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P22' AND 'P28.99') THEN 'Other respiratory disorders originating in the perinatal period'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P35' AND 'P37.99') THEN 'Congenital infectious and parasitic diseases'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P38' AND 'P39.99') THEN 'Other infections specific to the perinatal period'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P55' AND 'P55.99') THEN 'Haemolytic disease of fetus and newborn'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P08' AND 'P08.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'P29' AND 'P29.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'P50' AND 'P54.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'P56' AND 'P96.99') THEN 'Other conditions originating in the perinatal period'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q05' AND 'Q05.99') THEN 'Spina bifida'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q00' AND 'Q04.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q06' AND 'Q07.99') THEN 'Other congenital malformations of the nervous system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q20' AND 'Q28.99') THEN 'Congenital malformations of the circulatory system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q35' AND 'Q37.99') THEN 'Cleft lip and cleft palate'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q41' AND 'Q41.99') THEN 'Absence, atresia and stenosis of small intestine'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q38' AND 'Q40.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q42' AND 'Q45.99') THEN 'Other congenital malformations of the digestive system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q53' AND 'Q53.99') THEN 'Undescended testicle'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q50' AND 'Q52.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q54' AND 'Q64.99') THEN 'Other malformations of the genitourinary system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q65' AND 'Q65.99') THEN 'Congenital deformities of hip'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q66' AND 'Q66.99') THEN 'Congenital deformities of feet'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q67' AND 'Q79.99') THEN 'Other congenital malformations and deformities of the musculoskeletal system'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q10' AND 'Q18.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q30' AND 'Q34.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q80' AND 'Q89.99') THEN 'Other congenital malformations'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q90' AND 'Q99.99') THEN 'Chromosomal abnormalities, not elsewhere classified'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R10' AND 'R10.99') THEN 'Abdominal and pelvic pain'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R50' AND 'R50.99') THEN 'Fever of unknown origin'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R54' AND 'R54.99') THEN 'Senility'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R00' AND 'R09.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'R11' AND 'R49.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'R51' AND 'R53.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'R55' AND 'R99.99') THEN 'Other symptoms, signs and abnormal clinical and laboratory findings, not elsewhere classified'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S02' AND 'S02.99') THEN 'Fracture of skull and facial bones'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S12' AND 'S12.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S22' AND 'S22.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S32' AND 'S32.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T08' AND 'T08.99')
                        THEN 'Fracture of neck, thorax or pelvis'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S72' AND 'S72.99') THEN 'Fracture of femur'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S42' AND 'S42.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S52' AND 'S52.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S62' AND 'S62.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S82' AND 'S82.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S92' AND 'S92.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T10' AND 'T10.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T12' AND 'T12.99')
                        THEN 'Fractures of other limb bones'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T02' AND 'T02.99') THEN 'Fractures involving multiple body regions'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S03' AND 'S03.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S13' AND 'S13.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S23' AND 'S23.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S43' AND 'S43.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S53' AND 'S53.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S63' AND 'S63.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S73' AND 'S73.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S83' AND 'S83.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S93' AND 'S93.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T03' AND 'T03.99')
                        THEN 'Dislocations, sprains and strains of specified and multiple body regions'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S05' AND 'S05.99') THEN 'Injury of eye and orbit'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S06' AND 'S06.99') THEN 'Intracranial injury'
                        WHEN ((consult_notes_final_dxes.icd10_code BETWEEN 'S26' AND 'S27.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S36' AND 'S37.99')) THEN 'Injury of other internal organs'
                        WHEN ((consult_notes_final_dxes.icd10_code BETWEEN 'S07' AND 'S08.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S17' AND 'S18.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S28' AND 'S28.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S38' AND 'S38.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S47' AND 'S48.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S57' AND 'S58.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S67' AND 'S68.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S77' AND 'S78.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S87' AND 'S88.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S97' AND 'S98.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T04' AND 'T05.99')) THEN 'Crushing injuries and traumatic amputations of specified and multiple body regions'
                        WHEN ((consult_notes_final_dxes.icd10_code BETWEEN 'S00' AND 'S01.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S04' AND 'S04.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S09' AND 'S11.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S14' AND 'S16.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S19' AND 'S21.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S24' AND 'S25.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S29' AND 'S31.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S34' AND 'S35.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S39' AND 'S41.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S44' AND 'S46.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S49' AND 'S51.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S54' AND 'S56.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S59' AND 'S61.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S64' AND 'S66.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S69' AND 'S71.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S74' AND 'S76.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S79' AND 'S81.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S84' AND 'S86.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S89' AND 'S91.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S94' AND 'S96.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'S99' AND 'S99.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T00' AND 'T01.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T06' AND 'T07.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T09' AND 'T09.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T11' AND 'T11.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T13' AND 'T14.99')) THEN 'Other injuries of specified, unspecified and multiple body regions'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T15' AND 'T19.99') THEN 'Effects of foreign body entering through natural orifice'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T20' AND 'T32.99') THEN 'Burns and corrosions'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T36' AND 'T50.99') THEN 'Poisoning by drugs and biological substances'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T51' AND 'T65.99') THEN 'Toxic effects of substances chiefly nonmedicinal as to source'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T74' AND 'T74.99') THEN 'Maltreatment syndromes'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T33' AND 'T35.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T66' AND 'T73.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'T75' AND 'T78.99') THEN 'Other and unspecified effects of external causes'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T79' AND 'T88.99') THEN 'Certain early complications of trauma and complications of surgical and medical care, not elsewhere classified'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T90' AND 'T98.99') THEN 'Sequelae of injuries, poisoning and of other consequences of external causes'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z00' AND 'Z13.99' THEN 'Persons encountering health services for examination and investigation'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z21' AND 'Z21.99' THEN 'Asymptomatic human immunodeficiency virus [HIV] infection status'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z20' AND 'Z20.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'Z22' AND 'Z29.99'THEN 'Other persons with potential health hazards related to communicable disease'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z30' AND 'Z30.99' THEN 'Contraceptive management'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z34' AND 'Z36.99' THEN 'Antenatal screening and other supervision of pregnancy'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z38' AND 'Z38.99' THEN 'Liveborn infants according to place of birth'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z39' AND 'Z39.99' THEN 'Postpartum care and examination'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z40' AND 'Z54.99' THEN 'Persons encountering health services for specific procedures and health care'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z31' AND 'Z33.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'Z37' AND 'Z37.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'Z55' AND 'Z99.99' THEN 'Persons encountering health services for other reasons'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U04' AND 'U04.99' THEN 'SARS'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.0' AND 'U07.0.99' THEN 'Vaping Disorder'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.1' AND 'U07.1.99' THEN 'COVID-19, virus identified'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.2' AND 'U07.2.99' THEN 'COVID-19, virus not identified'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U10' AND 'U10.99' THEN 'Multisystem inflammatory syndrome associated with COVID-19'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U11' AND 'U11.99' THEN 'Need for immunization against COVID-19'
                    ELSE lib_icd10s.icd10_desc
                    END,
                        CASE
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'A00' AND 'B99.99') THEN 'A00-B99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'C00' AND 'D48.99') THEN 'C00-D48'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'D50' AND 'D89.99') THEN 'D50-D89'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E00' AND 'E90.99') THEN 'E00-E90'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F01' AND 'F99.99') THEN 'F01-F99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G00' AND 'G98.99') THEN 'G00-G98'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H00' AND 'H59.99') THEN 'H00-H59'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H60' AND 'H95.99') THEN 'H60-H95'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I00' AND 'I99.99') THEN 'I00-I99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J00' AND 'J99.99') THEN 'J00-J99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K00' AND 'K93.99') THEN 'K00-K93'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L00' AND 'L99.99') THEN 'L00–L99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M00' AND 'M99.99') THEN 'M00–M99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N00' AND 'N99.99') THEN 'N00–N99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O00' AND 'O99.99') THEN 'O00–O99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P00' AND 'P96.99') THEN 'P00–P96'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q00' AND 'Q99.99') THEN 'Q00-Q99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S00' AND 'T98.99') THEN 'S00-T98'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Z00' AND 'Z99.99') THEN 'Z00-Z99'
                            WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'U00' AND 'U49.99') THEN 'U00-U49'

                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A00' AND 'A00.99' THEN 'A00'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A01' AND 'A01.99' THEN 'A01'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A03' AND 'A03.99' THEN 'A03'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A06' AND 'A06.99' THEN 'A06'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A09' AND 'A09.99' THEN 'A09'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A02' AND 'A02.99'
                          OR consult_notes_final_dxes.icd10_code BETWEEN 'A04' AND 'A05.99'
                          OR consult_notes_final_dxes.icd10_code BETWEEN 'A07' AND 'A08.99'
                        THEN 'A02, A04–A05, A07–A08'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A15' AND 'A16.99' THEN 'A15–A16'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A17' AND 'A19.99' THEN 'A17–A19'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A20' AND 'A20.99' THEN 'A20'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A23' AND 'A23.99' THEN 'A23'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A30' AND 'A30.99' THEN 'A30'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A33' AND 'A33.99' THEN 'A33'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A34' AND 'A35.99' THEN 'A34–A35'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A36' AND 'A36.99' THEN 'A36'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A37' AND 'A37.99' THEN 'A37'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A39' AND 'A39.99' THEN 'A39'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A40' AND 'A41.99' THEN 'A40–A41'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A21' AND 'A22.99'
                          OR consult_notes_final_dxes.icd10_code BETWEEN 'A24' AND 'A28.99'
                          OR consult_notes_final_dxes.icd10_code BETWEEN 'A31' AND 'A32.99'
                          OR consult_notes_final_dxes.icd10_code BETWEEN 'A38' AND 'A38.99'
                          OR consult_notes_final_dxes.icd10_code BETWEEN 'A42' AND 'A49.99'
                        THEN 'A21–A22, A24–A28, A31–A32, A38, A42–A49'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A50' AND 'A50.99' THEN 'A50'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A51' AND 'A51.99' THEN 'A51'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A52' AND 'A53.99' THEN 'A52–A53'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A54' AND 'A54.99' THEN 'A54'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A55' AND 'A56.99' THEN 'A55–A56'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A57' AND 'A64.99' THEN 'A57–A64'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A68' AND 'A68.99' THEN 'A68'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A71' AND 'A71.99' THEN 'A71'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A75' AND 'A75.99' THEN 'A75'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A80' AND 'A80.99' THEN 'A80'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A82' AND 'A82.99' THEN 'A82'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A83' AND 'A86.99' THEN 'A83–A86'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A95' AND 'A95.99' THEN 'A95'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A92' AND 'A94.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'A96' AND 'A99.99'
                        THEN 'A92–A94, A96–A99'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B00' AND 'B00.99' THEN 'B00'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B01' AND 'B02.99' THEN 'B01–B02'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B05' AND 'B05.99' THEN 'B05'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B06' AND 'B06.99' THEN 'B06'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B16' AND 'B16.99' THEN 'B16'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B15' AND 'B15.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B17' AND 'B19.99'
                        THEN 'B15, B17–B19'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B18' AND 'B19.99'
                        THEN 'B18–B19'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B20' AND 'B24.99'
                        THEN 'B20–B24'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B26' AND 'B26.99'
                        THEN 'B26'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A81' AND 'A81.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'A87' AND 'A89.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B03' AND 'B04.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B07' AND 'B09.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B25' AND 'B25.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B27' AND 'B34.99'
                        THEN 'A81, A87–A89, B03–B04, B07–B09, B25, B27–B34'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B35' AND 'B49.99' THEN 'B35–B49'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B50' AND 'B54.99' THEN 'B50–B54'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B55' AND 'B55.99' THEN 'B55'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B56' AND 'B57.99' THEN 'B56–B57'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B65' AND 'B65.99' THEN 'B65'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B66' AND 'B66.99' THEN 'B66'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B67' AND 'B67.99' THEN 'B67'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B72' AND 'B72.99' THEN 'B72'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B73' AND 'B73.99' THEN 'B73'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B74' AND 'B74.99' THEN 'B74'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B76' AND 'B76.99' THEN 'B76'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B68' AND 'B71.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B75' AND 'B75.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B77' AND 'B83.99'
                        THEN 'B68–B71, B75, B77–B83'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B90' AND 'B90.99' THEN 'B90'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B91' AND 'B91.99' THEN 'B91'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'B92' AND 'B92.99' THEN 'B92'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'A65' AND 'A67.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'A69' AND 'A70.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'A74' AND 'A74.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'A77' AND 'A79.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B58' AND 'B64.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B85' AND 'B89.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B94' AND 'B94.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'B99' AND 'B99.99'
                        THEN 'A65–A67, A69–A70, A74, A77–A79, B58–B64, B85–B89, B94, B99'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C00' AND 'C14.99' THEN 'C00–C14'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C15' AND 'C15.99' THEN 'C15'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C16' AND 'C16.99' THEN 'C16'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C18' AND 'C18.99' THEN 'C18'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C19' AND 'C21.99' THEN 'C19–C21'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C22' AND 'C22.99' THEN 'C22'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C25' AND 'C25.99' THEN 'C25'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C17' AND 'C17.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'C23' AND 'C24.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'C26' AND 'C26.99' THEN 'C17, C23–C24, C26'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C32' AND 'C32.99' THEN 'C32'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C33' AND 'C34.99' THEN 'C33–C34'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C30' AND 'C31.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'C37' AND 'C39.99' THEN 'C30–C31, C37–C39'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C40' AND 'C41.99' THEN 'C40–C41'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C43' AND 'C43.99' THEN 'C43'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C44' AND 'C44.99' THEN 'C44'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C45' AND 'C49.99' THEN 'C45–C49'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C50' AND 'C50.99' THEN 'C50'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C53' AND 'C53.99' THEN 'C53'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C54' AND 'C55.99' THEN 'C54–C55'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C51' AND 'C52.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'C56' AND 'C58.99' THEN 'C51–C52, C56–C58'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C61' AND 'C61.99' THEN 'C61'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C60' AND 'C60.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'C62' AND 'C63.99' THEN 'C60, C62–C63'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C67' AND 'C67.99' THEN 'C67'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C64' AND 'C66.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'C68' AND 'C68.99' THEN 'C64–C66, C68'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C69' AND 'C69.99' THEN 'C69'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C71' AND 'C71.99' THEN 'C71'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C70' AND 'C70.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'C72' AND 'C72.99' THEN 'C70, C72'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C73' AND 'C80.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'C97' AND 'C97.99' THEN 'C73–C80, C97'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C81' AND 'C81.99' THEN 'C81'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C82' AND 'C85.99' THEN 'C82–C85'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C91' AND 'C95.99' THEN 'C91–C95'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'C88' AND 'C90.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'C96' AND 'C96.99' THEN 'C88–C90, C96'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D06' AND 'D06.99' THEN 'D06'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D22' AND 'D23.99' THEN 'D22–D23'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D24' AND 'D24.99' THEN 'D24'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D25' AND 'D25.99' THEN 'D25'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D27' AND 'D27.99' THEN 'D27'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D30' AND 'D30.99' THEN 'D30'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D33' AND 'D33.99'THEN 'D33'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D00' AND 'D05.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'D07' AND 'D21.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'D26' AND 'D26.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'D28' AND 'D29.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'D31' AND 'D32.99'
                            OR consult_notes_final_dxes.icd10_code BETWEEN 'D34' AND 'D48.99'
                        THEN 'D00–D05, D07–D21, D26, D28–D29, D31–D32, D34–D48'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D50' AND 'D50.99' THEN 'D50'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D51' AND 'D64.99' THEN 'D51–D64'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D65' AND 'D77.99' THEN 'D65–D77'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'D80' AND 'D89.99' THEN 'D80–D89'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E00' AND 'E02.99' THEN 'E00–E02'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E05' AND 'E05.99' THEN 'E05'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E03' AND 'E04.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'E06' AND 'E07.99')
                        THEN 'E03–E04,E06–E07'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E10' AND 'E14.99' THEN 'E10–E14'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E40' AND 'E46.99' THEN 'E40–E46'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E50' AND 'E50.99' THEN 'E50'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E51' AND 'E56.99' THEN 'E51–E56'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E64' AND 'E64.99' THEN 'E64'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E66' AND 'E66.99' THEN 'E66'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'E86' AND 'E86.99' THEN 'E86'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'E15' AND 'E35.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'E58' AND 'E63.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'E65' AND 'E65.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'E67' AND 'E85.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'E87' AND 'E90.99')
                        THEN 'E15-E35,E58-E63,E65,E67-E85,E87-E90'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F00' AND 'F03.99') THEN 'F00-F03'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F10' AND 'F10.99') THEN 'F10'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F11' AND 'F19.99') THEN 'F11-F19'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F20' AND 'F29.99') THEN 'F20-F29'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F30' AND 'F39.99') THEN 'F30-F39'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F40' AND 'F48.99') THEN 'F40-F48'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F70' AND 'F79.99') THEN 'F70-F79'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'F04' AND 'F09.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'F50' AND 'F69.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'F80' AND 'F99.99') THEN 'F04-F09,F50-F69,F80-F99'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G00' AND 'G09.99') THEN 'G00-G09'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G20' AND 'G20.99') THEN 'G20'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G30' AND 'G30.99') THEN 'G30'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G35' AND 'G35.99') THEN 'G35'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G40' AND 'G41.99') THEN 'G40-G41'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G43' AND 'G44.99') THEN 'G43-G44'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G45' AND 'G45.99') THEN 'G45'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G50' AND 'G59.99') THEN 'G50-G59'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G80' AND 'G83.99') THEN 'G80-G83'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'G10' AND 'G14.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G21' AND 'G26.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G31' AND 'G32.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G36' AND 'G37.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G46' AND 'G47.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G60' AND 'G73.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'G90' AND 'G99.99') THEN 'G10-G14,G21-G26,G31-G32,G36-G37,G46-G47,G60-G73,G90-G99'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H00' AND 'H01.99') THEN 'H00-H01'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H10' AND 'H13.99') THEN 'H10-H13'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H15' AND 'H19.99') THEN 'H15-H19'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H25' AND 'H28.99') THEN 'H25-H28'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H33' AND 'H33.99') THEN 'H33'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H40' AND 'H42.99') THEN 'H40-H42'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H49' AND 'H50.99') THEN 'H49-H50'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H52' AND 'H52.99') THEN 'H52'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H54' AND 'H54.99') THEN 'H54'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H02' AND 'H06.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H20' AND 'H22.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H30' AND 'H32.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H34' AND 'H36.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H43' AND 'H48.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H51' AND 'H51.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H53' AND 'H53.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H55' AND 'H59.99') THEN 'H02-H06,H20-H22,H30-H32,H34-H36,H43-H48,H51,H53,H55-H59'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H65' AND 'H75.99') THEN 'H65-H75'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H90' AND 'H91.99') THEN 'H90-H91'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'H60' AND 'H62.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H80' AND 'H83.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'H92' AND 'H95.99') THEN 'H60-H62,H80-H83,H92-H95'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I00' AND 'I02.99') THEN 'I00-I02'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I05' AND 'I09.99') THEN 'I05-I09'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I10' AND 'I10.99') THEN 'I10'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I11' AND 'I15.99') THEN 'I11-I15'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I21' AND 'I22.99') THEN 'I21-I22'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I20' AND 'I20.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'I23' AND 'I25.99') THEN 'I20,I23-I25'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I26' AND 'I26') THEN 'I26'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I44' AND 'I49.99') THEN 'I44-I49'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I50' AND 'I50.99') THEN 'I50'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I27' AND 'I43.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'I51' AND 'I52.99') THEN 'I27-I43,I51-I52'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I60' AND 'I62.99') THEN 'I60-I62'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I63' AND 'I63.99') THEN 'I63'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I64' AND 'I64.99') THEN 'I64'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I65' AND 'I69.99') THEN 'I65-I69'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I70' AND 'I70.99') THEN 'I70'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I73' AND 'I73.99') THEN 'I73'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I74' AND 'I74.99') THEN 'I74'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I71' AND 'I72.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'I77' AND 'I79.99') THEN 'I71-I72,I77-I79'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I80' AND 'I82.99') THEN 'I80-I82'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I83' AND 'I83.99') THEN 'I83'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'I85' AND 'I99.99') THEN 'I85-I99'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J02' AND 'J03.99') THEN 'J02–J03'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J04' AND 'J04.99') THEN 'J04'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J00' AND 'J01.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'J05' AND 'J06.99') THEN 'J00–J01,J05–J06'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J09' AND 'J11.99') THEN 'J09–J11'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J12' AND 'J18.99') THEN 'J12–J18'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J20' AND 'J21.99') THEN 'J20–J21'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J32' AND 'J32.99') THEN 'J32'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J30' AND 'J31.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'J33' AND 'J34.99') THEN 'J30–J31,J33–J34'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J35' AND 'J35.99') THEN 'J35'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J36' AND 'J39.99') THEN 'J36–J39'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J40' AND 'J44.99') THEN 'J40–J44'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J45' AND 'J46.99') THEN 'J45–J46'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN'J47' AND 'J47.99') THEN 'J47'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J60' AND 'J65.99') THEN 'J60–J65'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'J22' AND 'J22.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'J66' AND 'J99.99') THEN 'J22,J66–J99'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K02' AND 'K02.99') THEN 'K02'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K00' AND 'K01.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'K03' AND 'K08.99') THEN 'K00–K01,K03–K08'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K09' AND 'K14.99') THEN 'K09–K14'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K25' AND 'K27.99') THEN 'K25–K27'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K29' AND 'K29.99') THEN 'K29'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K20' AND 'K23.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'K28' AND 'K28.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'K30' AND 'K31.99') THEN 'K20–K23,K28,K30–K31'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K35' AND 'K38.99') THEN 'K35–K38'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K40' AND 'K40.99') THEN 'K40'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K41' AND 'K46.99') THEN 'K41–K46'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K50' AND 'K51.99') THEN 'K50–K51'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K56' AND 'K56.99') THEN 'K56'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K57' AND 'K57.99') THEN 'K57'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K52' AND 'K55.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'K58' AND 'K67.99') THEN 'K52–K55,K58–K67'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K70' AND 'K70.99') THEN 'K70'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K71' AND 'K77.99') THEN 'K71–K77'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K80' AND 'K81.99') THEN 'K80–K81'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K85' AND 'K86.99') THEN 'K85–K86'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K64' AND 'K64.99') THEN 'K64'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'K82' AND 'K83.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'K87' AND 'K93.99') THEN 'K82–K83,K87–K93'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L00' AND 'L08.99') THEN 'L00–L08'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'L10' AND 'L99.99') THEN 'L10–L99'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M05' AND 'M14.99') THEN 'M05–M14'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M15' AND 'M19.99') THEN 'M15–M19'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M20' AND 'M21.99') THEN 'M20–M21'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M00' AND 'M03.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'M22' AND 'M25.99') THEN 'M00–M03, M22–M25'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M30' AND 'M36.99') THEN 'M30–M36'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M50' AND 'M51.99') THEN 'M50–M51'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M40' AND 'M49.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'M53' AND 'M54.99') THEN 'M40–M49, M53–M54'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M60' AND 'M79.99') THEN 'M60–M79'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M80' AND 'M85.99') THEN 'M80–M85'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M86' AND 'M86.99') THEN 'M86'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'M87' AND 'M99.99') THEN 'M87–M99'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N00' AND 'N01.99') THEN 'N00–N01'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N02' AND 'N08.99') THEN 'N02–N08'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N10' AND 'N16.99') THEN 'N10–N16'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N17' AND 'N19.99') THEN 'N17–N19'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N20' AND 'N23.99') THEN 'N20–N23'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N30' AND 'N30.99') THEN 'N30'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N25' AND 'N29.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N31' AND 'N39.99') THEN 'N25–N29, N31–N39'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N40' AND 'N40.99') THEN 'N40'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N41' AND 'N42.99') THEN 'N41–N42'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N43' AND 'N43.99') THEN 'N43'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N47' AND 'N47.99') THEN 'N47'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N44' AND 'N46.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N48' AND 'N51.99') THEN 'N44–N46, N48–N51'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N60' AND 'N64.99') THEN 'N60–N64'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N70' AND 'N70.99') THEN 'N70'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N72' AND 'N72.99') THEN 'N72'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N71' AND 'N71.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N73' AND 'N77.99') THEN 'N71, N73–N77'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N80' AND 'N80.99') THEN 'N80'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N81' AND 'N81.99') THEN 'N81'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N83' AND 'N83.99') THEN 'N83'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N91' AND 'N92.99') THEN 'N91–N92'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N95' AND 'N95.99') THEN 'N95'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N97' AND 'N97.99') THEN 'N97'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'N82' AND 'N82.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N84' AND 'N90.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N93' AND 'N94.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N96' AND 'N96.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'N98' AND 'N99.99') THEN 'N82, N84–N90, N93–N94, N96, N98–N99'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O03' AND 'O03.99') THEN 'O03'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O04' AND 'O04.99') THEN 'O04'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O00' AND 'O02.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O05' AND 'O08.99') THEN 'O00–O02, O05–O08'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O10' AND 'O16.99') THEN 'O10–O16'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O44' AND 'O46.99') THEN 'O44–O46'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O30' AND 'O43.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O47' AND 'O48.99') THEN 'O30–O43, O47–O48'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O64' AND 'O66.99') THEN 'O64–O66'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O72' AND '072.99') THEN 'O72'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O20' AND 'O29.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O60' AND 'O63.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O67' AND 'O71.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O73' AND 'O75.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'O81' AND 'O84.99') THEN 'O20–O29, O60–O63, O67–O71, O73–O75, O81–O84'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O80' AND 'O80.99') THEN 'O80'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'O85' AND 'O99.99') THEN 'O85–O99'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P00' AND 'P04.99') THEN 'P00–P04'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P05' AND 'P07.99') THEN 'P05–P07'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P10' AND 'P15.99') THEN 'P10–P15'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P20' AND 'P21.99') THEN 'P20–P21'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P22' AND 'P28.99') THEN 'P22–P28'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P35' AND 'P37.99') THEN 'P35–P37'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P38' AND 'P39.99') THEN 'P38–P39'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P55' AND 'P55.99') THEN 'P55'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'P08' AND 'P08.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'P29' AND 'P29.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'P50' AND 'P54.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'P56' AND 'P96.99') THEN 'P08, P29, P50–P54, P56–P96'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q05' AND 'Q05.99') THEN 'Q05'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q00' AND 'Q04.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q06' AND 'Q07.99') THEN 'Q00–Q04, Q06–Q07'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q20' AND 'Q28.99') THEN 'Q20-Q28'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q35' AND 'Q37.99') THEN 'Q35-Q37'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q41' AND 'Q41.99') THEN 'Q41'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q38' AND 'Q40.99')
                            OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q42' AND 'Q45.99') THEN 'Q38–Q40, Q42-Q45'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q53' AND 'Q53.99') THEN 'Q53'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q50' AND 'Q52.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q54' AND 'Q64.99') THEN 'Q50–Q52, Q54–Q64'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q65' AND 'Q65.99') THEN 'Q65'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q66' AND 'Q66.99') THEN 'Q66'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q67' AND 'Q79.99') THEN 'Q67–Q79'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q10' AND 'Q18.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q30' AND 'Q34.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'Q80' AND 'Q89.99') THEN 'Q10–Q18, Q30–Q34, Q80–Q89'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'Q90' AND 'Q99.99') THEN 'Q90–Q99'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R10' AND 'R10.99') THEN 'R10'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R50' AND 'R50.99') THEN 'R50'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R54' AND 'R54.99') THEN 'R54'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'R00' AND 'R09.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'R11' AND 'R49.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'R51' AND 'R53.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'R55' AND 'R99.99') THEN 'R00–R09, R11–R49, R51–R53, R55–R99'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S02' AND 'S02.99') THEN 'S02'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S12' AND 'S12.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S22' AND 'S22.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S32' AND 'S32.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T08' AND 'T08.99') THEN 'S12, S22, S32, T08'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S72' AND 'S72.99') THEN 'S72'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S42' AND 'S42.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S52' AND 'S52.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S62' AND 'S62.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S82' AND 'S82.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S92' AND 'S92.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T10' AND 'T10.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T12' AND 'T12.99') THEN 'S42, S52, S62, S82, S92, T10, T12'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T02' AND 'T02.99') THEN 'T02'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S03' AND 'S03.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S13' AND 'S13.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S23' AND 'S23.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S33' AND 'S33.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S43' AND 'S43.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S53' AND 'S53.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S63' AND 'S63.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S73' AND 'S73.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S83' AND 'S83.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S93' AND 'S93.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T03' AND 'T03.99') THEN 'S03, S13, S23, S33, S43, S53, S63, S73, S83, S93, T03'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S05' AND 'S05.99') THEN 'S05'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S06' AND 'S06.99') THEN 'S06'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S26' AND 'S27.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S36' AND 'S37.99') THEN 'S26–S27, S36–S37'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S07' AND 'S08.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S17' AND 'S18.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S28' AND 'S28.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S38' AND 'S38.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S47' AND 'S48.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S57' AND 'S58.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S67' AND 'S68.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S77' AND 'S78.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S87' AND 'S88.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S97' AND 'S98.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T04' AND 'T05.99') THEN 'S07–S08, S17–S18, S28, S38, S47–S48, S57–S58, S67–S68, S77–S78, S87–S88, S97–S98, T04–T05'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'S00' AND 'S01.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S04' AND 'S04.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S09' AND 'S11.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S14' AND 'S16.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S19' AND 'S21.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S24' AND 'S25.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S29' AND 'S31.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S34' AND 'S35.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S39' AND 'S41.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S44' AND 'S46.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S49' AND 'S51.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S54' AND 'S56.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S59' AND 'S61.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S64' AND 'S66.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S69' AND 'S71.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S74' AND 'S76.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S79' AND 'S81.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S84' AND 'S86.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S89' AND 'S91.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S94' AND 'S96.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'S99' AND 'S99.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T00' AND 'T01.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T06' AND 'T07.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T09' AND 'T09.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T11' AND 'T11.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T13' AND 'T14.99') THEN 'S00–S01, S04, S09–S11, S14–S16, S19–S21, S24–S25, S29–S31, S34–S35, S39–S41, S44–S46, S49–S51, S54–S56, S59–S61, S64–S66, S69–S71, S74–S76, S79–S81, S84–S86, S89–S91, S94–S96, S99, T00–T01, T06–T07, T09, T11, T13–T14'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T15' AND 'T19.99') THEN 'T15–T19'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T20' AND 'T32.99') THEN 'T20–T32'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T36' AND 'T50.99') THEN 'T36–T50'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T51' AND 'T65.99') THEN 'T51–T65'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T74' AND 'T74.99') THEN 'T74'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T33' AND 'T35.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T66' AND 'T73.99')
                          OR (consult_notes_final_dxes.icd10_code BETWEEN 'T75' AND 'T78.99') THEN 'T33–T35, T66–T73, T75–T78'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T79' AND 'T88.99') THEN 'T79–T88'
                        WHEN (consult_notes_final_dxes.icd10_code BETWEEN 'T90' AND 'T98.99') THEN 'T90–T98'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z00' AND 'Z13.99' THEN 'Z00–Z13'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z21' AND 'Z21.99' THEN 'Z21'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z20' AND 'Z20.99'
                        OR consult_notes_final_dxes.icd10_code BETWEEN 'Z22' AND 'Z29.99'THEN 'Z20, Z22–Z29'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z30' AND 'Z30.99' THEN 'Z30'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z34' AND 'Z36.99' THEN 'Z34–Z36'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z38' AND 'Z38.99' THEN 'Z38'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z39' AND 'Z39.99' THEN 'Z39'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z40' AND 'Z54.99' THEN 'Z40–Z54'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'Z31' AND 'Z33.99'
                        OR consult_notes_final_dxes.icd10_code BETWEEN 'Z37' AND 'Z37.99'
                        OR consult_notes_final_dxes.icd10_code BETWEEN 'Z55' AND 'Z99.99' THEN 'Z31–Z33, Z37, Z55–Z99'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U04' AND 'U04.99' THEN 'U04'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.0' AND 'U07.0.99' THEN 'U07.0'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.1' AND 'U07.1.99' THEN 'U07.1'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U07.2' AND 'U07.2.99' THEN 'U07.2'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U10' AND 'U10.99' THEN 'U10.9'
                        WHEN consult_notes_final_dxes.icd10_code BETWEEN 'U11' AND 'U11.99' THEN 'U11.9'
                    ELSE lib_icd10s.icd10_code
                    END
                "));
            });
    }
}
