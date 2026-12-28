<?php
declare(strict_types=1);
namespace AstroPHP\Internal\CompilerGenerated;

function __host_range(int $p, int $n): bool {
    global $__astroCompiler_N;
    return $p>=0 && $n>=0 && $p<=$__astroCompiler_N-$n;
}
function __import_wasi_snapshot_preview1_environ_get(int $a,int $b): int { return 0; }
function __import_wasi_snapshot_preview1_environ_sizes_get(int $a,int $b): int {
    global $__astroCompiler_M;
    if (!__host_range($a,4)||!__host_range($b,4)) return 21;
    __st32($__astroCompiler_M,$a,0);__st32($__astroCompiler_M,$b,0);
    return 0;
}
function __import_wasi_snapshot_preview1_random_get(int $p,int $n): int {
    if(!__host_range($p,$n))return 21;
    if($n)__mem_write($p,random_bytes($n));
    return 0;
}
function __import_wasi_snapshot_preview1_clock_time_get(int $clock,int $precision,int $p): int {
    global $__astroCompiler_M;
    if(!__host_range($p,8))return 21;
    if($clock!==0&&$clock!==1)return 28;
    __st64($__astroCompiler_M,$p,$clock===0?(int)(microtime(true)*1e9):hrtime(true));return 0;
}
function __import_wasi_snapshot_preview1_fd_write(int $fd,int $iov,int $n,int $out): int { return 8; }
function __import_wasi_snapshot_preview1_proc_exit(int $c): never { throw new \RuntimeException("Compiler WASM exited: $c"); }
