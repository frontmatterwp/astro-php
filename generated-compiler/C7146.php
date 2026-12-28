<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7146 {
public static function f7146($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = 0;
do {
$t0 = C7139::f7139(($l0 ^ 4294967295) >> (31 & 31), $l0, 1194908);
$l0 = $t0;
$t1 = (__s32($l0) < __s32(0));
if ($t1) { break 1; }
$t2 = $l1 + 28; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 24; $t5 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$l2 = 1;
} while (false);
$t6 = $l1 + 20; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C7140::f7140(($l1 + 8) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF, 1194924);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l0 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C1534::f1534($l0, (((($l0 + (unpack('V', $__astroCompiler_M, $t9)[1])) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) & ((0 - $l0) & 0xFFFFFFFF));
$l0 = $t10;
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
