<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4198 {
public static function f4198($l0, $l1) {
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
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l8 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = C3601::f3601($l1, 39);
$l3 = $t1;
$t2 = $l1 + 553; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$t3 = $l1 + 553; $t4 = (($l3) ? 4 : 0) | $l4; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
C4199::f4199(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 543; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = (((((ord($__astroCompiler_M[$t7])) + 4294967291) & 0xFFFFFFFF) & 255) >= 2);
if ($t8) { break 1; }
$t9 = $l5 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) !== 1);
if ($t10) { break 1; }
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l6 = ($l5 + 8) & 0xFFFFFFFF;
$t12 = ord($__astroCompiler_M[$t11]);
$t13 = C4200::f4200($l6, 1115408);
$t14 = $t13 + 36; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ($t12 | ((int)(((ord($__astroCompiler_M[$t14])) !== 255)))) & 1;
if ($t15) { break 1; }
$t16 = C4200::f4200($l6, 1115424);
$l6 = $t16;
$t17 = $l6 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l6 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C4201::f4201(unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t19);
} while (false);
C4202::f4202(($l2 + 16) & 0xFFFFFFFF, $l1, 4, 2);
$t20 = $l2 + 44; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l6 = unpack('V', $__astroCompiler_M, $t20)[1];
do {
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (((unpack('V', $__astroCompiler_M, $t21)[1]) & 1) === 0);
if ($t22) { break 1; }
$t23 = $l2 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l2 + 24; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = C4203::f4203(unpack('V', $__astroCompiler_M, $t23)[1], unpack('V', $__astroCompiler_M, $t24)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t25);
} while (false);
$l7 = $l4 & 4;
$l4 = 0;
do {
$t26 = $l1 + 552; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ((ord($__astroCompiler_M[$t26])) !== 1);
if ($t27) { break 1; }
$t28 = C4204::f4204($l1);
$l4 = $t28;
} while (false);
$t29 = $l1 + 553; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = $l1 + 553; $t31 = ((ord($__astroCompiler_M[$t29])) & 251) | $l7; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
do {
$t32 = $l1 + 296; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = (((unpack('P', $__astroCompiler_M, $t32)[1]) & 256) === 0);
if ($t33) { break 1; }
$t34 = $l1 + 288; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$l9 = unpack('P', $__astroCompiler_M, $t34)[1];
$t35 = C4197::f4197(($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t35);
} while (false);
C3552::f3552($l1, 148);
$t36 = $l0 + 16; $t37 = $l3; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$t38 = $l0 + 8; $t39 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 4; $t43 = $l5; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 12; $t45 = $l8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
