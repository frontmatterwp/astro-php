<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10605 {
public static function f10605($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 255;
$l4 = 255;
$l5 = 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t0 = (($l4 & 255) !== 255);
if ($t0) { break 1; }
$t1 = $l1 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l6 = ord($__astroCompiler_M[$t1]);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l7 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l7 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l9 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l7 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
C10603::f10603(($l2 + 44) & 0xFFFFFFFF, $l1);
do {
$t6 = $l2 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 4294967294);
if ($t7) { break 1; }
$t8 = $l1 + 5; $t9 = $l6; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l6 + 28; $t12 = $l8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 24; $t14 = $l9; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l6 + 20; $t16 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 44) & 0xFFFFFFFF, 36);
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) === 4294967294);
if ($t18) { break 2; }
C7435::f7435(($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
do {
$t19 = (($l3 & 255) !== 255);
if ($t19) { break 1; }
$t20 = $l1 + 5; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l6 = ord($__astroCompiler_M[$t20]);
$t21 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l7 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l7 + 28; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l8 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l7 + 24; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l9 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l7 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l7 = unpack('V', $__astroCompiler_M, $t24)[1];
C10604::f10604(($l2 + 44) & 0xFFFFFFFF, $l1);
do {
$t25 = $l2 + 44; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = ((unpack('V', $__astroCompiler_M, $t25)[1]) === 4294967294);
if ($t26) { break 1; }
$t27 = $l1 + 5; $t28 = $l6; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l6 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l6 + 28; $t31 = $l8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l6 + 24; $t33 = $l9; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l6 + 20; $t35 = $l7; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 44) & 0xFFFFFFFF, 36);
$t36 = $l2 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ((unpack('V', $__astroCompiler_M, $t36)[1]) === 4294967294);
if ($t37) { break 2; }
C7435::f7435(($l2 + 8) & 0xFFFFFFFF);
$l3 = 0;
} while (false);
$t38 = $l0 + 4; $t39 = $l3; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = $l0; $t41 = 4294967294; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 5; $t43 = ((($l5 & 255) === 255)) ? 0 : $l5; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
$t44 = $l2 + 12; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$l3 = ord($__astroCompiler_M[$t44]);
C7435::f7435(($l2 + 8) & 0xFFFFFFFF);
continue 2;
} while (false);
$t45 = $l2 + 12; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$l4 = ord($__astroCompiler_M[$t45]);
C7435::f7435(($l2 + 8) & 0xFFFFFFFF);
$l5 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
