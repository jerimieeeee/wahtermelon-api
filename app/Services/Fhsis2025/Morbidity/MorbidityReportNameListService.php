<?php

namespace App\Services\Fhsis2025\Morbidity;
use App\Services\ReportFilter\CategoryFilterService;

use Illuminate\Support\Facades\DB;

class MorbidityReportNameListService
{
    protected $categoryFilterService;

    public function __construct(CategoryFilterService $categoryFilterService)
    {
        $this->categoryFilterService = $categoryFilterService;
    }

    public function get_report_namelist($request)
    {
        $icd10Mappings = [
            'A00' => [['A00', 'A00.99']], // Cholera
            'A01' => [['A01', 'A01.99']], // Typhoid and paratyphoid fevers
            'A03' => [['A03', 'A03.99']], // Shigellosis
            'A06' => [['A06', 'A06.99']], // Amoebiasis
            'A09' => [['A09', 'A09.99']], // Diarrhea and gastroenteritis of presumed infectious origin
            'A02, A04-A05, A07-A08' => [
                ['A02', 'A02.99'],
                ['A04', 'A05.99'],
                ['A07', 'A08.99']
            ], // Other intestinal infectious diseases
            'A15-A16' => [['A15', 'A16.99']], // Respiratory tuberculosis
            'A17-A19' => [['A17', 'A19.99']], // Other tuberculosis
            'A20' => [['A20', 'A20.99']], // Plague
            'A23' => [['A23', 'A23.99']], // Brucellosis
            'A30' => [['A30', 'A30.99']], // Leprosy
            'A34-A35' => [['A34', 'A35.99']], // Other tetanus
            'A36' => [['A36', 'A36.99']], // Diphtheria
            'A37' => [['A37', 'A37.99']], // Whooping cough
            'A39' => [['A39', 'A39.99']], // Meningococcal infection
            'A40-A41' => [['A40', 'A41.99']], // Sepsis
            'A21-A22, A24-A28, A31-A32, A38, A42-A49' => [
                ['A21', 'A22.99'],
                ['A24', 'A28.99'],
                ['A31', 'A32.99'],
                ['A38', 'A38.99'],
                ['A42', 'A49.99']
            ], // Other bacterial diseases
            'A50' => [['A50', 'A50.99']], // Congenital syphilis
            'A51' => [['A51', 'A51.99']], // Early syphilis
            'A52-A53' => [['A52', 'A53.99']], // Other syphilis
            'A54' => [['A54', 'A54.99']], // Gonococcal infection
            'A55-A56' => [['A55', 'A56.99']], // Sexually transmitted chlamydial diseases
            'A57-A64' => [['A57', 'A64.99']], // Other sexual mode infections
            'A68' => [['A68', 'A68.99']], // Relapsing fevers
            'A71' => [['A71', 'A71.99']], // Trachoma
            'A75' => [['A75', 'A75.99']], // Typhus fever
            'A80' => [['A80', 'A80.99']], // Acute poliomyelitis
            'A82' => [['A82', 'A82.99']], // Rabies
            'A83-A86' => [['A83', 'A86.99']], // Viral encephalitis
            'A95' => [['A95', 'A95.99']], // Yellow fever
            'A92-A94, A96-A99' => [
                ['A92', 'A94.99'],
                ['A96', 'A99.99']
            ], // Other arthropod-borne viral fever and haemorrhagic fevers
            'B00' => [['B00', 'B00.99']], // Herpesviral infections
            'B01-B02' => [['B01', 'B02.99']], // Varicella and zoster
            'B05' => [['B05', 'B05.99']], // Measles
            'B06' => [['B06', 'B06.99']], // Rubella
            'B15, B17-B19' => [
                ['B15', 'B15.99'],
                ['B17', 'B19.99']
            ], // Other viral hepatitis
            'B20-B24' => [['B20', 'B24.99']], // Human immunodeficiency virus [HIV] disease
            'B26' => [['B26', 'B26.99']], // Mumps
            'A81, A87-A89, B03-B04, B07-B09, B25, B27-B34' => [
                ['A81', 'A81.99'],
                ['A87', 'A89.99'],
                ['B03', 'B04.99'],
                ['B07', 'B09.99'],
                ['B25', 'B25.99'],
                ['B27', 'B34.99'],
            ], // Other viral diseases
            'B35-B49' => [['B35', 'B49.99']], // Mycoses
            'B50-B54' => [['B50', 'B54.99']], // Malaria
            'B55' => [['B55', 'B55.99']], // Leishmaniasis
            'B56-B57' => [['B56', 'B57.99']], // Trypanosomiasis
            'B65' => [['B65', 'B65.99']], // Schistosomiasis
            'B66' => [['B66', 'B66.99']], // Other fluke infections
            'B67' => [['B67', 'B67.99']], // Echinococcosis
            'B72' => [['B72', 'B72.99']], // Dracunculiasis
            'B73' => [['B73', 'B73.99']], // Onchocerciasis
            'B74' => [['B74', 'B74.99']], // Filariasis
            'B76' => [['B76', 'B76.99']], // Hookworm diseases
            'B68-B71, B75, B77-B83' => [
                ['B68', 'B71.99'],
                ['B75', 'B75.99'],
                ['B77', 'B83.99']
            ], // Other helminthiases
            'B90' => [['B90', 'B90.99']], // Sequelae of tuberculosis
            'B91' => [['B91', 'B91.99']], // Sequelae of poliomyelitis
            'B92' => [['B92', 'B92.99']], // Sequelae of leprosy
            'A65-A67, A69-A70, A74, A77-A79, B58-B64, B85-B89, B94, B99' => [
                ['A65', 'A67.99'],
                ['A69', 'A70.99'],
                ['A74', 'A74.99'],
                ['A77', 'A79.99'],
                ['B58', 'B64.99'],
                ['B85', 'B89.99'],
                ['B94', 'B94.99'],
                ['B99', 'B99.99']
            ], // Other infectious and parasitic diseases
            'C00-C14' => [['C00', 'C14.99']], // Malignant neoplasm of lip, oral cavity and pharynx
            'C15' => [['C15', 'C15.99']], // Malignant neoplasm of oesophagus
            'C16' => [['C16', 'C16.99']], // Malignant neoplasm of stomach
            'C18' => [['C18', 'C18.99']], // Malignant neoplasm of colon
            'C19-C21' => [['C19', 'C21.99']], // Malignant neoplasm of rectosigmoid junction, rectum, anus and anal canal
            'C22' => [['C22', 'C22.99']], // Malignant neoplasm of liver and intrahepatic bile ducts
            'C25' => [['C25', 'C25.99']], // Malignant neoplasm of pancreas
            'C17, C23-C24, C26' => [
                ['C17', 'C17.99'],
                ['C23', 'C24.99'],
                ['C26', 'C26.99']
            ], // Other malignant neoplasms of digestive organs
            'C32' => [['C32', 'C32.99']], // Malignant neoplasms of larynx
            'C33-C34' => [['C33', 'C34.99']], // Malignant neoplasm of trachea, bronchus and lung
            'C30-C31, C37-C39' => [
                ['C30', 'C31.99'],
                ['C37', 'C39.99']
            ], // Other malignant neoplasms of respiratory and intrathoracic organs
            'C40-C41' => [['C40', 'C41.99']], // Malignant neoplasm of bone and articular cartilage
            'C43' => [['C43', 'C43.99']], // Malignant melanoma of skin
            'C44' => [['C44', 'C44.99']], // Other malignant neoplasms of skin
            'C45-C49' => [['C45', 'C49.99']], // Malignant neoplasms of mesothelial and soft tissue
            'C50' => [['C50', 'C50.99']], // Malignant neoplasm of breast
            'C53' => [['C53', 'C53.99']], // Malignant neoplasm of cervix uteri
            'C54-C55' => [['C54', 'C55.99']], // Malignant neoplasm of other and unspecified parts of uterus
            'C51-C52, C56-C58' => [
                ['C51', 'C52.99'],
                ['C56', 'C58.99']
            ], // Other malignant neoplasms of female genital organs
            'C61' => [['C61', 'C61.99']], // Malignant neoplasm of prostate
            'C60, C62-C63' => [
                ['C60', 'C60.99'],
                ['C62', 'C63.99']
            ], // Other malignant neoplasms of male genital organs
            'C67' => [['C67', 'C67.99']], // Malignant neoplasm of bladder
            'C64' => [
                ['C64', 'C66.99'],
                ['C68', 'C68.99']
            ], // Other malignant neoplasms of urinary tract
            'C69' => [['C69', 'C69.99']], // Malignant neoplasm of eye and adnexa
            'C71' => [['C71', 'C71.99']], // Malignant neoplasm of brain
            'C70, C72' => [
                ['C70', 'C70.99'],
                ['C72', 'C72.99']
            ], // Malignant neoplasm of other parts of central nervous system
            'C73-C80, C97' => [
                ['C73', 'C80.99'],
                ['C97', 'C97.99']
            ], // Malignant neoplasm of other, ill-defined, secondary, unspecified, and multiple sites
            'C81' => [['C81', 'C81.99']], // Hodgkin disease
            'C82-C85' => [['C82', 'C85.99']], // Non-Hodgkin lymphoma
            'C91-C95' => [['C91', 'C95.99']], // Leukaemia
            'C88-C90, C96' => [
                ['C88', 'C90.99'],
                ['C96', 'C96.99']
            ], // Other malignant neoplasms of lymphoid, hematopoietic, and related tissue
            'D06' => [['D06', 'D06.99']], // Carcinoma in situ of cervix uteri
            'D22-D23' => [['D22', 'D23.99']], // Benign neoplasm of skin
            'D24' => [['D24', 'D24.99']], // Benign neoplasm of breast
            'D25' => [['D25', 'D25.99']], // Leiomyoma of uterus
            'D27' => [['D27', 'D27.99']], // Benign neoplasm of ovary
            'D30' => [['D30', 'D30.99']], // Benign neoplasm of urinary organs
            'D33' => [['D33', 'D33.99']], // Benign neoplasm of brain and other parts of central nervous system
            'D00-D05, D07-D21, D26, D28-D29, D31-D32, D34-D48' => [
                ['D00', 'D05.99'],
                ['D07', 'D21.99'],
                ['D26', 'D26.99'],
                ['D28', 'D29.99'],
                ['D31', 'D32.99'],
                ['D34', 'D48.99']
            ], // Other in situ and benign neoplasms and neoplasms of uncertain and unknown behavior
            'D50' => [['D50', 'D50.99']], // Iron deficiency anemia
            'D51-D64' => [['D51', 'D64.99']], // Other anemias
            'D65-D77' => [['D65', 'D77.99']], // Haemorrhagic conditions and other diseases of blood and blood-forming organs
            'D80-D89' => [['D80', 'D89.99']], // Certain disorders involving the immune mechanism
            'E00-E02' => [['E00', 'E02.99']], // Iodine-deficiency-related thyroid disorders
            'E05' => [['E05', 'E05.99']], // Thyrotoxicosis
            'E03-E04,E06-E07' => [
                ['E03', 'E04.99'],
                ['E06', 'E07.99']
            ], // Other disorders of thyroid
            'E10-E14' => [['E10', 'E14.99']], // Diabetes mellitus
            'E40-E46' => [['E40', 'E46.99']], // Malnutrition
            'E50' => [['E50', 'E50.99']], // Vitamin A deficiency
            'E51-E56' => [['E51', 'E56.99']], // Other vitamin deficiencies
            'E64' => [['E64', 'E64.99']], // Sequelae of malnutrition and other nutritional deficiencies
            'E66' => [['E66', 'E66.99']], // Obesity
            'E86' => [['E86', 'E86.99']], // Volume depletion
            'E15-E35,E58-E63,E65,E67-E85,E87-E90' => [
                ['E15', 'E35.99'],
                ['E58', 'E63.99'],
                ['E65', 'E65.99'],
                ['E67', 'E85.99'],
                ['E87', 'E90.99']
            ], // Other endocrine, nutritional and metabolic disorders
            'F00-F03' => [['F00', 'F03.99']], // Dementia
            'F10' => [['F10', 'F10.99']], // Mental and behavioral disorders due to use of alcohol
            'F11' => [['F11', 'F19.99']], // Mental and behavioral disorders due to other psychoactive substance use
            'F20-F29' => [['F20', 'F29.99']], // Schizophrenia, schizotypal, and delusional disorders
            'F30-F39' => [['F30', 'F39.99']], // Mood [affective] disorders
            'F40-F48' => [['F40', 'F48.99']], // Neurotic, stress-related, and somatoform disorders
            'F70-F79' => [['F70', 'F79.99']], // Mental retardation
            'F04-F09,F50-F69,F80-F99' => [
                ['F04', 'F09.99'],
                ['F50', 'F69.99'],
                ['F80', 'F99.99']
            ], // Other mental and behavioural disorders
            'G00-G09' => [['G00', 'G09.99']], // Inflammatory diseases of the central nervous system
            'G20' => [['G20', 'G20.99']], // Parkinson disease
            'G30' => [['G30', 'G30.99']], // Alzheimer disease
            'G35' => [['G35', 'G35.99']], // Multiple sclerosis
            'G40-G41' => [['G40', 'G41.99']], // Epilepsy
            'G43-G44' => [['G43', 'G44.99']], // Migraine and other headache syndromes
            'G45' => [['G45', 'G45.99']], // Transient cerebral ischaemic attacks and related syndromes
            'G50-G59' => [['G50', 'G59.99']], // Nerve, nerve root and plexus disorders
            'G80-G83' => [['G80', 'G83.99']], // Cerebral palsy and other paralytic syndromes
            'G10-G14,G21-G26,G31-G32,G36-G37,G46-G47,G60-G73,G90-G99' => [
                ['G10', 'G14.99'],
                ['G21', 'G26.99'],
                ['G31', 'G32.99'],
                ['G36', 'G37.99'],
                ['G46', 'G47.99'],
                ['G60', 'G73.99'],
                ['G90', 'G99.99']
            ], // Other diseases of the nervous system
            'H00' => [['H00', 'H01.99']], // Inflammation of eyelid
            'H10-H13' => [['H10', 'H13.99']], // Conjunctivitis and other disorders of conjunctiva
            'H15-H19' => [['H15', 'H19.99']], // Keratitis and other disorders of sclera and cornea
            'H25-H28' => [['H25', 'H28.99']], // Cataract and other disorders of lens
            'H33' => [['H33', 'H33.99']], // Retinal detachments and breaks
            'H40-H42' => [['H40', 'H42.99']], // Glaucoma
            'H49-H50' => [['H49', 'H50.99']], // Strabismus
            'H52' => [['H52', 'H52.99']], // Disorders of refraction and accommodation
            'H54' => [['H54', 'H54.99']], // Blindness and low vision
            'H02-H06,H20-H22,H30-H32,H34-H36,H43-H48,H51,H53,H55-H59' => [
                ['H02', 'H06.99'],
                ['H20', 'H22.99'],
                ['H30', 'H32.99'],
                ['H34', 'H36.99'],
                ['H43', 'H48.99'],
                ['H51', 'H51.99'],
                ['H53', 'H53.99'],
                ['H55', 'H59.99']
            ], // Other diseases of the eye and adnexa
            'H65-H75' => [['H65', 'H75.99']], // Otitis media and other disorders of middle ear and mastoid
            'H90-H91' => [['H90', 'H91.99']], // Hearing loss
            'H60-H62,H80-H83,H92-H95' => [
                ['H60', 'H62.99'],
                ['H80', 'H83.99'],
                ['H92', 'H95.99']
            ], // Other diseases of the ear and mastoid process
            'I00-I02' => [['I00', 'I02.99']], // Acute rheumatic fever
            'I05-I09' => [['I05', 'I09.99']], // Chronic rheumatic heart disease
            'I10' => [['I10', 'I10.99']], // Essential (primary) hypertension
            'I11-I15' => [['I11', 'I15.99']], // Other hypertensive diseases
            'I21-I22' => [['I21', 'I22.99']], // Acute myocardial infarction
            'I20,I23-I25' => [
                ['I20', 'I20.99'],
                ['I23', 'I25.99']
            ], // Other ischaemic heart diseases
            'I26' => [['I26', 'I26.99']], // Pulmonary embolism
            'I44-I49' => [['I44', 'I49.99']], // Conduction disorders and cardiac arrhythmias
            'I50' => [['I50', 'I50.99']], // Heart failure
            'I27-I43,I51-I52' => [
                ['I27', 'I43.99'],
                ['I51', 'I52.99']
            ], // Other heart diseases
            'I60-I62' => [['I60', 'I62.99']], // Intracranial haemorrhage
            'I63' => [['I63', 'I63.99']], // Cerebral infarction
            'I64' => [['I64', 'I64.99']], // Stroke, not specified as haemorrhage or infarction
            'I65-I69' => [['I65', 'I69.99']], // Other cerebrovascular diseases
            'I70' => [['I70', 'I70.99']], // Atherosclerosis
            'I73' => [['I73', 'I73.99']], // Other peripheral vascular diseases
            'I74' => [['I74', 'I74.99']], // Arterial embolism and thrombosis
            'I71-I72, I77-I79' => [
                ['I71', 'I72.99'],
                ['I77', 'I79.99']
            ], // Other diseases of arteries, arterioles and capillaries
            'I80-I82' => [['I80', 'I82.99']], // Phlebitis, thrombophlebitis, venous embolism and thrombosis
            'I83' => [['I83', 'I83.99']], // Varicose veins of lower extremities
            'I85-I99' => [['I85', 'I99.99']], // Other diseases of the circulatory system
            'J02-J03' => [['J02', 'J03.99']], // Acute pharyngitis and acute tonsillitis
            'J04' => [['J04', 'J04.99']], // Acute laryngitis and tracheitis
            'J00–J01, J05–J06' => [
                ['J00', 'J01.99'],
                ['J05', 'J06.99']
            ], // Other acute upper respiratory infections
            'J09-J11' => [['J09', 'J11.99']], // Influenza
            'J12-J18' => [['J12', 'J18.99']], // Pneumonia
            'J20-J21' => [['J20', 'J21.99']], // Acute bronchitis and acute bronchiolitis
            'J32' => [['J32', 'J32.99']], // Chronic sinusitis
            'J30–J31, J33–J34' => [
                ['J30', 'J31.99'],
                ['J33', 'J34.99']
            ], // Other diseases of nose and nasal sinuses
            'J35' => [['J35', 'J35.99']], // Chronic disease of tonsils and adenoids
            'J36-J39' => [['J36', 'J39.99']], // Other diseases of upper respiratory tract
            'J40-J44' => [['J40', 'J44.99']], // Bronchitis, emphysema and other chronic obstructive pulmonary diseases
            'J45-J46' => [['J45', 'J46.99']], // Asthma
            'J47' => [['J47', 'J47.99']], // Bronchiectasis
            'J60-J65' => [['J60', 'J65.99']], // Pneumoconiosis
            'J22,J66-J99' => [
                ['J22', 'J22.99'],
                ['J66', 'J99.99']
            ], // Other diseases of the respiratory system
            'K02' => [['K02', 'K02.99']], // Dental caries
            'K00-K01,K03-K08' => [
                ['K00', 'K01.99'],
                ['K03', 'K08.99']
            ], // Other disorders of teeth and supporting structures
            'K09-K14' => [['K09', 'K14.99']], // Other diseases of the oral cavity, salivary glands and jaws
            'K25-K27' => [['K25', 'K27.99']], // Gastric and duodenal ulcer
            'K29' => [['K29', 'K29.99']], // Gastritis and duodenitis
            'K20-K23,K28,K30-K31' => [
                ['K20', 'K23.99'],
                ['K28', 'K28.99'],
                ['K30', 'K31.99']
            ], // Other diseases of oesophagus, stomach and duodenum
            'K35-K38' => [['K35', 'K38.99']], // Diseases of appendix
            'K40' => [['K40', 'K40.99']], // Inguinal hernia
            'K41-K46' => [['K41', 'K46.99']], // Other hernia
            'K50-K51' => [['K50', 'K51.99']], // Crohn disease and ulcerative colitis
            'K56' => [['K56', 'K56.99']], // Paralytic ileus and intestinal obstruction without hernia
            'K57' => [['K57', 'K57.99']], // Diverticular disease of intestine
            'K52-K55,K58-K67' => [
                ['K52', 'K55.99'],
                ['K58', 'K67.99']
            ], // Other diseases of intestines and peritoneum
            'K70' => [['K70', 'K70.99']], // Alcoholic liver disease
            'K71-K77' => [['K71', 'K77.99']], // Other diseases of liver
            'K80-K81' => [['K80', 'K81.99']], // Cholelithiasis and cholecystitis
            'K85-K86' => [['K85', 'K86.99']], // Acute pancreatitis and other diseases of the pancreas
            'K64' => [['K64', 'K64.99']], // Hemorrhoids
            'K82-K83,K87-K93' => [
                ['K82', 'K83.99'],
                ['K87', 'K93.99']
            ], // Other diseases of the digestive system
            'L00-L08' => [['L00', 'L08.99']], // Infections of the skin and subcutaneous tissue
            'L10-L99' => [['L10', 'L99.99']], // Other diseases of the skin and subcutaneous tissue
            'M05-M14' => [['M05', 'M14.99']], // Rheumatoid arthritis and other inflammatory polyarthropathies
            'M15-M19' => [['M15', 'M19.99']], // Arthrosis
            'M20-M21' => [['M20', 'M21.99']], // Acquired deformities of limbs
            'M00-M03, M22-M25' => [
                ['M00', 'M03.99'],
                ['M22', 'M25.99']
            ], // Other disorders of joints
            'M30-M36' => [['M30', 'M36.99']], // Systemic connective tissue disorders
            'M50-M51' => [['M50', 'M51.99']], // Cervical and other intervertebral disc disorders
            'M40-M49, M53-M54' => [
                ['M40', 'M49.99'],
                ['M53', 'M54.99']
            ], // Other dorsopathies
            'M60-M79' => [['M60', 'M79.99']], // Soft tissue disorders
            'M80-M85' => [['M80', 'M85.99']], // Disorders of bone density and structure
            'M86' => [['M86', 'M86.99']], // Osteomyelitis
            'M87-M99' => [['M87', 'M99.99']], // Other diseases of the musculoskeletal system and connective tissue
            'N00-N01' => [['N00', 'N01.99']], // Acute and rapidly progressive nephritic syndromes
            'N02-N08' => [['N02', 'N08.99']], // Other glomerular diseases
            'N10-N16' => [['N10', 'N16.99']], // Renal tubulo–interstitial diseases
            'N17-N19' => [['N17', 'N19.99']], // Renal failure
            'N20-N23' => [['N20', 'N23.99']], // Urolithiasis
            'N30' => [['N30', 'N30.99']], // Cystitis
            'N25-N29, N31-N39' => [
                ['N25', 'N29.99'],
                ['N31', 'N39.99']
            ], // Other diseases of the urinary system
            'N40' => [['N40', 'N40.99']], // Hyperplasia of prostate
            'N41-N42' => [['N41', 'N42.99']], // Other disorders of prostate
            'N43' => [['N43', 'N43.99']], // Hydrocele and spermatocele
            'N47' => [['N47', 'N47.99']], // Redundant prepuce, phimosis and paraphimosis
            'N44–N46, N48–N51' => [
                ['N44', 'N46.99'],
                ['N48', 'N51.99']
            ], // Other diseases of male genital organs
            'N60-N64' => [['N60', 'N64.99']], // Disorders of the breast
            'N70' => [['N70', 'N70.99']], // Salpingitis and oophoritis
            'N72' => [['N72', 'N72.99']], // Inflammatory disease of cervix uteri
            'N71, N73–N77' => [
                ['N71', 'N71.99'],
                ['N73', 'N77.99']
            ], // Other inflammatory diseases of female pelvic organs
            'N80' => [['N80', 'N80.99']], // Endometriosis
            'N81' => [['N81', 'N81.99']], // Female genital prolapse
            'N83' => [['N83', 'N83.99']], // Noninflammatory disorders of ovary, fallopian tube and broad ligament
            'N91-N92' => [['N91', 'N92.99']], // Disorders of menstruation
            'N95' => [['N95', 'N95.99']], // Menopausal and other perimenopausal disorders
            'N97' => [['N97', 'N97.99']], // Female infertility
            'N82, N84-N90, N93-N94, N96, N98-N99' => [
                ['N82', 'N82.99'],
                ['N84', 'N90.99'],
                ['N93', 'N94.99'],
                ['N96', 'N96.99'],
                ['N98', 'N99.99']
            ], // Other disorders of genitourinary tract
            'O03' => [['O03', 'O03.99']], // Spontaneous abortion
            'O04' => [['O04', 'O04.99']], // Medical abortion
            'O00-O02, O05-O08' => [
                ['O00', 'O02.99'],
                ['O05', 'O08.99']
            ], // Other pregnancies with abortive outcome
            'O10-O16' => [['O10', 'O16.99']], // Oedema, proteinuria and hypertensive disorders in pregnancy, childbirth and the puerperium
            'O44-O46' => [['O44', 'O46.99']], // Placenta previa, premature separation of placenta and antepartum haemorrhage
            'O30–O43, O47–O48' => [
                ['O30', 'O43.99'],
                ['O47', 'O48.99']
            ], // Other maternal care related to fetus and amniotic cavity and possible delivery problems
            'O64-O66' => [['O64', 'O66.99']], // Obstructed labour
            'O72' => [['O72', 'O72.99']], // Postpartum haemorrhage
            'O20-O29, O60-O63, O67-O71, O73-O75, O81-O84' => [
                ['O20', 'O29.99'],
                ['O60', 'O63.99'],
                ['O67', 'O71.99'],
                ['O73', 'O75.99'],
                ['O81', 'O84.99']
            ], // Other complications of pregnancy and delivery
            'O80' => [['O80', 'O80.99']], // Single spontaneous delivery
            'O85-O99' => [['O85', 'O99.99']], // Complications predominantly related to the puerperium and other obstetric conditions, not elsewhere classified
            'P00-P04' => [['P00', 'P04.99']], // Fetus and newborn affected by maternal factors and by complications of pregnancy, labour and delivery
            'P05-P07' => [['P05', 'P07.99']], // Slow fetal growth, fetal malnutrition and disorders related to short gestation and low birth weight
            'P10-P15' => [['P10', 'P15.99']], // Birth trauma
            'P20-P21' => [['P20', 'P21.99']], // Intrauterine hypoxia and birth asphyxia
            'P22-P28' => [['P22', 'P28.99']], // Other respiratory disorders originating in the perinatal period
            'P35-P37' => [['P35', 'P37.99']], // Congenital infectious and parasitic diseases
            'P38-P39' => [['P38', 'P39.99']], // Other infections specific to the perinatal period
            'P55-P55' => [['P55', 'P55.99']], // Haemolytic disease of fetus and newborn
            'P08, P29, P50-P54, P56-P96' => [
                ['P08', 'P08.99'],
                ['P29', 'P29.99'],
                ['P50', 'P54.99'],
                ['P56', 'P96.99']
            ], // Other conditions originating in the perinatal period
            'Q05' => [['Q05', 'Q05.99']], // Spina bifida
            'Q00–Q04, Q06–Q07' => [
                ['Q00', 'Q04.99'],
                ['Q06', 'Q07.99']
            ], // Other congenital malformations of the nervous system
            'Q20-Q28' => [['Q20', 'Q28.99']], // Congenital malformations of the circulatory system
            'Q35-Q37' => [['Q35', 'Q37.99']], // Cleft lip and cleft palate
            'Q41' => [['Q41', 'Q41.99']], // Absence, atresia and stenosis of small intestine
            'Q38–Q40, Q42–Q45' => [
                ['Q38', 'Q40.99'],
                ['Q42', 'Q45.99']
            ], // Other congenital malformations of the digestive system
            'Q53' => [['Q53', 'Q53.99']], // Undescended testicle
            'Q50-Q52, Q54-Q64' => [
                ['Q50', 'Q52.99'],
                ['Q54', 'Q64.99']
            ], // Other malformations of the genitourinary system
            'Q65' => [['Q65', 'Q65.99']], // Congenital deformities of hip
            'Q66' => [['Q66', 'Q66.99']], // Congenital deformities of feet
            'Q67-Q79' => [['Q67', 'Q79.99']], // Other congenital malformations and deformities of the musculoskeletal system
            'Q10-Q18, Q30-Q34, Q80-Q89' => [
                ['Q10', 'Q18.99'],
                ['Q30', 'Q34.99'],
                ['Q80', 'Q89.99']
            ], // Other congenital malformations
            'Q90-Q99' => [['Q90', 'Q99.99']], // Chromosomal abnormalities, not elsewhere classified
            'R10' => [['R10', 'R10.99']], // Abdominal and pelvic pain
            'R50' => [['R50', 'R50.99']], // Fever of unknown origin
            'R54' => [['R54', 'R54.99']], // Senility
            'R00-R09, R11-R49, R51-R53, R55-R99' => [
                ['R00', 'R09.99'],
                ['R11', 'R49.99'],
                ['R51', 'R53.99'],
                ['R55', 'R99.99']
            ], // Other symptoms, signs and abnormal clinical and laboratory findings, not elsewhere classified

            'S02' => [['S02', 'S02.99']], // Fracture of skull and facial bones
            'S12, S22, S32, T08' => [
                ['S12', 'S12.99'],
                ['S22', 'S22.99'],
                ['S32', 'S32.99'],
                ['T08', 'T08.99']
            ], // Fracture of neck, thorax or pelvis
            'S72' => [['S72', 'S72.99']], // Fracture of femur
            'S42, S52, S62, S82, S92, T10, T12' => [
                ['S42', 'S42.99'],
                ['S52', 'S52.99'],
                ['S62', 'S62.99'],
                ['S82', 'S82.99'],
                ['S92', 'S92.99'],
                ['T10', 'T10.99'],
                ['T12', 'T12.99']
            ], // Fractures of other limb bones
            'T02' => [['T02', 'T02.99']], // Fractures involving multiple body regions
            'S03, S13, S23, S33, S43, S53, S63, S73, S83, S93, T03' => [
                ['S03', 'S03.99'],
                ['S13', 'S13.99'],
                ['S23', 'S23.99'],
                ['S33', 'S33.99'],
                ['S43', 'S43.99'],
                ['S53', 'S53.99'],
                ['S63', 'S63.99'],
                ['S73', 'S73.99'],
                ['S83', 'S83.99'],
                ['S93', 'S93.99'],
                ['T03', 'T03.99']
            ], // Dislocations, sprains and strains of specified and multiple body regions
            'S05' => [['S05', 'S05.99']], // Injury of eye and orbit
            'S06' => [['S06', 'S06.99']], // Intracranial injury
            'S26–S27, S36–S37' => [
                ['S26', 'S27.99'],
                ['S36', 'S37.99']
            ], // Injury of other internal organs
            'S07-S08, S17-S18, S28, S38, S47-S48, S57-S58, S67-S68, S77-S78, S87-S88, S97-S98, T04-T05' => [
                ['S07', 'S08.99'],
                ['S17', 'S18.99'],
                ['S28', 'S28.99'],
                ['S38', 'S38.99'],
                ['S47', 'S48.99'],
                ['S57', 'S58.99'],
                ['S67', 'S68.99'],
                ['S77', 'S78.99'],
                ['S87', 'S88.99'],
                ['S97', 'S98.99'],
                ['T04', 'T05.99']
            ], // Crushing injuries and traumatic amputations
            'S00-S01, S04, S09-S11, S14-S16, S19-S21, S24-S25, S29-S31, S34-S35, S39-S41, S44-S46, S49-S51, S54-S56, S59-S61, S64-S66, S69-S71, S74-S76, S79-S81, S84-S86, S89-S91, S94-S96, S99, T00-T01, T06-T07, T09, T11, T13-T14' => [
                ['S00', 'S01.99'],
                ['S04', 'S04.99'],
                ['S09', 'S11.99'],
                ['S14', 'S16.99'],
                ['S19', 'S21.99'],
                ['S24', 'S25.99'],
                ['S29', 'S31.99'],
                ['S34', 'S35.99'],
                ['S39', 'S41.99'],
                ['S44', 'S46.99'],
                ['S49', 'S51.99'],
                ['S54', 'S56.99'],
                ['S59', 'S61.99'],
                ['S64', 'S66.99'],
                ['S69', 'S71.99'],
                ['S74', 'S76.99'],
                ['S79', 'S81.99'],
                ['S84', 'S86.99'],
                ['S89', 'S91.99'],
                ['S94', 'S96.99'],
                ['S99', 'S99.99'],
                ['T00', 'T01.99'],
                ['T06', 'T07.99'],
                ['T09', 'T09.99'],
                ['T11', 'T11.99'],
                ['T13', 'T14.99']
            ], // Other injuries of specified, unspecified and multiple body regions
            'T15-T19' => [['T15', 'T19.99']], // Effects of foreign body entering through natural orifice
            'T20-T32' => [['T20', 'T32.99']], // Burns and corrosions
            'T36-T50' => [['T36', 'T50.99']], // Poisoning by drugs and biological substances
            'T51-T65' => [['T51', 'T65.99']], // Toxic effects of substances chiefly nonmedicinal as to source
            'T74' => [['T74', 'T74.99']], // Maltreatment syndromes
            'T33–T35, T66–T73, T75–T78' => [
                ['T33', 'T35.99'],
                ['T66', 'T73.99'],
                ['T75', 'T78.99']
            ], // Other and unspecified effects of external causes
            'T79-T88' => [['T79', 'T88.99']], // Certain early complications of trauma and complications of surgical and medical care
            'T90-T98' => [['T90', 'T98.99']], // Sequelae of injuries, poisoning and of other consequences of external causes
            'Z00–Z13' => [['Z00', 'Z13.99']], // Persons encountering health services for examination and investigation
            'Z21' => [['Z21', 'Z21.99']], // Asymptomatic human immunodeficiency virus [HIV] infection status
            'Z20, Z22–Z29' => [
                ['Z20', 'Z20.99'],
                ['Z22', 'Z29.99']
            ], // Other persons with potential health hazards related to communicable disease
            'Z30' => [['Z30', 'Z30.99']], // Contraceptive management
            'Z34-Z36' => [['Z34', 'Z36.99']], // Antenatal screening and other supervision of pregnancy
            'Z38' => [['Z38', 'Z38.99']], // Liveborn infants according to place of birth
            'Z39' => [['Z39', 'Z39.99']], // Postpartum care and examination
            'Z40-Z54' => [['Z40', 'Z54.99']], // Persons encountering health services for specific procedures and health care
            'Z31–Z33, Z37, Z55–Z99' => [
                ['Z31', 'Z33.99'],
                ['Z37', 'Z37.99'],
                ['Z55', 'Z99.99']
            ], // Persons encountering health services for other reasons
            'U04' => [['U04', 'U04.99']], // SARS
            'U07.0' => [['U07.0', 'U07.0.99']], // Vaping Disorder
            'U07.1' => [['U07.1', 'U07.1.99']], // COVID-19, virus identified
            'U07.2' => [['U07.2', 'U07.2.99']], // COVID-19, virus not identified
            'U10.9' => [['U10.9', 'U10.9.99']], // Multisystem inflammatory syndrome associated with COVID-19
            'U11.9' => [['U11.9', 'U11.9.99']], // Need for immunization against COVID-19
        ];

        return DB::table('patients')
            ->selectRaw("
            patients.id AS patient_id,
            CONCAT(patients.last_name, ',', ' ', patients.first_name, ', ', patients.middle_name) AS name,
            patients.last_name,
            patients.first_name,
            patients.middle_name,
            patients.birthdate,
            consults.consult_date,
            consult_notes_final_dxes.icd10_code,
            lib_icd10s.icd10_desc
        ")
        ->from('consults')
        ->join('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
        ->join('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
        ->join('lib_icd10s', 'consult_notes_final_dxes.icd10_code', '=', 'lib_icd10s.icd10_code')
        ->join('patients', 'consults.patient_id', '=', 'patients.id')
        ->tap(function ($query) use ($request) {
            $this->categoryFilterService->applyCategoryFilter($query, $request, 'consults.facility_code', 'consults.patient_id');
        })
        ->where('consults.pt_group', 'cn')
        ->where('consult_notes_final_dxes.icd10_code', '<>', '000')
        ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
        ->when($request->gender == 'M', function ($q) use ($request) {
            $q->when($request->date_type == 'days', function ($q) use ($request) {
                $q->whereBetween(DB::raw('TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date)'), $request->age);
            })
                ->when($request->date_type == 'years', function ($q) use ($request) {
                    $q->whereBetween(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), $request->age);
                })
                ->when($request->date_type == '>=60', function ($q) {
                    $q->where(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), '>=', 60);
                })
                ->where('patients.gender', 'M');
        })
        ->when($request->gender == 'F', function ($q) use ($request) {
            $q->when($request->date_type == 'days', function ($q) use ($request) {
                $q->whereBetween(DB::raw('TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date)'), $request->age);
            })
                ->when($request->date_type == 'years', function ($q) use ($request) {
                    $q->whereBetween(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), $request->age);
                })
                ->when($request->date_type == '>=60', function ($q) {
                    $q->where(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), '>=', 60);
                })
                ->where('patients.gender', 'F');
        })
        ->when($request->gender == 'M-F', function ($q) use ($request) {
            $q->when($request->date_type == 'days', function ($q) use ($request) {
                $q->whereBetween(DB::raw('TIMESTAMPDIFF(DAY, patients.birthdate, consults.consult_date)'), $request->age);
            })
                ->when($request->date_type == 'years', function ($q) use ($request) {
                    $q->whereBetween(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), $request->age);
                })
                ->when($request->date_type == '>=60', function ($q) {
                    $q->where(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), '>=', 60);
                });
        })
        // ICD10 mapping filter
        ->when(isset($icd10Mappings[$request->icd10]), function ($q) use ($icd10Mappings, $request) {
            $ranges = $icd10Mappings[$request->icd10];
            $q->where(function ($sub) use ($ranges) {
                foreach ($ranges as $i => $range) {
                    if ($i === 0) {
                        $sub->whereBetween('consult_notes_final_dxes.icd10_code', $range);
                    } else {
                        $sub->orWhereBetween('consult_notes_final_dxes.icd10_code', $range);
                    }
                }
            });
        });
    }

}
