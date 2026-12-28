<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5990 {
public static function f5990($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
C5991::f5991($l2, $l0);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 2; }
$l3 = 0;
$t4 = (__s32($l1) <= __s32(0));
if ($t4) { break 1; }
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l3 = (int)(__ltu64((unpack('P', $__astroCompiler_M, $t5)[1]), $l1));
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
C11812::f11812(1154580, 28, 1154608);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
