<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5514 {
public static function f5514($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C5426::f5426($l0, 73, $l1);
$t0 = C6168::f6168($l1);
C5427::f5427($l0, ($t0) ? 13 : 12, ($l1 + 28) & 0xFFFFFFFF);
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l2 === 0);
if ($t2) { break 1; }
C5429::f5429($l0, $l2);
} while (false);
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C5430::f5430($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
do {
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l2 === 0);
if ($t5) { break 1; }
C5431::f5431($l0, $l2);
} while (false);
do {
do {
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C6163::f6163(unpack('V', $__astroCompiler_M, $t6)[1]);
$t8 = $t7;
if ($t8) { break 1; }
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) === 0);
if ($t10) { break 2; }
} while (false);
C5795::f5795($l0);
} while (false);
$t11 = $l1 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C5554::f5554($l0, unpack('V', $__astroCompiler_M, $t11)[1]);
C5428::f5428($l0);
C5445::f5445($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
