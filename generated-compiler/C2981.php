<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2981 {
public static function f2981($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 1);
if ($t1) { break 1; }
$l5 = 255;
$l2 = 0;
break 2;
} while (false);
$l5 = 255;
do {
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l6 + 20; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 255);
if ($t4) { break 1; }
$t5 = C6197::f6197(($l6 + 8) & 0xFFFFFFFF);
$l7 = $t5;
$t6 = ($l7 === 0);
if ($t6) { break 1; }
$t7 = C2561::f2561($l7);
$t8 = $l4 + 12; $t9 = $t7; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l2 = 0;
do {
$t10 = $l7 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = unpack('V', $__astroCompiler_M, $t10)[1];
if ($t11) { break 1; }
$l5 = 255;
break 3;
} while (false);
$l5 = 255;
$t12 = $l7 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = (unpack('V', $__astroCompiler_M, $t12)[1]); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = (((((ord($__astroCompiler_M[$t13])) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t14) { break 2; }
do {
do {
do {
$t15 = $l6 + 20; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l8 = ord($__astroCompiler_M[$t15]);
$t16 = ($l8 + 4294967281) & 0xFFFFFFFF;
if ($t16 === 0) { break 2; } elseif ($t16 === 1) { break 5; } elseif ($t16 === 2) { break 5; } elseif ($t16 === 3) { break 5; } elseif ($t16 === 4) { break 3; } else { break 1; }
} while (false);
$t17 = ($l8 === 26);
if ($t17) { break 2; }
$t18 = ($l8 !== 11);
if ($t18) { break 4; }
$t19 = $l6 + 24; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = C6167::f6167(unpack('V', $__astroCompiler_M, $t19)[1]);
$l8 = $t20;
$t21 = ($l8 === 0);
if ($t21) { break 2; }
$t22 = $l8; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) !== 11);
if ($t23) { break 2; }
break 4;
} while (false);
do {
$t24 = $l6 + 24; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = C6182::f6182(((unpack('V', $__astroCompiler_M, $t24)[1]) + 8) & 0xFFFFFFFF);
$l9 = $t25;
$t26 = $l9; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l8 = ord($__astroCompiler_M[$t26]);
$t27 = ($l8 === 7);
if ($t27) { break 1; }
$t28 = ($l8 === 20);
if ($t28) { break 4; }
break 2;
} while (false);
$t29 = $l9 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l8 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l8 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l8 + 12; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = C3358::f3358(unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1], 1098994, 7);
$t33 = $t32;
if ($t33) { break 3; }
} while (false);
do {
$t34 = $l7 + 8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l7 + 12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = C2978::f2978($l1, unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], ($l6 + 20) & 0xFFFFFFFF, 1, $l3);
$t37 = $t36;
if ($t37) { break 1; }
$t38 = C1169::f1169(($l1 + 156) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF);
$t39 = ($t38 === 0);
if ($t39) { break 3; }
} while (false);
$l5 = 6;
$t40 = C2980::f2980($l1, $l7, $l3);
$l2 = $t40;
break 2;
} while (false);
} while (false);
$t41 = $l0 + 4; $t42 = $l2; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0; $t44 = $l5; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
