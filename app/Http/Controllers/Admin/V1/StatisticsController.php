<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use App\Http\Controllers\Controller;
use App\Services\StatisticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Exception;

#[OA\Schema(
    schema: "StatisticsPeriod",
    description: "Statistics data for a specific time period",
    type: "object",
    properties: [
        new OA\Property(property: "period", type: "string", example: "today"),
        new OA\Property(
            property: "date_range",
            type: "object",
            properties: [
                new OA\Property(property: "start", type: "string", format: "date-time", example: "2025-10-22T20:30:00.000000Z"),
                new OA\Property(property: "end", type: "string", format: "date-time", example: "2025-10-23T20:29:59.999999Z")
            ]
        ),
        new OA\Property(
            property: "users",
            type: "object",
            properties: [
                new OA\Property(property: "registered", type: "integer", example: 5),
                new OA\Property(property: "active", type: "integer", example: 4),
                new OA\Property(property: "authenticated", type: "integer", example: 3),
                new OA\Property(
                    property: "by_gender",
                    type: "object",
                    properties: [
                        new OA\Property(property: "male", type: "integer", example: 2),
                        new OA\Property(property: "female", type: "integer", example: 3)
                    ]
                ),
                new OA\Property(
                    property: "by_age_group",
                    type: "object",
                    properties: [
                        new OA\Property(property: "under_10", type: "integer", example: 1),
                        new OA\Property(property: "10_15", type: "integer", example: 2),
                        new OA\Property(property: "16_20", type: "integer", example: 1),
                        new OA\Property(property: "21_25", type: "integer", example: 1),
                        new OA\Property(property: "over_25", type: "integer", example: 0)
                    ]
                )
            ]
        ),
        new OA\Property(
            property: "otps",
            type: "object",
            properties: [
                new OA\Property(property: "created", type: "integer", example: 10),
                new OA\Property(property: "verified", type: "integer", example: 8),
                new OA\Property(property: "pending", type: "integer", example: 2)
            ]
        ),
    ]
)]

#[OA\Schema(
    schema: "StatisticsSummary",
    description: "Summary statistics for users and OTPs",
    type: "object",
    properties: [
        new OA\Property(property: "total_users", type: "integer", example: 150),
        new OA\Property(property: "total_otps", type: "integer", example: 500),
        new OA\Property(property: "active_users", type: "integer", example: 120),
        new OA\Property(property: "verified_otps", type: "integer", example: 450),
        new OA\Property(property: "pending_otps", type: "integer", example: 50)
    ]
)]

class StatisticsController extends Controller
{
    public function __construct(
        private readonly StatisticsService $statisticsService
    ) {}

    #[OA\Get(
        path: "/admin/v1/statistics",
        summary: "Get detailed statistics for different time periods",
        description: "Retrieves comprehensive statistics for today, yesterday, last week, and last month including users, OTPs, logins, groups, and services.",
        tags: ["Admin: Statistics"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-statistics",
        parameters: [
            new OA\Parameter(
                name: "project",
                description: "Filter statistics by project (admin, noorolhoda, ziarat, quran, khadem, khademyar)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["admin", "noorolhoda", "ziarat", "quran", "khadem", "khademyar"], example: "noorolhoda"),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Statistics retrieved successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(
                                    property: "statistics",
                                    type: "object",
                                    properties: [
                                        new OA\Property(
                                            property: "today",
                                            ref: "#/components/schemas/StatisticsPeriod"
                                        ),
                                        new OA\Property(
                                            property: "yesterday",
                                            ref: "#/components/schemas/StatisticsPeriod"
                                        ),
                                        new OA\Property(
                                            property: "last_week",
                                            ref: "#/components/schemas/StatisticsPeriod"
                                        ),
                                        new OA\Property(
                                            property: "last_month",
                                            ref: "#/components/schemas/StatisticsPeriod"
                                        ),
                                    ]
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: "Unauthorized",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "error"),
                        new OA\Property(property: "message", type: "string", example: "Unauthorized")
                    ]
                )
            )
        ]
    )]
    public function statistics(Request $request): JsonResponse
    {
        try {
            $project = $request->query('project');
            $statistics = $this->statisticsService->getDetailedStatistics($project);
            return ApiResponseClass::sendResponse($statistics);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    #[OA\Get(
        path: "/admin/v1/statistics/summary",
        summary: "Get summary statistics",
        description: "Retrieves overall summary statistics including total counts and active counts for all entities.",
        tags: ["Admin: Statistics"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-statistics-summary",
        parameters: [
            new OA\Parameter(
                name: "project",
                description: "Filter statistics by project (admin, noorolhoda, ziarat, quran, khadem, khademyar)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["admin", "noorolhoda", "ziarat", "quran", "khadem", "khademyar"], example: "noorolhoda"),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Summary statistics retrieved successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(
                                    property: "summary",
                                    ref: "#/components/schemas/StatisticsSummary"
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: "Unauthorized",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "error"),
                        new OA\Property(property: "message", type: "string", example: "Unauthorized")
                    ]
                )
            )
        ]
    )]
    public function summary(Request $request): JsonResponse
    {
        try {
            $project = $request->query('project');
            $summary = $this->statisticsService->getSummaryStatistics($project);
            return ApiResponseClass::sendResponse($summary);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }
}
