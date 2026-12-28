<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6998 {
public static function f6998($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l1 >= (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$l2 = 1;
do {
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (((unpack('V', $__astroCompiler_M, $t3)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l3 < 128);
if ($t5) { break 1; }
$l2 = 2;
$t6 = ($l3 < 2048);
if ($t6) { break 1; }
$l2 = (($l3 < 65536)) ? 3 : 4;
} while (false);
$t7 = $l0 + 20; $t8 = ($l1 + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 24; $t11 = ((unpack('V', $__astroCompiler_M, $t9)[1]) + $l2) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
