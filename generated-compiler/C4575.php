<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4575 {
public static function f4575($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C4576::f4576(($l3 + 56) & 0xFFFFFFFF, $l0, $l1, $l2);
$t0 = $l3 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = $l3 + 60; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { break 1; }
C4577::f4577(($l3 + 64) & 0xFFFFFFFF, $l0, $l2);
$t3 = $l3 + 84; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = $l3 + 80; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (((unpack('V', $__astroCompiler_M, $t4)[1]) & 1) === 0);
if ($t5) { break 1; }
$t6 = $l3 + 88; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$l4 = ($l4 + 8) & 0xFFFFFFFF;
C6306::f6306(($l3 + 16) & 0xFFFFFFFF, $l4);
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
C6306::f6306(($l3 + 8) & 0xFFFFFFFF, $l4);
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 304; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 308; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C7106::f7106($l3, unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1]);
$t13 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C4578::f4578($l6, $l5, $l2, $l1, unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1]);
$t16 = C3538::f3538($l0, $t15);
$l0 = $t16;
break 4;
} while (false);
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$l6 = ($l2 + 8) & 0xFFFFFFFF;
$t17 = C4579::f4579($l5, $l6);
$t18 = $t17;
if ($t18) { break 2; }
C6306::f6306(($l3 + 48) & 0xFFFFFFFF, $l5);
$t19 = $l3 + 52; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l7 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l3 + 48; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
C6306::f6306(($l3 + 40) & 0xFFFFFFFF, $l6);
$t21 = $l3 + 44; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l3 + 40; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l9 = unpack('V', $__astroCompiler_M, $t22)[1];
C6306::f6306(($l3 + 32) & 0xFFFFFFFF, $l5);
$t23 = $l3 + 32; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l3 + 36; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 304; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 308; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C7106::f7106(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t23)[1], unpack('V', $__astroCompiler_M, $t24)[1], unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1]);
$t27 = $l3 + 24; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l3 + 28; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = C4578::f4578($l8, $l7, $l9, $l6, unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1]);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t29);
break 2;
} while (false);
$l2 = 0;
$t30 = $l3 + 72; $t31 = 0; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 64; $t33 = 4; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l0 + 544; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 76; $t36 = unpack('V', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$t37 = $l0 + 544; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 548; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = C3667::f3667(unpack('V', $__astroCompiler_M, $t37)[1], $l1, unpack('V', $__astroCompiler_M, $t38)[1], $l4, ($l3 + 64) & 0xFFFFFFFF, $l2);
$l0 = $t39;
} while (false);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
