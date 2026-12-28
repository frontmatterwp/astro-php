<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7220 {
public static function f7220($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
do {
$l2 = (($l2 > 16)) ? $l2 : 16;
$l4 = ((($l3 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t0 = ($l4 < $l3);
if ($t0) { break 1; }
$l3 = 0;
do {
do {
do {
$l4 = $l4 & ((0 - $l2) & 0xFFFFFFFF);
$l1 = (($l1 > $l4)) ? $l1 : $l4;
$t1 = ($l1 < 4096);
if ($t1) { break 1; }
$l4 = ($l1 + 4143) & 0xFFFFFFFF;
$t2 = ($l4 < (($l1 + 48) & 0xFFFFFFFF));
if ($t2) { break 3; }
$l3 = $l4 & 4294963200;
break 2;
} while (false);
$l3 = (1 << (((32 - (__clz32((($l1 + 47) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
} while (false);
$l1 = ($l3 + 4294967272) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967248) & 0xFFFFFFFF;
$t3 = ($l1 < $l3);
if ($t3) { break 2; }
$t4 = $l0 + 12; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l3 = 1;
} while (false);
$t10 = $l0; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
return;
} while (false);
C7223::f7223();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
