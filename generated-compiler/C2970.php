<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2970 {
public static function f2970($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 352; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1182::f1182(($l3 + 32) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t0)[1]) + ((int)(((unpack('V', $__astroCompiler_M, $t1)[1]) !== 0)))) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1]);
C5931::f5931(($l3 + 24) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t3 = $l3 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l3 + 60; $t6 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 56; $t8 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 48; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 52; $t12 = ($l5 + (__mul32($l4, 48))) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
C1424::f1424(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, $l3);
do {
$t13 = $l1 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l1 === 0);
if ($t14) { break 1; }
$t15 = $l1 + 44; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C2967::f2967(($l3 + 16) & 0xFFFFFFFF, $l0, (unpack('V', $__astroCompiler_M, $t15)[1]) ? (($l1 + 44) & 0xFFFFFFFF) : 0, $l2);
$t16 = $l3 + 16; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C1409::f1409(($l3 + 48) & 0xFFFFFFFF, ord($__astroCompiler_M[$t16]), unpack('V', $__astroCompiler_M, $t17)[1]);
C2736::f2736(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
} while (false);
$t18 = $l2 + 352; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C1184::f1184(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t18)[1], 0, 0, ($l3 + 32) & 0xFFFFFFFF);
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
