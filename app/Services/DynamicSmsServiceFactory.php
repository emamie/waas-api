<?php

namespace App\Services;

use App\Services\Contracts\SendSmsServiceInterface;
use InvalidArgumentException;

class DynamicSmsServiceFactory
{
    /**
     * Create SMS service instance based on project parameter
     *
     * @param string $project
     * @return SendSmsServiceInterface
     * @throws InvalidArgumentException
     */
    public static function create(string $project): SendSmsServiceInterface
    {
        $projectDrivers = config('sms.project_drivers', []);
        
        if (!isset($projectDrivers[$project])) {
            // Fallback to default driver if project not found
            $driver = config('sms.driver', 'siaghapi');
        } else {
            $driver = $projectDrivers[$project];
        }
        
        $driverClass = config("sms.drivers.{$driver}");
        
        if (!$driverClass || !class_exists($driverClass)) {
            throw new InvalidArgumentException("SMS driver '{$driver}' not found or invalid class.");
        }
        
        return new $driverClass;
    }
    
    /**
     * Get available projects
     *
     * @return array
     */
    public static function getAvailableProjects(): array
    {
        return array_keys(config('sms.project_drivers', []));
    }
    
    /**
     * Get driver for specific project
     *
     * @param string $project
     * @return string
     */
    public static function getDriverForProject(string $project): string
    {
        $projectDrivers = config('sms.project_drivers', []);
        
        return $projectDrivers[$project] ?? config('sms.driver', 'siaghapi');
    }
    
    /**
     * Get message template for specific project
     *
     * @param string $project
     * @return string
     */
    public static function getMessageForProject(string $project): string
    {
        $projectMessages = config('sms.project_messages', []);
        
        return $projectMessages[$project] ?? 'محرمانه\nکد ورود به سامانه: {code}\nحرم مطهر رضوی';
    }
    
    /**
     * Generate SMS message for project with OTP code
     *
     * @param string $project
     * @param string $code
     * @return string
     */
    public static function generateMessage(string $project, string $code): string
    {
        $template = self::getMessageForProject($project);
        
        return str_replace('{code}', $code, $template);
    }
}
