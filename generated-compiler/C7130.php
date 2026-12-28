<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7130 {
public static function f7130($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 1;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 11; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
$l6 = ($l5 + 4294967104) & 0xFFFFFFFF;
$l6 = (($l5 > 215)) ? $l4 : ((($l6 < 12)) ? $l6 : 12);
$l7 = ($l6 + $l1) & 0xFFFFFFFF;
$t2 = ($l7 < $l6);
if ($t2) { break 1; }
do {
do {
do {
do {
do {
$t3 = ($l5 === 217);
if ($t3) { break 1; }
C7138::f7138(($l2 + 40) & 0xFFFFFFFF, $l0);
do {
do {
$t4 = $l2 + 40; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 0);
if ($t5) { break 1; }
$t6 = $l2 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
break 2;
} while (false);
$l6 = 12;
$t7 = ($l5 !== 216);
if ($t7) { break 1; }
do {
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l6 === 3640655871);
if ($t9) { break 1; }
$l6 = $l6 & 16777215;
break 2;
} while (false);
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (((unpack('V', $__astroCompiler_M, $t10)[1]) + 4294967292) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
} while (false);
$t12 = ($l7 <= $l6);
if ($t12) { break 4; }
$t13 = ($l7 < 13);
if ($t13) { break 5; }
$t14 = ($l5 !== 216);
if ($t14) { break 2; }
$l8 = __mul64($l4, 3);
$l5 = (((__shru64($l8, 32)) & 0xFFFFFFFF)) ? 2147483647 : ((($l8 & 0xFFFFFFFF)) >> (1 & 31));
$l3 = ($l4 + $l1) & 0xFFFFFFFF;
$l3 = (($l3 < $l4)) ? 4294967295 : $l3;
C7144::f7144(($l2 + 32) & 0xFFFFFFFF, $l0, (($l5 > $l3)) ? $l5 : $l3);
$t15 = $l2 + 32; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) === 0);
if ($t16) { break 4; }
C1125::f1125(($l2 + 24) & 0xFFFFFFFF, $l0);
$t17 = $l2 + 24; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l2 + 28; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C7142::f7142(($l2 + 52) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1], $l1);
$t19 = $l2 + 52; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l5;
if ($t20) { break 3; }
$l3 = 1;
break 6;
} while (false);
$t21 = ($l7 < 13);
if ($t21) { break 4; }
} while (false);
C1125::f1125(($l2 + 16) & 0xFFFFFFFF, $l0);
$t22 = $l2 + 16; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C7142::f7142(($l2 + 52) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1], $l1);
$t24 = $l2 + 52; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l5 === 0);
if ($t25) { break 4; }
$t26 = $l2 + 56; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l8 = unpack('P', $__astroCompiler_M, $t26)[1];
C7128::f7128($l0);
$t27 = $l0 + 4; $t28 = $l8; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l0; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$t31 = $l2 + 56; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$l8 = unpack('P', $__astroCompiler_M, $t31)[1];
C7128::f7128($l0);
$t32 = $l0 + 4; $t33 = $l8; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l0; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} while (false);
$l3 = 0;
break 2;
} while (false);
C1125::f1125(($l2 + 8) & 0xFFFFFFFF, $l0);
$t36 = $l2 + 64; $t37 = 0; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$l3 = 0;
$t38 = $l2 + 71; $t39 = 0; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l5 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l2 + 75; $t42 = $l5 | 192; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
do {
$t43 = ($l5 === 0);
if ($t43) { break 1; }
$t44 = $l2 + 8; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
__copy($__astroCompiler_M, ($l2 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t44)[1], $l5);
} while (false);
C7128::f7128($l0);
$t45 = $l2 + 72; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 8; $t47 = unpack('V', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 64; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
