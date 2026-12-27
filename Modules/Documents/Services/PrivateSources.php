<?php

namespace Modules\Documents\Services;

use App\Models\SystemModule;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Modules\Knowledge\Services\KnowledgeScope;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

final class PrivateSources
{
    // Điểm tích hợp riêng cho Knowledge. Hai phía phải cùng nhận diện được đơn vị.
    public function __construct(private KnowledgeScope $scope) {}

    public function problem(User $user): ?string
    {
        if (!$this->scope->has($user, 'knowledge.articles.create')
            || !$user->checkPermissionTo('access Documents', 'web')
            || !$user->checkPermissionTo('documents.sources.manage', 'web')) {
            return 'Bạn không có quyền dùng kho nguồn riêng. Hãy liên hệ quản trị viên.';
        }
        foreach (['Knowledge', 'Documents'] as $code) {
            $path = base_path("Modules/$code/Config/config.php");
            $enabled = SystemModule::where('code', $code)->value('enabled');
            if (!is_file($path) || !($enabled ?? (require $path)['enabled'] ?? true)) {
                return "$code đang tắt. Hãy thử lại sau khi bật phân hệ.";
            }
        }

        return Schema::hasTable('doc_sources') && Schema::hasTable('doc_source_versions')
            ? null : 'Kho Documents chưa sẵn sàng. Hãy kiểm tra migration.';
    }

    private function owned(User $user): Builder
    {
        abort_if($this->problem($user), 403);
        return DB::table('doc_sources')->where('owner_id', $user->id)
            ->where('scope_key', $this->scope->key($user));
    }

    public function available(User $user, ?array $ids = null, bool $lock = false): array
    {
        $q = $this->owned($user)->whereNull('revoked_at')
            ->join('doc_source_versions as v', 'doc_sources.id', '=', 'v.document_id')
            ->select('v.id', 'v.document_id', 'v.revision', 'latest', 'filename', 'bytes', 'mime', 'checksum');
        if ($ids !== null) {
            $q->whereIntegerInRaw('v.id', $ids);
        }
        if ($lock) {
            $q->lockForUpdate();
        }
        return $q->orderByDesc('v.id')->get()->keyBy('id')->all();
    }

    public function read(User $user, int $id): object
    {
        $version = $this->owned($user)->whereNull('revoked_at')
            ->join('doc_source_versions as v', 'doc_sources.id', '=', 'v.document_id')
            ->where('v.id', $id)->first(['v.*', 'latest']);
        abort_unless($version, 404);
        $version->payload = base64_decode($version->payload, true);
        abort_unless(is_string($version->payload) && hash_equals($version->checksum, hash('sha256', $version->payload)), 409);

        return $version;
    }

    public function upload(User $user, UploadedFile $file, string $key, ?int $doc, ?int $base): object
    {
        $name = $file->getClientOriginalName();
        $bytes = $file->get();
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
        $valid = match (strtolower(pathinfo($name, PATHINFO_EXTENSION))) {
            'txt', 'md' => in_array($mime, ['text/plain', 'text/markdown'], true)
                && mb_check_encoding($bytes, 'UTF-8') && !str_contains($bytes, "\0"),
            'pdf' => $mime === 'application/pdf' && str_starts_with($bytes, '%PDF-'),
            'jpg', 'jpeg', 'png' => in_array($mime, ['image/jpeg', 'image/png'], true)
                && @getimagesizefromstring($bytes) !== false
                && ($mime === 'image/png') === (strtolower(pathinfo($name, PATHINFO_EXTENSION)) === 'png'),
            default => false,
        };
        if (!$valid || $bytes === '' || strlen($bytes) > 1048576 || mb_strlen($name) > 160
            || preg_match('/[\pC\/\\\\"]|^\./u', $name)) {
            throw ValidationException::withMessages(['file'=>'Chọn TXT/MD UTF-8, PDF, JPEG hoặc PNG đúng định dạng, tối đa 1 MiB.']);
        }

        $checksum = hash('sha256', $bytes);
        $fingerprint = hash('sha256', json_encode([$name, $checksum, $doc, $base], JSON_THROW_ON_ERROR));
        $request = ['request_key'=>strtolower($key), 'actor_id'=>$user->id];
        $save = function (?UniqueConstraintViolationException $error = null) use ($request, $user, $doc, $base, $name, $mime, $bytes, $checksum, $fingerprint) {
            $owned = $this->owned($user)->whereNull('revoked_at')->lockForUpdate();
            if ($doc) {
                $current = (clone $owned)->find($doc);
                abort_unless($current, 404);
            }
            $versions = DB::table('doc_source_versions');
            if ($found = (clone $versions)->where($request)->first(['id', 'fingerprint', 'document_id'])) {
                abort_unless($owned->find($found->document_id), 404);
                abort_unless(hash_equals($found->fingerprint, $fingerprint), 409);
                return $found->id;
            }
            if ($error) {
                throw $error;
            }
            if ($doc) {
                if ((int) $current->latest !== $base) {
                    throw new ConflictHttpException('Tệp đã thay đổi. Hãy kiểm tra phiên bản mới nhất.');
                }
                DB::table('doc_sources')->where('id', $doc)->update(['latest'=>$base + 1]);
            } else {
                $doc = DB::table('doc_sources')->insertGetId([
                    'scope_key'=>$this->scope->key($user), 'owner_id'=>$user->id, 'latest'=>1,
                ]);
            }

            return $versions->insertGetId($request + [
                'document_id'=>$doc, 'revision'=>($base ?? 0) + 1, 'fingerprint'=>$fingerprint,
                'created_at'=>now('UTC'), 'filename'=>$name, 'mime'=>$mime, 'bytes'=>strlen($bytes),
                'checksum'=>$checksum, 'payload'=>base64_encode($bytes),
            ]);
        };

        try {
            $id = DB::transaction(fn () => $save(), 3);
        } catch (UniqueConstraintViolationException $e) {
            $id = DB::transaction(fn () => $save($e));
        }

        return $this->available($user, [$id])[$id] ?? abort(404);
    }

    public function revoke(User $user, int $id, string $reason, string $key): void
    {
        DB::transaction(function () use ($user, $id, $reason, $key) {
            $doc = $this->owned($user)->lockForUpdate()->find($id);
            abort_unless($doc, 404);
            if ($doc->revoked_at) {
                abort_unless(strtolower($doc->revoke_key) === $key && $doc->reason === $reason, 409);
                return;
            }
            // Chỉ chủ sở hữu có thể thu hồi, owner_id chính là người thao tác.
            DB::table('doc_sources')->where('id', $id)->update([
                'revoked_at'=>now('UTC'), 'reason'=>$reason, 'revoke_key'=>$key,
            ]);
        });
    }
}
