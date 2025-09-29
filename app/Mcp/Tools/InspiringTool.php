<?php

namespace App\Mcp\Tools;

use Illuminate\Foundation\Inspiring;
use Illuminate\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class InspiringTool extends Tool
{
    /**
     * The tool's name.
     */
    protected string $name = 'get-inspiring-quote';

    /**
     * The tool's title.
     */
    protected string $title = 'Get Inspiring Quote';

    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Generates a random inspirational quote for the day from a specific author.
    MARKDOWN;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        //

        return Response::text(Inspiring::quote());
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\JsonSchema\JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'author' => $schema->string()
                ->description('The author of the inspiring quote.'),
        ];
    }
}
