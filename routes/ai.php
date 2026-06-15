<?php

use App\Mcp\Servers\UserStoryServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::oauthRoutes();

Mcp::web('/mcp/userstories', UserStoryServer::class)->middleware('auth:api');
