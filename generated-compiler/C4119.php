<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4119 {
public static function f4119($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C4073::f4073(($l2 + 48) & 0xFFFFFFFF, $l1, 24);
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = ($l4 === 101);
if ($t2) { break 1; }
$t3 = ($l4 === 110);
if ($t3) { break 2; }
C3519::f3519($l2, $l1);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l3 = ord($__astroCompiler_M[$t5]);
break 7;
} while (false);
C3604::f3604($l1);
$t6 = $l1 + 296; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) + 4294967254) & 0xFFFFFFFF;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 2; } elseif ($t7 === 2) { break 2; } elseif ($t7 === 3) { break 2; } elseif ($t7 === 4) { break 2; } elseif ($t7 === 5) { break 4; } elseif ($t7 === 6) { break 5; } else { break 2; }
} while (false);
C4128::f4128(($l2 + 40) & 0xFFFFFFFF, $l1, $l3, 2);
$t8 = $l2 + 44; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 40; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l3 = ord($__astroCompiler_M[$t9]);
break 5;
} while (false);
C3604::f3604($l1);
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C4129::f4129($l3, unpack('V', $__astroCompiler_M, $t10)[1]);
C3540::f3540(($l2 + 8) & 0xFFFFFFFF, $l1, $t11);
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l3 = ord($__astroCompiler_M[$t13]);
break 4;
} while (false);
C4073::f4073(($l2 + 72) & 0xFFFFFFFF, $l1, 42);
$t14 = $l1 + 548; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l4 = unpack('V', $__astroCompiler_M, $t14)[1];
C3955::f3955(($l1 + 360) & 0xFFFFFFFF, $l3, $l4);
$t15 = $l1 + 544; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C4078::f4078(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t15)[1], $l3, $l4, ($l2 + 48) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$t16 = $l2 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$l3 = 8;
break 3;
} while (false);
C3604::f3604($l1);
C4128::f4128(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, 0);
$t17 = $l2 + 28; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l1 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l2 + 24; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l3 = ord($__astroCompiler_M[$t18]);
break 2;
} while (false);
C3604::f3604($l1);
C4128::f4128(($l2 + 32) & 0xFFFFFFFF, $l1, $l3, 1);
$t19 = $l2 + 36; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l2 + 32; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l3 = ord($__astroCompiler_M[$t20]);
} while (false);
$t21 = $l0 + 4; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = $l3; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
