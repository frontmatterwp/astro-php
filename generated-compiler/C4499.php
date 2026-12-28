<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4499 {
public static function f4499($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = C3776::f3776($l0);
do {
do {
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = C4486::f4486($l1, ord($__astroCompiler_M[$t4]));
$t6 = $t5;
if ($t6) { break 2; }
} while (false);
C3981::f3981($l0);
$t7 = $l0 + 52; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 56; $t9 = unpack('V', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = C3776::f3776($l0);
$l3 = ($l0 + 76) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = $l0 + 56; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l0 + 52; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ($l2 === (unpack('V', $__astroCompiler_M, $t12)[1]));
if ($t13) { break 2; }
do {
do {
do {
$t14 = $l2; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l2 = ord($__astroCompiler_M[$t14]);
$t15 = ($l2 !== 95);
if ($t15) { break 1; }
$t16 = C3776::f3776($l0);
$t17 = $l3; $t18 = 1; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
do {
$t19 = $l0 + 56; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l2 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l0 + 52; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ($l2 === (unpack('V', $__astroCompiler_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l2; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = C4486::f4486($l1, ord($__astroCompiler_M[$t22]));
$t24 = $t23;
if ($t24) { break 3; }
} while (false);
C3981::f3981($l0);
$t25 = $l0 + 52; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 56; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 6;
} while (false);
$t28 = C4486::f4486($l1, $l2);
$t29 = ($t28 === 0);
if ($t29) { break 2; }
} while (false);
$t30 = C3776::f3776($l0);
continue 2;
} while (false);
break;
}
$t31 = $l0 + 56; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l2 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l0 + 52; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = ($l2 === (unpack('V', $__astroCompiler_M, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l2; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) !== 110);
if ($t35) { break 1; }
$t36 = $l0 + 56; $t37 = ($l2 + 1) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l1 = ($l1 + 6) & 0xFFFFFFFF;
} while (false);
$t38 = C4500::f4500($l0, $l1);
$s0 = $t38;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
