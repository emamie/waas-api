<?php
namespace App\Http\Controllers\V1;

use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use OpenApi\Attributes as OA;

class LanguageController extends Controller
{

    #[OA\Get(
        path: "/system/v1/languages",
        summary: "Get Languages List",
        description: "Retrieve a list of available languages from the languages.json file",
        tags: ["System:"],
        operationId: "admin-v1-languages-list",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(
                                    property: "fa",
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "name", type: "string", example: "Persian"),
                                        new OA\Property(property: "nativeName", type: "string", example: "فارسی")
                                    ]
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, ref: "#/components/responses/404"),
            new OA\Response(response: 500, ref: "#/components/responses/500")
        ]
    )]
    public function index()
    {
        // Define the path to the languages.json file
        $filePath = resource_path('data/languages.json');

        // Check if the file exists
        if (!File::exists($filePath)) {
            return ApiResponseClass::throw('Languages file not found', 'Languages file not found', 404);
        }

        // Read the file contents
        $jsonContent = File::get($filePath);

        // Decode the JSON content
        $languages = json_decode($jsonContent, true);

        // Check if JSON decoding was successful
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ApiResponseClass::throw(json_last_error(), 'Error parsing JSON data', 500);
        }

        // Return the JSON data
        return ApiResponseClass::sendResponse($languages);
    }

    #[OA\Get(
        path: "/system/v1/languages-codes",
        summary: "Get Language Codes",
        description: "Retrieve an array of available language codes from the languages.json file",
        tags: ["System:"],
        operationId: "admin-v1-language-codes-list",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(
                            property: "data",
                            type: "array",
                            items: new OA\Items(type: "string", example: "fa")
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, ref: "#/components/responses/404"),
            new OA\Response(response: 500, ref: "#/components/responses/500")
        ]
    )]
    public function getLanguagesCodes()
    {
        $filePath = resource_path('data/languages.json');
    
        if (!File::exists($filePath)) {
            return ApiResponseClass::throw('Languages file not found', 'Languages file not found', 404);
        }
    
        $jsonContent = File::get($filePath);
        $languages = json_decode($jsonContent, true);
    
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ApiResponseClass::throw(json_last_error_msg(), 'Error parsing JSON data', 500);
        }
    
        // Get only the keys (language codes)
        $languageCodes = array_keys($languages);
    
        return ApiResponseClass::sendResponse($languageCodes);
    }
    
}