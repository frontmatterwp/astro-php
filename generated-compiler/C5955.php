<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5955 {
public static function f5955($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1 + 6; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l6 = ord($__astroCompiler_M[$t1]);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l7 = ord($__astroCompiler_M[$t2]);
$l8 = 0;
$t3 = $l1 + 7; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l9 = (ord($__astroCompiler_M[$t3])) & 255;
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C799::f799(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, 1153956);
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l4 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C5952::f5952($l4, $l5, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
do {
$t6 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (unpack('V', $__astroCompiler_M, $t6)[1]) & 1;
if ($t7) { break 1; }
break 3;
} while (false);
$t8 = $l4 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l10 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + $l1) & 0xFFFFFFFF;
$l11 = ($l10 - $l7) & 0xFFFFFFFF;
$l1 = ($l10 + 1) & 0xFFFFFFFF;
$t9 = ($l10 < $l7);
if ($t9) { continue 1; }
$l10 = ($l11 + $l6) & 0xFFFFFFFF;
$t10 = ($l10 < $l11);
if ($t10) { continue 1; }
$t11 = ($l10 >= $l3);
if ($t11) { continue 1; }
$t12 = (($l2 + $l10) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== $l9);
if ($t13) { continue 1; }
break;
}
$l8 = 1;
} while (false);
$t14 = $l0 + 4; $t15 = $l11; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
