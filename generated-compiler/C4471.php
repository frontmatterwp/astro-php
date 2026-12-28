<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4471 {
public static function f4471($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 48; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = ($l4 - (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF;
do {
do {
do {
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l4 === (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l4; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 117);
if ($t5) { break 2; }
} while (false);
$t6 = C3979::f3979(($l0 + 48) & 0xFFFFFFFF);
$t7 = $l0 + 56; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 48; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C4525::f4525($l5, ((unpack('V', $__astroCompiler_M, $t7)[1]) - (unpack('V', $__astroCompiler_M, $t8)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t9);
break 2;
} while (false);
$t10 = C3776::f3776($l0);
do {
do {
do {
$t11 = $l0 + 56; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l0 + 52; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ($l4 === (unpack('V', $__astroCompiler_M, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l4; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) === 123);
if ($t15) { break 2; }
} while (false);
C4514::f4514(($l3 + 24) & 0xFFFFFFFF, $l0);
$t16 = $l3 + 28; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l3 + 24; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l6 = unpack('V', $__astroCompiler_M, $t17)[1];
break 2;
} while (false);
$t18 = C3776::f3776($l0);
C4517::f4517(($l3 + 32) & 0xFFFFFFFF, $l0);
$t19 = $l3 + 36; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l3 + 32; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l6 = unpack('V', $__astroCompiler_M, $t20)[1];
} while (false);
do {
do {
do {
$t21 = ($l6 + 1) & 0xFFFFFFFF;
if ($t21 === 0) { break 1; } elseif ($t21 === 1) { break 3; } elseif ($t21 === 2) { break 2; } elseif ($t21 === 3) { break 2; } else { break 1; }
} while (false);
$t22 = $l0 + 56; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 48; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C4525::f4525($l5, ((unpack('V', $__astroCompiler_M, $t22)[1]) - (unpack('V', $__astroCompiler_M, $t23)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t24);
break 3;
} while (false);
$t25 = $l0 + 56; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 48; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = C4525::f4525($l5, ((unpack('V', $__astroCompiler_M, $t25)[1]) - (unpack('V', $__astroCompiler_M, $t26)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t27);
break 2;
} while (false);
do {
do {
do {
$t28 = $l2;
if ($t28) { break 1; }
$t29 = C3510::f3510($l4);
$t30 = $t29;
if ($t30) { break 2; }
break 3;
} while (false);
$t31 = C4508::f4508($l4);
$t32 = ($t31 === 0);
if ($t32) { break 2; }
} while (false);
do {
$t33 = ($l4 < 128);
if ($t33) { break 1; }
$t34 = $l3 + 44; $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
C3503::f3503(($l3 + 8) & 0xFFFFFFFF, $l4, ($l3 + 44) & 0xFFFFFFFF);
$t36 = $l3 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l6 = unpack('V', $__astroCompiler_M, $t36)[1];
do {
$t37 = $l1 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l1 + 4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l3 + 12; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l0 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = ((((unpack('V', $__astroCompiler_M, $t37)[1]) - $l4) & 0xFFFFFFFF) >= $l0);
if ($t40) { break 1; }
C7213::f7213($l1, $l0);
$t41 = $l1 + 4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l4 = unpack('V', $__astroCompiler_M, $t41)[1];
} while (false);
do {
$t42 = ($l0 === 0);
if ($t42) { break 1; }
__copy($__astroCompiler_M, $l4, $l6, $l0);
} while (false);
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l1 + 4; $t45 = ((unpack('V', $__astroCompiler_M, $t43)[1]) + $l0) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 3;
} while (false);
do {
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l0 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l1 + 8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = ($l0 !== (unpack('V', $__astroCompiler_M, $t47)[1]));
if ($t48) { break 1; }
C7217::f7217($l1);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l0 = unpack('V', $__astroCompiler_M, $t49)[1];
} while (false);
$t50 = $l0; $t51 = $l4; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l1 + 4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l1 + 4; $t54 = ((unpack('V', $__astroCompiler_M, $t52)[1]) + 1) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
break 2;
} while (false);
C3980::f3980(($l3 + 16) & 0xFFFFFFFF, $l0);
$t55 = $l3 + 16; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l3 + 20; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = C3816::f3816($l4, unpack('V', $__astroCompiler_M, $t55)[1], unpack('V', $__astroCompiler_M, $t56)[1]);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t57);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
