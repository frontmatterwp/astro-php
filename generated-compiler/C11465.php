<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11465 {
public static function f11465($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$l2 = (($l2 > 16)) ? (unpack('V', $__astroCompiler_M, $t0)[1]) : $l2;
$t2 = (__s32($l2) > __s32(4294967295));
if ($t2) { break 1; }
C11812::f11812(1228136, 17, 1228616);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11466::f11466(($l1 + 8) & 0xFFFFFFFF, $l0, (1 << (((32 - (__clz32($l2))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C11420::f11420(unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
