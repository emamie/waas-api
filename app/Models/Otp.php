<?php

namespace App\Models;

use OpenApi\Attributes as OA;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



#[OA\Schema(
    schema: "uuid",
    description: "A universally unique identifier (UUID)",
    type: "string",
    format: "uuid",
    example: "550e8400-e29b-41d4-a716-446655440000"
)]

#[OA\Schema(
    schema: "mobile",
    description:"mobile number",
    type: "string",
    example: '+989123456789',
)]

#[OA\Schema(
    schema: "code",
    description:"otp code",
    type: "string",
    example: '1234',
)]

#[OA\Schema(
    schema: "project",
    description:"project name",
    type: "string",
    enum: ["admin", "noorolhoda","ziarat", "quran", "khadem", "khademyar"],
    example: 'noorolhoda',
)]

#[OA\Schema(
    schema: "device",
    description:"device name",
    type: "string",
    enum: ["web", "android", "ios"],
    example: 'web',
)]

#[OA\Schema(
    schema: "ip",
    description:"user ip",
    type: "string",
    example: '127.0.0.1',
)]

// #[OA\Property(property: "Status", type: "string", example: "success")]

#[OA\Schema(
    schema: 'Otp', 
    description: 'Otp Description', 
    required: ['mobile', 'code', 'ip'],
    properties: [
        new OA\Property(
            property: "mobile",
            ref: "#/components/schemas/mobile"
        ),
        new OA\Property(
            property: "code",
            ref: "#/components/schemas/code"
        ),
        new OA\Property(
            property: "ip",
            ref: "#/components/schemas/ip"
        ),
        new OA\Property(
            property: "project",
            ref: "#/components/schemas/project"
        ),
        new OA\Property(
            property: "device",
            ref: "#/components/schemas/device"
        )
    ]
        
)]

class Otp extends Model
{
    use HasFactory;

    protected $fillable = [
        'mobile',
        'project',
        'device',
        'ip',
        'code',
        'expire_at',
    ];

    protected $guarded = [
        'is_verify',
        'hit',
    ];

}
