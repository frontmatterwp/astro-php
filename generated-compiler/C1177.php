<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1177 {
public static function f1177($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = C1175::f1175($l1, $l2, $l3);
$l3 = $t0;
$t1 = $l3;
if ($t1) { break 1; }
$l1 = 2;
break 2;
} while (false);
C1267::f1267(($l4 + 4) & 0xFFFFFFFF, $l1, $l3);
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l1 = ord($__astroCompiler_M[$t2]);
$t3 = $l4 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
} while (false);
$t4 = $l0 + 4; $t5 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l0; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
