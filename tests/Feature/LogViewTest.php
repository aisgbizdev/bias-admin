<?php

test('log view colors methods and errors', function () {
    $logs = [
        '2026-01-05 03:36:30 | GET /api/knowledge | {"per_page":20,"ip":"127.0.0.1"}',
        '[2026-01-05 13:27:54] local.INFO: API {"method":"POST","endpoint":"/api/knowledge-suggestions","status":201,"time_ms":43.98,"ip":"127.0.0.1","user_id":null,"title":"Judul contoh","source":"AI Generated"}',
        '[2026-01-05 14:02:05] local.INFO: API {"method":"GET","endpoint":"/api/knowledge","status":500,"time_ms":23.62,"ip":"127.0.0.1","per_page":20}',
        'Routine job completed',
    ];

    $html = view('log.index', [
        'logs' => $logs,
        'limit' => count($logs),
        'total' => count($logs),
    ])->render();

    expect($html)->toContain('text-emerald-300 text-[12px] sm:text-[13px] leading-5 sm:leading-6 whitespace-pre-wrap break-words">2026-01-05 03:36:30 | GET /api/knowledge | {&quot;per_page&quot;:20,&quot;ip&quot;:&quot;127.0.0.1&quot;}');
    expect($html)->toContain('text-cyan-300 text-[12px] sm:text-[13px] leading-5 sm:leading-6 whitespace-pre-wrap break-words">[2026-01-05 13:27:54] local.INFO: API {&quot;method&quot;:&quot;POST&quot;,&quot;endpoint&quot;:&quot;/api/knowledge-suggestions&quot;,&quot;status&quot;:201,&quot;time_ms&quot;:43.98,&quot;ip&quot;:&quot;127.0.0.1&quot;,&quot;user_id&quot;:null,&quot;title&quot;:&quot;Judul contoh&quot;,&quot;source&quot;:&quot;AI Generated&quot;}');
    expect($html)->toContain('text-rose-300 text-[12px] sm:text-[13px] leading-5 sm:leading-6 whitespace-pre-wrap break-words">[2026-01-05 14:02:05] local.INFO: API {&quot;method&quot;:&quot;GET&quot;,&quot;endpoint&quot;:&quot;/api/knowledge&quot;,&quot;status&quot;:500,&quot;time_ms&quot;:23.62,&quot;ip&quot;:&quot;127.0.0.1&quot;,&quot;per_page&quot;:20}');
    expect($html)->toContain('text-slate-100/90 text-[12px] sm:text-[13px] leading-5 sm:leading-6 whitespace-pre-wrap break-words">Routine job completed');
});
