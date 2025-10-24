<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;


/**
 * @OA\Info(
 * version="1.0.0",
 * title="My Laravel API",
 * description="API documentation for My Laravel Application",
 * @OA\Contact(
 * email="support@example.com"
 * )
 * )
 *
 * @OA\Schema(
 * schema="StandardSuccessResponse",
 * title="Standard Success Response",
 * @OA\Property(property="success", type="boolean", example=true),
 * @OA\Property(property="message", type="string", example="Operation completed successfully."),
 * @OA\Property(property="data", type="object", description="The main response payload data."),
 * )
 *
 * @OA\Schema(
 * schema="StandardErrorResponse",
 * title="Standard Error Response",
 * @OA\Property(property="success", type="boolean", example=false),
 * @OA\Property(property="message", type="string", example="An error occurred."),
 * @OA\Property(property="errors", type="object", description="Detailed error information (e.g., validation errors or error details).", nullable=true),
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}
