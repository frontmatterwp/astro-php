<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4625 {
public static function f4625($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
C3604::f3604($l0);
$t1 = $l0 + 288; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
C4047::f4047(($l1 + 16) & 0xFFFFFFFF, $l0);
$t2 = $l0 + 548; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l6 = ord($__astroCompiler_M[$t4]);
C3552::f3552($l0, 132);
$l4 = (($l4 > $l3)) ? $l4 : $l3;
$t5 = $l0 + 304; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 308; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C7106::f7106(($l1 + 8) & 0xFFFFFFFF, $l3, $l4, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C7170::f7170($l1, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
$t9 = $l1; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('P', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 44; $t11 = 4294967295; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 36; $t13 = $l9; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l1 + 32; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 28; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = C3680::f3680($l0, ($l1 + 28) & 0xFFFFFFFF);
$l7 = $t18;
$t19 = $l0 + 544; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l8 = unpack('V', $__astroCompiler_M, $t19)[1];
C1409::f1409(($l1 + 48) & 0xFFFFFFFF, $l6, $l5);
$t20 = C2775::f2775($l8, $l3, $l4, ($l1 + 48) & 0xFFFFFFFF);
$l3 = $t20;
$t21 = $l0 + 544; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 548; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = C4533::f4533(unpack('V', $__astroCompiler_M, $t21)[1], $l2, unpack('V', $__astroCompiler_M, $t22)[1], 0, $l7, 1, $l3);
$l0 = $t23;
$__astroCompiler_G0 = ($l1 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
