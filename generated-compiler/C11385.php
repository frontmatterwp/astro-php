<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11385 {
public static function f11385($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 < 513);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 512; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l1 = ord($__astroCompiler_M[$t3]);
$t4 = $l0 + 1; $t5 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l0; $t7 = (int)((__s32((($l1 << (24 & 31)) & 0xFFFFFFFF)) > __s32(4294967295))); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
return;
} while (false);
C11779::f11779(512, $l2, 1221472);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
