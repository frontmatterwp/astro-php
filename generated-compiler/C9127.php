<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9127 {
public static function f9127($l0, $l1) {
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
$l10 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l1 + 8) & 0xFFFFFFFF;
$l4 = ($l1 + 16) & 0xFFFFFFFF;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l5 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$l6 = ($l5 + 28) & 0xFFFFFFFF;
$t3 = $l1; $t4 = $l6; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l5; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('P', $__astroCompiler_M, $t5)[1];
$t6 = $l5 + 8; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l9 = unpack('P', $__astroCompiler_M, $t6)[1];
$t7 = $l5 + 16; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l10 = unpack('P', $__astroCompiler_M, $t7)[1];
$t8 = $l5 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l2 + 40; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 32; $t12 = $l10; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l2 + 24; $t14 = $l9; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l2 + 16; $t16 = $l8; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$l5 = $l6;
break 2;
} while (false);
C9128::f9128(($l2 + 8) & 0xFFFFFFFF, $l4);
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C7405::f7405(($l2 + 16) & 0xFFFFFFFF, ord($__astroCompiler_M[$t17]), unpack('V', $__astroCompiler_M, $t18)[1], $l1, $l3);
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
} while (false);
do {
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) === 255);
if ($t21) { break 1; }
do {
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ($l7 !== (unpack('V', $__astroCompiler_M, $t23)[1]));
if ($t24) { break 1; }
$t25 = C9129::f9129($l1);
$l6 = ($t25 + 1) & 0xFFFFFFFF;
C9130::f9130($l0, ($l6) ? $l6 : 4294967295);
} while (false);
$t26 = $l0 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = ((unpack('V', $__astroCompiler_M, $t26)[1]) + (__mul32($l7, 28))) & 0xFFFFFFFF;
$t27 = $l2 + 40; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l6 + 24; $t29 = unpack('V', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 32; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l6 + 16; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l2 + 24; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l6 + 8; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l2 + 16; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l6; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l0 + 8; $t40 = ($l7 + 1) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
continue 2;
} while (false);
break;
}
C9131::f9131($l4);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
