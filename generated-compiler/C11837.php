<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11837 {
public static function f11837($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 3;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = ord($__astroCompiler_M[$t0]);
$l4 = $l0;
do {
$t1 = ($l0 < 10);
if ($t1) { break 1; }
$l3 = 1;
$l4 = __divu($l0, 100);
$t2 = ((((($l0 - (__mul32($l4, 100))) & 0xFFFFFFFF) & 255) << (1 & 31)) & 0xFFFFFFFF) + 1259098; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 14; $t4 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8)); if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
} while (false);
do {
do {
$t5 = ($l0 === 0);
if ($t5) { break 1; }
$t6 = ($l4 === 0);
if ($t6) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t7 = (($l4 << (1 & 31)) & 0xFFFFFFFF) + 1259099; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = (((($l2 + 13) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t9 = ord($__astroCompiler_M[$t7]); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
} while (false);
$t10 = C11790::f11790($l1, 1, 1, 0, ((($l2 + 13) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, $l3 ^ 3);
$l3 = $t10;
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
