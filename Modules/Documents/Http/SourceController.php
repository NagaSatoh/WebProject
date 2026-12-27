<?php

namespace Modules\Documents\Http;

use Illuminate\Http\Request;
use Modules\Documents\Services\PrivateSources;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\Response;

final class SourceController
{
    public function __construct(private PrivateSources $sources) {}

    public function store(Request $request): Response
    {
        abort_if($this->sources->problem($request->user()), 403);
        $data = $request->validate([
            'idempotency_key'=>'required|uuid',
            'file'=>'required|file|max:1024',
            'document_id'=>'required_with:base|nullable|integer|min:1',
            'base'=>'required_with:document_id|nullable|integer|min:1',
        ], ['file.*'=>'Chọn một tệp hợp lệ, dung lượng tối đa 1 MiB.']);
        $result = $this->sources->upload($request->user(), $data['file'], $data['idempotency_key'],
            $data['document_id'] ?? null, $data['base'] ?? null);

        return response()->json($result, 200, ['Cache-Control'=>'private, no-store']);
    }

    public function download(Request $request, int $version): Response
    {
        $file = $this->sources->read($request->user(), $version);
        return response($file->payload, 200, [
            'Content-Type'=>'application/octet-stream',
            'Content-Disposition'=>HeaderUtils::makeDisposition('attachment', $file->filename, 'source-'.$version),
            'X-Content-Type-Options'=>'nosniff',
            'Cache-Control'=>'private, no-store',
            'Content-Security-Policy'=>"default-src 'none'; sandbox",
        ]);
    }

    public function revoke(Request $request, int $document): Response
    {
        $data = $request->validate(['reason'=>'required|string|max:200', 'idempotency_key'=>'required|uuid']);
        $this->sources->revoke($request->user(), $document, $data['reason'], strtolower($data['idempotency_key']));

        return response()->noContent();
    }
}
