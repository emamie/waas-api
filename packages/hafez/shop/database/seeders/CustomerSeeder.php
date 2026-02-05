<?php

namespace Hafez\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Arr;
use Hafez\Shop\Models\Customer;
use Hafez\Shop\Enums\CustomerTypeEnum;
use Hafez\Shop\Enums\CustomerStatusEnum;
use App\Traits\PersianFaker;

class CustomerSeeder extends Seeder
{
    use PersianFaker;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $count = Customer::count();
        echo "Customers: {$count}\n";

        if ($count === 0) {
            // Create Natural Person Customers
            $this->createNaturalCustomers();

            // Create Legal Person Customers
            $this->createLegalCustomers();

            echo "Customer seeder completed successfully.\n";
        } else {
            // Add 10 more customers
            $this->createAdditionalCustomers(10);
            echo "Added 10 more customers.\n";
        }
    }

    /**
     * Create natural person customers
     */
    private function createNaturalCustomers(): void
    {
        $maleFirstnames = $this->persian_male_firstnames;
        $femaleFirstnames = $this->persian_female_firstnames;
        $lastnames = $this->persian_lastnames;
        $addresses = $this->persian_addresses;

        $naturalCustomers = [
            [
                'firstname' => Arr::random($maleFirstnames),
                'lastname' => Arr::random($lastnames),
                'display_name' => null, // Will be set in creating event
                'mobile' => $this->persian_mobile(),
                'national_code' => $this->generateNationalCode(),
                'email' => null, // Will be generated
                'password' => Hash::make('password'),
                'status' => CustomerStatusEnum::Active,
                'country' => 'ایران',
                'address' => Arr::random($addresses),
                'postal_code' => $this->generatePostalCode(),
                'phone' => $this->persian_phone(),
                'birth_date' => now()->subYears(rand(25, 65))->format('Y-m-d'),
                'authentication_methods' => ['mobile', 'password'],
                'access_levels' => ['basic'],
            ],
            [
                'firstname' => Arr::random($femaleFirstnames),
                'lastname' => Arr::random($lastnames),
                'display_name' => null,
                'mobile' => $this->persian_mobile(),
                'national_code' => $this->generateNationalCode(),
                'email' => null,
                'password' => Hash::make('password'),
                'status' => CustomerStatusEnum::Active,
                'country' => 'ایران',
                'address' => Arr::random($addresses),
                'postal_code' => $this->generatePostalCode(),
                'phone' => $this->persian_phone(),
                'birth_date' => now()->subYears(rand(25, 65))->format('Y-m-d'),
                'authentication_methods' => ['mobile', 'password'],
                'access_levels' => ['basic'],
            ],
            [
                'firstname' => Arr::random($maleFirstnames),
                'lastname' => Arr::random($lastnames),
                'display_name' => null,
                'mobile' => $this->persian_mobile(),
                'national_code' => $this->generateNationalCode(),
                'email' => null,
                'password' => Hash::make('password'),
                'status' => CustomerStatusEnum::InActive,
                'country' => 'ایران',
                'address' => Arr::random($addresses),
                'postal_code' => $this->generatePostalCode(),
                'phone' => $this->persian_phone(),
                'birth_date' => now()->subYears(rand(25, 65))->format('Y-m-d'),
                'authentication_methods' => ['mobile'],
                'access_levels' => ['basic'],
            ],
        ];

        foreach ($naturalCustomers as $customerData) {
            $customerData['type'] = CustomerTypeEnum::Natural();
            $customerData['display_name'] = $customerData['display_name'] ?? ($customerData['firstname'] . ' ' . $customerData['lastname']);
            $customerData['email'] = $customerData['email'] ?? strtolower($customerData['firstname'] . '.' . $customerData['lastname'] . '@example.com');

            Customer::create($customerData);
            echo "Created natural customer: {$customerData['display_name']}\n";
        }
    }

    /**
     * Create legal person customers
     */
    private function createLegalCustomers(): void
    {
        $maleFirstnames = $this->persian_male_firstnames;
        $lastnames = $this->persian_lastnames;
        $addresses = $this->persian_addresses;

        $businessNames = [
            'شرکت توسعه فناوری اطلاعات',
            'موسسه فرهنگی هنری',
            'شرکت بازرگانی بین المللی',
            'کارگاه تولیدی صنعتی',
            'شرکت خدمات مشاوره',
            'موسسه آموزشی',
            'شرکت پیمانکاری',
            'کارگاه تولیدی',
        ];

        $legalCustomers = [
            [
                'firstname' => Arr::random($maleFirstnames),
                'lastname' => Arr::random($lastnames),
                'business_name' => Arr::random($businessNames),
                'display_name' => null, // Will be set
                'mobile' => $this->persian_mobile(),
                'national_code' => $this->generateNationalCode(10), // National ID for legal entities
                'economic_code' => $this->generateEconomicCode(),
                'birth_certificate_number' => $this->generateRegistrationNumber(),
                'email' => null,
                'password' => Hash::make('password'),
                'status' => CustomerStatusEnum::Active,
                'country' => 'ایران',
                'address' => Arr::random($addresses),
                'postal_code' => $this->generatePostalCode(),
                'phone' => $this->persian_phone(),
                'website' => 'https://www.example.com',
                'birth_date' => now()->subYears(rand(5, 30))->format('Y-m-d'), // Establishment date
                'authentication_methods' => ['mobile', 'password', 'email'],
                'access_levels' => ['basic', 'premium'],
            ],
            [
                'firstname' => Arr::random($maleFirstnames),
                'lastname' => Arr::random($lastnames),
                'business_name' => Arr::random($businessNames),
                'display_name' => null,
                'mobile' => $this->persian_mobile(),
                'national_code' => $this->generateNationalCode(10),
                'economic_code' => $this->generateEconomicCode(),
                'birth_certificate_number' => $this->generateRegistrationNumber(),
                'email' => null,
                'password' => Hash::make('password'),
                'status' => CustomerStatusEnum::Active,
                'country' => 'ایران',
                'address' => Arr::random($addresses),
                'postal_code' => $this->generatePostalCode(),
                'phone' => $this->persian_phone(),
                'website' => 'https://www.example.com',
                'birth_date' => now()->subYears(rand(5, 30))->format('Y-m-d'),
                'authentication_methods' => ['mobile', 'password'],
                'access_levels' => ['basic'],
            ],
        ];

        foreach ($legalCustomers as $customerData) {
            $customerData['type'] = CustomerTypeEnum::Legal();
            $customerData['display_name'] = $customerData['display_name'] ?? $customerData['business_name'];
            $customerData['email'] = $customerData['email'] ?? strtolower(str_replace(' ', '', $customerData['business_name']) . '@example.com');

            Customer::create($customerData);
            echo "Created legal customer: {$customerData['display_name']}\n";
        }
    }

    /**
     * Generate a valid Iranian national code (10 digits)
     */
    private function generateNationalCode(int $length = 10): string
    {
        $code = '';
        for ($i = 0; $i < $length - 1; $i++) {
            $code .= rand(0, 9);
        }
        
        // Calculate check digit (simplified)
        $sum = 0;
        for ($i = 0; $i < $length - 1; $i++) {
            $sum += (int)$code[$i] * ($length - $i);
        }
        $remainder = $sum % 11;
        $checkDigit = $remainder < 2 ? $remainder : 11 - $remainder;
        $code .= $checkDigit;
        
        return $code;
    }

    /**
     * Generate economic code (12 digits)
     */
    private function generateEconomicCode(): string
    {
        $code = '';
        for ($i = 0; $i < 12; $i++) {
            $code .= rand(0, 9);
        }
        return $code;
    }

    /**
     * Generate registration number
     */
    private function generateRegistrationNumber(): string
    {
        return rand(10000, 99999) . '/' . rand(1000, 9999);
    }

    /**
     * Generate postal code (10 digits)
     */
    private function generatePostalCode(): string
    {
        $code = '';
        for ($i = 0; $i < 10; $i++) {
            $code .= rand(0, 9);
        }
        return $code;
    }

    /**
     * Create additional customers (mix of natural and legal)
     */
    private function createAdditionalCustomers(int $count = 10): void
    {
        $maleFirstnames = $this->persian_male_firstnames;
        $femaleFirstnames = $this->persian_female_firstnames;
        $lastnames = $this->persian_lastnames;
        $addresses = $this->persian_addresses;

        $businessNames = [
            'شرکت توسعه فناوری اطلاعات',
            'موسسه فرهنگی هنری',
            'شرکت بازرگانی بین المللی',
            'کارگاه تولیدی صنعتی',
            'شرکت خدمات مشاوره',
            'موسسه آموزشی',
            'شرکت پیمانکاری',
            'کارگاه تولیدی',
            'شرکت نرم افزاری',
            'موسسه خیریه',
            'شرکت حمل و نقل',
            'کارگاه تولیدی مواد غذایی',
        ];

        for ($i = 0; $i < $count; $i++) {
            // Alternate between natural and legal customers
            $isNatural = ($i % 2 === 0);
            
            if ($isNatural) {
                // Create natural person
                $gender = rand(0, 1); // 0 = male, 1 = female
                $firstname = $gender === 0 
                    ? Arr::random($maleFirstnames) 
                    : Arr::random($femaleFirstnames);
                
                $customerData = [
                    'type' => CustomerTypeEnum::Natural(),
                    'firstname' => $firstname,
                    'lastname' => Arr::random($lastnames),
                    'display_name' => null,
                    'mobile' => $this->persian_mobile(),
                    'national_code' => $this->generateNationalCode(),
                    'email' => null,
                    'password' => Hash::make('password'),
                    'status' => rand(0, 1) === 0 ? CustomerStatusEnum::Active : CustomerStatusEnum::InActive,
                    'country' => 'ایران',
                    'address' => Arr::random($addresses),
                    'postal_code' => $this->generatePostalCode(),
                    'phone' => $this->persian_phone(),
                    'birth_date' => now()->subYears(rand(20, 70))->format('Y-m-d'),
                    'authentication_methods' => Arr::random([
                        ['mobile', 'password'],
                        ['mobile'],
                        ['mobile', 'password', 'email'],
                    ]),
                    'access_levels' => Arr::random([
                        ['basic'],
                        ['basic', 'premium'],
                        ['premium'],
                    ]),
                ];
                
                $customerData['display_name'] = $customerData['firstname'] . ' ' . $customerData['lastname'];
                $customerData['email'] = strtolower(
                    str_replace(' ', '', $customerData['firstname']) . '.' . 
                    str_replace(' ', '', $customerData['lastname']) . 
                    rand(100, 999) . '@example.com'
                );
            } else {
                // Create legal person
                $customerData = [
                    'type' => CustomerTypeEnum::Legal(),
                    'firstname' => Arr::random($maleFirstnames),
                    'lastname' => Arr::random($lastnames),
                    'business_name' => Arr::random($businessNames),
                    'display_name' => null,
                    'mobile' => $this->persian_mobile(),
                    'national_code' => $this->generateNationalCode(10),
                    'economic_code' => $this->generateEconomicCode(),
                    'birth_certificate_number' => $this->generateRegistrationNumber(),
                    'email' => null,
                    'password' => Hash::make('password'),
                    'status' => rand(0, 1) === 0 ? CustomerStatusEnum::Active : CustomerStatusEnum::InActive,
                    'country' => 'ایران',
                    'address' => Arr::random($addresses),
                    'postal_code' => $this->generatePostalCode(),
                    'phone' => $this->persian_phone(),
                    'website' => 'https://www.example' . rand(1, 100) . '.com',
                    'birth_date' => now()->subYears(rand(1, 25))->format('Y-m-d'),
                    'authentication_methods' => Arr::random([
                        ['mobile', 'password'],
                        ['mobile', 'password', 'email'],
                        ['mobile', 'email'],
                    ]),
                    'access_levels' => Arr::random([
                        ['basic'],
                        ['basic', 'premium'],
                        ['premium'],
                    ]),
                ];
                
                $customerData['display_name'] = $customerData['business_name'];
                $customerData['email'] = strtolower(
                    str_replace([' ', 'ا', 'آ'], '', $customerData['business_name']) . 
                    rand(100, 999) . '@example.com'
                );
            }

            $customer = Customer::create($customerData);
            $typeEnum = $customerData['type'] instanceof CustomerTypeEnum 
                ? $customerData['type'] 
                : CustomerTypeEnum::fromValue($customerData['type']);
            echo "Created customer ({$typeEnum->title_fa}): {$customerData['display_name']}\n";
        }
    }
}
