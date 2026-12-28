<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4664 {
public static function f4664($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
$t0 = (($l1 & 255) !== 12);
if ($t0) { break 1; }
do {
$t1 = $l2 + 28; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 0);
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C4639::f4639(unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
C3573::f3573(($l3 + 320) & 0xFFFFFFFF, $t5);
} while (false);
$t6 = $l2 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l6 = ord($__astroCompiler_M[$t7]);
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l7 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l8 = ord($__astroCompiler_M[$t9]);
$t10 = $l2 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l10 = unpack('V', $__astroCompiler_M, $t11)[1];
do {
do {
$t12 = $l3 + 544; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l2 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l2 < 28);
if ($t15) { break 1; }
$l2 = (($l2 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t16 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ($l2 < (unpack('V', $__astroCompiler_M, $t16)[1]));
if ($t17) { break 1; }
$t18 = $l1 + 16; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
$t20 = C7214::f7214($l3, 4, 28);
$l2 = $t20;
$t21 = ($l2 === 0);
if ($t21) { break 3; }
} while (false);
$t22 = $l2 + 24; $t23 = 4294967295; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 20; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 16; $t27 = $l6; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l2 + 12; $t29 = $l7; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 8; $t31 = $l8; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l2 + 4; $t33 = $l9; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2; $t35 = $l10; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$l1 = 16;
break 3;
} while (false);
C4168::f4168(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$t36 = $l4 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l2 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 8; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l1 = ord($__astroCompiler_M[$t37]);
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = $l0; $t39 = $l1; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = $l0 + 4; $t41 = $l2; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
