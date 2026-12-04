<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Application-layer Web Application Firewall (WAF) & Intrusion Prevention.
 *
 * Blocks high-confidence SQL injection, path traversal, null-byte injection,
 * PHP stream wrapper exploits, and automated vulnerability scanner probes
 * without interfering with legitimate clinical notes or normal user traffic.
 */
class SecurityFirewall
{
    /**
     * Sensitive paths probed by automated scanners/attackers.
     *
     * @var array<int, string>
     */
    protected array $blockedPathPatterns = [
        '#(?:^|/)\.env(?:\.|$)#i',
        '#(?:^|/)\.git(?:/|$)#i',
        '#(?:^|/)\.htaccess$#i',
        '#(?:^|/)wp-(?:login|admin|config|includes|content)#i',
        '#(?:^|/)xmlrpc\.php$#i',
        '#(?:^|/)phpmyadmin#i',
        '#(?:^|/)composer\.(?:json|lock)$#i',
        '#(?:^|/)artisan$#i',
        '#(?:\.\./|\.\.\\\\|%2e%2e%2f|%2e%2e/|%2e%2e\\\\)#i',
    ];

    /**
     * High-confidence attack payload signatures (SQLi, stream wrappers, null bytes).
     *
     * @var array<string, string>
     */
    protected array $attackPatterns = [
        'null_byte' => '/\x00|%00/i',
        'sqli_union_select' => '/\bunion\s+(?:all\s+)?select\b/i',
        'sqli_tautology' => '/(?:\'|")\s*(?:or|and)\s*(?:\'?\d+\'?\s*=\s*\'?\d+\'?|\'?[a-z]+\'?\s*=\s*\'?[a-z]+\'?)\s*(?:--|\#|\/\*|$)/i',
        'sqli_stacked_query' => '/;\s*(?:drop|truncate|alter|delete\s+from|insert\s+into|exec(?:ute)?)\s+/i',
        'sqli_time_based' => '/\b(?:sleep\s*\(\s*\d+\s*\)|benchmark\s*\(\s*\d+|waitfor\s+delay\s+[\'"]|pg_sleep\s*\()/i',
        'sqli_schema_probe' => '/\b(?:information_schema\.(?:tables|columns|schemata)|load_file\s*\(|into\s+(?:outfile|dumpfile))\b/i',
        'path_traversal' => '/(?:\.\.[\/\\\\]){2,}|(?:\/etc\/passwd|\/proc\/self|c:\\\\windows\\\\system32)/i',
        'php_stream_wrapper' => '/\b(?:php|expect|phar|zip|data):\/\/[^\s]+/i',
    ];

    /**
     * Fields that hold secrets/passwords and are never scanned as SQL text.
     *
     * @var array<int, string>
     */
    protected array $skipFields = [
        'password',
        'password_confirmation',
        'current_password',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // 1. Inspect raw request URI and path for scanner/traversal probes
        $rawUri = rawurldecode($request->getRequestUri());
        foreach ($this->blockedPathPatterns as $pattern) {
            if (preg_match($pattern, $rawUri)) {
                return $this->block($request, 'blocked_path_probe', $rawUri);
            }
        }

        // 2. Inspect query string & request inputs for exploit payloads
        $queryString = rawurldecode((string) $request->getQueryString());
        if ($queryString !== '') {
            $hit = $this->matchAttack($queryString);
            if ($hit !== null) {
                return $this->block($request, $hit, 'query_string');
            }
        }

        $payload = $request->except($this->skipFields);
        $detected = $this->scanArray($payload);
        if ($detected !== null) {
            return $this->block($request, $detected['rule'], $detected['field']);
        }

        return $next($request);
    }

    /**
     * @return array{rule: string, field: string}|null
     */
    protected function scanArray(array $data, string $prefix = ''): ?array
    {
        foreach ($data as $key => $value) {
            $field = $prefix === '' ? (string) $key : "{$prefix}.{$key}";

            if (is_array($value)) {
                $nested = $this->scanArray($value, $field);
                if ($nested !== null) {
                    return $nested;
                }
            } elseif (is_string($value) && $value !== '') {
                $hit = $this->matchAttack($value);
                if ($hit !== null) {
                    return ['rule' => $hit, 'field' => $field];
                }
            }
        }

        return null;
    }

    protected function matchAttack(string $value): ?string
    {
        foreach ($this->attackPatterns as $rule => $pattern) {
            if (preg_match($pattern, $value)) {
                return $rule;
            }
        }

        return null;
    }

    protected function block(Request $request, string $rule, string $location): Response
    {
        Log::warning('SecurityFirewall blocked malicious request', [
            'rule' => $rule,
            'location' => $location,
            'ip' => $request->ip(),
            'method' => $request->method(),
            'path' => $request->path(),
            'user_agent' => substr((string) $request->userAgent(), 0, 200),
        ]);

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json([
                'message' => 'Request blocked by security firewall.',
                'code' => 'SECURITY_BLOCKED',
            ], 403);
        }

        return response('403 Forbidden — Suspicious request blocked by NIS Hospital Security Firewall.', 403);
    }
}
