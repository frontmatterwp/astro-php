<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4101 {
public static function f4101($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l7 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = C4102::f4102(((unpack('P', $__astroCompiler_M, $t1)[1]) & 0xFFFFFFFF));
$l3 = $t2;
C3604::f3604($l1);
$t3 = $l1 + 206; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l4 = ord($__astroCompiler_M[$t3]);
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C4103::f4103($l2, $l1, unpack('V', $__astroCompiler_M, $t4)[1]);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 12; $t7 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l6 = ord($__astroCompiler_M[$t8]);
$t9 = $l2 + 8; $t10 = $l6; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$l3 = $l3 & 255;
do {
$t11 = ($l4 === 0);
if ($t11) { break 1; }
C4104::f4104(($l2 + 8) & 0xFFFFFFFF);
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l6 = ord($__astroCompiler_M[$t13]);
} while (false);
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C4105::f4105(unpack('V', $__astroCompiler_M, $t14)[1], ($l7 & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t15)[1], $l3, $l6, $l5);
$t17 = $l0 + 4; $t18 = $t16; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = 28; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
