<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4373 {
public static function f4373($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = ($l1 + 4294967264) & 0xFFFFFFFF;
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 2; } else { break 1; }
} while (false);
$t2 = ($l1 + 4294967230) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } else { break 9; }
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]) + 68; $t5 = 1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
return;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l0 = ord($__astroCompiler_M[$t7]);
$t8 = ($l0 === 11);
if ($t8) { break 3; }
do {
$t9 = ($l0 === 19);
if ($t9) { break 1; }
$t10 = ($l0 !== 64);
if ($t10) { break 8; }
} while (false);
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (unpack('V', $__astroCompiler_M, $t11)[1]) + 68; $t13 = 1; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
return;
} while (false);
$t14 = $l0 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l0 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) + 4294967264) & 0xFFFFFFFF;
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 4; } else { break 6; }
} while (false);
$t17 = $l0 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l0 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l0 + 28; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = C6175::f6175(ord($__astroCompiler_M[$t18]));
$t20 = ($t19 === 0);
if ($t20) { break 5; }
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l1 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l1 === 0);
if ($t22) { break 5; }
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l0 = ((($l1) ? (unpack('V', $__astroCompiler_M, $t23)[1]) : 0) + 20) & 0xFFFFFFFF;
$t24 = $l0; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) === 255);
if ($t25) { break 5; }
C4131::f4131($l0);
return;
} while (false);
$t26 = $l1 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (unpack('V', $__astroCompiler_M, $t26)[1]) + 34; $t28 = 1; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
return;
} while (false);
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = (unpack('V', $__astroCompiler_M, $t29)[1]) + 28; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = C6175::f6175(ord($__astroCompiler_M[$t30]));
$t32 = $t31;
if ($t32) { break 2; }
break 3;
} while (false);
$t33 = $l0 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = (unpack('V', $__astroCompiler_M, $t33)[1]) + 68; $t35 = 1; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
return;
} while (false);
$t36 = $l0 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l0 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l0 + 12; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l1 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = ($l1 === 0);
if ($t38) { break 1; }
$t39 = $l0 + 8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l0 = ((($l1) ? (unpack('V', $__astroCompiler_M, $t39)[1]) : 0) + 20) & 0xFFFFFFFF;
$t40 = $l0; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$t41 = ((ord($__astroCompiler_M[$t40])) === 255);
if ($t41) { break 1; }
C4131::f4131($l0);
return;
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
