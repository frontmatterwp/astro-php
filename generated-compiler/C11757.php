<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11757 {
public static function f11757($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$l3 = (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
$t1 = $l3;
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C11793::f11793(unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], $l1);
$l4 = $t4;
break 2;
} while (false);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 12; $t7 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 8; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 4; $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l2; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
do {
do {
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l10 = unpack('P', $__astroCompiler_M, $t17)[1];
$l7 = ($l10 & 0xFFFFFFFF);
$t18 = (($l7 & 16777216) === 0);
if ($t18) { break 1; }
$t19 = $l0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = (unpack('V', $__astroCompiler_M, $t20)[1]) + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (__indirect(unpack('V', $__astroCompiler_M, $t21)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t19)[1], $l1, $l6);
$t23 = $t22;
if ($t23) { break 2; }
$l7 = ($l7 & 2682257408) | 536870960;
$t24 = $l0 + 8; $t25 = $l7; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2; $t27 = 1; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$l1 = $l6 & 65535;
$l6 = 0;
$l1 = ($l3 - $l1) & 0xFFFFFFFF;
$l3 = (($l1 > $l3)) ? 0 : $l1;
} while (false);
do {
$t28 = ($l5 === 0);
if ($t28) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t29 = $l4; if ($t29 < 0 || $t29 + 2 > $__astroCompiler_N) __oob($t29);
$t30 = (ord($__astroCompiler_M[$t29]) | (ord($__astroCompiler_M[$t29 + 1]) << 8));
if ($t30 === 0) { break 1; } elseif ($t30 === 1) { break 2; } elseif ($t30 === 2) { break 3; } else { break 1; }
} while (false);
$t31 = (($l4 + 4) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
break 4;
} while (false);
$t32 = (($l4 + 2) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 2 > $__astroCompiler_N) __oob($t32);
$l1 = (ord($__astroCompiler_M[$t32]) | (ord($__astroCompiler_M[$t32 + 1]) << 8));
$t33 = $l1;
if ($t33) { break 2; }
$l1 = 1;
break 3;
} while (false);
$t34 = (($l4 + 8) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l1 = unpack('V', $__astroCompiler_M, $t34)[1];
break 2;
} while (false);
$l1 = (((((($l1 + 393206) & 0xFFFFFFFF) & (($l1 + 524188) & 0xFFFFFFFF)) ^ ((($l1 + 916504) & 0xFFFFFFFF) & (($l1 + 514288) & 0xFFFFFFFF))) >> (17 & 31)) + 1) & 0xFFFFFFFF;
} while (false);
$l1 = ($l6 + $l1) & 0xFFFFFFFF;
$l6 = (($l1 < $l6)) ? 4294967295 : $l1;
$l4 = ($l4 + 12) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t35 = $l5;
if ($t35) { continue 1; }
break;
}
} while (false);
do {
do {
$t36 = ($l6 < ($l3 & 65535));
if ($t36) { break 1; }
$t37 = $l0; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = C11793::f11793(unpack('V', $__astroCompiler_M, $t37)[1], unpack('V', $__astroCompiler_M, $t38)[1], $l2);
$l4 = $t39;
break 2;
} while (false);
$l8 = ($l3 - $l6) & 0xFFFFFFFF;
$l9 = 0;
do {
do {
do {
$t40 = ($l7 >> (29 & 31)) & 3;
if ($t40 === 0) { break 3; } elseif ($t40 === 1) { break 1; } elseif ($t40 === 2) { break 2; } elseif ($t40 === 3) { break 1; } else { break 3; }
} while (false);
$l9 = $l8;
break 2;
} while (false);
$l9 = ($l8 & 65534) >> (1 & 31);
} while (false);
$l5 = $l7 & 2097151;
$t41 = $l0 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l7 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l0; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l6 = unpack('V', $__astroCompiler_M, $t42)[1];
do {
$l1 = $l9 & 65535;
$t43 = ($l1 === 0);
if ($t43) { break 1; }
$t44 = $l7 + 16; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l3 = unpack('V', $__astroCompiler_M, $t44)[1];
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t45 = (__indirect($l3, 'I32,I32->I32'))($l6, $l5);
$t46 = $t45;
if ($t46) { break 4; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t47 = (($l4 & 65535) < $l1);
if ($t47) { continue 1; }
break;
}
} while (false);
$t48 = C11793::f11793($l6, $l7, $l2);
$t49 = $t48;
if ($t49) { break 2; }
$l4 = 0;
$t50 = (($l8 & 65535) === ($l9 & 65535));
if ($t50) { break 1; }
$t51 = $l7 + 16; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l3 = unpack('V', $__astroCompiler_M, $t51)[1];
$l1 = 0;
$l7 = (($l8 - $l9) & 0xFFFFFFFF) & 65535;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t52 = (__indirect($l3, 'I32,I32->I32'))($l6, $l5);
$l4 = $t52;
$t53 = $l4;
if ($t53) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t54 = (($l1 & 65535) < $l7);
if ($t54) { continue 1; }
break;
}
} while (false);
$t55 = $l0 + 8; $t56 = $l10; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
break 2;
} while (false);
$l4 = 1;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
