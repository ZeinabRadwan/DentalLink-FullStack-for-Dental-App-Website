<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Base API resource collection for list endpoints. Use for consistent pagination
 * meta and links (Laravel default). Controllers should use BaseApiController::perPage().
 */
abstract class ApiResourceCollection extends ResourceCollection
{
}
