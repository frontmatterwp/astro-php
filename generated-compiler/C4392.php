<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4392 {
public static function f4392($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('P', $__astroCompiler_M, $t0)[1];
C4115::f4115(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t1 = $l2 + 24; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = ord($__astroCompiler_M[$t1]);
$t2 = ($l3 > 5);
if ($t2) { break 1; }
$t3 = (45 >> ($l3 & 31)) & 1;
if ($t3) { break 2; }
} while (false);
C3529::f3529(($l2 + 16) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l3 = ord($__astroCompiler_M[$t5]);
break 2;
} while (false);
$t6 = $l1 + 544; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 548; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l2 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C4393::f4393(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t6)[1], ($l4 & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t7)[1], ((__shru64(3298568503296, (((($l3 << (3 & 31)) & 0xFFFFFFFF)) & 248))) & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t8)[1]);
$l3 = 22;
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
} while (false);
$t10 = $l0; $t11 = $l3; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$t12 = $l0 + 4; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
