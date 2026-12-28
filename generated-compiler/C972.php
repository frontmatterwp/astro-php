<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C972 {
public static function f972($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
$l6 = 0;
$l5 = 0;
do {
do {
$t0 = ($l2 < $l1);
if ($t0) { break 1; }
$t1 = ($l2 > $l4);
if ($t1) { break 1; }
do {
do {
do {
$t2 = ($l1 === $l4);
if ($t2) { break 1; }
do {
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$t4 = (($l3 + $l1) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (__s32((__s8_32(ord($__astroCompiler_M[$t4])))) <= __s32(4294967231));
if ($t5) { break 6; }
} while (false);
$t6 = ($l2 !== $l4);
if ($t6) { break 2; }
} while (false);
$l5 = ($l3 + $l1) & 0xFFFFFFFF;
break 2;
} while (false);
$t7 = (($l3 + $l2) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l5 = ((__s32((__s8_32(ord($__astroCompiler_M[$t7])))) > __s32(4294967231))) ? (($l3 + $l1) & 0xFFFFFFFF) : 0;
} while (false);
$l6 = ($l2 - $l1) & 0xFFFFFFFF;
break 2;
} while (false);
} while (false);
$t8 = $l0 + 4; $t9 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
