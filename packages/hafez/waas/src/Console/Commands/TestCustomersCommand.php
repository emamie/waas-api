<?php

namespace Hafez\Waas\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Arr;
use Hafez\Waas\Models\Customer;
use Hafez\Waas\Enums\CustomerTypeEnum;
use Hafez\Waas\Enums\CustomerStatusEnum;
use App\Traits\PersianFaker;

class TestCustomersCommand extends Command
{
    use PersianFaker;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'waas:test-customers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create 10 test customers and then delete them (for testing purposes)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Creating 10 test customers...');
        
        $createdCustomers = [];
        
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

        for ($i = 0; $i < 10; $i++) {
            // Alternate between natural and legal customers
            $isNatural = ($i % 2 === 0);
            
            if ($isNatural) {
                // Create natural person
                $gender = rand(0, 1); // 0 = male, 1 = female
                $firstname = $gender === 0 
                    ? Arr::random($maleFirstnames) 
                    : Arr::random($femaleFirstnames);
                
                $customerData = [
                    'type' => CustomerTypeEnum::Natural,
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
                    rand(100, 999) . '@test.com'
                );
            } else {
                // Create legal person
                $customerData = [
                    'type' => CustomerTypeEnum::Legal,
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
                    rand(100, 999) . '@test.com'
                );
            }

            $customer = Customer::create($customerData);
            $createdCustomers[] = $customer;
            $typeEnum = $isNatural ? CustomerTypeEnum::Natural() : CustomerTypeEnum::Legal();
            $this->line("✓ Created customer ({$typeEnum->title_fa}): {$customerData['display_name']}");
        }

        $this->info("\n10 customers created successfully!");
        $this->info("Total customers in database: " . Customer::count());

        return Command::SUCCESS;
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
}
