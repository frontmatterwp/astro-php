<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6046 {
public static function f6046($l0, $l1, $l2, $l3) {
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
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = 0;
do {
$t0 = C11689::f11689((float)$l3);
$l10 = ceil((($t0 * ((float)$l2)) * (0.03125)));
$t1 = (((int)(($l10 > (-1.0)))) === 0);
if ($t1) { break 1; }
$t2 = (((int)(($l10 < (4294967296.0)))) === 0);
if ($t2) { break 1; }
$l5 = __trunc_u32($l10);
} while (false);
C5972::f5972(($l4 + 36) & 0xFFFFFFFF, $l5);
do {
do {
$l5 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t3 = $l5 + 1156196; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l6 === 0);
if ($t4) { break 1; }
$t5 = $l5 + 1156192; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l11 = unpack('V', $__astroCompiler_M, $t5)[1];
$l5 = __remu($l2, $l6);
C6017::f6017(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, ($l5) ? $l5 : $l6, 1155636);
$t6 = $l4 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('V', $__astroCompiler_M, $t7)[1];
$l5 = 0;
do {
$t8 = $l4 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 1; }
$t10 = $l4 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l2 = unpack('V', $__astroCompiler_M, $t10)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l5 = ((__mul32($l5, $l3)) + (ord($__astroCompiler_M[$t11]))) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t12 = $l1;
if ($t12) { continue 1; }
break;
}
} while (false);
C5973::f5973(($l4 + 36) & 0xFFFFFFFF, $l5);
$t13 = $l4 + 24; $t14 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 20; $t16 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4 + 16; $t18 = $l8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C6002::f6002(($l4 + 8) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF);
$t19 = $l4 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l1 === 0);
if ($t20) { break 3; }
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
do {
do {
$t22 = $l4 + 44; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l9 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l9 === 0);
if ($t23) { break 1; }
$t24 = $l4 + 40; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l7 = unpack('V', $__astroCompiler_M, $t24)[1];
$l2 = ((($l7 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t25 = ($l2 === 0);
if ($t25) { break 1; }
$t26 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = ((unpack('V', $__astroCompiler_M, $t26)[1]) === 0);
if ($t27) { break 2; }
} while (false);
C5973::f5973(($l4 + 36) & 0xFFFFFFFF, 0);
$t28 = $l4 + 44; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l9 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l4 + 40; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l7 = unpack('V', $__astroCompiler_M, $t29)[1];
} while (false);
$l8 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$l12 = 0;
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t30 = ($l8 === $l2);
if ($t30) { break 2; }
$l5 = ($l7 + $l2) & 0xFFFFFFFF;
$t31 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l12 = __add64((__mul64((unpack('V', $__astroCompiler_M, $t31)[1]), $l11)), $l12);
$t32 = $l5; $t33 = $l12; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l12 = __shru64($l12, 32);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 0;
do {
$t34 = ($l6 === 0);
if ($t34) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t35 = $l1; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$l2 = ((__mul32($l2, $l3)) + (ord($__astroCompiler_M[$t35]))) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t36 = $l6;
if ($t36) { continue 1; }
break;
}
} while (false);
$t37 = $l4 + 32; $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = C6080::f6080($l7, $l9, ($l4 + 32) & 0xFFFFFFFF, 1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11820::f11820(1155620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C6060::f6060($l0, ($l4 + 36) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
