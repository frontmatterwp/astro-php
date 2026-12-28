<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4165 {
public static function f4165($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l7;
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = C4166::f4166(ord($__astroCompiler_M[$t0]));
$l8 = $t1;
do {
$t2 = $l5; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 1);
if ($t3) { break 1; }
do {
$l9 = $l3 & 255;
$t4 = ($l9 === 10);
if ($t4) { break 1; }
$t5 = ($l9 !== 23);
if ($t5) { break 2; }
} while (false);
$t6 = $l5 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l5 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C4167::f4167(unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t8);
} while (false);
C4168::f4168(($l7 + 8) & 0xFFFFFFFF, $l3, $l4, $l1);
$t9 = $l7 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l7 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l4 = ord($__astroCompiler_M[$t10]);
C3604::f3604($l1);
C4164::f4164($l7, $l1, $l6);
$t11 = $l1 + 548; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l7 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l9 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l7; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l10 = ord($__astroCompiler_M[$t13]);
do {
do {
do {
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l11 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l11 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l3 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l3 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l1 < 32);
if ($t17) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t18 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ($l1 < (unpack('V', $__astroCompiler_M, $t18)[1]));
if ($t19) { break 1; }
$t20 = $l3 + 16; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = C7214::f7214($l11, 4, 32);
$l1 = $t22;
$t23 = ($l1 === 0);
if ($t23) { break 2; }
} while (false);
$t24 = $l1 + 28; $t25 = $l8 & 255; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$t26 = $l1 + 24; $t27 = 4294967295; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 16; $t29 = $l10; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$t30 = $l1 + 8; $t31 = $l4; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l1 + 4; $t33 = $l6; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1; $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 20; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1 + 12; $t39 = $l5; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 4; $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0; $t43 = 12; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$__astroCompiler_G0 = ($l7 + 16) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
