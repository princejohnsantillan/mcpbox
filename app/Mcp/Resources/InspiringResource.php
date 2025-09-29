<?php

namespace App\Mcp\Resources;

use Illuminate\Foundation\Inspiring;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Resource;

class InspiringResource extends Resource
{

    /**
     * The tool's name.
     */
    protected string $name = 'get-inspiring-quote-resource';

    /**
     * The tool's title.
     */
    protected string $title = 'Get Inspiring Quote';

    /**
     * The resource's description.
     */
    protected string $description = <<<'MARKDOWN'
        A description of what this resource contains.
    MARKDOWN;

    /**
     * Handle the resource request.
     */
    public function handle(Request $request): Response
    {
        //

        return Response::text(Inspiring::quote());
    }
}
