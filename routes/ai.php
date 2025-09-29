<?php

use Laravel\Mcp\Facades\Mcp;

// Mcp::web('/mcp/demo', \App\Mcp\Servers\PublicServer::class);


Mcp::web('/mcp/demo', \App\Mcp\Servers\DemoServer::class);

Mcp::local('mcp-demo', \App\Mcp\Servers\DemoServer::class);
