<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11378 {
public static function f11378($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = (__s32((__s8_32($l2 & 255))) > __s32(4294967295));
if ($t0) { break 1; }
$l4 = 1;
break 2;
} while (false);
$l4 = 255;
$l5 = ($l1 + ($l2 & 255)) & 0xFFFFFFFF;
$t1 = $l5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l1 = ord($__astroCompiler_M[$t1]);
$t2 = ($l1 === ($l3 & 255));
if ($t2) { break 1; }
do {
$t3 = ($l1 === 128);
if ($t3) { break 1; }
$l4 = 2;
break 2;
} while (false);
$t4 = $l5; $t5 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
} while (false);
$t6 = $l0 + 1; $t7 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l0; $t9 = $l4; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
