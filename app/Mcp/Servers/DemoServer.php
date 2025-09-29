<?php

namespace App\Mcp\Servers;

use App\Mcp\Resources\InspiringResource;
use App\Mcp\Tools\InspiringTool;
use Laravel\Mcp\Server;

class DemoServer extends Server
{
    /**
     * The MCP server's name.
     */
    protected string $name = 'This server provides tools and resources for inspiration';

    /**
     * The MCP server's version.
     */
    protected string $version = '0.0.1';

    /**
     * The MCP server's instructions for the LLM.
     */
    protected string $instructions = <<<'MARKDOWN'
        Provide random quotes that can inspire from great minds of the past and present.
    MARKDOWN;

    /**
     * The tools registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Tool>>
     */
    protected array $tools = [
        InspiringTool::class,
    ];

    /**
     * The resources registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Resource>>
     */
    protected array $resources = [
        //InspiringResource::class,
    ];

    /**
     * The prompts registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Prompt>>
     */
    protected array $prompts = [
        //
    ];
}
