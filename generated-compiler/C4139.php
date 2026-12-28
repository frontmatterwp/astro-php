<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4139 {
public static function f4139($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C4127::f4127(($l4 + 24) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
$t0 = (($l3 & 255) > 12);
if ($t0) { break 1; }
C3552::f3552($l1, 25);
C4140::f4140(($l4 + 16) & 0xFFFFFFFF, $l1, 13);
$t1 = $l4 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
$t2 = $l4 + 16; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l6 = ord($__astroCompiler_M[$t2]);
$t3 = ($l6 !== 31);
if ($t3) { break 1; }
$t4 = $l5; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l5 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C4141::f4141(unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$l3 = $t6;
break 3;
} while (false);
$t7 = $l1 + 548; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
do {
$t8 = $l1 + 544; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l8 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l3 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l1 < 44);
if ($t11) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t12 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ($l1 < (unpack('V', $__astroCompiler_M, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l3 + 16; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
} while (false);
$t16 = C7214::f7214($l8, 4, 44);
$l1 = $t16;
$t17 = ($l1 === 0);
if ($t17) { break 5; }
} while (false);
$t18 = $l1 + 4; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 24; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l1 + 8; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l4 + 32; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l1 + 16; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l4 + 40; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 24; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l1 + 40; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 36; $t34 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 32; $t36 = $l6; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$l3 = 31;
break 3;
} while (false);
$t37 = $l4 + 24; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l4 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = C4142::f4142(unpack('V', $__astroCompiler_M, $t37)[1], unpack('V', $__astroCompiler_M, $t38)[1]);
$l3 = $t39;
} while (false);
C3540::f3540(($l4 + 8) & 0xFFFFFFFF, $l1, $l3);
$t40 = $l4 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l1 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l4 + 8; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$l3 = ord($__astroCompiler_M[$t41]);
} while (false);
$t42 = $l0; $t43 = $l3; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = $l0 + 4; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
