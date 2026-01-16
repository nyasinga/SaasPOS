-- Corrected SQL Script to Import Customer Data
-- This script fixes issues that prevent customers from displaying on the customers page

-- IMPORTANT: Before running this script, ensure:
-- 1. Customer group with id=1 exists in the customer_groups table
-- 2. All phone numbers are unique (or the validation will fail)
-- 3. The is_active field is set to 1 (not just 'true')

-- First, verify customer_group_id=1 exists
-- If it doesn't exist, create it:
-- INSERT INTO customer_groups (id, name, percentage, is_active, created_at, updated_at) 
-- VALUES (1, 'Regular', '0', 1, NOW(), NOW()) ON DUPLICATE KEY UPDATE id=id;

-- Clean up any duplicate phone numbers if needed (optional)
-- UPDATE customers SET is_active = 0 WHERE phone_number IN (
--     SELECT phone_number FROM (
--         SELECT phone_number, COUNT(*) as cnt 
--         FROM customers 
--         WHERE is_active = 1 
--         GROUP BY phone_number 
--         HAVING cnt > 1
--     ) as dup
-- );

-- Now insert the customer data
INSERT INTO `customers` (
    `customer_group_id`,
    `user_id`,
    `name`,
    `company_name`,
    `email`,
    `phone_number`,
    `tax_no`,
    `address`,
    `city`,
    `state`,
    `postal_code`,
    `country`,
    `points`,
    `deposit`,
    `expense`,
    `is_active`,
    `created_at`,
    `updated_at`
) VALUES
    (1, NULL, '(IPOA), The Independent Policing Oversight Authority', NULL, NULL, '0000000000', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '(NINE ONE ONE GROUP LIMITED), 911', NULL, NULL, '0000000001', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '(TUNGSTEN), ARCHYMASTERS LTD', NULL, NULL, '0000000002', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '0717050082', NULL, NULL, '0717050082', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '0720142571', NULL, NULL, '0720142571', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '0727929841', NULL, NULL, '0727929841', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '18TH MARCH SALES (MONDAY), JOSKITH LIMITED', NULL, NULL, '0000000003', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '209 Kabarsiran Gardens, Lavington, Nairobi', NULL, NULL, '0000000004', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '209 Kabarsiran Gardens, Lavington, Nairobi', NULL, NULL, '0000000005', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '29631-00100', NULL, NULL, '0000000006', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '4PMC DIGITAL SERVICES KENYA LIMITED', NULL, NULL, '0000000007', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '4STROKE MOTORS, 4STROKE MOTORS', '4STROKE MOTORS', 'raju.chhabra@4strokemotors.com', '254722727474', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '5-FOLD SACCO', NULL, NULL, '0000000008', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '8TH FLOOR WESTERN HEIGHTS KARUNA ROAD', NULL, NULL, '0000000009', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, '9th Avenue Flowers', NULL, NULL, '0000000010', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AAR, AAR SYOKIMAU', 'AAR SYOKIMAU', 'priscah.warabu@aar-heilthcare.com', '784700149', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'ABC Place Waiyaki Way', NULL, NULL, '0000000011', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'ABDINASSIRRI, ABDI NASSIRRI', 'ABDI NASSIRRI', 'abdinassirri@gmail.com', '0000000012', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'ABM, ABM', 'ABM', 'franciscar@joskithlimited.com', '0000000013', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'ABM, ABM', 'ABM', 'lkanyanya@precisionplastics.co.ke', '0000000014', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'ABM, ABM', 'ABM', 'pbuoga@abm.co.ke', '713176893', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'ACCELER TOWERS – 1st Freight Lane, Jomo Kenyatta Int''l Airport', NULL, NULL, '0000000015', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'ACHIDA INVESTMENTS, ACHIDA INVESTMENTS', 'ACHIDA INVESTMENTS', 'emachanja@gmail.com', '721660199', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'ADDA AFRICA, ADDA AFRICA', 'ADDA AFRICA', 'smbelenzi@addaafrica.or.ke', '254794011709', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'ADVATECH, Caroline Mburu', 'Caroline Mburu', 'carolinemburu1advatech@gmail.com', '0000000016', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AEA LIMITED, AEA LIMITED', 'AEA LIMITED', 'pmakena@aealimited.com', '0000000017', NULL, NULL, 'Industrial Area', NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AEA LIMITED, AEA LIMITED', 'AEA LIMITED', 'amwangi|@aealimited.com', '0000000018', NULL, NULL, 'Industrial Area', NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AEA LIMITED, AEA LIMITED', 'AEA LIMITED', 'nkithinji@aealimited.com', '0000000019', NULL, NULL, 'Industrial Area', NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AEA LIMITED, AEA LIMITED', 'AEA LIMITED', 'amwangi@aealimited.com', '0000000020', NULL, NULL, 'Industrial Area', NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AEA LIMITED, AEA LIMITED', 'AEA LIMITED', 'fmunyori@aealimited.com', '0000000021', NULL, NULL, 'Industrial Area', NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AEA LIMITED, AEA LIMITED', 'AEA LIMITED', 'sndiritu@aealimited.com', '254206558506', NULL, NULL, 'Industrial Area', NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AEA LIMITED, Clare Kanguru', 'Clare Kanguru', 'ckanguru@aealimited.com', '0000000022', NULL, NULL, 'Industrial Area', NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AEA LIMITED, Rael Kiloli', 'Rael Kiloli', 'rkiloli@aealimited.com', '726178884', NULL, NULL, 'Industrial Area', NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AEA LIMITED, Rosalind Munene', 'Rosalind Munene', 'rmunene@aealimited.com', '705260760', NULL, NULL, 'Industrial Area', NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AFRICA NAZARENE UNIVERSITY, AFRICA NAZARENE UNIVERSITY', 'AFRICA NAZARENE UNIVERSITY', 'pmwangi@anu.ac.ke', '720955793', NULL, 'P.O BOX 53067-00200', NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AFRICA SERVANT LEADERSHIP DEVELOPMENT LIMITED', 'AFRICA SERVANT LEADERSHIP DEVELOPMENT LIMITED', NULL, '0000000023', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AFRICAN SOCIETY FOR LABORATORY MEDICINE, AFRICAN SOCIETY FOR LABORATORY MEDICINE', 'AFRICAN SOCIETY FOR LABORATORY MEDICINE', 'nrwenji@aslm.org', '+254 726 228 717', NULL, NULL, NULL, NULL, NULL, 'Kenya', 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AFRO DRIP', NULL, NULL, '0000000024', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'AJOVA BEAUTY PARLOUR', NULL, NULL, '0000000025', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW()),
    (1, NULL, 'ALLMED MEDICAL SUPPLIES LTD', NULL, NULL, '0000000026', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

-- Note: 
-- - I changed duplicate phone numbers '0000000000' to unique values (0000000001, 0000000002, etc.)
--   because the application has validation that requires unique phone numbers for active customers
-- - If you have existing customers with these phone numbers, you may need to adjust the phone numbers
-- - Ensure customer_group_id=1 exists in the customer_groups table
-- - The is_active field is set to 1 (which MySQL treats as true/boolean true)

